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

use TYPO3\CodingStandards\CsFixerConfig;

$headerComment = <<<COMMENT
This file is part of the "Mautic Form" Extension for TYPO3 CMS.

For the full copyright and license information, please read the
LICENSE.txt file that was distributed with this source code.

(c) Leuchtfeuer Digital Marketing <dev@Leuchtfeuer.com>
COMMENT;

$config = CsFixerConfig::create();
$config
    ->setCacheFile(dirname(__DIR__, 3) . '/.cache/php-cs-fixer/cache')
    ->setHeader($headerComment, true)
    ->getFinder()
    ->in([
        dirname(__DIR__, 3) . '/Build',
        dirname(__DIR__, 3) . '/Classes',
        dirname(__DIR__, 3) . '/Tests',
    ]);

return $config;
