#!/usr/bin/env bash

#
# Test runner of the TYPO3 extension typo3_mautic_form based on docker or podman.
#
# Derived from Build/Scripts/runTests.sh of TYPO3BestPractices/tea (GPL-2.0-or-later),
# commit cc3df9c7e74a, reduced to the suites this extension needs. The checks and tests
# themselves are composer scripts, see "composer.json".
#

removeComposerBuildFiles() {
    rm -f "${ROOT_DIR}/${COMPOSER_BUILD_FILE}" "${ROOT_DIR}/${COMPOSER_BUILD_FILE%.json}.lock"
}

cleanUp() {
    if [ -n "${CONTAINER_BIN}" ]; then
        ${CONTAINER_BIN} ps --filter "name=-${SUFFIX}" --format "{{.Names}}" | xargs -r ${CONTAINER_BIN} kill >/dev/null 2>&1
    fi
    removeComposerBuildFiles
}

if [ "${CI}" != "true" ]; then
    trap 'echo "runTests.sh SIGINT signal emitted";cleanUp;exit 2' SIGINT
fi

loadHelp() {
    read -r -d '' HELP <<EOF
typo3_mautic_form test runner. Installs a TYPO3 version and runs composer scripts in a PHP container.

Usage: $0 [options] [-- arguments]

Options:
    -s <...>
        Specifies which suite to run
            - clean: remove test and cache files and the rendered documentation
            - composer: run composer with the given arguments, e.g. "-s composer check"
            - composerUpdate: install the latest version of the TYPO3 version selected with -t from
              scratch. "composer.json" stays untouched.
            - executeRstRendering: render the documentation to Documentation-GENERATED-temp/ and fail on
              rendering warnings and errors
            - update: update existing ghcr.io/typo3/core-testing-* images

    -b <docker|podman>
        Container environment. Default: podman if installed, else docker.

    -t <12.4|13.4|14.3>
        TYPO3 version, only with -s composerUpdate. Default: 12.4

    -p <8.1|8.2|8.3|8.4|8.5|8.6>
        PHP version. Default: 8.1, with -s composer the PHP version of the last composerUpdate.
        The CI tests TYPO3 12.4 with PHP 8.1 to 8.4, TYPO3 13.4 and 14.3 with PHP 8.2 to 8.6.

    -h
        Show this help.

Examples:
    # Install TYPO3 12.4 with PHP 8.1 and run all checks and tests
    $0 -s composerUpdate
    $0 -s composer check
    $0 -s composer tests

    # The same with TYPO3 14.3 and PHP 8.5
    $0 -t 14.3 -p 8.5 -s composerUpdate
    $0 -s composer tests

    # Run one functional test
    $0 -s composer tests:functional -- --filter pageRendersScriptTagOnlyForCompleteElements
EOF
}

if ! type "docker" >/dev/null 2>&1 && ! type "podman" >/dev/null 2>&1; then
    echo "This script relies on docker or podman. Please install" >&2
    exit 1
fi

THIS_SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" >/dev/null && pwd)"
cd "${THIS_SCRIPT_DIR}" || exit 1
cd ../../ || exit 1
ROOT_DIR="${PWD}"

TEST_SUITE=""
# The defaults are the lowest supported versions: php-cs-fixer must not introduce syntax the
# lowest PHP version does not understand.
CORE_VERSION="12.4"
PHP_VERSION="8.1"
CONTAINER_BIN=""
CONTAINER_INTERACTIVE="-it --init"
HOST_UID=$(id -u)
USERSET=""
SUFFIX="${RANDOM}"
# "composer require" rewrites the manifest it operates on. The install therefore runs on a
# throwaway copy selected with the "COMPOSER" environment variable, so "composer.json" is
# never touched and the added TYPO3 requirement cannot be committed by accident.
COMPOSER_BUILD_FILE="composer.build.json"
INSTALLED_PHP_VERSION_FILE=".Build/runtests-php-version"
CORE_VERSION_OPTION=""
PHP_VERSION_OPTION=""

