<?php

declare(strict_types=1);

use Leuchtfeuer\Typo3MauticForm\Eval\SanitizeHostname;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die();

ExtensionManagementUtility::addTypoScript(
    'typo3_mautic_form',
    'setup',
    "@import 'EXT:typo3_mautic_form/Configuration/TypoScript/setup.typoscript'"
);

// The closure keeps the reference out of the scope that the cached ext_localconf files share.
(static function (): void {
    /** @var array{SC_OPTIONS: array{tce: array{formevals: array<class-string, string>}}} $typo3ConfVars */
    $typo3ConfVars = &$GLOBALS['TYPO3_CONF_VARS'];
    $typo3ConfVars['SC_OPTIONS']['tce']['formevals'][SanitizeHostname::class] = '';
})();
