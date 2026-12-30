<?php
/**
 * FlowDS Traffic Addon — Hungarian language strings.
 * Keys must stay identical to lang/english.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Egyszeri forgalomvásárlás aktív FlowDS szolgáltatáshoz. A megvásárolt forgalom sorba kerül, és ' .
        'a FlowDS cron sora alkalmazza; soha nem alkalmazzuk közvetlenül a pénztárnál.',
    'config_traffic_amount' => 'Forgalom mennyisége (GB)',
    'config_traffic_amount_description' => 'Adjon meg pozitív számot (tizedesjegyek megengedettek, például 500 vagy ' .
        '1,5). Mennyi forgalmat ad hozzá ennek a kiegészítőnek egy vásárlása, gigabájtban; a megvásárolt mennyiség ' .
        'megszorozza. Állítsa ennek a kiegészítőnek az ártípusát Egyszerire, az aktiválását pedig fizetés után ' .
        'automatikusra: az egyszeri kiegészítő nem újítható meg, nincs következő esedékességi dátuma, és ez a modul ' .
        'soha nem újítja meg. Forgalmat csak aktív szolgáltatáshoz lehet vásárolni.',
    'error_addon_not_found' => 'A FlowDS forgalmi kiegészítő példánya nem található.',
    'error_parent_not_found' => 'Ennek a forgalmi kiegészítőnek a szülőszolgáltatása nem található.',
    'error_parent_not_active' => 'Forgalmat csak aktív szolgáltatáshoz lehet vásárolni. A szülőszolgáltatás nem aktív.',
    'error_user_not_found' => 'Ennek a forgalmi kiegészítőnek a tulajdonosa nem határozható meg.',
    'error_invalid_traffic_amount' => 'Ennek a kiegészítőnek a forgalmi mennyisége nincs beállítva. Nyissa meg a ' .
        'kiegészítő terméket, lépjen a Modulbeállítások fülére, adja meg a Forgalom mennyiségét (GB), mentse, és ' .
        'próbálja újra.',
    'error_invalid_quantity' => 'Ennek a forgalmi kiegészítőnek a mennyisége nem pozitív szám.',
    'error_enqueue_failed' => 'A forgalomvásárlást nem sikerült sorba állítani. Kérjük, ellenőrizze a FlowDS ' .
        'kiegészítő modul beállításait, és próbálja újra.',
    'error_generic' => 'A forgalomvásárlást nem sikerült feldolgozni.',
    'client_title' => 'Megvásárolt forgalom',
    'client_amount' => 'Forgalom mennyisége',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Állapot',
    'client_status_queued' => 'Sorban áll — hamarosan alkalmazásra kerül',
    'client_status_processing' => 'Alkalmazás alatt',
    'client_status_applied' => 'Alkalmazva a szolgáltatására',
    'client_status_failed' => 'Az alkalmazás sikertelen — kérjük, vegye fel a kapcsolatot az ügyfélszolgálattal',
    'client_status_cancelled' => 'Törölve',
    'client_status_unknown' => 'Megerősítésre vár',
    'client_no_record' => 'Ehhez a vásárláshoz még nem található forgalomalkalmazási rekord.',
    'client_note' => 'Ez egyszeri forgalomvásárlás. Nem újul meg automatikusan; vásároljon új forgalmi kiegészítőt, ' .
        'valahányszor több forgalomra van szüksége.',
    'cart_error_parent_not_active' => 'Forgalmi kiegészítőket csak aktív szolgáltatáshoz lehet vásárolni.',
    'terminate_cancelled_note' => 'A forgalmi kiegészítő megszüntetése törölte, mielőtt a forgalmat alkalmazták volna.',
];
