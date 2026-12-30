<?php
/**
 * FlowDS Traffic Addon — Catalan language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in every language file.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'Complement de trànsit FlowDS',
    'description' => 'Compra de trànsit de pagament únic per a un servei FlowDS actiu. El trànsit comprat es posa a ' .
        'la cua i l\'aplica la cua del cron de FlowDS; mai no s\'aplica directament en finalitzar la compra.',
    'config_traffic_amount' => 'Quantitat de trànsit (GB)',
    'config_traffic_amount_description' => 'Introdueix un número positiu (s\'admeten decimals, per exemple 500 o ' .
        '1.5). Quant trànsit afegeix una compra d\'aquest complement, en gigabytes; la quantitat comprada el ' .
        'multiplica. Estableix el tipus de preu d\'aquest complement a Pagament únic i la seva activació com a ' .
        'automàtica després del pagament: un complement de pagament únic no és renovable, no té data de venciment ' .
        'següent i aquest mòdul mai no el renova. El trànsit només es pot comprar per a un servei Actiu.',
    'error_addon_not_found' => 'No s\'ha pogut trobar la instància del complement de trànsit FlowDS.',
    'error_parent_not_found' => 'No s\'ha pogut trobar el servei principal d\'aquest complement de trànsit.',
    'error_parent_not_active' => 'El trànsit només es pot comprar per a un servei actiu. El servei principal no està ' .
        'actiu.',
    'error_user_not_found' => 'No s\'ha pogut determinar el propietari d\'aquest complement de trànsit.',
    'error_invalid_traffic_amount' => 'La quantitat de trànsit d\'aquest complement no està establerta. Obre el ' .
        'producte complementari, ves a la seva pestanya Configuració del mòdul, introdueix la quantitat de trànsit ' .
        '(GB), desa i torna-ho a provar.',
    'error_invalid_quantity' => 'La quantitat d\'aquest complement de trànsit no és un número positiu.',
    'error_enqueue_failed' => 'La compra de trànsit no s\'ha pogut posar a la cua. Comprova la configuració del ' .
        'mòdul complementari de FlowDS i torna-ho a provar.',
    'error_generic' => 'La compra de trànsit no s\'ha pogut processar.',
    'client_title' => 'Trànsit comprat',
    'client_amount' => 'Quantitat de trànsit',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Estat',
    'client_status_queued' => 'A la cua — s\'aplicarà aviat',
    'client_status_processing' => 'S\'està aplicant',
    'client_status_applied' => 'Aplicat al teu servei',
    'client_status_failed' => 'L\'aplicació ha fallat — contacta amb el suport',
    'client_status_cancelled' => 'Cancel·lat',
    'client_status_unknown' => 'Pendent de confirmació',
    'client_no_record' => 'Encara no s\'ha trobat cap registre d\'aplicació de trànsit per a aquesta compra.',
    'client_note' => 'Aquesta és una compra de trànsit de pagament únic. No es renova automàticament; compra un ' .
        'complement de trànsit nou sempre que necessitis més trànsit.',
    'cart_error_parent_not_active' => 'Els complements de trànsit només es poden comprar per a un servei actiu.',
    'terminate_cancelled_note' => 'Cancel·lat per la finalització del complement de trànsit abans que el trànsit ' .
        's\'apliqués.',
];
