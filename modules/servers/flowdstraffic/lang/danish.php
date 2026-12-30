<?php
/**
 * FlowDS Traffic Addon — Danish language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in every language file.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Engangskøb af trafik til en aktiv FlowDS-tjeneste. Den købte trafik sættes i kø og anvendes ' .
        'af FlowDS-cronkøen; den anvendes aldrig direkte ved betaling.',
    'config_traffic_amount' => 'Trafikmængde (GB)',
    'config_traffic_amount_description' => 'Indtast et positivt tal (decimaler tilladt, for eksempel 500 eller ' .
        '1,5). Hvor meget trafik ét køb af denne addon tilføjer, i gigabyte; den købte mængde multiplicerer det. ' .
        'Indstil denne addons pristype til Engangsbetaling og dens aktivering til automatisk efter betaling: en ' .
        'engangsaddon kan ikke fornyes, har ingen næste forfaldsdato, og dette modul fornyer den aldrig. Trafik ' .
        'kan kun købes til en Aktiv tjeneste.',
    'error_addon_not_found' => 'FlowDS-trafikaddoninstansen kunne ikke findes.',
    'error_parent_not_found' => 'Hovedtjenesten for denne trafikaddon kunne ikke findes.',
    'error_parent_not_active' => 'Trafik kan kun købes til en aktiv tjeneste. Hovedtjenesten er ikke aktiv.',
    'error_user_not_found' => 'Ejeren af denne trafikaddon kunne ikke bestemmes.',
    'error_invalid_traffic_amount' => 'Trafikmængden for denne addon er ikke indstillet. Åbn addonproduktet, gå ' .
        'til dets fane Modulindstillinger, indtast Trafikmængde (GB), gem, og prøv igen.',
    'error_invalid_quantity' => 'Mængden af denne trafikaddon er ikke et positivt tal.',
    'error_enqueue_failed' => 'Trafikkøbet kunne ikke sættes i kø. Kontroller indstillingerne for ' .
        'FlowDS-addonmodulet, og prøv igen.',
    'error_generic' => 'Trafikkøbet kunne ikke behandles.',
    'client_title' => 'Købt trafik',
    'client_amount' => 'Trafikmængde',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Status',
    'client_status_queued' => 'I kø — anvendes om kort tid',
    'client_status_processing' => 'Anvendes',
    'client_status_applied' => 'Anvendt på din tjeneste',
    'client_status_failed' => 'Anvendelse mislykkedes — kontakt support',
    'client_status_cancelled' => 'Annulleret',
    'client_status_unknown' => 'Afventer bekræftelse',
    'client_no_record' => 'Der er endnu ikke fundet en post om trafikanvendelse for dette køb.',
    'client_note' => 'Dette er et engangskøb af trafik. Det fornyes ikke automatisk; køb en ny trafikaddon, hver ' .
        'gang du har brug for mere trafik.',
    'cart_error_parent_not_active' => 'Trafikaddons kan kun købes til en aktiv tjeneste.',
    'terminate_cancelled_note' => 'Annulleret ved afslutning af trafikaddon, før trafikken blev anvendt.',
];
