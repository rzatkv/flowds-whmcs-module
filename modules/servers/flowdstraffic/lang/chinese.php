<?php
/**
 * FlowDS Traffic Addon — Chinese (Simplified) language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical in every language file.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS 流量附加组件',
    'description' => '为活跃的 FlowDS 服务一次性购买流量。购买的流量会进入队列，由 FlowDS cron 队列应用；绝不会在结账时直接应用。',
    'config_traffic_amount' => '流量数量 (GB)',
    'config_traffic_amount_description' => '输入一个正数（允许小数，例如 500 或 1.5）。购买一次此附加组件增加多少流量，以千兆字节为单位；购买数量会乘以它。将此附加组件的定价类型设置' .
        '为一次性，激活设置为付款后自动激活：一次性附加组件不可续订，没有下次到期日，本模块也永远不会续订它。流量只能为活跃服务购买。',
    'error_addon_not_found' => '找不到 FlowDS 流量附加组件实例。',
    'error_parent_not_found' => '找不到此流量附加组件的父服务。',
    'error_parent_not_active' => '流量只能为活跃服务购买。父服务未处于活跃状态。',
    'error_user_not_found' => '无法确定此流量附加组件的所有者。',
    'error_invalid_traffic_amount' => '此附加组件的流量数量尚未设置。打开附加组件产品，进入其模块设置选项卡，输入流量数量 (GB)，保存后重试。',
    'error_invalid_quantity' => '此流量附加组件的数量不是正数。',
    'error_enqueue_failed' => '流量购买无法入队。请检查 FlowDS 附加模块设置并重试。',
    'error_generic' => '流量购买无法处理。',
    'client_title' => '已购买流量',
    'client_amount' => '流量数量',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => '状态',
    'client_status_queued' => '已排队 — 将很快应用',
    'client_status_processing' => '正在应用',
    'client_status_applied' => '已应用到您的服务',
    'client_status_failed' => '应用失败 — 请联系支持',
    'client_status_cancelled' => '已取消',
    'client_status_unknown' => '待确认',
    'client_no_record' => '尚未找到此购买的流量应用记录。',
    'client_note' => '这是一次性流量购买，不会自动续订；需要更多流量时请购买新的流量附加组件。',
    'cart_error_parent_not_active' => '流量附加组件只能为活跃服务购买。',
    'terminate_cancelled_note' => '在流量应用前因流量附加组件终止而取消。',
];
