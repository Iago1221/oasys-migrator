<?php

declare(strict_types=1);

namespace OAsys\Migrator\Infrastructure;

use OAsys\Migrator\Domain\Model;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;

final class SpreadsheetService
{
    /**
     * @return array{headers: string[], rows: array<int, array<string, string>>, rowCount: int}
     */
    public function parse(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rawRows = $sheet->toArray(null, true, true, false);

        if ($rawRows === []) {
            throw new RuntimeException('A planilha está vazia.');
        }

        $headerRow = array_shift($rawRows);
        $headers = $this->normalizeHeaders($headerRow);

        if ($headers === []) {
            throw new RuntimeException('Não foi possível identificar o cabeçalho da planilha.');
        }

        $rows = [];

        foreach ($rawRows as $rawRow) {
            if ($this->isEmptyRow($rawRow)) {
                continue;
            }

            $row = [];

            foreach ($headers as $index => $header) {
                $row[$header] = $this->stringifyCell($rawRow[$index] ?? null);
            }

            $rows[] = $row;
        }

        return [
            'headers' => $headers,
            'rows' => $rows,
            'rowCount' => count($rows),
        ];
    }

    /**
     * @param array<int, array<string, string>> $rows
     * @param array<string, string> $mapping fieldId => sourceColumn
     */
    public function export(Model $model, array $rows, array $mapping): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $fieldById = [];

        foreach ($model->fields as $field) {
            $fieldById[$field->id] = $field;
        }

        $columnIndex = 1;

        foreach ($model->fields as $field) {
            $sheet->setCellValue([$columnIndex, 1], $field->nome);
            $columnIndex++;
        }

        $rowIndex = 2;

        foreach ($rows as $sourceRow) {
            $columnIndex = 1;

            foreach ($model->fields as $field) {
                $sourceColumn = $mapping[$field->id] ?? '';
                $value = $sourceColumn !== '' ? ($sourceRow[$sourceColumn] ?? '') : '';
                $sheet->setCellValue([$columnIndex, $rowIndex], $value);
                $columnIndex++;
            }

            $rowIndex++;
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'oasys_export_') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);

        return $tempFile;
    }

    /**
     * @param array<int, mixed> $headerRow
     * @return string[]
     */
    private function normalizeHeaders(array $headerRow): array
    {
        $headers = [];
        $used = [];

        foreach ($headerRow as $index => $value) {
            $label = trim($this->stringifyCell($value));

            if ($label === '') {
                $label = 'Coluna ' . ($index + 1);
            }

            $uniqueLabel = $label;
            $suffix = 2;

            while (isset($used[$uniqueLabel])) {
                $uniqueLabel = $label . ' (' . $suffix . ')';
                $suffix++;
            }

            $used[$uniqueLabel] = true;
            $headers[$index] = $uniqueLabel;
        }

        return array_values($headers);
    }

    /**
     * @param array<int, mixed> $row
     */
    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim($this->stringifyCell($value)) !== '') {
                return false;
            }
        }

        return true;
    }

    private function stringifyCell(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_float($value) || is_int($value)) {
            return (string) $value;
        }

        return trim((string) $value);
    }
}
