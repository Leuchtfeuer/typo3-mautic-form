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

use Symfony\Component\Console\Input\ArgvInput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Translation\Command\XliffLintCommand;

require dirname(__DIR__, 2) . '/.Build/vendor/autoload.php';

// TYPO3 names translated files "de.locallang.xlf", not "locallang.de.xlf" as the strict check expects.
$xliffLintCommand = new XliffLintCommand(null, null, null, false);

exit($xliffLintCommand->run(new ArgvInput(), new ConsoleOutput()));
