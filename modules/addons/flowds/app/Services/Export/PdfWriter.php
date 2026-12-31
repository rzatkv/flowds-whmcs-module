<?php
declare(strict_types=1);

namespace WHMCS\Module\Addon\Flowds\Services\Export;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

/**
 * Pure-PHP PDF report writer — no libraries.
 *
 * Same report array as XlsxWriter, plus:
 *   fontFiles ['arabic' => TTF path, 'latin' => TTF path]
 *
 * Both TTFs are embedded whole as Type0/CIDFontType2 fonts with
 * Identity-H encoding and ToUnicode CMaps (glyph ids are the CIDs,
 * widths come from the fonts' own cmap/hmtx tables), so text stays
 * selectable and copyable. Arabic/Persian text is shaped with
 * presentation forms (including lam-alef ligatures) and ordered
 * with a simplified UAX #9 bidi pass, so fa/ar/he text mixed with
 * Latin words, digits and e-mail addresses reads correctly; other
 * text is plain LTR. Characters missing from both fonts (for
 * example CJK, Cyrillic or Hebrew glyphs, which the bundled
 * Vazirmatn/Inter subsets do not contain) fall back to '?'.
 *
 * A4 landscape, logo PNG embedded (raw RGB + SMask alpha), title /
 * generated / period header block, repeated table header row on
 * every page, alternating row shading, a prominent grand-total row
 * (every numeric column summed — see XlsxWriter for the totals
 * payload), footer page numbers, and width-measured truncation
 * with an ellipsis. Bold is simulated by double-drawing with a
 * slight offset because only regular-weight TTFs are bundled.
 */
final class PdfWriter
{
    private const PAGE_W = 841.89;   // A4 landscape
    private const PAGE_H = 595.28;
    private const MARGIN = 36.0;
    private const ROW_H = 21.0;
    private const HEADER_H = 26.0;
    private const TOTALS_H = 26.0;
    private const BOTTOM = 48.0;     // table bottom limit

    private const NAVY = array(0.122, 0.306, 0.494);   // 1F4E79
    private const TITLE = array(0.122, 0.220, 0.392);  // 1F3864
    private const GRAY = array(0.349, 0.349, 0.349);   // 595959
    private const ALT = array(0.949, 0.965, 0.988);    // F2F6FC
    private const GRID = array(0.851, 0.851, 0.851);   // D9D9D9
    private const GOLD = array(0.788, 0.635, 0.153);   // C9A227
    private const WHITE = array(1.0, 1.0, 1.0);
    private const BLACK = array(0.102, 0.102, 0.102);

    /** @var array<string,array> parsed fonts by key */
    private $fonts = array();

    /** Build the PDF binary for one report. */
    public static function build(array $report): string
    {
        $writer = new self();
        return $writer->render($report);
    }

    private function render(array $report): string
    {
        $files = isset($report['fontFiles']) && is_array($report['fontFiles'])
            ? $report['fontFiles'] : array();
        $arabic = self::loadFont($files['arabic'] ?? null, 'FlowDSArabic');
        $latin = self::loadFont($files['latin'] ?? null, 'FlowDSLatin');
        if ($arabic === null && $latin === null) {
            throw new \RuntimeException(
                'PdfWriter: no readable TTF in fontFiles'
            );
        }
        $this->fonts = array(
            'arabic' => $arabic !== null ? $arabic : $latin,
            'latin' => $latin !== null ? $latin : $arabic,
        );

        $rtl = !empty($report['rtl']);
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
        $logo = null;
        if (isset($report['logoPng']) && is_string($report['logoPng'])) {
            $logo = self::decodePng($report['logoPng']);
        }
        $widths = $this->columnWidths($headers, $rows, $totals, $rtl);
        $pages = $this->paginate(count($rows), $totals !== null);

        $streams = array();
        $pageCount = count($pages);
        foreach ($pages as $index => $page) {
            $streams[] = $this->pageStream(
                $report, $headers, $rows, $totals, $widths, $rtl,
                $logo, $page, $index + 1, $pageCount
            );
        }
        return $this->assemble($streams, $logo, $report);
    }

    // ------------------------------------------------------------ layout

    /** Table header top edge for a page (first page has the block). */
    private static function headerTop(bool $first): float
    {
        return $first ? self::PAGE_H - 128.0 : self::PAGE_H - 66.0;
    }

    /**
     * Slice row indexes into pages.
     *
     * @return array list of ['from'=>int,'count'=>int,'totals'=>bool]
     */
    private function paginate(int $rowCount, bool $hasTotals): array
    {
        $capacity = array();
        foreach (array(true, false) as $first) {
            $available = self::headerTop($first) - self::HEADER_H
                - self::BOTTOM;
            $capacity[$first ? 0 : 1] = max(
                1,
                (int) floor($available / self::ROW_H)
            );
        }
        $pages = array();
        $from = 0;
        $first = true;
        while (true) {
            $cap = $capacity[$first ? 0 : 1];
            $take = min($cap, $rowCount - $from);
            $isLast = $from + $take >= $rowCount;
            $withTotals = false;
            if ($isLast && $hasTotals) {
                $available = self::headerTop($first) - self::HEADER_H
                    - self::BOTTOM;
                if ($take * self::ROW_H + self::TOTALS_H <= $available) {
                    $withTotals = true;
                } elseif ($take > 1) {
                    $take--; // keep totals with the last data row
                    $isLast = false;
                }
            }
            $pages[] = array(
                'from' => $from,
                'count' => $take,
                'totals' => $withTotals,
                'first' => $first,
            );
            $from += $take;
            $first = false;
            if ($from >= $rowCount) {
                break;
            }
        }
        if ($hasTotals && !$pages[count($pages) - 1]['totals']) {
            $pages[] = array(
                'from' => $rowCount,
                'count' => 0,
                'totals' => true,
                'first' => false,
            );
        }
        return $pages;
    }

    /** Column widths fitted to measured content, scaled to page. */
    private function columnWidths(
        array $headers,
        array $rows,
        $totals,
        bool $rtl
    ): array {
        $contentW = self::PAGE_W - 2 * self::MARGIN;
        $widths = array();
        for ($col = 0; $col < 6; $col++) {
            $max = $this->measure(
                (string) $headers[$col], 10.5, true, $rtl
            );
            foreach ($rows as $row) {
                $text = self::cellText($row[$col]);
                $max = max($max, $this->measure($text, 10.0, false, $rtl));
            }
            if ($totals !== null && isset($totals['cells'][$col])) {
                $cell = $totals['cells'][$col];
                $text = isset($cell['num'])
                    ? self::formatNumber($cell['num']) : $cell['text'];
                $max = max($max, $this->measure($text, 11.0, true, $rtl));
            }
            $widths[] = max(64.0, min(300.0, $max + 16.0));
        }
        $scale = $contentW / array_sum($widths);
        foreach ($widths as $i => $width) {
            $widths[$i] = $width * $scale;
        }
        return $widths;
    }

    /** Left edge of each column; RTL puts column 0 at the right. */
    private static function columnX(array $widths, bool $rtl): array
    {
        $xs = array();
        if (!$rtl) {
            $x = self::MARGIN;
            foreach ($widths as $col => $width) {
                $xs[$col] = $x;
                $x += $width;
            }
            return $xs;
        }
        $x = self::PAGE_W - self::MARGIN;
        foreach ($widths as $col => $width) {
            $x -= $width;
            $xs[$col] = $x;
        }
        return $xs;
    }

    // ------------------------------------------------------------- pages

