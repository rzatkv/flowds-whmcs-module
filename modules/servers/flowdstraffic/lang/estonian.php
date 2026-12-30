<?php
/**
 * FlowDS Traffic Addon — Estonian language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in all language files.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Ühekordne andmemahu ost aktiivsele FlowDS teenusele. Ostetud andmemaht pannakse ' .
        'järjekorda ja rakendatakse FlowDS cron-järjekorra kaudu; tellimuse vormistamisel seda kunagi ' .
        'otse ei rakendata.',

    'config_traffic_amount' => 'Andmemaht (GB)',
    'config_traffic_amount_description' => 'Sisestage positiivne arv (kümnendkohad on lubatud, näiteks ' .
        '500 või 1.5). Kui palju andmemahtu üks selle lisateenuse ost lisab, gigabaitides; ostetud kogus ' .
        'korrutab selle väärtuse. Määrake lisateenuse hinnatüübiks „Ühekordne“ (One Time) ja aktiveerimine ' .
        'automaatseks pärast makset: ühekordset lisateenust ei saa pikendada, sellel ei ole järgmise ' .
        'makse kuupäeva ja see moodul ei pikenda seda kunagi. Andmemahtu saab osta ainult aktiivsele ' .
        'teenusele.',

    'error_addon_not_found' => 'FlowDS andmemahu lisateenuse eksemplari ei leitud.',
    'error_parent_not_found' => 'Selle andmemahu lisateenuse põhiteenust ei leitud.',
    'error_parent_not_active' => 'Andmemahtu saab osta ainult aktiivsele teenusele. Põhiteenus ei ole ' .
        'aktiivne.',
    'error_user_not_found' => 'Selle andmemahu lisateenuse omanikku ei õnnestunud kindlaks teha.',
    'error_invalid_traffic_amount' => 'Selle lisateenuse andmemaht ei ole määratud. Avage lisateenuse ' .
        'toode, minge vahekaardile „Mooduli seaded“, sisestage andmemaht (GB), salvestage ja proovige ' .
        'uuesti.',
    'error_invalid_quantity' => 'Selle andmemahu lisateenuse kogus ei ole positiivne arv.',
    'error_enqueue_failed' => 'Andmemahu ostu ei õnnestunud järjekorda panna. Kontrollige FlowDS ' .
        'lisamooduli seadeid ja proovige uuesti.',
    'error_generic' => 'Andmemahu ostu ei õnnestunud töödelda.',

    'client_title' => 'Ostetud andmemaht',
    'client_amount' => 'Andmemaht',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Olek',
    'client_status_queued' => 'Järjekorras — rakendatakse peagi',
    'client_status_processing' => 'Rakendamisel',
    'client_status_applied' => 'Teie teenusele rakendatud',
    'client_status_failed' => 'Rakendamine ebaõnnestus — võtke ühendust toega',
    'client_status_cancelled' => 'Tühistatud',
    'client_status_unknown' => 'Ootab kinnitust',
    'client_no_record' => 'Selle ostu andmemahu rakendamise kirjet ei ole veel leitud.',
    'client_note' => 'See on ühekordne andmemahu ost. See ei pikene automaatselt; ostke uus andmemahu ' .
        'lisateenus iga kord, kui vajate rohkem andmemahtu.',

    'cart_error_parent_not_active' => 'Andmemahu lisateenuseid saab osta ainult aktiivsele teenusele.',
    'terminate_cancelled_note' => 'Tühistatud andmemahu lisateenuse lõpetamisel enne andmemahu rakendamist.',
];
