<?php
/**
 * FlowDS Traffic Addon — Croatian language strings.
 * Keys must stay identical to lang/english.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Jednokratna kupnja prometa za aktivnu uslugu FlowDS. Kupljeni promet stavlja se u red i ' .
        'primjenjuje ga red crona FlowDS; nikada se ne primjenjuje izravno pri naplati.',
    'config_traffic_amount' => 'Količina prometa (GB)',
    'config_traffic_amount_description' => 'Unesite pozitivan broj (decimale su dopuštene, na primjer 500 ili 1,5). ' .
        'Koliko prometa jedna kupnja ovog dodatka dodaje, u gigabajtima; kupljena količina ga množi. Vrstu cijene ' .
        'ovog dodatka postavite na Jednokratno, a njegovu aktivaciju na automatsku nakon plaćanja: jednokratni ' .
        'dodatak ne može se obnoviti, nema datum sljedećeg dospijeća i ovaj ga modul nikada ne obnavlja. Promet se ' .
        'može kupiti samo za aktivnu uslugu.',
    'error_addon_not_found' => 'Instanca dodatka za promet FlowDS nije pronađena.',
    'error_parent_not_found' => 'Nadređena usluga ovog dodatka za promet nije pronađena.',
    'error_parent_not_active' => 'Promet se može kupiti samo za aktivnu uslugu. Nadređena usluga nije aktivna.',
    'error_user_not_found' => 'Nije moguće utvrditi vlasnika ovog dodatka za promet.',
    'error_invalid_traffic_amount' => 'Količina prometa za ovaj dodatak nije postavljena. Otvorite proizvod dodatka, ' .
        'idite na njegovu karticu Postavke modula, unesite Količinu prometa (GB), spremite i pokušajte ponovno.',
    'error_invalid_quantity' => 'Količina ovog dodatka za promet nije pozitivan broj.',
    'error_enqueue_failed' => 'Kupnju prometa nije moguće staviti u red. Provjerite postavke dodatnog modula FlowDS ' .
        'i pokušajte ponovno.',
    'error_generic' => 'Kupnju prometa nije moguće obraditi.',
    'client_title' => 'Kupljeni promet',
    'client_amount' => 'Količina prometa',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Status',
    'client_status_queued' => 'U redu — uskoro će biti primijenjeno',
    'client_status_processing' => 'Primjenjuje se',
    'client_status_applied' => 'Primijenjeno na vašu uslugu',
    'client_status_failed' => 'Primjena nije uspjela — obratite se podršci',
    'client_status_cancelled' => 'Otkazano',
    'client_status_unknown' => 'Čeka potvrdu',
    'client_no_record' => 'Za ovu kupnju još nije pronađen zapis o primjeni prometa.',
    'client_note' => 'Ovo je jednokratna kupnja prometa. Ne obnavlja se automatski; kupite novi dodatak za promet ' .
        'kad god trebate više prometa.',
    'cart_error_parent_not_active' => 'Dodaci za promet mogu se kupiti samo za aktivnu uslugu.',
    'terminate_cancelled_note' => 'Otkazano ukidanjem dodatka za promet prije primjene prometa.',
];
