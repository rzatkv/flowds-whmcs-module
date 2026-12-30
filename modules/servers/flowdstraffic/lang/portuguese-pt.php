<?php
/**
 * FlowDS Traffic Addon — European Portuguese language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in every language file.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'Complemento de tráfego FlowDS',
    'description' => 'Compra de tráfego de pagamento único para um serviço FlowDS ativo. O tráfego comprado entra na ' .
        'fila e é aplicado pela fila do cron do FlowDS; nunca é aplicado diretamente na finalização da compra.',
    'config_traffic_amount' => 'Quantidade de tráfego (GB)',
    'config_traffic_amount_description' => 'Introduza um número positivo (decimais permitidos, por exemplo 500 ou ' .
        '1.5). Quanto tráfego uma compra deste complemento adiciona, em gigabytes; a quantidade comprada multiplica ' .
        'esse valor. Defina o tipo de preço deste complemento como Pagamento único e a ativação dele como automática ' .
        'após o pagamento: um complemento de pagamento único não é renovável, não tem próxima data de vencimento e ' .
        'este módulo nunca o renova. O tráfego só pode ser comprado para um serviço Ativo.',
    'error_addon_not_found' => 'Não foi possível encontrar a instância do complemento de tráfego FlowDS.',
    'error_parent_not_found' => 'Não foi possível encontrar o serviço principal deste complemento de tráfego.',
    'error_parent_not_active' => 'O tráfego só pode ser comprado para um serviço ativo. O serviço principal não está ' .
        'ativo.',
    'error_user_not_found' => 'Não foi possível determinar o proprietário deste complemento de tráfego.',
    'error_invalid_traffic_amount' => 'A quantidade de tráfego deste complemento não está definida. Abra o produto ' .
        'complementar, aceda ao separador Definições do módulo dele, introduza a Quantidade de tráfego (GB), guarde ' .
        'e tente novamente.',
    'error_invalid_quantity' => 'A quantidade deste complemento de tráfego não é um número positivo.',
    'error_enqueue_failed' => 'A compra de tráfego não pôde entrar na fila. Verifique as definições do módulo ' .
        'complementar do FlowDS e tente novamente.',
    'error_generic' => 'A compra de tráfego não pôde ser processada.',
    'client_title' => 'Tráfego comprado',
    'client_amount' => 'Quantidade de tráfego',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Estado',
    'client_status_queued' => 'Na fila — será aplicado em breve',
    'client_status_processing' => 'A ser aplicado',
    'client_status_applied' => 'Aplicado ao seu serviço',
    'client_status_failed' => 'A aplicação falhou — contacte o suporte',
    'client_status_cancelled' => 'Cancelado',
    'client_status_unknown' => 'A aguardar confirmação',
    'client_no_record' => 'Ainda não foi encontrado nenhum registo de aplicação de tráfego para esta compra.',
    'client_note' => 'Esta é uma compra de tráfego de pagamento único. Não se renova automaticamente; compre um novo ' .
        'complemento de tráfego sempre que precisar de mais tráfego.',
    'cart_error_parent_not_active' => 'Os complementos de tráfego só podem ser comprados para um serviço ativo.',
    'terminate_cancelled_note' => 'Cancelado pela terminação do complemento de tráfego antes de o tráfego ser ' .
        'aplicado.',
];
