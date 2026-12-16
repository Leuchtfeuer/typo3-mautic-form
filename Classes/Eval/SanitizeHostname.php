<?php

declare(strict_types=1);

/*
 * This file is part of the "Mautic Form" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) Leuchtfeuer Digital Marketing <dev@Leuchtfeuer.com>
 */

namespace Leuchtfeuer\Typo3MauticForm\Eval;

use Leuchtfeuer\Typo3MauticForm\Service\SanitizingHostnameService;

final class SanitizeHostname
{
    public function __construct(
        private readonly SanitizingHostnameService $sanitizingHostnameService,
    ) {}

    public function evaluateFieldValue(string $value, string $isIn, bool &$set): string
    {
        return $this->sanitizingHostnameService->removeSchemeAndTrailingSlash($value);
    }
}
