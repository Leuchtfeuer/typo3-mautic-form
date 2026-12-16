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

use PHPUnit\Framework\TestCase;

class SanitizingHostnameServiceTest extends TestCase
{
    public function testGetUrlWithSlug()
    {
        $service = new SanitizingHostnameService();
        $url = 'https://xy.com/mautic/';
        self::assertEquals('xy.com/mautic', $service->normalizeUrlScheme($url));
    }

    public function testGetUrlWithoutHttps()
    {
        $service = new SanitizingHostnameService();
        $url = 'https://xy.com/';
        self::assertEquals('xy.com', $service->normalizeUrlScheme($url));
    }
    public function testGetUrlWithoutHttp()
    {
        $service = new SanitizingHostnameService();
        $url = 'http://xy.com/';
        self::assertEquals('xy.com', $service->normalizeUrlScheme($url));
    }
}
