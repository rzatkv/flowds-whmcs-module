<?php
declare(strict_types=1);

namespace WHMCS\Module\Addon\Flowds\Services\Export;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

/**
 * Pure-PHP .xlsx (Office Open XML) report writer — no libraries.
 *
 * Builds a formal office-style workbook from a plain report array:
 * logo anchored at the top corner, merged bold title, generated /
 * period lines, dark-blue header row, alternating row shading,
 * borders, fitted column widths, freeze panes, autofilter and
 * landscape fit-to-width print setup. RTL reports get a
 * right-to-left sheet view, so the first column reads first.
 *
 * The package is assembled with ZipArchive when available and with
 * a hand-built ZIP (raw deflate via gzcompress, stored otherwise)
 * when it is not, so the export works on any WHMCS host.
 *
 * Report shape:
 *   title     string        report title (merged, bold, large)
 *   generated string        "generated at ..." line (may be '')
 *   period    string        period line (may be '')
 *   rtl       bool          right-to-left sheet + alignment
 *   font      string        font family name for every cell
 *   logoPng   string|null   raw PNG binary, anchored top corner
 *   headers   string[6]     column headers
 *   rows      array         rows of 6 cells (string|float|null);
 *                           floats become real numeric cells
 *   totals    array|null    grand-total row, prominent dark-blue:
 *                           ['label' => string (row count belongs
 *                           in the label), 'traffic' => formatted
 *                           traffic sum text, 'amount' => float
 *                           amount sum or null, 'sums' => optional
 *                           [columnIndex => float] extra sums].
 *                           Every numeric column gets a sum: the
 *                           amount sum is a real numeric cell, any
 *                           other all-float column is summed here,
 *                           and when totals is null a grand-total
 *                           row is still synthesised from the
 *                           numeric columns. Legacy positional
 *                           [label, trafficText, amountText] works.
 *   sheetName string        worksheet name (sanitised, <= 31 chars)
 */
final class XlsxWriter
{
    /** Header row index (1-based): title, generated, period, spacer. */
    private const HEADER_ROW = 5;

    private const COLUMNS = 6;

    /** Build the .xlsx binary for one report. */
    public static function build(array $report): string
    {
        $rtl = !empty($report['rtl']);
        $font = self::text($report['font'] ?? '') ?: 'Calibri';
        $rawHeaders = is_array($report['headers'] ?? null)
            ? array_values($report['headers']) : array();
        $columns = max(1, count($rawHeaders));
        $headers = self::cells($rawHeaders, $columns);
        $rows = array();
        foreach ((array) ($report['rows'] ?? array()) as $row) {
            $rows[] = self::cells(
                is_array($row) ? $row : array(), $columns);
        }
        $totals = self::totals($report['totals'] ?? null, $rows, $rtl);
        $logo = $report['logoPng'] ?? null;
        $logo = is_string($logo) && self::isPng($logo) ? $logo : null;
        $sheetName = self::sheetName(self::text($report['sheetName'] ?? ''));
        $title = self::text($report['title'] ?? '');

        $files = array(
            '[Content_Types].xml' => self::contentTypes($logo !== null),
            '_rels/.rels' => self::rootRels(),
            'docProps/core.xml' => self::coreProps($title),
            'docProps/app.xml' => self::appProps($sheetName),
            'xl/workbook.xml' => self::workbook($sheetName),
            'xl/_rels/workbook.xml.rels' => self::workbookRels(),
            'xl/styles.xml' => self::styles($font, $rtl),
            'xl/worksheets/sheet1.xml' => self::sheet(
                $report, $headers, $rows, $totals, $rtl, $logo !== null
            ),
        );
        if ($logo !== null) {
            $files['xl/drawings/drawing1.xml'] = self::drawing($logo);
            $files['xl/drawings/_rels/drawing1.xml.rels'] =
                self::drawingRels();
            $files['xl/worksheets/_rels/sheet1.xml.rels'] =
                self::sheetRels();
            $files['xl/media/image1.png'] = $logo;
        }
        return self::zip($files);
    }

