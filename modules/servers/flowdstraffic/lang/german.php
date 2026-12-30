<?php
/**
 * FlowDS Traffic Addon — German language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical to lang/farsi.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic-Addon',
    'description' => 'Einmaliger Traffic-Kauf für einen aktiven FlowDS-Dienst. Der gekaufte Traffic wird in die ' .
        'Warteschlange eingereiht und von der FlowDS-Cron-Warteschlange angewendet; er wird niemals direkt beim ' .
        'Checkout angewendet.',

    'config_traffic_amount' => 'Traffic-Menge (GB)',
    'config_traffic_amount_description' => 'Geben Sie eine positive Zahl ein (Dezimalwerte erlaubt, zum Beispiel ' .
        '500 oder 1.5). Wie viel Traffic ein Kauf dieses Addons in Gigabyte hinzufügt; die gekaufte Menge ' .
        'multipliziert diesen Wert. Stellen Sie den Preistyp dieses Addons auf Einmalig und seine Aktivierung auf ' .
        'automatisch nach Zahlung: Ein einmaliges Addon ist nicht verlängerbar, hat kein nächstes Fälligkeitsdatum ' .
        'und dieses Modul verlängert es niemals. Traffic kann nur für einen Aktiven Dienst gekauft werden.',

    'error_addon_not_found' => 'Die Instanz des FlowDS-Traffic-Addons konnte nicht gefunden werden.',
    'error_parent_not_found' => 'Der übergeordnete Dienst für dieses Traffic-Addon konnte nicht gefunden werden.',
    'error_parent_not_active' => 'Traffic kann nur für einen aktiven Dienst gekauft werden. Der übergeordnete ' .
        'Dienst ist nicht aktiv.',
    'error_user_not_found' => 'Der Eigentümer dieses Traffic-Addons konnte nicht ermittelt werden.',
    'error_invalid_traffic_amount' => 'Die Traffic-Menge für dieses Addon ist nicht festgelegt. Öffnen Sie das ' .
        'Addon-Produkt, gehen Sie auf dessen Tab Moduleinstellungen, geben Sie die Traffic-Menge (GB) ein, ' .
        'speichern Sie und versuchen Sie es erneut.',
    'error_invalid_quantity' => 'Die Menge dieses Traffic-Addons ist keine positive Zahl.',
    'error_enqueue_failed' => 'Der Traffic-Kauf konnte nicht in die Warteschlange eingereiht werden. Bitte ' .
        'prüfen Sie die Einstellungen des FlowDS-Addon-Moduls und versuchen Sie es erneut.',
    'error_generic' => 'Der Traffic-Kauf konnte nicht verarbeitet werden.',

    'client_title' => 'Gekaufter Traffic',
    'client_amount' => 'Traffic-Menge',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Status',
    'client_status_queued' => 'In der Warteschlange — wird in Kürze angewendet',
    'client_status_processing' => 'Wird angewendet',
    'client_status_applied' => 'Auf Ihren Dienst angewendet',
    'client_status_failed' => 'Anwendung fehlgeschlagen — bitte kontaktieren Sie den Support',
    'client_status_cancelled' => 'Storniert',
    'client_status_unknown' => 'Bestätigung ausstehend',
    'client_no_record' => 'Für diesen Kauf wurde noch kein Datensatz zur Traffic-Anwendung gefunden.',
    'client_note' => 'Dies ist ein einmaliger Traffic-Kauf. Er verlängert sich nicht automatisch; kaufen Sie ein ' .
        'neues Traffic-Addon, wann immer Sie mehr Traffic benötigen.',

    'cart_error_parent_not_active' => 'Traffic-Addons können nur für einen aktiven Dienst gekauft werden.',
    'terminate_cancelled_note' => 'Durch die Kündigung des Traffic-Addons storniert, bevor der Traffic ' .
        'angewendet wurde.',
];
