<?php
/**
 * Icons — the module's own inline-SVG icon library.
 *
 * Every icon in the admin UI comes from here and every entry is a
 * distinct drawing: no icon is reused for two different things.
 * Stroke style matches the rest of the module (24x24, round caps,
 * currentColor), so icons follow button/card colours and the
 * RTL/LTR direction of the language automatically.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

final class Icons
{
    /** @var array<string,string> name => inner SVG markup */
    private const PATHS = [
        // Tabs
        'tab-dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/>'
            . '<rect x="14" y="3" width="7" height="5" rx="1.5"/>'
            . '<rect x="14" y="12" width="7" height="9" rx="1.5"/>'
            . '<rect x="3" y="16" width="7" height="5" rx="1.5"/>',
        'tab-customers' => '<circle cx="9" cy="8" r="3.5"/>'
            . '<path d="M3 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/>'
            . '<path d="M16 5.2a3.5 3.5 0 0 1 0 6.1M18.5 15c1.7.8 2.5 2.4 2.5 5"/>',
        'tab-services' => '<rect x="3" y="4" width="18" height="7" rx="2"/>'
            . '<rect x="3" y="13" width="18" height="7" rx="2"/>'
            . '<circle cx="7" cy="7.5" r="1" fill="currentColor"/>'
            . '<circle cx="7" cy="16.5" r="1" fill="currentColor"/>',
        'tab-settings' => '<circle cx="12" cy="12" r="3.2"/>'
            . '<path d="M12 2.8v3M12 18.2v3M2.8 12h3M18.2 12h3'
            . 'M5.5 5.5l2.1 2.1M16.4 16.4l2.1 2.1M18.5 5.5l-2.1 2.1'
            . 'M7.6 16.4l-2.1 2.1"/>',
        'tab-purchases' => '<path d="M3 4h2l2.4 12.2a1.8 1.8 0 0 0 1.8 1.4h8.9'
            . 'a1.8 1.8 0 0 0 1.8-1.4L21.5 8H6"/>'
            . '<circle cx="9.5" cy="21" r="1.3" fill="currentColor"/>'
            . '<circle cx="17.5" cy="21" r="1.3" fill="currentColor"/>',
        'tab-help' => '<path d="M5 4.5A1.5 1.5 0 0 1 6.5 3H19v15H6.5'
            . 'A1.5 1.5 0 0 0 5 19.5z"/><path d="M5 18V4.5"/>'
            . '<path d="M9.5 8h6M9.5 11.5h4"/>',
        'tab-about' => '<circle cx="12" cy="12" r="9"/>'
            . '<path d="M12 11v5.5"/><circle cx="12" cy="7.8" r="1.2"'
            . ' fill="currentColor" stroke="none"/>',
        'refresh' => '<path d="M20.5 12a8.5 8.5 0 1 1-2.5-6"/>'
            . '<path d="M20.8 3.5v4.2h-4.2"/>',

        // Dashboard cards
        'card-services' => '<ellipse cx="12" cy="5.5" rx="8" ry="3"/>'
            . '<path d="M4 5.5v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>'
            . '<path d="M4 11.5v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>',
        'card-purchased' => '<path d="M5 8h14l-1.2 12.2a1.8 1.8 0 0 1-1.8 1.8H8'
            . 'a1.8 1.8 0 0 1-1.8-1.8z"/><path d="M8.5 10V6.5a3.5 3.5 0 0 1 7 0V10"/>',
        'card-used' => '<path d="M3 17.5 8 10l3.5 4L16 7l5 6.5"/>'
            . '<path d="M3 21h18"/>',

        // Settings boxes
        'box-api' => '<path d="M9 7V3M15 7V3M7 7h10v4a5 5 0 0 1-10 0z"/>'
            . '<path d="M12 16v5"/>',
        'box-phone' => '<rect x="7" y="2.5" width="10" height="19" rx="2.5"/>'
            . '<path d="M11 18.5h2"/>',
        'box-products' => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/>'
            . '<path d="M12 12l8-4.5M12 12L4 7.5M12 12v9"/>',
        'box-queue' => '<path d="M4 6h13M4 12h13M4 18h8"/>'
            . '<circle cx="18.5" cy="17.5" r="3.2"/><path d="M18.5 15.8v1.7l1.2 1.2"/>',

        // Settings key/value cards
        'kv-url' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/>'
            . '<path d="M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>',
        'kv-key' => '<circle cx="8" cy="15" r="4.5"/>'
            . '<path d="M11.5 11.5L20 3M16 7l3 3"/>',
        'kv-refresh' => '<circle cx="12" cy="13" r="8"/>'
            . '<path d="M12 9v4l2.8 2M9.5 2.5h5"/>',
        'kv-language' => '<path d="M4 6h9M8.5 4v2c0 4-2.5 7.5-5.5 9.5'
            . 'M5.5 9.5c1.8 3 4.8 5.5 8 6.5"/>'
            . '<path d="M13 20l4-9 4 9M14.6 16.5h4.8"/>',
        'kv-pending' => '<path d="M6 3h12M6 21h12M7.5 3c0 5 9 5 9 9s-9 4-9 9"/>',
        'kv-processing' => '<path d="M12 3v3M12 18v3M3 12h3M18 12h3'
            . 'M5.6 5.6l2.2 2.2M16.2 16.2l2.2 2.2M18.4 5.6l-2.2 2.2'
            . 'M7.8 16.2l-2.2 2.2"/>',
        'kv-done' => '<circle cx="12" cy="12" r="9"/>'
            . '<path d="M8.5 12.5l2.5 2.5 4.5-5.5"/>',
        'kv-failed' => '<circle cx="12" cy="12" r="9"/>'
            . '<path d="M9 9l6 6M15 9l-6 6"/>',
        'kv-total' => '<path d="M5 5h14M5 12h14M5 19h14"/>'
            . '<path d="M2.8 5h.01M2.8 12h.01M2.8 19h.01"/>',

        // Customer active-services popup
        'modal-services' => '<rect x="3" y="4.5" width="18" height="12" rx="2"/>'
            . '<path d="M9 20.5h6M12 16.5v4M7.5 10.5l2.5 2.5 4.5-5"/>',
        'modal-close' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'modal-export-xlsx' => '<path d="M12 3v10M7.5 9.5 12 14l4.5-4.5"/>'
            . '<path d="M4 17.5h16V21H4zM9.3 17.5V21M14.7 17.5V21"/>',
        'modal-export-pdf' => '<path d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4'
            . 'a1 1 0 0 1 1-1z"/><path d="M14 3v5h5M9.5 17.5h5M12 13.5v4'
            . 'M10.2 15.7 12 17.5l1.8-1.8"/>',

        // Purchases export cards
        'export-xlsx' => '<rect x="4" y="3" width="16" height="18" rx="2.5"/>'
            . '<path d="M4 9h16M4 15h16M10 9v12M16 9v12"/>',
        'export-pdf' => '<path d="M7 3h7l4 4v14a1.5 1.5 0 0 1-1.5 1.5h-9'
            . 'A1.5 1.5 0 0 1 6 21V4.5A1.5 1.5 0 0 1 7 3z"/>'
            . '<path d="M14 3v4h4M9.5 13h5M9.5 16.5h5"/>',
        'export-arrow-xlsx' => '<path d="M12 4v11M7 11l5 5 5-5M5 20h14"/>',
        'export-arrow-pdf' => '<path d="M12 4v10M7.5 10.5 12 15l4.5-4.5"/>'
            . '<path d="M4 19.5h16"/>',

        // About cards
        'about-live' => '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
        'about-always' => '<circle cx="12" cy="12" r="9"/>'
            . '<path d="M12 7v5l3 3"/>',
        'about-integration' => '<path d="M9 7H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h4"/>'
            . '<path d="M15 7h4a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-4"/>'
            . '<path d="M8.5 12h7"/>',
    ];

    /** Inner SVG markup for one icon (empty string when unknown). */
    public static function path(string $name): string
    {
        return self::PATHS[$name] ?? '';
    }

    /** Full inline <svg> for one icon. */
    public static function svg(
        string $name,
        string $class = '',
        string $strokeWidth = '1.9'
    ): string {
        $classAttr = $class !== ''
            ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"'
            : '';
        return '<svg' . $classAttr . ' viewBox="0 0 24 24" fill="none"'
            . ' stroke="currentColor" stroke-width="' . $strokeWidth . '"'
            . ' stroke-linecap="round" stroke-linejoin="round"'
            . ' aria-hidden="true">' . self::path($name) . '</svg>';
    }
}