    /**
     * Resolve the grand-total row: label plus one sum cell per
     * numeric column. Returns null only when there is nothing to
     * total (no totals payload and no numeric column).
     *
     * @return array|null ['label'=>string,'firstSum'=>int,
     *                     'cells'=>[col=>['num'=>float]|['text'=>string]]]
     */
    private static function totals($payload, array $rows, bool $rtl)
    {
        $label = '';
        $traffic = null;
        $amount = null;
        $given = array();
        if (is_array($payload) && $payload !== array()) {
            $label = self::text($payload['label'] ?? $payload[0] ?? '');
            $traffic = $payload['traffic'] ?? $payload[1] ?? null;
            $amount = $payload['amount'] ?? $payload[2] ?? null;
            if (isset($payload['sums']) && is_array($payload['sums'])) {
                $given = $payload['sums'];
            }
        }
        $cells = array();
        if (isset($payload['cells']) && is_array($payload['cells'])) {
            foreach ($payload['cells'] as $col => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $cells[(int) $col] = is_numeric($value)
                    ? array('num' => (float) $value)
                    : array('text' => (string) $value);
            }
            if ($label === '') {
                $label = $rtl ? 'جمع کل' : 'Grand total';
            }
            return array(
                'label' => $label,
                'firstSum' => $cells === array() ? 3 : min(array_keys($cells)),
                'cells' => $cells,
            );
        }
        // Extra numeric columns (label keeps column A): caller-given
        // sums win; otherwise an all-float column is summed here.
        for ($col = 1; $col < 3; $col++) {
            if (isset($given[$col]) && is_numeric($given[$col])) {
                $cells[$col] = array('num' => (float) $given[$col]);
                continue;
            }
            $sum = self::columnSum($rows, $col, true);
            if ($sum !== null) {
                $cells[$col] = array('num' => $sum);
            }
        }
        // Traffic column: formatted text sum from the caller, else
        // the numeric sum of the column itself.
        if (is_string($traffic) && $traffic !== '') {
            $cells[3] = array('text' => $traffic);
        } elseif (isset($given[3]) && is_numeric($given[3])) {
            $cells[3] = array('num' => (float) $given[3]);
        } else {
            $sum = self::columnSum($rows, 3, false);
            if ($sum !== null) {
                $cells[3] = array('num' => $sum);
            }
        }
        // Amount column: a real numeric sum cell when known.
        if (is_int($amount) || is_float($amount)) {
            $cells[4] = array('num' => (float) $amount);
        } elseif (is_string($amount) && $amount !== '') {
            $cells[4] = array('text' => $amount);
        } elseif (isset($given[4]) && is_numeric($given[4])) {
            $cells[4] = array('num' => (float) $given[4]);
        } else {
            $sum = self::columnSum($rows, 4, false);
            if ($sum !== null) {
                $cells[4] = array('num' => $sum);
            }
        }
        if ($label === '' && $cells === array()) {
            return null;
        }
        if ($label === '') {
            $label = $rtl ? 'جمع کل' : 'Grand total';
        }
        $firstSum = $cells === array() ? 3 : min(array_keys($cells));
        return array(
            'label' => $label,
            'firstSum' => $firstSum,
            'cells' => $cells,
        );
    }

    /**
     * Sum of one column, or null when the column is not numeric.
     * With $floatsOnly every non-empty cell must be a float (a
     * measured quantity, not an id/count); otherwise ints count too
     * but any text cell disqualifies the column.
     */
    private static function columnSum(
        array $rows,
        int $col,
        bool $floatsOnly
    ) {
        $sum = 0.0;
        $seen = false;
        foreach ($rows as $row) {
            $cell = $row[$col] ?? null;
            if ($cell === null || $cell === '') {
                continue;
            }
            if ($floatsOnly ? !is_float($cell)
                : !(is_int($cell) || is_float($cell))) {
                return null;
            }
            $sum += (float) $cell;
            $seen = true;
        }
        return $seen ? $sum : null;
    }

    // ------------------------------------------------------------ sheet