    private function pageStream(
        array $report,
        array $headers,
        array $rows,
        $totals,
        array $widths,
        bool $rtl,
        $logo,
        array $page,
        int $pageNum,
        int $pageCount
    ): string {
        $ops = '';
        $contentW = self::PAGE_W - 2 * self::MARGIN;
        $centerX = self::PAGE_W / 2;
        $title = self::text($report['title'] ?? '');

        if ($page['first']) {
            if ($logo !== null) {
                $ops .= $this->logoOps($logo, 46.0, $rtl, self::PAGE_H - 36.0);
            }
            $ops .= $this->drawText(
                $this->truncate($title, $contentW - 130, 17.0, true, $rtl),
                $centerX, self::PAGE_H - 58.0, 17.0, self::TITLE,
                true, 'center', $rtl
            );
            $y = self::PAGE_H - 78.0;
            foreach (array('generated', 'period') as $key) {
                $line = self::text($report[$key] ?? '');
                if ($line !== '') {
                    $ops .= $this->drawText(
                        $this->truncate(
                            $line, $contentW - 60, 9.5, false, $rtl
                        ),
                        $centerX, $y, 9.5, self::GRAY,
                        false, 'center', $rtl
                    );
                }
                $y -= 15.0;
            }
            $ops .= self::line(
                self::MARGIN, self::PAGE_H - 114.0,
                self::PAGE_W - self::MARGIN, self::PAGE_H - 114.0,
                self::GOLD, 1.6
            );
        } else {
            if ($logo !== null) {
                $ops .= $this->logoOps($logo, 28.0, $rtl, self::PAGE_H - 30.0);
            }
            $ops .= $this->drawText(
                $this->truncate($title, $contentW - 110, 12.0, true, $rtl),
                $centerX, self::PAGE_H - 46.0, 12.0, self::TITLE,
                true, 'center', $rtl
            );
            $ops .= self::line(
                self::MARGIN, self::PAGE_H - 56.0,
                self::PAGE_W - self::MARGIN, self::PAGE_H - 56.0,
                self::GOLD, 1.2
            );
        }

        $ops .= $this->tableOps(
            $headers, $rows, $totals, $widths, $rtl, $page
        );

        // Footer: rule + centred page number.
        $ops .= self::line(
            self::MARGIN, 38.0, self::PAGE_W - self::MARGIN, 38.0,
            self::GRID, 0.6
        );
        $ops .= $this->drawText(
            $pageNum . ' / ' . $pageCount,
            $centerX, 26.0, 9.0, self::GRAY, false, 'center', false
        );
        return $ops;
    }

    private function logoOps(
        array $logo,
        float $height,
        bool $rtl,
        float $top
    ): string {
        $width = $height * $logo['width'] / max(1, $logo['height']);
        $x = $rtl
            ? self::PAGE_W - self::MARGIN - $width
            : self::MARGIN;
        return 'q ' . self::num($width) . ' 0 0 ' . self::num($height)
            . ' ' . self::num($x) . ' ' . self::num($top - $height)
            . " cm /Im1 Do Q\n";
    }

    private function tableOps(
        array $headers,
        array $rows,
        $totals,
        array $widths,
        bool $rtl,
        array $page
    ): string {
        $xs = self::columnX($widths, $rtl);
        $top = self::headerTop($page['first']);
        $ops = '';

        // Header row (repeated on every page).
        $ops .= self::rect(
            self::MARGIN, $top - self::HEADER_H,
            self::PAGE_W - 2 * self::MARGIN, self::HEADER_H,
            self::NAVY, null
        );
        foreach ($headers as $col => $header) {
            $ops .= $this->drawText(
                $this->truncate(
                    (string) $header, $widths[$col] - 10, 10.5, true, $rtl
                ),
                $xs[$col] + $widths[$col] / 2, $top - 17.0,
                10.5, self::WHITE, true, 'center', $rtl
            );
        }
        $y = $top - self::HEADER_H;

        // Data rows.
        for ($i = 0; $i < $page['count']; $i++) {
            $rowIndex = $page['from'] + $i;
            $row = $rows[$rowIndex];
            if ($rowIndex % 2 === 1) {
                $ops .= self::rect(
                    self::MARGIN, $y - self::ROW_H,
                    self::PAGE_W - 2 * self::MARGIN, self::ROW_H,
                    self::ALT, null
                );
            }
            foreach ($row as $col => $cell) {
                $ops .= $this->cellOps(
                    $cell, $xs[$col], $widths[$col], $y - 14.0,
                    10.0, self::BLACK, false, $rtl
                );
            }
            $y -= self::ROW_H;
            $ops .= self::line(
                self::MARGIN, $y, self::PAGE_W - self::MARGIN, $y,
                self::GRID, 0.5
            );
        }

        // Prominent grand-total row.
        if ($page['totals'] && $totals !== null) {
            $ops .= self::rect(
                self::MARGIN, $y - self::TOTALS_H,
                self::PAGE_W - 2 * self::MARGIN, self::TOTALS_H,
                self::NAVY, null
            );
            $ops .= self::line(
                self::MARGIN, $y, self::PAGE_W - self::MARGIN, $y,
                self::GOLD, 1.6
            );
            $labelWidth = 0.0;
            for ($col = 0; $col < $totals['firstSum']; $col++) {
                $labelWidth += $widths[$col];
            }
            $labelX = $rtl
                ? self::PAGE_W - self::MARGIN - $labelWidth
                : self::MARGIN;
            $ops .= $this->drawText(
                $this->truncate(
                    $totals['label'], $labelWidth - 12, 11.0, true, $rtl
                ),
                $rtl ? $labelX + $labelWidth - 6 : $labelX + 6,
                $y - 17.0, 11.0, self::WHITE, true,
                $rtl ? 'right' : 'left', $rtl
            );
            foreach ($totals['cells'] as $col => $cell) {
                $text = isset($cell['num'])
                    ? self::formatNumber($cell['num']) : $cell['text'];
                $ops .= $this->drawText(
                    $this->truncate(
                        $text, $widths[$col] - 10, 11.0, true, $rtl
                    ),
                    $xs[$col] + $widths[$col] / 2, $y - 17.0,
                    11.0, self::WHITE, true, 'center', $rtl
                );
            }
            $y -= self::TOTALS_H;
        }

        // Vertical grid + outer border.
        foreach ($xs as $col => $x) {
            $ops .= self::line($x, $top, $x, $y, self::GRID, 0.5);
        }
        $ops .= self::line(
            self::PAGE_W - self::MARGIN, $top,
            self::PAGE_W - self::MARGIN, $y, self::GRID, 0.5
        );
        $ops .= self::rect(
            self::MARGIN, $y, self::PAGE_W - 2 * self::MARGIN,
            $top - $y, null, self::NAVY
        );
        return $ops;
    }

    private function cellOps(
        $cell,
        float $x,
        float $width,
        float $baseline,
        float $size,
        array $color,
        bool $bold,
        bool $rtl
    ): string {
        if ($cell === null) {
            return $this->drawText(
                '—', $x + $width / 2, $baseline, $size,
                self::GRAY, false, 'center', $rtl
            );
        }
        if (is_int($cell) || is_float($cell)) {
            return $this->drawText(
                self::formatNumber((float) $cell),
                $x + $width / 2, $baseline, $size, $color,
                $bold, 'center', $rtl
            );
        }
        $text = $this->truncate(
            (string) $cell, $width - 12, $size, $bold, $rtl
        );
        return $this->drawText(
            $text,
            $rtl ? $x + $width - 6 : $x + 6,
            $baseline, $size, $color, $bold,
            $rtl ? 'right' : 'left', $rtl
        );
    }

    // ------------------------------------------------------ drawing ops

    private static function rect(
        float $x,
        float $y,
        float $w,
        float $h,
        $fill,
        $stroke
    ): string {
        $ops = '';
        if ($fill !== null) {
            $ops .= self::color($fill, false);
        }
        if ($stroke !== null) {
            $ops .= self::color($stroke, true) . "0.8 w\n";
        }
        $ops .= self::num($x) . ' ' . self::num($y) . ' '
            . self::num($w) . ' ' . self::num($h) . ' re '
            . ($fill !== null && $stroke !== null ? 'B'
                : ($fill !== null ? 'f' : 'S')) . "\n";
        return $ops;
    }

    private static function line(
        float $x1,
        float $y1,
        float $x2,
        float $y2,
        array $color,
        float $width
    ): string {
        return self::color($color, true)
            . self::num($width) . " w\n"
            . self::num($x1) . ' ' . self::num($y1) . ' m '
            . self::num($x2) . ' ' . self::num($y2) . " l S\n";
    }

