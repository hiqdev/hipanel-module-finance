<?php
declare(strict_types=1);

namespace hipanel\modules\finance\tests\acceptance\manager;

use hipanel\helpers\Url;
use Codeception\Example;
use hipanel\modules\finance\tests\_support\Page\import\Create as ImportCreate;
use hipanel\tests\_support\Page\IndexPage;
use hipanel\tests\_support\Step\Acceptance\Manager;
use hipanel\modules\finance\tests\_support\Page\bill\Create;

class BillBulkButtonCest
{
    /**
     * @dataProvider updateDataProvider
     */
    public function ensureUpdateBulkButtonsWorkCorrectly(Manager $I, Example $example): void
    {
        $I->login();
        $example = iterator_to_array($example->getIterator());

        $this->createAndSelectTwoBills($I, $example['client']);

        $I->pressButton('Update');

        $this->fillDescriptionField($I, $example['descrp']);
        $I->waitForPageUpdate();
        $I->wait(3);
        $I->closeNotification("Bill was updated successfully");
    }

    /**
     * @dataProvider copyAndDeleteDataProvider
     */
    public function ensureCopyBulkButtonsWorkCorrectly(Manager $I, Example $example): void
    {
        $I->login();
        $example = iterator_to_array($example->getIterator());

        $this->createAndSelectTwoBills($I, $example['client']);

        $I->pressButton('Update');

        $this->fillDescriptionField($I, $example['descrp']);
        $I->waitForPageUpdate();
        $I->closeNotification("Bill was updated successfully");
    }

    /**
     * @dataProvider copyAndDeleteDataProvider
     */
    public function ensureDeleteBulkButtonsWorkCorrectly(Manager $I, Example $example): void
    {
        $I->login();
        $example = iterator_to_array($example->getIterator());

        $this->createAndSelectTwoBills($I, $example['client']);

        $I->pressButton('Delete');
        $I->acceptPopup();
    }

    private function createAndSelectTwoBills(Manager $I, string $client): void
    {
        $import = new ImportCreate($I);
        $create = new Create($I);

        $I->needPage(Url::to('@bill/import'));
        $import->fillImportRows([
            $this->getImportRow($client, '-1 hour'),
            $this->getImportRow($client, '-2 hours'),
        ]);
        $I->pressButton('Import');
        $I->waitForText('Create payment');
        $I->pressButton('Save');

        $create->seeActionSuccess();
        $I->waitForPageUpdate();
        $I->seeNumberOfElements('//tbody/tr[@data-key]', 2);

        $I->checkOption("//tbody//tr[1]//input");
        $I->checkOption("//tbody//tr[2]//input");
    }

    private function getImportRow(string $client, string $time): array
    {
        return [
            'client' => $client,
            'time' => date('Y-m-d H:i:s', strtotime($time)),
            'amount' => 1,
            'currency' => 'USD',
            'type' => 'correction,positive',
            'description' => uniqid('Bulk button test ', true),
        ];
    }

    private function ensureDeleteBulkButtonWorksCorrectly(Manager $I, array $description): void
    {
        $index = new IndexPage($I);

        $I->acceptPopup();
        $I->waitForPageUpdate();

        $I->seeInCurrentUrl('?sort=-time');

        foreach ($description as $field) {
            $I->cantSee($field, '//td[' . $index->getColumnNumber('Description') . ']');
        }
    }

    private function fillDescriptionField(Manager $I, array $description): void
    {
        $create = new Create($I);

        foreach ($description as $key => $field) {
            $create->fillBillDescriptionField($key, $field);
        }

        $I->pressButton('Save');
        $I->waitForPageUpdate();
    }

    private function checkDataInTable(Manager $I, array $description): void
    {
        $index = new IndexPage($I);

        foreach ($description as $field) {
            $I->see($field, '//td[' . $index->getColumnNumber('Description') . ']');
        }
    }

    protected function updateDataProvider(): array
    {
        return [
            [
                'descrp' => [
                    'Successful Update Test #1',
                    'Successful Update Test #2',
                ],
                'client' => 'hipanel_test_user',
            ],
        ];
    }
    protected function copyAndDeleteDataProvider(): array
    {
        return [
            [
                'descrp' => [
                    'Successful Copy Test #1',
                    'Successful Copy Test #2',
                ],
                'client' => 'hipanel_test_user',
            ],
        ];
    }
}
