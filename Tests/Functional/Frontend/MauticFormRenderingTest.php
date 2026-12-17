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

namespace Leuchtfeuer\Typo3MauticForm\Tests\Functional\Frontend;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class MauticFormRenderingTest extends FunctionalTestCase
{
    private const FIXTURES_PATH = 'EXT:typo3_mautic_form/Tests/Functional/Fixtures/';

    protected array $coreExtensionsToLoad = ['typo3/cms-fluid-styled-content'];

    protected array $testExtensionsToLoad = ['leuchtfeuer/typo3-mautic-form'];

    protected array $pathsToLinkInTestInstance = [
        'typo3conf/ext/typo3_mautic_form/Tests/Functional/Fixtures/Sites/' => 'typo3conf/sites',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tt_content.csv');
        $this->setUpFrontendRootPage(1, [
            'constants' => [
                'EXT:fluid_styled_content/Configuration/TypoScript/constants.typoscript',
            ],
            'setup' => [
                'EXT:fluid_styled_content/Configuration/TypoScript/setup.typoscript',
                self::FIXTURES_PATH . 'TypoScript/Rendering.typoscript',
                self::FIXTURES_PATH . 'TypoScript/ForeignFormTemplate.typoscript',
            ],
        ]);
    }

    #[Test]
    public function pageRendersScriptTagOnlyForCompleteElements(): void
    {
        $html = $this->renderRootPage();

        self::assertSame(1, substr_count($html, 'generate.js'));
        self::assertStringContainsString('src="//mautic.example.com/form/generate.js?id=5"', $html);
    }

    #[Test]
    public function elementIsNotShadowedByFormTemplateOfOtherExtensions(): void
    {
        $html = $this->renderRootPage();

        self::assertStringNotContainsString('FOREIGN-FORM-TEMPLATE', $html);
    }

    private function renderRootPage(): string
    {
        return (string)$this->executeFrontendSubRequest((new InternalRequest())->withPageId(1))->getBody();
    }
}
