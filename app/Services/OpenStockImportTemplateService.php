<?php

namespace App\Services;

use App\Models\Product;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OpenStockImportTemplateService
{
    private const SHEET_ENTRY = 'Opening stock';

    private const SHEET_PRODUCT_LIST = 'ProductList';

    private const DATA_ROW_START = 2;

    private const DATA_ROW_END = 501;

    public function downloadResponse(): StreamedResponse
    {
        $filename = 'opening-stock-import-template-'.now()->format('Ymd-His').'.xlsx';

        return response()->streamDownload(function (): void {
            $writer = new Xlsx($this->buildSpreadsheet());
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function buildSpreadsheet(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $entrySheet = $spreadsheet->getActiveSheet();
        $entrySheet->setTitle(self::SHEET_ENTRY);

        $productSheet = new Worksheet($spreadsheet, self::SHEET_PRODUCT_LIST);
        $spreadsheet->addSheet($productSheet);

        $productSheet->setCellValue('A1', 'product_id');
        $productSheet->setCellValue('B1', 'product_label');

        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        $row = self::DATA_ROW_START;
        $products = Product::select('id', 'name')->active()->orderBy('id')->get();

        foreach ($products as $product) {
            $name = $product->getTranslation('name', $locale)
                ?: $product->getTranslation('name', $fallback)
                ?: '';
            $name = str_replace(["\r", "\n"], ' ', $name);
            $label = $product->id.' — '.$name;

            $productSheet->setCellValue('A'.$row, $product->id);
            $productSheet->setCellValue('B'.$row, $label);
            $row++;
        }

        $lastListRow = max(self::DATA_ROW_START, $row - 1);

        if ($products->isEmpty()) {
            $productSheet->setCellValue('B'.self::DATA_ROW_START, '—');
            $lastListRow = self::DATA_ROW_START;
        }

        $productSheet->getColumnDimension('A')->setWidth(12);
        $productSheet->getColumnDimension('B')->setWidth(48);
        $productSheet->setSheetState(Worksheet::SHEETSTATE_HIDDEN);

        $entrySheet->setCellValue('A1', __('Product'));
        $entrySheet->setCellValue('B1', __('Opening stock quantity'));

        $headerStyle = $entrySheet->getStyle('A1:B1');
        $headerStyle->getFont()->setBold(true);
        $headerStyle->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRgb('E2E8F0');
        $headerStyle->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        $entrySheet->getColumnDimension('A')->setWidth(42);
        $entrySheet->getColumnDimension('B')->setWidth(22);

        if ($products->isNotEmpty()) {
            $listFormula = '\''.self::SHEET_PRODUCT_LIST.'\'!$B$'.self::DATA_ROW_START.':$B$'.$lastListRow;

            for ($r = self::DATA_ROW_START; $r <= self::DATA_ROW_END; $r++) {
                $entrySheet->getStyle('B'.$r)->getNumberFormat()->setFormatCode('0');

                $validation = new DataValidation;
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(true);
                $validation->setShowDropDown(true);
                $validation->setShowInputMessage(true);
                $validation->setPromptTitle(__('Product'));
                $validation->setPrompt(__('Choose a product from the list.'));
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle(__('Invalid value'));
                $validation->setError(__('Select a product from the dropdown list.'));
                $validation->setFormula1($listFormula);

                $entrySheet->getCell('A'.$r)->setDataValidation($validation);
            }
        } else {
            for ($r = self::DATA_ROW_START; $r <= self::DATA_ROW_END; $r++) {
                $entrySheet->getStyle('B'.$r)->getNumberFormat()->setFormatCode('0');
            }
            $entrySheet->setCellValue('A2', __('No active products. Add products, then download this template again.'));
        }

        $entrySheet->freezePane('A'.self::DATA_ROW_START);

        return $spreadsheet;
    }
}
