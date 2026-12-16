<?php

declare(strict_types=1);

use Leuchtfeuer\Typo3MauticFormular\Eval\SanitizeHostname;

defined('TYPO3') or die();

call_user_func(function()
{
    $extensionKey = 'typo3_mautic_form';

    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScript(
        $extensionKey,
        'setup',
        "@import 'EXT:typo3_mautic_form/Configuration/TypoScript/setup.typoscript'"
    );
});


$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['tce']['formevals'][SanitizeHostname::class] = '';