    private static function color(array $rgb, bool $stroke): string
    {
        return self::num($rgb[0]) . ' ' . self::num($rgb[1]) . ' '
            . self::num($rgb[2]) . ($stroke ? " RG\n" : " rg\n");
    }

    private static function num(float $value): string
    {
        $text = sprintf('%.2F', $value);
        $text = rtrim(rtrim($text, '0'), '.');
        return $text === '-0' || $text === '' ? '0' : $text;
    }

    // ------------------------------------------------------------ text

    /**
     * Draw one line of text. $align: left|right|center around $x.
     * $rtl is the paragraph base direction for bidi ordering.
     */
    private function drawText(
        string $text,
        float $x,
        float $y,
        float $size,
        array $color,
        bool $bold,
        string $align,
        bool $rtl
    ): string {
        $glyphs = $this->glyphs($text, $rtl);
        if ($glyphs === array()) {
            return '';
        }
        $width = 0.0;
        foreach ($glyphs as $glyph) {
            $width += $glyph['w'] * $size / 1000.0;
        }
        if ($align === 'right') {
            $x -= $width;
        } elseif ($align === 'center') {
            $x -= $width / 2;
        }
        // Group glyphs into same-font runs with absolute positions.
        $runs = array();
        $cursor = $x;
        foreach ($glyphs as $glyph) {
            $this->fonts[$glyph['font']]['used'][$glyph['gid']]
                = $glyph['uni'];
            $last = count($runs) - 1;
            if ($last < 0 || $runs[$last]['font'] !== $glyph['font']) {
                $runs[] = array(
                    'font' => $glyph['font'],
                    'hex' => '',
                    'x' => $cursor,
                );
                $last++;
            }
            $runs[$last]['hex'] .= sprintf('%04X', $glyph['gid']);
            $cursor += $glyph['w'] * $size / 1000.0;
        }
        $ops = self::color($color, false) . "BT\n";
        // Faux bold: draw twice with a slight offset. (Stroke-based
        // bold, render mode 2, scales differently across viewers.)
        $passes = $bold ? array(0.0, $size * 0.022) : array(0.0);
        foreach ($passes as $offset) {
            foreach ($runs as $run) {
                $ops .= ($run['font'] === 'arabic' ? '/F1 ' : '/F2 ')
                    . self::num($size) . " Tf\n"
                    . '1 0 0 1 ' . self::num($run['x'] + $offset)
                    . ' ' . self::num($y) . " Tm\n"
                    . '<' . $run['hex'] . "> Tj\n";
            }
        }
        return $ops . "ET\n";
    }

    /** Rendered width of a line at a size (bold adds stroke slack). */
    private function measure(
        string $text,
        float $size,
        bool $bold,
        bool $rtl
    ): float {
        $width = 0.0;
        foreach ($this->glyphs($text, $rtl) as $glyph) {
            $width += $glyph['w'] * $size / 1000.0;
        }
        return $bold ? $width * 1.02 + 1.0 : $width;
    }

    /** Truncate with an ellipsis so the line fits $maxWidth. */
    private function truncate(
        string $text,
        float $maxWidth,
        float $size,
        bool $bold,
        bool $rtl
    ): string {
        if ($maxWidth <= 0
            || $this->measure($text, $size, $bold, $rtl) <= $maxWidth) {
            return $text;
        }
        $chars = self::chars($text);
        $lo = 0;
        $hi = count($chars);
        while ($lo < $hi) {
            $mid = intdiv($lo + $hi + 1, 2);
            $candidate = implode('', array_slice($chars, 0, $mid)) . '…';
            if ($this->measure($candidate, $size, $bold, $rtl)
                <= $maxWidth) {
                $lo = $mid;
            } else {
                $hi = $mid - 1;
            }
        }
        return implode('', array_slice($chars, 0, $lo)) . '…';
    }

    /**
     * Visual-order glyph list for a line:
     * [['font'=>key,'gid'=>int,'w'=>width1000,'uni'=>[cps]], ...]
     */
    private function glyphs(string $text, bool $rtl): array
    {
        $glyphs = array();
        foreach ($this->visualUnits($text, $rtl) as $unit) {
            $cps = array_merge(array($unit['shaped']), $unit['marks']);
            foreach ($cps as $index => $cp) {
                $base = $index === 0 ? $unit['base'] : $cp;
                $uni = $index === 0 && isset($unit['ligature'])
                    ? $unit['ligature'] : array($base);
                $glyphs[] = $this->resolveGlyph($cp, $base, $uni);
            }
        }
        return $glyphs;
    }

    /** Pick a font/glyph for a codepoint; '?' when absent everywhere. */
    private function resolveGlyph(int $cp, int $base, array $uni): array
    {
        $order = $cp >= 0x600
            ? array('arabic', 'latin') : array('latin', 'arabic');
        foreach ($order as $key) {
            $cmap = $this->fonts[$key]['cmap'];
            if (isset($cmap[$cp])) {
                return $this->glyph($key, $cmap[$cp], $uni);
            }
            if ($base !== $cp && isset($cmap[$base])) {
                // Presentation form missing: base glyph, unjoined.
                return $this->glyph($key, $cmap[$base], $uni);
            }
        }
        foreach ($order as $key) {
            $cmap = $this->fonts[$key]['cmap'];
            if (isset($cmap[0x3F])) {
                return $this->glyph($key, $cmap[0x3F], array(0x3F));
            }
        }
        return $this->glyph('latin', 0, array(0x3F));
    }

    private function glyph(string $key, int $gid, array $uni): array
    {
        $widths = $this->fonts[$key]['widths'];
        return array(
            'font' => $key,
            'gid' => $gid,
            'w' => isset($widths[$gid]) ? $widths[$gid] : 500.0,
            'uni' => $uni,
        );
    }

    // ------------------------------------------- shaping + bidi order

    /**
     * Shape Arabic-script letters and reorder units visually.
     * A unit is a base codepoint plus its combining marks; shaped
     * is the presentation-form codepoint to draw (base when none).
     */
    private function visualUnits(string $text, bool $rtl): array
    {
        $units = array();
        foreach (self::codepoints($text) as $cp) {
            if ($cp === 0x0A || $cp === 0x0D || $cp === 0x09) {
                $cp = 0x20;
            }
            if (self::isMark($cp) && $units !== array()) {
                $units[count($units) - 1]['marks'][] = $cp;
                continue;
            }
            $units[] = array(
                'base' => $cp,
                'shaped' => $cp,
                'marks' => array(),
            );
        }
        $units = $this->shape($units);

        // Drop joiners (shaping already used them); keep RLM/LRM as
        // strong-direction units until after reordering.
        $kept = array();
        foreach ($units as $unit) {
            if ($unit['base'] === 0x200C || $unit['base'] === 0x200D
                || $unit['base'] === 0xFEFF || $unit['base'] === 0x00AD) {
                continue;
            }
            $unit['class'] = self::bidiClass($unit['base']);
            $kept[] = $unit;
        }
        $units = $this->reorder($kept, $rtl);

        $out = array();
        foreach ($units as $unit) {
            // Bidi marks/controls (LRM/RLM/ALM, embeddings, overrides
            // and isolates such as the LRI/PDI pair TrafficFormat
            // wraps around «10 ترابایت») steer ordering above but have
            // no glyph in the bundled fonts; drawing them would
            // print '?' on both sides of the amount.
            if (in_array($unit['base'], array(
                0x061C, 0x200E, 0x200F,
                0x202A, 0x202B, 0x202C, 0x202D, 0x202E,
                0x2066, 0x2067, 0x2068, 0x2069,
            ), true)) {
                continue;
            }
            $out[] = $unit;
        }
        return $out;
    }

