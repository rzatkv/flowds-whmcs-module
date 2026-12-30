<?php
/**
 * FlowDS Traffic Addon — Norwegian language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in every language file.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Engangskjøp av trafikk for en aktiv FlowDS-tjeneste. Den kjøpte trafikken settes i kø og ' .
        'anvendes av FlowDS-cronkøen; den anvendes aldri direkte i kassen.',
    'config_traffic_amount' => 'Trafikkmengde (GB)',
    'config_traffic_amount_description' => 'Skriv inn et positivt tall (desimaler tillatt, for eksempel 500 eller ' .
        '1,5). Hvor mye trafikk ett kjøp av dette tillegget legger til, i gigabyte; den kjøpte mengden ' .
        'multipliserer det. Sett dette tilleggets pristype til Engangsbetaling og aktiveringen til automatisk ' .
        'etter betaling: et engangstillegg kan ikke fornyes, har ingen neste forfallsdato, og denne modulen ' .
        'fornyer det aldri. Trafikk kan bare kjøpes for en Aktiv tjeneste.',
    'error_addon_not_found' => 'FlowDS-trafikktilleggsinstansen kunne ikke finnes.',
    'error_parent_not_found' => 'Hovedtjenesten for dette trafikktillegget kunne ikke finnes.',
    'error_parent_not_active' => 'Trafikk kan bare kjøpes for en aktiv tjeneste. Hovedtjenesten er ikke aktiv.',
    'error_user_not_found' => 'Eieren av dette trafikktillegget kunne ikke fastslås.',
    'error_invalid_traffic_amount' => 'Trafikkmengden for dette tillegget er ikke satt. Åpne tilleggsproduktet, gå ' .
        'til fanen Modulinnstillinger, skriv inn trafikkmengden (GB), lagre og prøv igjen.',
    'error_invalid_quantity' => 'Mengden for dette trafikktillegget er ikke et positivt tall.',
    'error_enqueue_failed' => 'Trafikkjøpet kunne ikke settes i kø. Kontroller innstillingene for ' .
        'FlowDS-tilleggsmodulen og prøv igjen.',
    'error_generic' => 'Trafikkjøpet kunne ikke behandles.',
    'client_title' => 'Kjøpt trafikk',
    'client_amount' => 'Trafikkmengde',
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
    'client_status_applied' => 'Anvendt på tjenesten din',
    'client_status_failed' => 'Anvendelsen mislyktes — kontakt support',
    'client_status_cancelled' => 'Kansellert',
    'client_status_unknown' => 'Venter på bekreftelse',
    'client_no_record' => 'Ingen post om trafikkanvendelse er ennå funnet for dette kjøpet.',
    'client_note' => 'Dette er et engangskjøp av trafikk. Det fornyes ikke automatisk; kjøp et nytt trafikktillegg ' .
        'når du trenger mer trafikk.',
    'cart_error_parent_not_active' => 'Trafikktillegg kan bare kjøpes for en aktiv tjeneste.',
    'terminate_cancelled_note' => 'Kansellert ved avslutning av trafikktillegget før trafikken ble anvendt.',
];