    private static function sheet(
        array $report,
        array $headers,
        array $rows,
        $totals,
        bool $rtl,
        bool $hasLogo
    ): string {
        $headerRow = self::HEADER_ROW;
        $firstData = $headerRow + 1;
        $lastData = $firstData + count($rows) - 1;
        $lastRow = $totals !== null
            ? max($lastData, $headerRow) + 1
            : max($lastData, $headerRow);
        $widths = self::columnWidths($headers, $rows, $totals);
        $columns = count($headers);
        $lastCol = chr(64 + $columns);

        $xml = self::xmlHead()
            . '<worksheet xmlns="http://schemas.openxmlformats.org/'
            . 'spreadsheetml/2006/main"'
            . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument'
            . '/2006/relationships">'
            . '<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
            . '<dimension ref="A1:' . $lastCol . $lastRow . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"'
            . ' showGridLines="0"'
            . ($rtl ? ' rightToLeft="1"' : '') . '>'
            . '<pane ySplit="' . $headerRow . '" topLeftCell="A'
            . $firstData . '" activePane="bottomLeft" state="frozen"/>'
            . '<selection pane="bottomLeft" activeCell="A' . $firstData
            . '" sqref="A' . $firstData . '"/>'
            . '</sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<cols>';
        foreach ($widths as $i => $width) {
            $xml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1)
                . '" width="' . $width . '" customWidth="1"/>';
        }
        $xml .= '</cols><sheetData>';

        // Title / meta block (rows 1-4), merged across the table.
        $xml .= self::mergedRow(1, 30, $report['title'] ?? '', 1);
        $xml .= self::mergedRow(2, 18, $report['generated'] ?? '', 2);
        $xml .= self::mergedRow(3, 18, $report['period'] ?? '', 2);
        $xml .= '<row r="4" ht="8" customHeight="1"/>';

        // Header row.
        $xml .= '<row r="' . $headerRow . '" ht="24" customHeight="1">';
        foreach ($headers as $i => $header) {
            $xml .= self::stringCell($i, $headerRow, (string) $header, 3);
        }
        $xml .= '</row>';

        // Data rows with alternating shading.
        foreach ($rows as $r => $row) {
            $rowNum = $firstData + $r;
            $alt = $r % 2 === 1;
            $xml .= '<row r="' . $rowNum . '" ht="19" customHeight="1">';
            foreach ($row as $i => $cell) {
                $xml .= self::dataCell($i, $rowNum, $cell, $alt, $rtl);
            }
            $xml .= '</row>';
        }

        // Grand-total row: label merged up to the first summed
        // column, then one prominent sum cell per numeric column.
        $labelMerge = null;
        if ($totals !== null) {
            $rowNum = $lastRow;
            $xml .= '<row r="' . $rowNum . '" ht="25" customHeight="1">'
                . self::stringCell(0, $rowNum, $totals['label'], 10);
            for ($i = 1; $i < $columns; $i++) {
                $cell = $totals['cells'][$i] ?? null;
                if ($cell === null) {
                    $xml .= '<c r="' . self::ref($i, $rowNum)
                        . '" s="12"/>';
                } elseif (isset($cell['num'])) {
                    $number = self::number($cell['num']);
                    $xml .= '<c r="' . self::ref($i, $rowNum)
                        . '" s="13"><v>' . ($number ?? '0')
                        . '</v></c>';
                } else {
                    $xml .= self::stringCell(
                        $i, $rowNum, $cell['text'], 11
                    );
                }
            }
            $xml .= '</row>';
            if ($totals['firstSum'] > 1) {
                $labelMerge = 'A' . $rowNum . ':'
                    . chr(64 + $totals['firstSum']) . $rowNum;
            }
        }
        $xml .= '</sheetData>';