    /** Presentation-form shaping in logical order. */
    private function shape(array $units): array
    {
        $forms = self::forms();
        $count = count($units);
        $result = array();
        for ($i = 0; $i < $count; $i++) {
            $unit = $units[$i];
            $base = $unit['base'];
            if (!isset($forms[$base]) && $base !== 0x640) {
                $result[] = $unit;
                continue;
            }
            $joinPrev = $this->joinsBackward($units, $i, $forms)
                && self::canJoinBackward($base, $forms);
            $joinNext = $this->joinsForward($units, $i, $forms)
                && self::canJoinForward($base, $forms);

            // Lam-alef ligature (mandatory in Arabic shaping).
            if ($base === 0x644 && $i + 1 < $count) {
                $next = $units[$i + 1]['base'];
                $ligatures = array(
                    0x622 => array(0xFEF5, 0xFEF6),
                    0x623 => array(0xFEF7, 0xFEF8),
                    0x625 => array(0xFEF9, 0xFEFA),
                    0x627 => array(0xFEFB, 0xFEFC),
                );
                if (isset($ligatures[$next])) {
                    $unit['shaped'] = $ligatures[$next][$joinPrev ? 1 : 0];
                    $unit['ligature'] = array(0x644, $next);
                    $unit['marks'] = array_merge(
                        $unit['marks'], $units[$i + 1]['marks']
                    );
                    $result[] = $unit;
                    $i++;
                    continue;
                }
            }
            if ($base === 0x640) {
                $unit['shaped'] = 0x640;
            } else {
                $index = $joinPrev && $joinNext ? 3
                    : ($joinPrev ? 1 : ($joinNext ? 2 : 0));
                $shaped = $forms[$base][$index];
                $unit['shaped'] = $shaped !== 0
                    ? $shaped : ($forms[$base][0] !== 0
                        ? $forms[$base][0] : $base);
            }
            $result[] = $unit;
        }
        return $result;
    }

    /** Does the previous unit join forward into unit $i? */
    private function joinsBackward(array $units, int $i, array $forms): bool
    {
        if ($i === 0) {
            return false;
        }
        $prev = $units[$i - 1]['base'];
        if ($prev === 0x200D) {
            return true;  // ZWJ forces a join
        }
        if ($prev === 0x200C) {
            return false; // ZWNJ breaks it
        }
        return self::canJoinForward($prev, $forms);
    }

    /** Does the next unit join backward into unit $i? */
    private function joinsForward(array $units, int $i, array $forms): bool
    {
        if ($i + 1 >= count($units)) {
            return false;
        }
        $next = $units[$i + 1]['base'];
        if ($next === 0x200D) {
            return true;
        }
        if ($next === 0x200C) {
            return false;
        }
        return self::canJoinBackward($next, $forms);
    }

    private static function canJoinForward(int $cp, array $forms): bool
    {
        return $cp === 0x640
            || (isset($forms[$cp])
                && ($forms[$cp][2] !== 0 || $forms[$cp][3] !== 0));
    }

    private static function canJoinBackward(int $cp, array $forms): bool
    {
        return $cp === 0x640
            || (isset($forms[$cp])
                && ($forms[$cp][1] !== 0 || $forms[$cp][3] !== 0));
    }

    /**
     * Simplified UAX #9: weak-type rules, neutral resolution,
     * level assignment and L2 reversal. Base direction from $rtl.
     */
    private function reorder(array $units, bool $rtl): array
    {
        $count = count($units);
        if ($count === 0) {
            return $units;
        }
        $baseClass = $rtl ? 'R' : 'L';
        $classes = array();
        foreach ($units as $unit) {
            $classes[] = $unit['class'];
        }
        // NSM takes the previous class (base at line start).
        for ($i = 0; $i < $count; $i++) {
            if ($classes[$i] === 'NSM') {
                $classes[$i] = $i > 0 ? $classes[$i - 1] : $baseClass;
            }
        }
        // W4: single separator between numbers joins the number.
        for ($i = 1; $i + 1 < $count; $i++) {
            if (($classes[$i] === 'ES' || $classes[$i] === 'CS')
                && $classes[$i - 1] === 'EN'
                && $classes[$i + 1] === 'EN') {
                $classes[$i] = 'EN';
            } elseif ($classes[$i] === 'CS'
                && $classes[$i - 1] === 'AN'
                && $classes[$i + 1] === 'AN') {
                $classes[$i] = 'AN';
            }
        }
        // W5: terminators adjacent to European numbers join them.
        for ($i = 0; $i < $count; $i++) {
            if ($classes[$i] !== 'ET') {
                continue;
            }
            $near = ($i > 0 && $classes[$i - 1] === 'EN')
                || ($i + 1 < $count && $classes[$i + 1] === 'EN');
            if ($near) {
                $classes[$i] = 'EN';
            }
        }
        // W6: remaining separators/terminators become neutral.
        for ($i = 0; $i < $count; $i++) {
            if (in_array($classes[$i], array('ET', 'ES', 'CS'), true)) {
                $classes[$i] = 'ON';
            }
        }
        // W7: European numbers after Latin strong text become L.
        $strong = $baseClass;
        for ($i = 0; $i < $count; $i++) {
            if ($classes[$i] === 'L' || $classes[$i] === 'R'
                || $classes[$i] === 'AL') {
                $strong = $classes[$i] === 'L' ? 'L' : 'R';
            } elseif ($classes[$i] === 'EN' && $strong === 'L') {
                $classes[$i] = 'L';
            }
        }
        // N1/N2: neutrals take the surrounding direction (numbers
        // count as R), otherwise the base direction.
        $i = 0;
        while ($i < $count) {
            if ($classes[$i] !== 'ON' && $classes[$i] !== 'WS') {
                $i++;
                continue;
            }
            $j = $i;
            while ($j < $count
                && ($classes[$j] === 'ON' || $classes[$j] === 'WS')) {
                $j++;
            }
            $before = $i > 0
                ? self::strongSide($classes[$i - 1]) : $baseClass;
            $after = $j < $count
                ? self::strongSide($classes[$j]) : $baseClass;
            $resolved = $before === $after ? $before : $baseClass;
            for ($k = $i; $k < $j; $k++) {
                $classes[$k] = $resolved;
            }
            $i = $j;
        }
        // I1/I2 levels, then L2 reversal.
        $baseLevel = $rtl ? 1 : 0;
        $levels = array();
        foreach ($classes as $class) {
            if ($class === 'R' || $class === 'AL') {
                $levels[] = $baseLevel % 2 === 0
                    ? $baseLevel + 1 : $baseLevel;
            } elseif ($class === 'L') {
                $levels[] = $baseLevel % 2 === 1
                    ? $baseLevel + 1 : $baseLevel;
            } else { // EN / AN
                $levels[] = $baseLevel % 2 === 0
                    ? $baseLevel + 2 : $baseLevel + 1;
            }
        }
        $maxLevel = max($levels);
        for ($level = $maxLevel; $level >= 1; $level--) {
            $i = 0;
            while ($i < $count) {
                if ($levels[$i] < $level) {
                    $i++;
                    continue;
                }
                $j = $i;
                while ($j < $count && $levels[$j] >= $level) {
                    $j++;
                }
                $slice = array_reverse(array_slice($units, $i, $j - $i));
                array_splice($units, $i, $j - $i, $slice);
                $slice = array_reverse(array_slice($levels, $i, $j - $i));
                array_splice($levels, $i, $j - $i, $slice);
                $i = $j;
            }
        }
        // Mirror brackets at odd levels.
        $mirror = array(
            0x28 => 0x29, 0x29 => 0x28, 0x5B => 0x5D, 0x5D => 0x5B,
            0x7B => 0x7D, 0x7D => 0x7B, 0x3C => 0x3E, 0x3E => 0x3C,
        );
        foreach ($units as $index => $unit) {
            if ($levels[$index] % 2 === 1
                && isset($mirror[$unit['shaped']])) {
                $units[$index]['shaped'] = $mirror[$unit['shaped']];
                $units[$index]['base'] = $mirror[$unit['base']];
            }
        }
        return $units;
    }

    private static function strongSide(string $class): string
    {
        return $class === 'L' ? 'L' : 'R';
    }

