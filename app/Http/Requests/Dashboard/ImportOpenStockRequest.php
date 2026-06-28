<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Product;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Throwable;

class ImportOpenStockRequest extends FormRequest
{
    private const SHEET_ENTRY = 'Opening stock';

    private const DATA_ROW_START = 2;

    private const DATA_ROW_END = 501;

    /** @var list<array{row: int, product_id: int, quantity: int}> */
    private array $parsedRows = [];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'hotel_id' => ['required', 'integer', 'exists:hotels,id'],
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'hotel_id' => __('Hotel'),
            'file' => __('Excel file'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->hasFile('file') || ! $this->file('file')?->isValid()) {
                return;
            }

            $path = $this->file('file')->getRealPath();
            if ($path === false) {
                $validator->errors()->add('file', __('Could not read the uploaded file.'));

                return;
            }

            try {
                $spreadsheet = IOFactory::load($path);
            } catch (Throwable) {
                $validator->errors()->add('file', __('Could not read the Excel file.'));

                return;
            }

            $sheet = $spreadsheet->getSheetByName(self::SHEET_ENTRY);
            if (! $sheet instanceof Worksheet) {
                $validator->errors()->add('file', __('The file must contain a sheet named ":name".', ['name' => self::SHEET_ENTRY]));

                return;
            }

            $this->validateSpreadsheetRows($validator, $sheet);
        });
    }

    protected function passedValidation(): void
    {
        $this->merge([
            'import_rows' => $this->parsedRows,
        ]);
    }

    /**
     * Parsed rows after successful validation (product_id + quantity per Excel row).
     *
     * @return list<array{row: int, product_id: int, quantity: int}>
     */
    public function parsedImportRows(): array
    {
        return $this->parsedRows;
    }

    private function validateSpreadsheetRows(Validator $validator, Worksheet $sheet): void
    {
        /** @var list<array{row: int, product_id: int, quantity: int}> $candidates */
        $candidates = [];

        for ($row = self::DATA_ROW_START; $row <= self::DATA_ROW_END; $row++) {
            $rawProduct = $sheet->getCell('A'.$row)->getCalculatedValue();
            $rawQuantity = $sheet->getCell('B'.$row)->getCalculatedValue();

            $productEmpty = $this->isEmptyCell($rawProduct);
            $quantityEmpty = $this->isEmptyCell($rawQuantity);

            if ($productEmpty && $quantityEmpty) {
                continue;
            }

            if ($productEmpty) {
                $validator->errors()->add(
                    "import.row.{$row}.product",
                    __('Row :row: product is required when a quantity is provided.', ['row' => $row])
                );

                continue;
            }

            $productId = $this->parseProductId($rawProduct);
            if ($productId === null) {
                $validator->errors()->add(
                    "import.row.{$row}.product",
                    __('Row :row: product value is invalid or could not be read as a product id.', ['row' => $row])
                );

                continue;
            }

            if ($quantityEmpty) {
                $validator->errors()->add(
                    "import.row.{$row}.quantity",
                    __('Row :row: opening stock quantity is required.', ['row' => $row])
                );

                continue;
            }

            $quantity = $this->parseQuantity($rawQuantity);
            if ($quantity === null) {
                $validator->errors()->add(
                    "import.row.{$row}.quantity",
                    __('Row :row: quantity must be a whole number greater than or equal to 0.', ['row' => $row])
                );

                continue;
            }

            $candidates[] = ['row' => $row, 'product_id' => $productId, 'quantity' => $quantity];
        }

        if ($candidates === []) {
            $validator->errors()->add('file', __('The spreadsheet does not contain any data rows.'));

            return;
        }

        $rowsByProduct = [];
        foreach ($candidates as $item) {
            $rowsByProduct[$item['product_id']][] = $item['row'];
        }

        foreach ($rowsByProduct as $productId => $rows) {
            if (count($rows) > 1) {
                $validator->errors()->add(
                    'import.duplicate_product_id',
                    __('Product :id appears more than once (rows :rows).', [
                        'id' => $productId,
                        'rows' => implode(', ', $rows),
                    ])
                );
            }
        }

        $uniqueIds = array_keys($rowsByProduct);
        $existingActiveIds = Product::query()
            ->active()
            ->whereIn('id', $uniqueIds)
            ->pluck('id')
            ->all();

        $existingSet = array_fill_keys($existingActiveIds, true);
        foreach ($uniqueIds as $id) {
            if (! isset($existingSet[$id])) {
                $validator->errors()->add(
                    'import.invalid_product_id',
                    __('Product id :id does not exist or is not active.', ['id' => $id])
                );
            }
        }

        if ($validator->errors()->isNotEmpty()) {
            return;
        }

        $this->parsedRows = $candidates;
    }

    private function isEmptyCell(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }

        if (is_string($value) && trim($value) === '') {
            return true;
        }

        return false;
    }

    private function parseProductId(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_int($value)) {
            return $value > 0 ? $value : null;
        }

        if (is_float($value)) {
            if ($value > 0 && floor($value) === $value) {
                return (int) $value;
            }

            return null;
        }

        $s = trim((string) $value);
        if ($s === '') {
            return null;
        }

        if (preg_match('/^(\d+)\s*[—\-–]\s*/u', $s, $matches) === 1) {
            return (int) $matches[1] > 0 ? (int) $matches[1] : null;
        }

        if (preg_match('/^\d+$/', $s) === 1) {
            $id = (int) $s;

            return $id > 0 ? $id : null;
        }

        return null;
    }

    private function parseQuantity(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_int($value)) {
            return $value >= 0 ? $value : null;
        }

        if (is_float($value)) {
            if ($value >= 0 && floor($value) === $value) {
                return (int) $value;
            }

            return null;
        }

        $s = trim((string) $value);
        if ($s === '') {
            return null;
        }

        if (preg_match('/^-?\d+$/', $s) === 1) {
            $q = (int) $s;

            return $q >= 0 ? $q : null;
        }

        return null;
    }
}
