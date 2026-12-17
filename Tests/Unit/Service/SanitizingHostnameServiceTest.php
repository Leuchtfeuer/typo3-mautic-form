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

namespace Leuchtfeuer\Typo3MauticForm\Tests\Unit\Service;

use Leuchtfeuer\Typo3MauticForm\Service\SanitizingHostnameService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SanitizingHostnameServiceTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function urlProvider(): array
    {
        return [
            'https with path and trailing slash' => ['https://www.example.com/mautic/', 'www.example.com/mautic'],
            'https with trailing slash' => ['https://xy.com/', 'xy.com'],
            'http with trailing slash' => ['http://xy.com/', 'xy.com'],
            'uppercase scheme' => ['HTTPS://xy.com', 'xy.com'],
            'several trailing slashes' => ['xy.com//', 'xy.com'],
            'hostname only' => ['xy.com', 'xy.com'],
        ];
    }

    #[Test]
    #[DataProvider('urlProvider')]
    public function removeSchemeAndTrailingSlashReturnsHostAndPath(string $url, string $expected): void
    {
        self::assertSame($expected, (new SanitizingHostnameService())->removeSchemeAndTrailingSlash($url));
    }
}