    /** Bidi class of a codepoint (simplified UAX #9 table). */
    private static function bidiClass(int $cp): string
    {
        if (self::isMark($cp)) {
            return 'NSM';
        }
        if ($cp === 0x200E || $cp === 0x202A || $cp === 0x202D
            || $cp === 0x2066) {
            return 'L';
        }
        if ($cp === 0x200F || $cp === 0x061C || $cp === 0x202B
            || $cp === 0x202E || $cp === 0x2067) {
            return 'R';
        }
        if ($cp >= 0x30 && $cp <= 0x39) {
            return 'EN';
        }
        if (($cp >= 0x660 && $cp <= 0x669)
            || ($cp >= 0x6F0 && $cp <= 0x6F9)) {
            return 'AN';
        }
        if ($cp === 0x60C || $cp === 0x66B || $cp === 0x66C) {
            return 'CS';
        }
        if ($cp === 0x66A) {
            return 'ET';
        }
        if (($cp >= 0x620 && $cp <= 0x64A)
            || ($cp >= 0x66E && $cp <= 0x6D3)
            || $cp === 0x6D5 || $cp === 0x6E5 || $cp === 0x6E6
            || $cp === 0x6EE || $cp === 0x6EF
            || ($cp >= 0x6FA && $cp <= 0x6FC) || $cp === 0x6FF
            || ($cp >= 0x750 && $cp <= 0x77F)
            || ($cp >= 0x8A0 && $cp <= 0x8FF)
            || ($cp >= 0xFB50 && $cp <= 0xFDFF)
            || ($cp >= 0xFE70 && $cp <= 0xFEFF)) {
            return 'AL';
        }
        if (($cp >= 0x5D0 && $cp <= 0x5EA)
            || ($cp >= 0x5F0 && $cp <= 0x5F2)
            || ($cp >= 0xFB1D && $cp <= 0xFB4F)) {
            return 'R';
        }
        if ($cp === 0x20 || $cp === 0xA0) {
            return $cp === 0x20 ? 'WS' : 'CS';
        }
        if ($cp === 0x2B || $cp === 0x2D) {
            return 'ES';
        }
        if ($cp === 0x2C || $cp === 0x2E || $cp === 0x2F
            || $cp === 0x3A) {
            return 'CS';
        }
        if ($cp === 0x23 || $cp === 0x24 || $cp === 0x25
            || ($cp >= 0xA2 && $cp <= 0xA5)
            || ($cp >= 0x20A0 && $cp <= 0x20BF)) {
            return 'ET';
        }
        if (($cp >= 0x41 && $cp <= 0x5A)
            || ($cp >= 0x61 && $cp <= 0x7A)
            || $cp === 0xAA || $cp === 0xBA
            || ($cp >= 0xC0 && $cp <= 0x2FF && $cp !== 0xD7
                && $cp !== 0xF7)
            || ($cp >= 0x370 && $cp <= 0x52F)
            || ($cp >= 0x3040 && $cp <= 0x30FF)
            || ($cp >= 0x3400 && $cp <= 0x9FFF)
            || ($cp >= 0xAC00 && $cp <= 0xD7AF)
            || ($cp >= 0xF900 && $cp <= 0xFAFF)) {
            return 'L';
        }
        return 'ON';
    }

    private static function isMark(int $cp): bool
    {
        return ($cp >= 0x300 && $cp <= 0x36F)
            || ($cp >= 0x610 && $cp <= 0x61A)
            || ($cp >= 0x64B && $cp <= 0x65F)
            || $cp === 0x670
            || ($cp >= 0x6D6 && $cp <= 0x6DC)
            || ($cp >= 0x6DF && $cp <= 0x6E4)
            || ($cp >= 0x6E7 && $cp <= 0x6E8)
            || ($cp >= 0x6EA && $cp <= 0x6ED)
            || ($cp >= 0x591 && $cp <= 0x5BD)
            || ($cp >= 0x20D0 && $cp <= 0x20F0);
    }

    /** UTF-8 decode to codepoints; invalid bytes become U+FFFD. */
    private static function codepoints(string $text): array
    {
        $cps = array();
        $length = strlen($text);
        $i = 0;
        while ($i < $length) {
            $byte = ord($text[$i]);
            if ($byte < 0x80) {
                $cps[] = $byte;
                $i++;
                continue;
            }
            $extra = $byte >= 0xF0 ? 3 : ($byte >= 0xE0 ? 2
                : ($byte >= 0xC0 ? 1 : 0));
            if ($extra === 0 || $i + $extra >= $length) {
                $cps[] = 0xFFFD;
                $i++;
                continue;
            }
            $cp = $byte & (0x7F >> ($extra + 1));
            $valid = true;
            for ($k = 1; $k <= $extra; $k++) {
                $cont = ord($text[$i + $k]);
                if (($cont & 0xC0) !== 0x80) {
                    $valid = false;
                    break;
                }
                $cp = ($cp << 6) | ($cont & 0x3F);
            }
            $cps[] = $valid ? $cp : 0xFFFD;
            $i += $valid ? $extra + 1 : 1;
        }
        return $cps;
    }

    /** Split into UTF-8 characters (for truncation). */
    private static function chars(string $text): array
    {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        return $chars === false ? str_split($text) : $chars;
    }

