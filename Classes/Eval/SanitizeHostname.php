<?php

namespace Leuchtfeuer\Typo3MauticForm\Eval;

use Leuchtfeuer\Typo3MauticForm\Service\SanitizingHostnameService;

class SanitizeHostname
{
    public function evaluateFieldValue($value, $is_in, &$set)
    {
        $service = new SanitizingHostnameService();
        return $service->normalizeUrlScheme($value);
    }

}
