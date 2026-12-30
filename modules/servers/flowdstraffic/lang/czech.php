<?php
/**
 * FlowDS Traffic Addon — Czech language strings.
 * Keys must stay identical to lang/english.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Jednorázový nákup provozu pro aktivní službu FlowDS. Zakoupený provoz je zařazen do fronty a ' .
        'aplikován frontou cron FlowDS; nikdy se neaplikuje přímo při objednávce.',
    'config_traffic_amount' => 'Množství provozu (GB)',
    'config_traffic_amount_description' => 'Zadejte kladné číslo (desetinná místa jsou povolena, například 500 nebo ' .
        '1,5). Kolik provozu jeden nákup tohoto doplňku přidá, v gigabajtech; zakoupené množství ho násobí. Typ ceny ' .
        'tohoto doplňku nastavte na Jednorázově a jeho aktivaci na automatickou po zaplacení: jednorázový doplněk ' .
        'nelze obnovit, nemá datum další splatnosti a tento modul ho nikdy neobnovuje. Provoz lze koupit pouze pro ' .
        'aktivní službu.',
    'error_addon_not_found' => 'Instanci doplňku provozu FlowDS se nepodařilo najít.',
    'error_parent_not_found' => 'Nadřazenou službu tohoto doplňku provozu se nepodařilo najít.',
    'error_parent_not_active' => 'Provoz lze zakoupit pouze pro aktivní službu. Nadřazená služba není aktivní.',
    'error_user_not_found' => 'Nepodařilo se určit vlastníka tohoto doplňku provozu.',
    'error_invalid_traffic_amount' => 'Množství provozu pro tento doplněk není nastaveno. Otevřete produkt doplňku, ' .
        'přejděte na jeho kartu Nastavení modulu, zadejte Množství provozu (GB), uložte a zkuste to znovu.',
    'error_invalid_quantity' => 'Množství tohoto doplňku provozu není kladné číslo.',
    'error_enqueue_failed' => 'Nákup provozu se nepodařilo zařadit do fronty. Zkontrolujte prosím nastavení ' .
        'doplňkového modulu FlowDS a zkuste to znovu.',
    'error_generic' => 'Nákup provozu se nepodařilo zpracovat.',
    'client_title' => 'Zakoupený provoz',
    'client_amount' => 'Množství provozu',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Stav',
    'client_status_queued' => 'Ve frontě — bude brzy aplikováno',
    'client_status_processing' => 'Aplikuje se',
    'client_status_applied' => 'Aplikováno na vaši službu',
    'client_status_failed' => 'Aplikace selhala — kontaktujte prosím podporu',
    'client_status_cancelled' => 'Zrušeno',
    'client_status_unknown' => 'Čeká na potvrzení',
    'client_no_record' => 'Pro tento nákup zatím nebyl nalezen žádný záznam o aplikaci provozu.',
    'client_note' => 'Toto je jednorázový nákup provozu. Neobnovuje se automaticky; kdykoli budete potřebovat další ' .
        'provoz, kupte si nový doplněk provozu.',
    'cart_error_parent_not_active' => 'Doplňky provozu lze zakoupit pouze pro aktivní službu.',
    'terminate_cancelled_note' => 'Zrušeno ukončením doplňku provozu před aplikováním provozu.',
];
