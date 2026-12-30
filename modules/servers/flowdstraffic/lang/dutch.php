<?php
/**
 * FlowDS Traffic Addon — Dutch language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in every language file.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Eenmalige verkeersaankoop voor een actieve FlowDS-dienst. Het gekochte verkeer wordt in de ' .
        'wachtrij geplaatst en toegepast door de FlowDS-cronwachtrij; het wordt nooit direct bij het afrekenen ' .
        'toegepast.',
    'config_traffic_amount' => 'Verkeershoeveelheid (GB)',
    'config_traffic_amount_description' => 'Voer een positief getal in (decimalen toegestaan, bijvoorbeeld 500 of ' .
        '1,5). Hoeveel verkeer één aankoop van deze addon toevoegt, in gigabytes; de gekochte hoeveelheid ' .
        'vermenigvuldigt dit. Stel het prijstype van deze addon in op Eenmalig en de activering op automatisch na ' .
        'betaling: een eenmalige addon is niet verlengbaar, heeft geen volgende vervaldatum en deze module ' .
        'verlengt deze nooit. Verkeer kan alleen worden gekocht voor een Actieve dienst.',
    'error_addon_not_found' => 'De instantie van de FlowDS-verkeersaddon kon niet worden gevonden.',
    'error_parent_not_found' => 'De hoofddienst voor deze verkeersaddon kon niet worden gevonden.',
    'error_parent_not_active' => 'Verkeer kan alleen worden gekocht voor een actieve dienst. De hoofddienst is ' .
        'niet actief.',
    'error_user_not_found' => 'De eigenaar van deze verkeersaddon kon niet worden bepaald.',
    'error_invalid_traffic_amount' => 'De verkeershoeveelheid voor deze addon is niet ingesteld. Open het ' .
        'addonproduct, ga naar het tabblad Module-instellingen, voer de Verkeershoeveelheid (GB) in, sla op en ' .
        'probeer het opnieuw.',
    'error_invalid_quantity' => 'De hoeveelheid van deze verkeersaddon is geen positief getal.',
    'error_enqueue_failed' => 'De verkeersaankoop kon niet in de wachtrij worden geplaatst. Controleer de ' .
        'instellingen van de FlowDS-addonmodule en probeer het opnieuw.',
    'error_generic' => 'De verkeersaankoop kon niet worden verwerkt.',
    'client_title' => 'Gekocht verkeer',
    'client_amount' => 'Verkeershoeveelheid',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Status',
    'client_status_queued' => 'In wachtrij — wordt binnenkort toegepast',
    'client_status_processing' => 'Wordt toegepast',
    'client_status_applied' => 'Toegepast op uw dienst',
    'client_status_failed' => 'Toepassing mislukt — neem contact op met support',
    'client_status_cancelled' => 'Geannuleerd',
    'client_status_unknown' => 'Bevestiging in behandeling',
    'client_no_record' => 'Er is nog geen record van verkeerstoepassing gevonden voor deze aankoop.',
    'client_note' => 'Dit is een eenmalige verkeersaankoop. Deze wordt niet automatisch verlengd; koop een nieuwe ' .
        'verkeersaddon telkens wanneer u meer verkeer nodig hebt.',
    'cart_error_parent_not_active' => 'Verkeersaddons kunnen alleen worden gekocht voor een actieve dienst.',
    'terminate_cancelled_note' => 'Geannuleerd door beëindiging van de verkeersaddon voordat het verkeer werd ' .
        'toegepast.',
];