    /**
     * Arabic presentation forms per base letter:
     * [isolated, final, initial, medial], 0 = form does not exist.
     * Joining behaviour follows from which forms exist.
     */
    private static function forms(): array
    {
        static $forms = null;
        if ($forms === null) {
            $forms = array(
        0x0621=>array(0xFE80,0,0,0),0x0622=>array(0xFE81,0xFE82,0,0),
        0x0623=>array(0xFE83,0xFE84,0,0),0x0624=>array(0xFE85,0xFE86,0,0),
        0x0625=>array(0xFE87,0xFE88,0,0),0x0626=>array(0xFE89,0xFE8A,0xFE8B,0xFE8C),
        0x0627=>array(0xFE8D,0xFE8E,0,0),0x0628=>array(0xFE8F,0xFE90,0xFE91,0xFE92),
        0x0629=>array(0xFE93,0xFE94,0,0),0x062A=>array(0xFE95,0xFE96,0xFE97,0xFE98),
        0x062B=>array(0xFE99,0xFE9A,0xFE9B,0xFE9C),0x062C=>array(0xFE9D,0xFE9E,0xFE9F,0xFEA0),
        0x062D=>array(0xFEA1,0xFEA2,0xFEA3,0xFEA4),0x062E=>array(0xFEA5,0xFEA6,0xFEA7,0xFEA8),
        0x062F=>array(0xFEA9,0xFEAA,0,0),0x0630=>array(0xFEAB,0xFEAC,0,0),
        0x0631=>array(0xFEAD,0xFEAE,0,0),0x0632=>array(0xFEAF,0xFEB0,0,0),
        0x0633=>array(0xFEB1,0xFEB2,0xFEB3,0xFEB4),0x0634=>array(0xFEB5,0xFEB6,0xFEB7,0xFEB8),
        0x0635=>array(0xFEB9,0xFEBA,0xFEBB,0xFEBC),0x0636=>array(0xFEBD,0xFEBE,0xFEBF,0xFEC0),
        0x0637=>array(0xFEC1,0xFEC2,0xFEC3,0xFEC4),0x0638=>array(0xFEC5,0xFEC6,0xFEC7,0xFEC8),
        0x0639=>array(0xFEC9,0xFECA,0xFECB,0xFECC),0x063A=>array(0xFECD,0xFECE,0xFECF,0xFED0),
        0x0641=>array(0xFED1,0xFED2,0xFED3,0xFED4),0x0642=>array(0xFED5,0xFED6,0xFED7,0xFED8),
        0x0643=>array(0xFED9,0xFEDA,0xFEDB,0xFEDC),0x0644=>array(0xFEDD,0xFEDE,0xFEDF,0xFEE0),
        0x0645=>array(0xFEE1,0xFEE2,0xFEE3,0xFEE4),0x0646=>array(0xFEE5,0xFEE6,0xFEE7,0xFEE8),
        0x0647=>array(0xFEE9,0xFEEA,0xFEEB,0xFEEC),0x0648=>array(0xFEED,0xFEEE,0,0),
        0x0649=>array(0xFEEF,0xFEF0,0xFBE8,0xFBE9),0x064A=>array(0xFEF1,0xFEF2,0xFEF3,0xFEF4),
        0x0671=>array(0xFB50,0xFB51,0,0),0x0677=>array(0xFBDD,0,0,0),
        0x0679=>array(0xFB66,0xFB67,0xFB68,0xFB69),0x067A=>array(0xFB5E,0xFB5F,0xFB60,0xFB61),
        0x067B=>array(0xFB52,0xFB53,0xFB54,0xFB55),0x067E=>array(0xFB56,0xFB57,0xFB58,0xFB59),
        0x067F=>array(0xFB62,0xFB63,0xFB64,0xFB65),0x0680=>array(0xFB5A,0xFB5B,0xFB5C,0xFB5D),
        0x0683=>array(0xFB76,0xFB77,0xFB78,0xFB79),0x0684=>array(0xFB72,0xFB73,0xFB74,0xFB75),
        0x0686=>array(0xFB7A,0xFB7B,0xFB7C,0xFB7D),0x0687=>array(0xFB7E,0xFB7F,0xFB80,0xFB81),
        0x0688=>array(0xFB88,0xFB89,0,0),0x068C=>array(0xFB84,0xFB85,0,0),
        0x068D=>array(0xFB82,0xFB83,0,0),0x068E=>array(0xFB86,0xFB87,0,0),
        0x0691=>array(0xFB8C,0xFB8D,0,0),0x0698=>array(0xFB8A,0xFB8B,0,0),
        0x06A4=>array(0xFB6A,0xFB6B,0xFB6C,0xFB6D),0x06A6=>array(0xFB6E,0xFB6F,0xFB70,0xFB71),
        0x06A9=>array(0xFB8E,0xFB8F,0xFB90,0xFB91),0x06AD=>array(0xFBD3,0xFBD4,0xFBD5,0xFBD6),
        0x06AF=>array(0xFB92,0xFB93,0xFB94,0xFB95),0x06B1=>array(0xFB9A,0xFB9B,0xFB9C,0xFB9D),
        0x06B3=>array(0xFB96,0xFB97,0xFB98,0xFB99),0x06BA=>array(0xFB9E,0xFB9F,0,0),
        0x06BB=>array(0xFBA0,0xFBA1,0xFBA2,0xFBA3),0x06BE=>array(0xFBAA,0xFBAB,0xFBAC,0xFBAD),
        0x06C0=>array(0xFBA4,0xFBA5,0,0),0x06C1=>array(0xFBA6,0xFBA7,0xFBA8,0xFBA9),
        0x06C5=>array(0xFBE0,0xFBE1,0,0),0x06C6=>array(0xFBD9,0xFBDA,0,0),
        0x06C7=>array(0xFBD7,0xFBD8,0,0),0x06C8=>array(0xFBDB,0xFBDC,0,0),
        0x06C9=>array(0xFBE2,0xFBE3,0,0),0x06CB=>array(0xFBDE,0xFBDF,0,0),
        0x06CC=>array(0xFBFC,0xFBFD,0xFBFE,0xFBFF),0x06D0=>array(0xFBE4,0xFBE5,0xFBE6,0xFBE7),
        0x06D2=>array(0xFBAE,0xFBAF,0,0),0x06D3=>array(0xFBB0,0xFBB1,0,0),
            );
        }
        return $forms;
    }

    // ------------------------------------------------------------ totals

    /**
     * Resolve the grand-total row (same payload as XlsxWriter):
     * ['label'=>string,'traffic'=>text,'amount'=>float|null,
     *  'sums'=>[col=>float]]; every numeric column gets a sum and
     * a totals row is synthesised when the payload is absent but
     * numeric columns exist. Legacy positional form also works.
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
        return array(
            'label' => $label,
            'firstSum' => $cells === array() ? 3 : min(array_keys($cells)),
            'cells' => $cells,
        );
    }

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

    // ------------------------------------------------------------ helpers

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

    private static function cellText($cell): string
    {
        if ($cell === null) {
            return '—';
        }
        if (is_int($cell) || is_float($cell)) {
            return self::formatNumber((float) $cell);
        }
        return (string) $cell;
    }

    /** #,##0.## grouping, like the spreadsheet number format. */
    private static function formatNumber(float $value): string
    {
        if (!is_finite($value)) {
            return '—';
        }
        $text = number_format($value, 2, '.', ',');
        if (strpos($text, '.') !== false) {
            $text = rtrim(rtrim($text, '0'), '.');
        }
        return $text === '-0' || $text === '' ? '0' : $text;
    }

    private static function text($value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }

    // -------------------------------------------------------------- fonts

    /**
     * Parse a TTF: cmap (format 4/12), hmtx widths scaled to a
     * 1000-unit em, and the metrics the font descriptor needs.
     * Returns null when the file is missing or not a TrueType font.
     */
    private static function loadFont($path, string $name)
    {
        if (!is_string($path) || $path === '' || !is_readable($path)) {
            return null;
        }
        $data = file_get_contents($path);
        if (!is_string($data) || strlen($data) < 12) {
            return null;
        }
        $sfnt = substr($data, 0, 4);
        if ($sfnt !== "\x00\x01\x00\x00" && $sfnt !== 'true') {
            return null; // CFF/OTTO and collections are not embedded
        }
        $tables = array();
        $numTables = self::u16($data, 4);
        for ($i = 0; $i < $numTables; $i++) {
            $offset = 12 + $i * 16;
            if ($offset + 16 > strlen($data)) {
                break;
            }
            $tag = substr($data, $offset, 4);
            $tables[$tag] = array(
                self::u32($data, $offset + 8),
                self::u32($data, $offset + 12),
            );
        }
        foreach (array('head', 'hhea', 'maxp', 'hmtx', 'cmap') as $tag) {
            if (!isset($tables[$tag])) {
                return null;
            }
        }
        $head = $tables['head'][0];
        $upm = self::u16($data, $head + 18);
        if ($upm === 0) {
            return null;
        }
        $scale = 1000.0 / $upm;
        $bbox = array(
            (int) round(self::i16($data, $head + 36) * $scale),
            (int) round(self::i16($data, $head + 38) * $scale),
            (int) round(self::i16($data, $head + 40) * $scale),
            (int) round(self::i16($data, $head + 42) * $scale),
        );
        $hhea = $tables['hhea'][0];
        $ascent = (int) round(self::i16($data, $hhea + 4) * $scale);
        $descent = (int) round(self::i16($data, $hhea + 6) * $scale);
        $numH = self::u16($data, $hhea + 34);
        $numGlyphs = self::u16($data, $tables['maxp'][0] + 4);

        $widths = array();
        $lastAdvance = 500.0;
        for ($gid = 0; $gid < $numGlyphs; $gid++) {
            if ($gid < $numH) {
                $advance = self::u16(
                    $data, $tables['hmtx'][0] + $gid * 4
                );
                $lastAdvance = $advance * $scale;
            }
            $widths[$gid] = $lastAdvance;
        }

        $cmap = self::parseCmap($data, $tables['cmap'][0]);
        if ($cmap === array()) {
            return null;
        }
        $capHeight = $ascent;
        if (isset($tables['OS/2']) && $tables['OS/2'][1] >= 90) {
            $cap = self::i16($data, $tables['OS/2'][0] + 88);
            if ($cap > 0) {
                $capHeight = (int) round($cap * $scale);
            }
        }
        $italic = 0.0;
        if (isset($tables['post'])) {
            $italic = self::i32($data, $tables['post'][0] + 4) / 65536.0;
        }
        return array(
            'name' => $name,
            'data' => $data,
            'cmap' => $cmap,
            'widths' => $widths,
            'bbox' => $bbox,
            'ascent' => $ascent,
            'descent' => $descent,
            'capHeight' => $capHeight,
            'italic' => $italic,
            'used' => array(),
        );
    }

