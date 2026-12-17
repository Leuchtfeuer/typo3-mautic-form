# Lightweight TYPO3 Mautic Form Plugin by Leuchtfeuer

* TYPO3 plugin to seamlessly integrate forms generated in Mautic Open Source Marketing Automation.
* Does not require API / OAuth setup, mtc.js tracking code, cookies or anything else.
* Avoids the need for using the "Plain HTML" content element (= avoids security concerns).



## Documentation
Installation, usage, configuration and the upgrade notes are described in the
[documentation](https://docs.typo3.org/p/leuchtfeuer/typo3-mautic-form/main/en-us/).

The short version:

```bash
composer require leuchtfeuer/typo3-mautic-form
```

Then update the database schema and add the content element **Mautic Form** with the hostname of your Mautic server
and the ID of the form.

## Development
Checks and tests run in containers and need Docker or Podman. `Build/Scripts/runTests.sh` installs a TYPO3 version and runs the composer scripts:

```bash
Build/Scripts/runTests.sh -s composerUpdate
Build/Scripts/runTests.sh -s composer check
Build/Scripts/runTests.sh -s composer tests
Build/Scripts/runTests.sh -s composer fix:cs
```

Without options it installs TYPO3 12.4 with PHP 8.1. Select another combination with `-t` and `-p`; the following calls use the PHP version of the last installation:

```bash
Build/Scripts/runTests.sh -t 14.3 -p 8.5 -s composerUpdate
Build/Scripts/runTests.sh -s composer tests
```

Render the documentation to `Documentation-GENERATED-temp/`:

```bash
Build/Scripts/runTests.sh -s executeRstRendering
```

`Build/Scripts/runTests.sh -h` lists all options.

## Reporting Issues and Ideas
If you encounter any issues or have other requests, feel free to open an issue:

- [GitHub Issues](https://github.com/Leuchtfeuer/typo3-mautic-form/issues)

## Author and Credits
Developed and maintained by [Leuchtfeuer Digital Marketing](https://Leuchtfeuer.com/typo3-cms), Hannover, Germany
