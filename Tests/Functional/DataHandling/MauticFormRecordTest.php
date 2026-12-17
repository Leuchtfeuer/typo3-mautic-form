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

namespace Leuchtfeuer\Typo3MauticForm\Tests\Functional\DataHandling;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class MauticFormRecordTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['typo3/cms-fluid-styled-content'];

    protected array $testExtensionsToLoad = ['leuchtfeuer/typo3-mautic-form'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/be_users.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/pages.csv');
        $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->create('default');
    }

    #[Test]
    public function savingRecordRemovesSchemeAndTrailingSlashFromServerUrl(): void
    {
        $record = $this->saveMauticFormRecord('HTTPS://Mautic.Example.net/forms/', 5);

        self::assertSame('Mautic.Example.net/forms', $record['typo3_mautic_server_url']);
    }

    /**
     * @return array<string, array{int, int}>
     */
    public static function formIdProvider(): array
    {
        return [
            'below minimum' => [0, 1],
            'within range' => [42, 42],
            'above maximum' => [200000, 100000],
        ];
    }

    #[Test]
    #[DataProvider('formIdProvider')]
    public function savingRecordLimitsFormIdToAllowedRange(int $submittedFormId, int $expectedFormId): void
    {
        $record = $this->saveMauticFormRecord('mautic.example.com', $submittedFormId);

        self::assertSame($expectedFormId, $record['typo3_mautic_form_id']);
    }

    /**
     * @return array<string, mixed>
     */
    private function saveMauticFormRecord(string $serverUrl, int $formId): array
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start(
            [
                'tt_content' => [
                    'NEW1' => [
                        'pid' => 1,
                        'CType' => 'typo3_mautic_form',
                        'typo3_mautic_server_url' => $serverUrl,
                        'typo3_mautic_form_id' => $formId,
                    ],
                ],
            ],
            []
        );
        $dataHandler->process_datamap();
        self::assertSame([], $dataHandler->errorLog);

        $record = BackendUtility::getRecord('tt_content', $dataHandler->substNEWwithIDs['NEW1']);
        self::assertIsArray($record);

        return $record;
    }
}