    /** Unicode cmap (platform 3,1 / 0,x; format 4 or 12). */
    private static function parseCmap(string $data, int $offset): array
    {
        $num = self::u16($data, $offset + 2);
        $chosen = null;
        $chosenScore = -1;
        for ($i = 0; $i < $num; $i++) {
            $record = $offset + 4 + $i * 8;
            $platform = self::u16($data, $record);
            $encoding = self::u16($data, $record + 2);
            $sub = $offset + self::u32($data, $record + 4);
            $format = self::u16($data, $sub);
            if ($format !== 4 && $format !== 12) {
                continue;
            }
            $score = 0;
            if ($platform === 3 && $encoding === 10) {
                $score = 4;
            } elseif ($platform === 0) {
                $score = 3;
            } elseif ($platform === 3 && $encoding === 1) {
                $score = 2;
            }
            if ($score > $chosenScore) {
                $chosenScore = $score;
                $chosen = array($sub, $format);
            }
        }
        if ($chosen === null) {
            return array();
        }
        list($sub, $format) = $chosen;
        $cmap = array();
        if ($format === 12) {
            $groups = self::u32($data, $sub + 12);
            for ($g = 0; $g < $groups; $g++) {
                $at = $sub + 16 + $g * 12;
                $start = self::u32($data, $at);
                $end = self::u32($data, $at + 4);
                $gid = self::u32($data, $at + 8);
                for ($cp = $start; $cp <= $end && $cp < 0x110000; $cp++) {
                    if ($gid !== 0) {
                        $cmap[$cp] = $gid;
                    }
                    $gid++;
                }
            }
            return $cmap;
        }
        // Format 4.
        $segCount = intdiv(self::u16($data, $sub + 6), 2);
        $endAt = $sub + 14;
        $startAt = $endAt + 2 * $segCount + 2;
        $deltaAt = $startAt + 2 * $segCount;
        $rangeAt = $deltaAt + 2 * $segCount;
        for ($s = 0; $s < $segCount; $s++) {
            $end = self::u16($data, $endAt + $s * 2);
            $start = self::u16($data, $startAt + $s * 2);
            $delta = self::i16($data, $deltaAt + $s * 2);
            $rangeOffset = self::u16($data, $rangeAt + $s * 2);
            for ($cp = $start; $cp <= $end; $cp++) {
                if ($rangeOffset === 0) {
                    $gid = ($cp + $delta) & 0xFFFF;
                } else {
                    $at = $rangeAt + $s * 2 + $rangeOffset
                        + ($cp - $start) * 2;
                    $gid = self::u16($data, $at);
                    if ($gid !== 0) {
                        $gid = ($gid + $delta) & 0xFFFF;
                    }
                }
                if ($gid !== 0 && $cp !== 0xFFFF) {
                    $cmap[$cp] = $gid;
                }
            }
        }
        return $cmap;
    }

    private static function u16(string $data, int $offset): int
    {
        if ($offset < 0 || $offset + 2 > strlen($data)) {
            return 0;
        }
        $value = unpack('n', substr($data, $offset, 2));
        return $value[1];
    }

    private static function i16(string $data, int $offset): int
    {
        $value = self::u16($data, $offset);
        return $value >= 0x8000 ? $value - 0x10000 : $value;
    }

    private static function u32(string $data, int $offset): int
    {
        if ($offset < 0 || $offset + 4 > strlen($data)) {
            return 0;
        }
        $value = unpack('N', substr($data, $offset, 4));
        return $value[1];
    }

    private static function i32(string $data, int $offset): int
    {
        $value = self::u32($data, $offset);
        return $value >= 0x80000000 ? $value - 0x100000000 : $value;
    }

    // ---------------------------------------------------------------- PNG

