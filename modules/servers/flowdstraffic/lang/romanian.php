<?php
/**
 * FlowDS Traffic Addon — Romanian language strings.
 * Keys must stay identical to lang/english.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'Achiziție unică de trafic pentru un serviciu FlowDS activ. Traficul achiziționat este pus în ' .
        'coadă și aplicat de coada cron FlowDS; nu este aplicat niciodată direct la finalizarea comenzii.',
    'config_traffic_amount' => 'Cantitate de trafic (GB)',
    'config_traffic_amount_description' => 'Introduceți un număr pozitiv (zecimalele sunt permise, de exemplu 500 ' .
        'sau 1,5). Cât trafic adaugă o achiziție a acestui supliment, în gigaocteți; cantitatea achiziționată o ' .
        'înmulțește. Setați tipul de preț al acestui supliment la O singură dată și activarea acestuia la automată ' .
        'după plată: un supliment unic nu poate fi reînnoit, nu are dată a următoarei scadențe, iar acest modul nu ' .
        'îl reînnoiește niciodată. Traficul poate fi achiziționat doar pentru un serviciu activ.',
    'error_addon_not_found' => 'Instanța suplimentului de trafic FlowDS nu a putut fi găsită.',
    'error_parent_not_found' => 'Serviciul părinte pentru acest supliment de trafic nu a putut fi găsit.',
    'error_parent_not_active' => 'Traficul poate fi achiziționat doar pentru un serviciu activ. Serviciul părinte nu ' .
        'este activ.',
    'error_user_not_found' => 'Proprietarul acestui supliment de trafic nu a putut fi determinat.',
    'error_invalid_traffic_amount' => 'Cantitatea de trafic pentru acest supliment nu este setată. Deschideți ' .
        'produsul suplimentar, accesați fila sa Setările modulului, introduceți Cantitatea de trafic (GB), salvați ' .
        'și încercați din nou.',
    'error_invalid_quantity' => 'Cantitatea acestui supliment de trafic nu este un număr pozitiv.',
    'error_enqueue_failed' => 'Achiziția de trafic nu a putut fi pusă în coadă. Vă rugăm să verificați setările ' .
        'modulului suplimentar FlowDS și să încercați din nou.',
    'error_generic' => 'Achiziția de trafic nu a putut fi procesată.',
    'client_title' => 'Trafic achiziționat',
    'client_amount' => 'Cantitate de trafic',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Stare',
    'client_status_queued' => 'În coadă — va fi aplicat în curând',
    'client_status_processing' => 'Se aplică',
    'client_status_applied' => 'Aplicat serviciului dumneavoastră',
    'client_status_failed' => 'Aplicarea a eșuat — vă rugăm să contactați asistența',
    'client_status_cancelled' => 'Anulat',
    'client_status_unknown' => 'În așteptarea confirmării',
    'client_no_record' => 'Nu a fost găsit încă nicio înregistrare de aplicare a traficului pentru această achiziție.',
    'client_note' => 'Aceasta este o achiziție unică de trafic. Nu se reînnoiește automat; achiziționați un ' .
        'supliment de trafic nou ori de câte ori aveți nevoie de mai mult trafic.',
    'cart_error_parent_not_active' => 'Suplimentele de trafic pot fi achiziționate doar pentru un serviciu activ.',
    'terminate_cancelled_note' => 'Anulat prin încheierea suplimentului de trafic înainte ca traficul să fie aplicat.',
];
