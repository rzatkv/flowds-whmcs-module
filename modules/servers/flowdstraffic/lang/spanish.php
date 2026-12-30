<?php
/**
 * FlowDS Traffic Addon — Spanish language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical to lang/farsi.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'Complemento de tráfico de FlowDS',
    'description' => 'Compra única de tráfico para un servicio FlowDS activo. El tráfico comprado se pone en cola ' .
        'y lo aplica la cola cron de FlowDS; nunca se aplica directamente al finalizar la compra.',

    'config_traffic_amount' => 'Cantidad de tráfico (GB)',
    'config_traffic_amount_description' => 'Introduzca un número positivo (se permiten decimales, por ejemplo ' .
        '500 o 1.5). Cuánto tráfico añade una compra de este complemento, en gigabytes; la cantidad comprada lo ' .
        'multiplica. Configure el tipo de precio de este complemento como Único y su activación como automática ' .
        'tras el pago: un complemento único no es renovable, no tiene fecha de vencimiento siguiente y este módulo ' .
        'nunca lo renueva. El tráfico solo puede comprarse para un servicio Activo.',

    'error_addon_not_found' => 'No se pudo encontrar la instancia del complemento de tráfico de FlowDS.',
    'error_parent_not_found' => 'No se pudo encontrar el servicio principal de este complemento de tráfico.',
    'error_parent_not_active' => 'El tráfico solo puede comprarse para un servicio activo. El servicio ' .
        'principal no está activo.',
    'error_user_not_found' => 'No se pudo determinar el propietario de este complemento de tráfico.',
    'error_invalid_traffic_amount' => 'La cantidad de tráfico de este complemento no está configurada. Abra el ' .
        'producto del complemento, vaya a su pestaña Ajustes del módulo, introduzca la Cantidad de tráfico (GB), ' .
        'guarde e inténtelo de nuevo.',
    'error_invalid_quantity' => 'La cantidad de este complemento de tráfico no es un número positivo.',
    'error_enqueue_failed' => 'La compra de tráfico no se pudo poner en cola. Compruebe los ajustes del módulo ' .
        'complemento de FlowDS e inténtelo de nuevo.',
    'error_generic' => 'La compra de tráfico no se pudo procesar.',

    'client_title' => 'Tráfico comprado',
    'client_amount' => 'Cantidad de tráfico',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Estado',
    'client_status_queued' => 'En cola — se aplicará en breve',
    'client_status_processing' => 'Aplicándose',
    'client_status_applied' => 'Aplicado a su servicio',
    'client_status_failed' => 'Error al aplicarlo — póngase en contacto con soporte',
    'client_status_cancelled' => 'Cancelado',
    'client_status_unknown' => 'Confirmación pendiente',
    'client_no_record' => 'Aún no se ha encontrado ningún registro de aplicación de tráfico para esta compra.',
    'client_note' => 'Esta es una compra única de tráfico. No se renueva automáticamente; compre un nuevo ' .
        'complemento de tráfico siempre que necesite más tráfico.',

    'cart_error_parent_not_active' => 'Los complementos de tráfico solo pueden comprarse para un servicio activo.',
    'terminate_cancelled_note' => 'Cancelado por la terminación del complemento de tráfico antes de aplicar ' .
        'el tráfico.',
];