    /**
     * Decode an 8/16-bit non-interlaced PNG to raw RGB (+ alpha).
     * Returns null for anything else, so a bad logo never garbles
     * the report.
     */
    private static function decodePng(string $binary)
    {
        if (substr($binary, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return null;
        }
        $width = 0;
        $height = 0;
        $bitDepth = 0;
        $colorType = 0;
        $interlace = 0;
        $palette = '';
        $transparency = '';
        $idat = '';
        $offset = 8;
        $length = strlen($binary);
        while ($offset + 12 <= $length) {
            $size = self::u32($binary, $offset);
            $type = substr($binary, $offset + 4, 4);
            $chunk = substr($binary, $offset + 8, $size);
            if ($type === 'IHDR') {
                $width = self::u32($chunk, 0);
                $height = self::u32($chunk, 4);
                $bitDepth = ord($chunk[8]);
                $colorType = ord($chunk[9]);
                $interlace = ord($chunk[12]);
            } elseif ($type === 'PLTE') {
                $palette = $chunk;
            } elseif ($type === 'tRNS') {
                $transparency = $chunk;
            } elseif ($type === 'IDAT') {
                $idat .= $chunk;
            } elseif ($type === 'IEND') {
                break;
            }
            $offset += 12 + $size;
        }
        $channels = array(0 => 1, 2 => 3, 3 => 1, 4 => 2, 6 => 4);
        if ($width === 0 || $height === 0 || $interlace !== 0
            || !isset($channels[$colorType])
            || ($bitDepth !== 8 && $bitDepth !== 16)) {
            return null;
        }
        $raw = @gzuncompress($idat);
        if (!is_string($raw)) {
            return null;
        }
        $bytesPerSample = intdiv($bitDepth, 8);
        $bpp = $channels[$colorType] * $bytesPerSample;
        $stride = $width * $bpp;
        if (strlen($raw) < $height * ($stride + 1)) {
            return null;
        }
        // Undo per-scanline filters.
        $pixels = '';
        $previous = str_repeat("\x00", $stride);
        $pos = 0;
        for ($y = 0; $y < $height; $y++) {
            $filter = ord($raw[$pos]);
            $line = substr($raw, $pos + 1, $stride);
            $pos += $stride + 1;
            $out = '';
            for ($i = 0; $i < $stride; $i++) {
                $left = $i >= $bpp ? ord($out[$i - $bpp]) : 0;
                $up = ord($previous[$i]);
                $upLeft = $i >= $bpp ? ord($previous[$i - $bpp]) : 0;
                $value = ord($line[$i]);
                if ($filter === 1) {
                    $value = ($value + $left) & 0xFF;
                } elseif ($filter === 2) {
                    $value = ($value + $up) & 0xFF;
                } elseif ($filter === 3) {
                    $value = ($value + intdiv($left + $up, 2)) & 0xFF;
                } elseif ($filter === 4) {
                    $p = $left + $up - $upLeft;
                    $pa = abs($p - $left);
                    $pb = abs($p - $up);
                    $pc = abs($p - $upLeft);
                    $predictor = $pa <= $pb && $pa <= $pc ? $left
                        : ($pb <= $pc ? $up : $upLeft);
                    $value = ($value + $predictor) & 0xFF;
                } elseif ($filter !== 0) {
                    return null;
                }
                $out .= chr($value);
            }
            $pixels .= $out;
            $previous = $out;
        }
        // Convert to RGB + optional alpha (high byte for 16-bit).
        $rgb = '';
        $alpha = '';
        $hasAlpha = false;
        $step = $bpp;
        $sample = static function ($at) use ($pixels) {
            return ord($pixels[$at]);
        };
        for ($i = 0; $i < $width * $height; $i++) {
            $at = $i * $step;
            $a = 255;
            if ($colorType === 6) {
                $rgb .= chr($sample($at)) . chr($sample($at + $bytesPerSample))
                    . chr($sample($at + 2 * $bytesPerSample));
                $a = $sample($at + 3 * $bytesPerSample);
            } elseif ($colorType === 2) {
                $rgb .= chr($sample($at)) . chr($sample($at + $bytesPerSample))
                    . chr($sample($at + 2 * $bytesPerSample));
            } elseif ($colorType === 4) {
                $gray = chr($sample($at));
                $rgb .= $gray . $gray . $gray;
                $a = $sample($at + $bytesPerSample);
            } elseif ($colorType === 0) {
                $gray = chr($sample($at));
                $rgb .= $gray . $gray . $gray;
            } else { // palette
                $index = $sample($at);
                $rgb .= substr($palette, $index * 3, 3);
                if ($index < strlen($transparency)) {
                    $a = ord($transparency[$index]);
                }
            }
            if ($a !== 255) {
                $hasAlpha = true;
            }
            $alpha .= chr($a);
        }
        return array(
            'width' => $width,
            'height' => $height,
            'rgb' => $rgb,
            'alpha' => $hasAlpha ? $alpha : null,
        );
    }

    // ------------------------------------------------------------ assembly

    private function assemble(
        array $streams,
        $logo,
        array $report
    ): string {
        $pageCount = count($streams);
        $fontBase = 3 + 2 * $pageCount;      // arabic, then latin +5
        $imageId = $fontBase + 10;
        $smaskId = $imageId + 1;
        $infoId = $smaskId + 1;

        $objects = array();
        $kids = array();
        for ($i = 0; $i < $pageCount; $i++) {
            $kids[] = (3 + 2 * $i) . ' 0 R';
        }
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Count ' . $pageCount
            . ' /Kids [' . implode(' ', $kids) . '] >>';

        $resources = '<< /Font << /F1 ' . $fontBase . ' 0 R /F2 '
            . ($fontBase + 5) . ' 0 R >>';
        if ($logo !== null) {
            $resources .= ' /XObject << /Im1 ' . $imageId . ' 0 R >>';
        }
        $resources .= ' >>';
        foreach ($streams as $i => $stream) {
            $pageId = 3 + 2 * $i;
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R'
                . ' /MediaBox [0 0 ' . self::num(self::PAGE_W) . ' '
                . self::num(self::PAGE_H) . ']'
                . ' /Resources ' . $resources
                . ' /Contents ' . ($pageId + 1) . ' 0 R >>';
            $objects[$pageId + 1] = self::streamObject($stream);
        }
        $this->fontObjects($objects, $fontBase, $this->fonts['arabic']);
        $this->fontObjects(
            $objects, $fontBase + 5, $this->fonts['latin']
        );
        if ($logo !== null) {
            $dict = '<< /Type /XObject /Subtype /Image'
                . ' /Width ' . $logo['width']
                . ' /Height ' . $logo['height']
                . ' /ColorSpace /DeviceRGB /BitsPerComponent 8';
            if ($logo['alpha'] !== null) {
                $dict .= ' /SMask ' . $smaskId . ' 0 R';
                $objects[$smaskId] = self::streamObject(
                    $logo['alpha'],
                    '<< /Type /XObject /Subtype /Image'
                    . ' /Width ' . $logo['width']
                    . ' /Height ' . $logo['height']
                    . ' /ColorSpace /DeviceGray'
                    . ' /BitsPerComponent 8'
                );
            }
            $objects[$imageId] = self::streamObject($logo['rgb'], $dict);
        }
        $title = self::text($report['title'] ?? '');
        $objects[$infoId] = '<< /Title ' . self::pdfText($title)
            . ' /Creator (FlowDS) /Producer (FlowDS)'
            . ' /CreationDate (D:' . gmdate('YmdHis') . "Z) >>";

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = array();
        $maxId = max(array_keys($objects));
        for ($id = 1; $id <= $maxId; $id++) {
            if (!isset($objects[$id])) {
                continue;
            }
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $objects[$id] . "\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n"
            . "0000000000 65535 f \n";
        for ($id = 1; $id <= $maxId; $id++) {
            $pdf .= isset($offsets[$id])
                ? sprintf("%010d 00000 n \n", $offsets[$id])
                : "0000000000 65535 f \n";
        }
        return $pdf . "trailer\n<< /Size " . ($maxId + 1)
            . ' /Root 1 0 R /Info ' . $infoId . " 0 R >>\n"
            . "startxref\n" . $xref . "\n%%EOF\n";
    }

    /** Type0 + CIDFontType2 + descriptor + font file + ToUnicode. */
    private function fontObjects(array &$objects, int $base, array $font)
    {
        $objects[$base] = '<< /Type /Font /Subtype /Type0'
            . ' /BaseFont /' . $font['name']
            . ' /Encoding /Identity-H'
            . ' /DescendantFonts [' . ($base + 1) . ' 0 R]'
            . ' /ToUnicode ' . ($base + 4) . ' 0 R >>';

        $used = $font['used'];
        ksort($used);
        $widthEntries = array();
        foreach (array_keys($used) as $gid) {
            $width = isset($font['widths'][$gid])
                ? (int) round($font['widths'][$gid]) : 500;
            $widthEntries[] = $gid . ' [' . $width . ']';
        }
        $objects[$base + 1] = '<< /Type /Font /Subtype /CIDFontType2'
            . ' /BaseFont /' . $font['name']
            . ' /CIDSystemInfo << /Registry (Adobe)'
            . ' /Ordering (Identity) /Supplement 0 >>'
            . ' /FontDescriptor ' . ($base + 2) . ' 0 R'
            . ' /DW 500 /W [' . implode(' ', $widthEntries) . '] >>';

        $bbox = $font['bbox'];
        $objects[$base + 2] = '<< /Type /FontDescriptor'
            . ' /FontName /' . $font['name']
            . ' /Flags 4 /FontBBox [' . implode(' ', $bbox) . ']'
            . ' /ItalicAngle ' . self::num($font['italic'])
            . ' /Ascent ' . $font['ascent']
            . ' /Descent ' . $font['descent']
            . ' /CapHeight ' . $font['capHeight']
            . ' /StemV 80 /FontFile2 ' . ($base + 3) . ' 0 R >>';

        $objects[$base + 3] = self::streamObject(
            $font['data'],
            '<< /Length1 ' . strlen($font['data'])
        );

        $objects[$base + 4] = self::streamObject(
            self::toUnicode($used)
        );
    }

    /** ToUnicode CMap: glyph id -> original Unicode codepoints. */
    private static function toUnicode(array $used): string
    {
        $entries = array();
        foreach ($used as $gid => $cps) {
            $hex = '';
            foreach ((array) $cps as $cp) {
                $hex .= self::utf16beHex((int) $cp);
            }
            $entries[] = sprintf('<%04X> <%s>', $gid, $hex);
        }
        $cmap = "/CIDInit /ProcSet findresource begin\n"
            . "12 dict begin\nbegincmap\n"
            . "/CIDSystemInfo << /Registry (Adobe)"
            . " /Ordering (UCS) /Supplement 0 >> def\n"
            . "/CMapName /Adobe-Identity-UCS def\n"
            . "/CMapType 2 def\n"
            . "1 begincodespacerange\n<0000> <FFFF>\n"
            . "endcodespacerange\n";
        foreach (array_chunk($entries, 100) as $chunk) {
            $cmap .= count($chunk) . " beginbfchar\n"
                . implode("\n", $chunk) . "\nendbfchar\n";
        }
        return $cmap . "endcmap\nCMapName currentdict"
            . " /CMap defineresource pop\nend\nend\n";
    }

    private static function utf16beHex(int $cp): string
    {
        if ($cp < 0x10000) {
            return sprintf('%04X', $cp);
        }
        $cp -= 0x10000;
        return sprintf(
            '%04X%04X',
            0xD800 + ($cp >> 10),
            0xDC00 + ($cp & 0x3FF)
        );
    }

    /** PDF text string as UTF-16BE hex (for document info). */
    private static function pdfText(string $text): string
    {
        $hex = 'FEFF';
        foreach (self::codepoints($text) as $cp) {
            $hex .= self::utf16beHex($cp);
        }
        return '<' . $hex . '>';
    }

    /** Stream object, FlateDecode-compressed when zlib exists. */
    private static function streamObject(
        string $data,
        string $dictPrefix = '<<'
    ): string {
        $dict = $dictPrefix;
        if (function_exists('gzcompress')) {
            $compressed = gzcompress($data, 6);
            if (is_string($compressed)) {
                $data = $compressed;
                $dict .= ' /Filter /FlateDecode';
            }
        }
        return $dict . ' /Length ' . strlen($data) . " >>\nstream\n"
            . $data . "\nendstream";
    }
}
