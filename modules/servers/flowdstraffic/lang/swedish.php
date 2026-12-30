<?php
/**
 * FlowDS Traffic Addon — Swedish language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in every language file.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Engångsköp av trafik för en aktiv FlowDS-tjänst. Den köpta trafiken köas och tillämpas av ' .
        'FlowDS-cronkön; den tillämpas aldrig direkt vid kassan.',
    'config_traffic_amount' => 'Trafikmängd (GB)',
    'config_traffic_amount_description' => 'Ange ett positivt tal (decimaler tillåtna, till exempel 500 eller ' .
        '1,5). Hur mycket trafik ett köp av detta tillägg lägger till, i gigabyte; den köpta mängden multiplicerar ' .
        'det. Ställ in detta tilläggs pristyp på Engångsbetalning och dess aktivering på automatisk efter ' .
        'betalning: ett engångstillägg kan inte förnyas, har inget nästa förfallodatum och denna modul förnyar det ' .
        'aldrig. Trafik kan endast köpas för en Aktiv tjänst.',
    'error_addon_not_found' => 'FlowDS-trafiktilläggsinstansen kunde inte hittas.',
    'error_parent_not_found' => 'Huvudtjänsten för detta trafiktillägg kunde inte hittas.',
    'error_parent_not_active' => 'Trafik kan endast köpas för en aktiv tjänst. Huvudtjänsten är inte aktiv.',
    'error_user_not_found' => 'Ägaren till detta trafiktillägg kunde inte fastställas.',
    'error_invalid_traffic_amount' => 'Trafikmängden för detta tillägg är inte inställd. Öppna tilläggsprodukten, ' .
        'gå till dess flik Modulinställningar, ange Trafikmängd (GB), spara och försök igen.',
    'error_invalid_quantity' => 'Mängden för detta trafiktillägg är inte ett positivt tal.',
    'error_enqueue_failed' => 'Trafikköpet kunde inte köas. Kontrollera inställningarna för FlowDS-tilläggsmodulen ' .
        'och försök igen.',
    'error_generic' => 'Trafikköpet kunde inte bearbetas.',
    'client_title' => 'Köpt trafik',
    'client_amount' => 'Trafikmängd',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Status',
    'client_status_queued' => 'I kö — tillämpas inom kort',
    'client_status_processing' => 'Tillämpas',
    'client_status_applied' => 'Tillämpad på din tjänst',
    'client_status_failed' => 'Tillämpningen misslyckades — kontakta supporten',
    'client_status_cancelled' => 'Avbruten',
    'client_status_unknown' => 'Väntar på bekräftelse',
    'client_no_record' => 'Ingen post om trafiktillämpning har ännu hittats för detta köp.',
    'client_note' => 'Detta är ett engångsköp av trafik. Det förnyas inte automatiskt; köp ett nytt trafiktillägg ' .
        'när du behöver mer trafik.',
    'cart_error_parent_not_active' => 'Trafiktillägg kan endast köpas för en aktiv tjänst.',
    'terminate_cancelled_note' => 'Avbruten genom avslutning av trafiktillägget innan trafiken tillämpades.',
];
