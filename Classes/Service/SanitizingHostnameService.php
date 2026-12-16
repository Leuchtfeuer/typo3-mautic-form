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

namespace Leuchtfeuer\Typo3MauticForm\Service;

final class SanitizingHostnameService
{
    public function removeSchemeAndTrailingSlash(string $url): string
    {
        $urlWithoutScheme = preg_replace('#^https?://#i', '', $url) ?? $url;

        return rtrim($urlWithoutScheme, '/');
    }
}