        $filterEnd = max($lastData, $headerRow);
        $xml .= '<autoFilter ref="A' . $headerRow . ':' . $lastCol . $filterEnd
            . '"/>'
            . '<mergeCells count="' . ($labelMerge !== null ? 4 : 3) . '">'
            . '<mergeCell ref="A1:' . $lastCol . '1"/>'
            . '<mergeCell ref="A2:' . $lastCol . '2"/>'
            . '<mergeCell ref="A3:' . $lastCol . '3"/>'
            . ($labelMerge !== null
                ? '<mergeCell ref="' . $labelMerge . '"/>' : '')
            . '</mergeCells>'
            // Worksheet child order is fixed by the OOXML schema:
            // printOptions, pageMargins, pageSetup, headerFooter,
            // then drawing. Out-of-order elements (and a <C> element
            // inside oddFooter, which takes plain &C/&P/&N text) make
            // Excel/LibreOffice repair the file into an empty sheet.
            . '<printOptions horizontalCentered="1"/>'
            . '<pageMargins left="0.35" right="0.35" top="0.45"'
            . ' bottom="0.45" header="0.25" footer="0.25"/>'
            . '<pageSetup paperSize="9" orientation="landscape"'
            . ' fitToWidth="1" fitToHeight="0"/>'
            . '<headerFooter><oddFooter>&amp;C&amp;P / &amp;N'
            . '</oddFooter></headerFooter>';
        if ($hasLogo) {
            $xml .= '<drawing r:id="rId1"/>';
        }
        return $xml . '</worksheet>';
    }

    private static function mergedRow(
        int $rowNum,
        int $height,
        $value,
        int $style
    ): string {
        return '<row r="' . $rowNum . '" ht="' . $height
            . '" customHeight="1">'
            . self::stringCell(0, $rowNum, self::text($value), $style)
            . '</row>';
    }

    private static function dataCell(
        int $col,
        int $rowNum,
        $cell,
        bool $alt,
        bool $rtl
    ): string {
        if (is_int($cell) || is_float($cell)) {
            $number = self::number((float) $cell);
            if ($number !== null) {
                return '<c r="' . self::ref($col, $rowNum) . '" s="'
                    . ($alt ? 9 : 8) . '"><v>' . $number . '</v></c>';
            }
            $cell = null;
        }
        $style = $rtl ? ($alt ? 7 : 6) : ($alt ? 5 : 4);
        if ($cell === null || $cell === '') {
            return '<c r="' . self::ref($col, $rowNum) . '" s="'
                . $style . '"/>';
        }
        return self::stringCell($col, $rowNum, (string) $cell, $style);
    }

    private static function stringCell(
        int $col,
        int $rowNum,
        string $value,
        int $style
    ): string {
        return '<c r="' . self::ref($col, $rowNum) . '" s="' . $style
            . '" t="inlineStr"><is><t xml:space="preserve">'
            . self::esc($value) . '</t></is></c>';
    }

    private static function ref(int $col, int $rowNum): string
    {
        return chr(65 + $col) . $rowNum;
    }

    /** Plain decimal for a numeric cell; null for INF/NAN. */
    private static function number(float $value)
    {
        if (!is_finite($value)) {
            return null;
        }
        if ($value == floor($value) && abs($value) < 1.0e15) {
            return sprintf('%.0F', $value);
        }
        $text = rtrim(rtrim(sprintf('%.6F', $value), '0'), '.');
        return $text === '-0' || $text === '' ? '0' : $text;
    }

    /** Fit widths to the longest header/cell text, clamped. */
    private static function columnWidths(
        array $headers,
        array $rows,
        $totals
    ): array {
        $widths = array();
        for ($i = 0; $i < count($headers); $i++) {
            $max = self::displayLength((string) $headers[$i]);
            foreach ($rows as $row) {
                $cell = $row[$i];
                if (is_int($cell) || is_float($cell)) {
                    $cell = number_format((float) $cell, 2, '.', ',');
                }
                $max = max($max, self::displayLength((string) $cell));
            }
            if ($totals !== null && isset($totals['cells'][$i])) {
                $cell = $totals['cells'][$i];
                $text = isset($cell['num'])
                    ? number_format($cell['num'], 2, '.', ',')
                    : $cell['text'];
                $max = max($max, self::displayLength($text));
            }
            $widths[] = max(13, min(44, $max + 4));
        }
        return $widths;
    }

    private static function displayLength(string $text): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($text, 'UTF-8');
        }
        $count = preg_match_all('/./us', $text);
        return $count === false ? strlen($text) : $count;
    }

    // ----------------------------------------------------------- styles

    private static function styles(string $font, bool $rtl): string
    {
        $name = self::esc($font);
        $start = $rtl ? 'right' : 'left';
        $fonts = '<fonts count="6">'
            . self::font($name, 11, false, null)
            . self::font($name, 16, true, '1F3864')
            . self::font($name, 10, false, '595959')
            . self::font($name, 11, true, 'FFFFFF')
            . self::font($name, 11, true, '1F3864')
            . self::font($name, 12, true, 'FFFFFF')
            . '</fonts>';
        $fills = '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . self::fill('1F4E79')
            . self::fill('F2F6FC')
            . self::fill('D9E2F3')
            . self::fill('FFFFFF')
            . '</fills>';
        $borders = '<borders count="3">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . self::border('thin', 'D9D9D9')
            . self::border('medium', 'C9A227', '1F4E79')
            . '</borders>';
        // readingOrder=2 makes Excel itself order mixed number/unit
        // text right-to-left («100 گیگابایت»), so no bidi isolate
        // characters are needed in the cells (Excel shows those as
        // visible RLI/PDI glyph boxes).
        $align = static function ($horizontal) use ($rtl) {
            return '<alignment horizontal="' . $horizontal
                . '" vertical="center" wrapText="1"'
                . ($rtl ? ' readingOrder="2"' : '') . '/>';
        };
        $xf = static function (
            $fontId,
            $fillId,
            $borderId,
            $alignment,
            $numFmtId = 0
        ) {
            return '<xf numFmtId="' . $numFmtId . '" fontId="' . $fontId
                . '" fillId="' . $fillId . '" borderId="' . $borderId
                . '" xfId="0" applyFont="1" applyFill="1"'
                . ' applyBorder="1" applyAlignment="1"'
                . ($numFmtId > 0 ? ' applyNumberFormat="1"' : '')
                . '>' . $alignment . '</xf>';
        };
        $xfs = '<cellXfs count="14">'
            . $xf(0, 0, 0, $align($start))          // 0 default
            . $xf(1, 0, 0, $align('center'))        // 1 title
            . $xf(2, 0, 0, $align('center'))        // 2 meta lines
            . $xf(3, 2, 1, $align('center'))        // 3 header
            . $xf(0, 5, 1, $align('left'))          // 4 text
            . $xf(0, 3, 1, $align('left'))          // 5 text alt
            . $xf(0, 5, 1, $align('right'))         // 6 text rtl
            . $xf(0, 3, 1, $align('right'))         // 7 text rtl alt
            . $xf(0, 5, 1, $align('right'), 164)    // 8 number
            . $xf(0, 3, 1, $align('right'), 164)    // 9 number alt
            . $xf(5, 2, 2, $align($start))          // 10 totals label
            . $xf(5, 2, 2, $align('center'))        // 11 totals text
            . $xf(5, 2, 2, $align($start))          // 12 totals filler
            . $xf(5, 2, 2, $align('right'), 164)    // 13 totals number
            . '</cellXfs>';
        return self::xmlHead()
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/'
            . 'spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164"'
            . ' formatCode="#,##0.##"/></numFmts>'
            . $fonts . $fills . $borders
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0"'
            . ' fillId="0" borderId="0"/></cellStyleXfs>'
            . $xfs
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0"'
            . ' builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }

    private static function font(
        string $name,
        int $size,
        bool $bold,
        $color
    ): string {
        return '<font>' . ($bold ? '<b/>' : '')
            . '<sz val="' . $size . '"/>'
            . ($color !== null
                ? '<color rgb="FF' . $color . '"/>' : '')
            . '<name val="' . $name . '"/></font>';
    }

    private static function fill(string $color): string
    {
        return '<fill><patternFill patternType="solid">'
            . '<fgColor rgb="FF' . $color . '"/>'
            . '<bgColor rgb="FF' . $color . '"/>'
            . '</patternFill></fill>';
    }

    /** Thin sides everywhere; $topStyle/$topColor for the top edge. */
    private static function border(
        string $topStyle,
        string $topColor,
        string $sideColor = 'D9D9D9'
    ): string {
        $side = static function ($tag, $style, $color) {
            return '<' . $tag . ' style="' . $style . '">'
                . '<color rgb="FF' . $color . '"/></' . $tag . '>';
        };
        return '<border>'
            . $side('left', 'thin', $sideColor)
            . $side('right', 'thin', $sideColor)
            . $side('top', $topStyle, $topColor)
            . $side('bottom', 'thin', $sideColor)
            . '<diagonal/></border>';
    }

    // ---------------------------------------------------------- drawing

    private static function drawing(string $logo): string
    {
        // Scale to a 60px-tall logo, keeping the aspect ratio.
        $width = 480;
        $height = 480;
        if (strlen($logo) >= 24) {
            $dims = unpack('Nwidth/Nheight', substr($logo, 16, 8));
            if ($dims && $dims['width'] > 0 && $dims['height'] > 0) {
                $width = $dims['width'];
                $height = $dims['height'];
            }
        }
        $extY = 42 * 9525;
        $extX = (int) round($extY * $width / $height);
        return self::xmlHead()
            . '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/'
            . 'drawingml/2006/spreadsheetDrawing"'
            . ' xmlns:a="http://schemas.openxmlformats.org/drawingml'
            . '/2006/main">'
            . '<xdr:oneCellAnchor><xdr:from><xdr:col>0</xdr:col>'
            . '<xdr:colOff>95250</xdr:colOff><xdr:row>0</xdr:row>'
            . '<xdr:rowOff>47625</xdr:rowOff></xdr:from>'
            . '<xdr:ext cx="' . $extX . '" cy="' . $extY . '"/>'
            . '<xdr:pic><xdr:nvPicPr><xdr:cNvPr id="2" name="Logo"/>'
            . '<xdr:cNvPicPr><a:picLocks noChangeAspect="1"/>'
            . '</xdr:cNvPicPr></xdr:nvPicPr>'
            . '<xdr:blipFill>'
            . '<a:blip xmlns:r="http://schemas.openxmlformats.org/'
            . 'officeDocument/2006/relationships" r:embed="rId1"/>'
            . '<a:stretch><a:fillRect/></a:stretch></xdr:blipFill>'
            . '<xdr:spPr><a:xfrm><a:off x="0" y="0"/>'
            . '<a:ext cx="' . $extX . '" cy="' . $extY . '"/></a:xfrm>'
            . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>'
            . '</xdr:spPr></xdr:pic><xdr:clientData/>'
            . '</xdr:oneCellAnchor></xdr:wsDr>';
    }

    // ----------------------------------------------------- package parts

    private static function contentTypes(bool $hasLogo): string
    {
        $main = 'application/vnd.openxmlformats-officedocument.';
        $xml = self::xmlHead()
            . '<Types xmlns="http://schemas.openxmlformats.org/package'
            . '/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.'
            . 'openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>';
        if ($hasLogo) {
            $xml .= '<Default Extension="png" ContentType="image/png"/>';
        }
        return $xml
            . '<Override PartName="/xl/workbook.xml" ContentType="'
            . $main . 'spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml"'
            . ' ContentType="' . $main
            . 'spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="'
            . $main . 'spreadsheetml.styles+xml"/>'
            . ($hasLogo
                ? '<Override PartName="/xl/drawings/drawing1.xml"'
                    . ' ContentType="application/vnd.openxmlformats-'
                    . 'officedocument.drawing+xml"/>'
                : '')
            . '<Override PartName="/docProps/core.xml" ContentType="'
            . 'application/vnd.openxmlformats-package.core-properties'
            . '+xml"/>'
            . '<Override PartName="/docProps/app.xml" ContentType="'
            . $main . 'extended-properties+xml"/>'
            . '</Types>';
    }

    private static function rootRels(): string
    {
        $base = 'http://schemas.openxmlformats.org/officeDocument'
            . '/2006/relationships/';
        return self::rels(array(
            array('rId1', $base . 'officeDocument', 'xl/workbook.xml'),
            array(
                'rId2',
                'http://schemas.openxmlformats.org/package/2006/'
                    . 'relationships/metadata/core-properties',
                'docProps/core.xml',
            ),
            array('rId3', $base . 'extended-properties', 'docProps/app.xml'),
        ));
    }

    private static function workbookRels(): string
    {
        $base = 'http://schemas.openxmlformats.org/officeDocument'
            . '/2006/relationships/';
        return self::rels(array(
            array('rId1', $base . 'worksheet', 'worksheets/sheet1.xml'),
            array('rId2', $base . 'styles', 'styles.xml'),
        ));
    }

    private static function sheetRels(): string
    {
        $base = 'http://schemas.openxmlformats.org/officeDocument'
            . '/2006/relationships/';
        return self::rels(array(
            array('rId1', $base . 'drawing', '../drawings/drawing1.xml'),
        ));
    }

    private static function drawingRels(): string
    {
        $base = 'http://schemas.openxmlformats.org/officeDocument'
            . '/2006/relationships/';
        return self::rels(array(
            array('rId1', $base . 'image', '../media/image1.png'),
        ));
    }

    private static function rels(array $items): string
    {
        $xml = self::xmlHead()
            . '<Relationships xmlns="http://schemas.openxmlformats.org'
            . '/package/2006/relationships">';
        foreach ($items as $item) {
            $xml .= '<Relationship Id="' . $item[0] . '" Type="'
                . $item[1] . '" Target="' . $item[2] . '"/>';
        }
        return $xml . '</Relationships>';
    }

    private static function workbook(string $sheetName): string
    {
        $quoted = "'" . str_replace("'", "''", $sheetName) . "'";
        return self::xmlHead()
            . '<workbook xmlns="http://schemas.openxmlformats.org/'
            . 'spreadsheetml/2006/main"'
            . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument'
            . '/2006/relationships">'
            . '<workbookPr/><bookViews><workbookView xWindow="0"'
            . ' yWindow="0" windowWidth="18000" windowHeight="9000"/>'
            . '</bookViews>'
            . '<sheets><sheet name="' . self::esc($sheetName)
            . '" sheetId="1" r:id="rId1"/></sheets>'
            . '<definedNames><definedName name="_xlnm.Print_Titles"'
            . ' localSheetId="0">' . self::esc($quoted)
            . '!$' . self::HEADER_ROW . ':$' . self::HEADER_ROW
            . '</definedName></definedNames>'
            . '<calcPr calcId="124519"/>'
            . '</workbook>';
    }

    private static function coreProps(string $title): string
    {
        $now = gmdate('Y-m-d\TH:i:s\Z');
        return self::xmlHead()
            . '<cp:coreProperties'
            . ' xmlns:cp="http://schemas.openxmlformats.org/package/2006'
            . '/metadata/core-properties"'
            . ' xmlns:dc="http://purl.org/dc/elements/1.1/"'
            . ' xmlns:dcterms="http://purl.org/dc/terms/"'
            . ' xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>' . self::esc($title) . '</dc:title>'
            . '<dc:creator>FlowDS</dc:creator>'
            . '<cp:lastModifiedBy>FlowDS</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $now
            . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $now
            . '</dcterms:modified>'
            . '</cp:coreProperties>';
    }

    private static function appProps(string $sheetName): string
    {
        return self::xmlHead()
            . '<Properties xmlns="http://schemas.openxmlformats.org/'
            . 'officeDocument/2006/extended-properties">'
            . '<Application>FlowDS</Application>'
            . '<TitlesOfParts><vt:vector'
            . ' xmlns:vt="http://schemas.openxmlformats.org/officeDocument'
            . '/2006/docPropsVTypes" size="1" baseType="lpstr">'
            . '<vt:lpstr>' . self::esc($sheetName) . '</vt:lpstr>'
            . '</vt:vector></TitlesOfParts>'
            . '</Properties>';
    }

    // -------------------------------------------------------------- zip

    /** @param array<string,string> $files name => binary content */
    private static function zip(array $files): string
    {
        if (class_exists('ZipArchive')) {
            $path = tempnam(sys_get_temp_dir(), 'flowds-xlsx-');
            if ($path !== false) {
                $zip = new \ZipArchive();
                if ($zip->open($path, \ZipArchive::OVERWRITE) === true) {
                    foreach ($files as $name => $content) {
                        $zip->addFromString($name, $content);
                    }
                    $zip->close();
                    $binary = file_get_contents($path);
                    unlink($path);
                    if (is_string($binary) && $binary !== '') {
                        return $binary;
                    }
                } else {
                    unlink($path);
                }
            }
        }
        return self::zipManual($files);
    }

    /**
     * Hand-built ZIP: deflate when zlib is present (gzcompress minus
     * its 2-byte header and 4-byte Adler tail is raw deflate),
     * stored otherwise. UTF-8 filename flag set.
     */
    private static function zipManual(array $files): string
    {
        $dosTime = 0;
        $dosDate = ((2024 - 1980) << 9) | (1 << 5) | 1;
        $out = '';
        $central = '';
        foreach ($files as $name => $content) {
            $crc = crc32($content);
            $method = 0;
            $data = $content;
            if (function_exists('gzcompress')) {
                $compressed = gzcompress($content, 6);
                if (is_string($compressed) && strlen($compressed) > 6) {
                    $data = substr($compressed, 2, -4);
                    $method = 8;
                }
            }
            $offset = strlen($out);
            $out .= pack(
                'VvvvvvVVVvv',
                0x04034b50, 20, 0x0800, $method, $dosTime, $dosDate,
                $crc, strlen($data), strlen($content),
                strlen($name), 0
            ) . $name . $data;
            $central .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50, 20, 20, 0x0800, $method, $dosTime, $dosDate,
                $crc, strlen($data), strlen($content),
                strlen($name), 0, 0, 0, 0, 0, $offset
            ) . $name;
        }
        $count = count($files);
        return $out . $central . pack(
            'VvvvvVVv',
            0x06054b50, 0, 0, $count, $count,
            strlen($central), strlen($out), 0
        );
    }

    // ----------------------------------------------------------- helpers

    /** Normalise a header/row to the report's column count. */
    private static function cells(array $cells, int $columns = 6): array
    {
        $cells = array_values($cells);
        $out = array();
        for ($i = 0; $i < $columns; $i++) {
            $cell = $cells[$i] ?? null;
            $out[] = is_string($cell) || is_int($cell)
                || is_float($cell) || $cell === null
                ? $cell : self::text($cell);
        }
        return $out;
    }

    private static function text($value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }

    private static function sheetName(string $name): string
    {
        $name = trim(str_replace(
            array('[', ']', ':', '*', '?', '/', '\\'),
            ' ',
            $name
        ));
        if ($name === '') {
            return 'Report';
        }
        if (function_exists('mb_substr')) {
            return mb_substr($name, 0, 31, 'UTF-8');
        }
        $chars = preg_split('//u', $name, -1, PREG_SPLIT_NO_EMPTY);
        return $chars === false
            ? substr($name, 0, 31)
            : implode('', array_slice($chars, 0, 31));
    }

    private static function isPng(string $binary): bool
    {
        return substr($binary, 0, 8) === "\x89PNG\r\n\x1a\n";
    }

    private static function xmlHead(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"'
            . " standalone=\"yes\"?>\n";
    }

    /** Escape text/attribute content and drop invalid XML chars. */
    private static function esc(string $text): string
    {
        // Drop bidi marks/controls including the isolate pair
        // TrafficFormat wraps amounts in: Excel renders isolates as
        // visible RLI/PDI glyph boxes. Cell readingOrder (styles)
        // gives the correct number/unit order instead.
        $text = str_replace(array(
            "\xD8\x9C", "\xE2\x80\x8E", "\xE2\x80\x8F",
            "\xE2\x80\xAA", "\xE2\x80\xAB", "\xE2\x80\xAC",
            "\xE2\x80\xAD", "\xE2\x80\xAE",
            "\xE2\x81\xA6", "\xE2\x81\xA7", "\xE2\x81\xA8",
            "\xE2\x81\xA9",
        ), '', $text);
        $clean = preg_replace(
            '/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}]/u',
            '',
            $text
        );
        return htmlspecialchars(
            $clean === null ? $text : $clean,
            ENT_QUOTES | ENT_XML1,
            'UTF-8'
        );
    }
}