OPTIND=1
INVALID_OPTIONS=()
while getopts ":b:s:p:t:h" OPT; do
    case ${OPT} in
        s)
            TEST_SUITE=${OPTARG}
            ;;
        b)
            if ! [[ ${OPTARG} =~ ^(docker|podman)$ ]]; then
                INVALID_OPTIONS+=("${OPTARG}")
            fi
            CONTAINER_BIN=${OPTARG}
            ;;
        t)
            CORE_VERSION=${OPTARG}
            CORE_VERSION_OPTION=${OPTARG}
            if ! [[ ${CORE_VERSION} =~ ^(12.4|13.4|14.3)$ ]]; then
                INVALID_OPTIONS+=("${OPTARG}")
            fi
            ;;
        p)
            PHP_VERSION=${OPTARG}
            PHP_VERSION_OPTION=${OPTARG}
            if ! [[ ${PHP_VERSION} =~ ^(8.1|8.2|8.3|8.4|8.5|8.6)$ ]]; then
                INVALID_OPTIONS+=("${OPTARG}")
            fi
            ;;
        h)
            loadHelp
            echo "${HELP}"
            exit 0
            ;;
        \?|:)
            INVALID_OPTIONS+=("${OPTARG}")
            ;;
    esac
done

if [ ${#INVALID_OPTIONS[@]} -ne 0 ]; then
    echo "Invalid option(s):" >&2
    for I in "${INVALID_OPTIONS[@]}"; do
        echo "-${I}" >&2
    done
    echo >&2
    echo "Use \"Build/Scripts/runTests.sh -h\" to display help and valid options" >&2
    exit 1
fi

if [ -n "${CORE_VERSION_OPTION}" ] && [ "${TEST_SUITE}" != "composerUpdate" ]; then
    echo "Option -t only applies to -s composerUpdate." >&2
    exit 1
fi

# The installed packages only run on the PHP version they were resolved for.
if [ "${TEST_SUITE}" = "composer" ] && [ -z "${PHP_VERSION_OPTION}" ] && [ -f "${INSTALLED_PHP_VERSION_FILE}" ]; then
    PHP_VERSION=$(cat "${INSTALLED_PHP_VERSION_FILE}")
fi

if [ "${TEST_SUITE}" = "composerUpdate" ] && [ "${CORE_VERSION}" != "12.4" ] && [ "${PHP_VERSION}" = "8.1" ]; then
    echo "TYPO3 ${CORE_VERSION} requires PHP 8.2 or higher." >&2
    exit 1
fi

if [ "${CI}" == "true" ]; then
    CONTAINER_INTERACTIVE=""
elif [ ! -t 0 ] || [ ! -t 1 ]; then
    CONTAINER_INTERACTIVE="--init"
fi

if [[ -z "${CONTAINER_BIN}" ]]; then
    if type "podman" >/dev/null 2>&1; then
        CONTAINER_BIN="podman"
    else
        CONTAINER_BIN="docker"
    fi
fi
if ! type "${CONTAINER_BIN}" >/dev/null 2>&1; then
    echo "Selected container environment \"${CONTAINER_BIN}\" not found. Please install or use -b option to select one." >&2
    exit 1
fi

if [ "$(uname)" != "Darwin" ] && [ "${CONTAINER_BIN}" = "docker" ]; then
    USERSET="--user ${HOST_UID}"
fi

mkdir -p .cache
IMAGE_PHP="ghcr.io/typo3/core-testing-php${PHP_VERSION//./}:latest"
# Pinned like in tea: render-guides has no stable major version yet.
IMAGE_RST_RENDERING="ghcr.io/typo3-documentation/render-guides:0.47.6"

shift $((OPTIND - 1))

CONTAINER_COMMON_PARAMS="${CONTAINER_INTERACTIVE} --rm ${USERSET} -v ${ROOT_DIR}:${ROOT_DIR} -w ${ROOT_DIR} -e XDEBUG_MODE=off -e COMPOSER_CACHE_DIR=.cache/composer -e COMPOSER_HOME=${ROOT_DIR}/.cache/composer-home"

case ${TEST_SUITE} in
    clean)
        echo -n "Clean test and cache files ... "
        rm -rf \
            .Build/public/typo3temp/var/tests/ \
            .cache/php-cs-fixer \
            Documentation-GENERATED-temp
        echo "done"
        SUITE_EXIT_CODE=0
        ;;
    composer)
        ${CONTAINER_BIN} run ${CONTAINER_COMMON_PARAMS} --name composer-${SUFFIX} ${IMAGE_PHP} composer "$@"
        SUITE_EXIT_CODE=$?
        ;;
    composerUpdate)
        ADVISORY_PARAMS=""
        if [ "${CORE_VERSION}" = "12.4" ]; then
            # All public TYPO3 12.4 releases are affected by security advisories fixed in ELTS only.
            ADVISORY_PARAMS="-e COMPOSER_POLICY_ADVISORIES_BLOCK=0"
        fi
        # Composer loads the plugins of the installed packages before it resolves anything, so the
        # plugins of another TYPO3 or PHP version would break the run. Every install starts from scratch.
        COMMAND="rm -rf .Build/vendor .Build/bin \
            && cp composer.json ${COMPOSER_BUILD_FILE} \
            && composer require --no-ansi --no-interaction --no-progress --no-install typo3/minimal:^${CORE_VERSION} typo3/cms-fluid-styled-content:^${CORE_VERSION} \
            && composer update --no-progress --no-interaction \
            && composer show | grep -E '^(typo3/cms-core|typo3/testing-framework|phpstan/phpstan) '"
        rm -f "${INSTALLED_PHP_VERSION_FILE}"
        ${CONTAINER_BIN} run ${CONTAINER_COMMON_PARAMS} --name composer-update-${SUFFIX} -e COMPOSER=${COMPOSER_BUILD_FILE} ${ADVISORY_PARAMS} ${IMAGE_PHP} /bin/sh -c "${COMMAND}"
        SUITE_EXIT_CODE=$?
        removeComposerBuildFiles
        if [ ${SUITE_EXIT_CODE} -eq 0 ]; then
            echo "${PHP_VERSION}" > "${INSTALLED_PHP_VERSION_FILE}"
        fi
        ;;
    executeRstRendering)
        mkdir -p Documentation-GENERATED-temp
        ${CONTAINER_BIN} run ${CONTAINER_COMMON_PARAMS} --name execute-rst-rendering-${SUFFIX} -v "${ROOT_DIR}":/project ${IMAGE_RST_RENDERING} --fail-on-log --fail-on-error --no-progress --config=Documentation
        SUITE_EXIT_CODE=$?
        ;;
    update)
        echo "> pull ghcr.io/typo3/core-testing-*:latest versions of those ones that exist locally"
        ${CONTAINER_BIN} images "ghcr.io/typo3/core-testing-*:latest" --format "{{.Repository}}:latest" | xargs -I {} ${CONTAINER_BIN} pull {}
        echo "> remove \"dangling\" ghcr.io/typo3/core-testing-* images (those tagged as <none>)"
        ${CONTAINER_BIN} images --filter "reference=ghcr.io/typo3/core-testing-*" --filter "dangling=true" --format "{{.ID}}" | xargs -I {} ${CONTAINER_BIN} rmi {}
        SUITE_EXIT_CODE=0
        ;;
    *)
        loadHelp
        echo "Invalid -s option argument \"${TEST_SUITE}\"" >&2
        echo >&2
        echo "${HELP}" >&2
        exit 1
        ;;
esac

echo "" >&2
echo "###########################################################################" >&2
echo "Result of ${TEST_SUITE}" >&2
echo "Container runtime: ${CONTAINER_BIN}" >&2
echo "PHP: ${PHP_VERSION}" >&2
if [ "${TEST_SUITE}" = "composerUpdate" ]; then
    echo "TYPO3: ${CORE_VERSION}" >&2
fi
if [[ ${SUITE_EXIT_CODE} -eq 0 ]]; then
    echo "SUCCESS" >&2
else
    echo "FAILURE" >&2
fi
echo "###########################################################################" >&2
echo "" >&2
exit ${SUITE_EXIT_CODE}
