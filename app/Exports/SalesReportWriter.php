<?php

namespace App\Exports;

use DateTimeInterface;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\AutoFilter;
use OpenSpout\Writer\CSV\Options as CsvOptions;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Entity\SheetView;
use OpenSpout\Writer\XLSX\Options as XlsxOptions;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

/**
 * Writes report sheets to .xlsx / .csv. Knows nothing about Eloquent.
 *
 * A sheet is:
 *   'name'    => string
 *   'columns' => [[header, type, width], ...]   type: text | int | decimal | money | percent | date
 *   'rows'    => iterable of value lists (one value per column)
 *   'totals'  => optional Closure returning a value list (read after the rows were consumed)
 */
final class SalesReportWriter
{
        private const FORMATS = [
        'int'     => '#,##0',
        'decimal' => '#,##0.00',
        'money'   => '#,##0',
        'percent' => '0.0%',        
        'date'    => 'dd/mm/yyyy',
    ];

    /** @param array<string, array> $sheets */
    public static function xlsx(string $path, array $sheets): void
    {
        $writer = new XlsxWriter(new XlsxOptions());
        $writer->openToFile($path);

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::rgb(31, 41, 55));

        foreach (array_values($sheets) as $index => $sheet) {
            $columns = $sheet['columns'];

            $worksheet = $index === 0 ? $writer->getCurrentSheet() : $writer->addNewSheetAndMakeItCurrent();
            $worksheet->setName($sheet['name']);
            $worksheet->setSheetView((new SheetView())->setFreezeRow(2));

            foreach ($columns as $i => $column) {
                $worksheet->setColumnWidth((float) $column[2], $i + 1);
            }

            $writer->addRow(Row::fromValues(array_column($columns, 0), $headerStyle));

            $styles = self::columnStyles($columns, bold: false);

            foreach ($sheet['rows'] as $values) {
                $writer->addRow(Row::fromValuesWithStyles($values, null, $styles));
            }

            // filter covers the header + data rows, not the totals row
            $worksheet->setAutoFilter(new AutoFilter(0, 1, count($columns) - 1, max(1, $worksheet->getWrittenRowCount())));

            if (isset($sheet['totals']) && ($totals = ($sheet['totals'])()) !== null) {
                $writer->addRow(Row::fromValuesWithStyles($totals, null, self::columnStyles($columns, bold: true)));
            }
        }

        $writer->close();
    }

    public static function csv(string $path, array $sheet, string $delimiter = ';'): void
    {
        $options = new CsvOptions();
        $options->FIELD_DELIMITER = $delimiter;
        $options->SHOULD_ADD_BOM = true;   // lets Excel read UTF-8 (accents, names) correctly

        $writer = new CsvWriter($options);
        $writer->openToFile($path);

        $columns = $sheet['columns'];

        $writer->addRow(Row::fromValues(array_column($columns, 0)));

        foreach ($sheet['rows'] as $values) {
            $writer->addRow(Row::fromValues(self::csvValues($values, $columns, $delimiter)));
        }

        if (isset($sheet['totals']) && ($totals = ($sheet['totals'])()) !== null) {
            $writer->addRow(Row::fromValues(self::csvValues($totals, $columns, $delimiter)));
        }

        $writer->close();
    }

    /** @return array<int, Style|null> */
    private static function columnStyles(array $columns, bool $bold): array
    {
        $styles = [];

        foreach ($columns as $i => $column) {
            $style = new Style();

            if (isset(self::FORMATS[$column[1]])) {
                $style->setFormat(self::FORMATS[$column[1]]);
            }

            if ($bold) {
                $style->setFontBold();
            }

            $styles[$i] = ($bold || isset(self::FORMATS[$column[1]])) ? $style : null;
        }

        return array_filter($styles);
    }

    /** CSV has no number types: write numbers the way the chosen delimiter's Excel expects. */
    private static function csvValues(array $values, array $columns, string $delimiter): array
    {
        $out = [];

        foreach ($columns as $i => $column) {
            $value = $values[$i] ?? null;

            $out[] = match (true) {
                $value === null || $value === ''                              => '',
                $value instanceof DateTimeInterface                           => $value->format('d/m/Y'),
                $column[1] === 'percent' && is_numeric($value)                => self::number(round((float) $value * 100, 1), $delimiter) . '%',
                in_array($column[1], ['int', 'decimal', 'money'], true) && is_numeric($value) => self::number((float) $value, $delimiter),
                default                                                       => (string) $value,
            };
        }

        return $out;
    }

    private static function number(float $value, string $delimiter): string
    {
        $text = floor($value) == $value
            ? (string) (int) $value
            : rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');

        // ';' is the Indonesian Excel list separator, and its decimal separator is ','
        return $delimiter === ';' ? str_replace('.', ',', $text) : $text;
    }
}