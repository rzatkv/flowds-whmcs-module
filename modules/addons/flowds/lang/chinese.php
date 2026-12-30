<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'FlowDS 管理',
    'tab_dashboard' => '仪表盘',
    'tab_customers' => '客户',
    'tab_services' => '服务',
    'tab_settings' => '设置',
    'tab_purchases' => '购买记录',
    'tab_about' => '关于我们',
    'about_title' => '关于 FlowDS',
    'about_body' => 'FlowDS 专为独立服务器和托管服务器的流量计算、监控与销售而打造。本 WHMCS 模块将 WHMCS 与 FlowDS 连接起来：实时仪表盘、客户、服务、流量购买和产品字段设置，提供波斯语' .
        '和英语界面。',
    'about_tagline' => '独立服务器流量管理，与 WHMCS 相连',
    'about_card1_title' => '实时流量监控',
    'about_card1_body' => '独立服务器流量按字节精确计量，绝不四舍五入，并在 WHMCS 中实时显示。',
    'about_card2_title' => '持续计数',
    'about_card2_body' => '用量安全地持续累积在数据库中，因此中断或原始文件被删除永远不会丢失客户的计数器。',
    'about_card3_title' => '与 WHMCS 完整集成',
    'about_card3_body' => '仪表盘、客户、服务、流量购买、警报和产品设置，提供波斯语和英语界面。',
    'about_foot' => '为精确的流量核算而打造：每个字节都被计数，每个客户计数器都安全无虞。',
    'about_credit' => '由 Reza Karimi 用 ❤️ 设计开发',
    'tab_help' => '帮助',
    'card_active_services' => '活跃服务',
    'card_purchased' => '已购买流量',
    'card_used' => '已用流量',
    'card_total_customers' => '客户总数',
    'card_total_services' => '服务总数',
    'card_pending_queue' => '队列中待处理',
    'chart_title' => '已购流量与已用流量图表',
    'col_customer' => '客户',
    'col_name' => '名称',
    'col_services' => '服务',
    'col_actions' => '操作',
    'col_service' => '服务',
    'col_server' => '服务器',
    'col_status' => '状态',
    'col_used' => '已用',
    'col_remaining' => '剩余',
    'col_percent' => '使用百分比',
    'col_date' => '日期',
    'col_amount' => '数量',
    'col_state' => '应用状态',
    'col_product' => '产品',
    'btn_view' => '查看',
    'btn_client_profile' => '客户资料',
    'btn_view_service' => '查看服务',
    'btn_add_fields' => '添加自定义字段',
    'btn_refresh_options' => '刷新选项',
    'btn_process_queue' => '处理队列',
    'btn_save' => '保存',
    'btn_cancel' => '取消',
    'btn_close' => '关闭',
    'btn_search' => '搜索',
    'btn_filter' => '筛选',
    'btn_reset' => '重置',
    'btn_retry' => '重试',
    'settings_api_status' => 'API 连接状态',
    'settings_connected' => '已连接',
    'settings_not_connected' => '未连接',
    'settings_base_url' => 'API 基础 URL',
    'settings_refresh' => '刷新',
    'settings_group' => '产品组',
    'settings_products' => '产品',
    'settings_queue' => '处理队列',
    'settings_api_key' => 'API 密钥',
    'settings_select_group' => '选择产品组',
    'settings_select_products' => '选择产品',
    'settings_refresh_interval' => '自动刷新间隔',
    'settings_queue_status' => '队列状态',
    'settings_phone_field' => '手机号码字段',
    'settings_phone_field_note' => '在 FlowDS 中创建客户时，客户的电话号码从此字段读取：默认字段或客户自定义字段之一。',
    'phone_field_default' => '默认手机号码字段',
    'filter_applied' => '已应用',
    'filter_not_applied' => '未应用',
    'filter_oldest' => '最早优先',
    'filter_newest' => '最新优先',
    'filter_all' => '全部',
    'filter_search_placeholder' => '搜索…',
    'state_applied' => '已应用',
    'state_pending' => '待处理',
    'state_processing' => '处理中',
    'state_done' => '已完成',
    'state_failed' => '失败',
    'status_active' => '活跃',
    'status_suspended' => '已暂停',
    'status_terminated' => '已终止',
    'status_pending' => '待处理',
    'status_cancelled' => '已取消',
    'help_title' => '安装与使用指南',
    'help_install_title' => '第 1 步 — 安装文件',
    'help_install_body' => '1) 将发布 zip 解压到 WHMCS 根目录，保持文件夹结构完全不变。2) 这会在 modules/ 下安装三个模块（FlowDS 附加模块，以及 FlowDS 和 ' .
        'FlowDS Traffic Addon 服务器模块），外加 hooks 文件 includes/hooks/flowds.php。hooks 放在那里是因为某些 WHMCS 安装会忽略放在模块文件夹内的 ' .
        'hooks——请勿移动或重命名该文件。3) 从旧副本升级：如果 modules/addons/flowds/hooks.php 仍然存在，请将其删除，以免 hooks 被重复注册。',
    'help_activation_title' => '第 2 步 — 激活附加模块并连接到 FlowDS',
    'help_activation_body' => '1) 在 WHMCS 管理后台进入配置、系统设置、附加模块。2) 激活 FlowDS，然后点击配置。3) 输入 API 基础 URL（例如 ' .
        'https://panel.example.com/api/v1/）、FlowDS 面板中的 API 密钥、管理后台刷新间隔（分钟，默认 2）以及模块语言（波斯语或英语）。4) 分配可以打开此模块的管理员角色。5) ' .
        '保存。API 密钥保存在附加模块设置中，永远不会显示在管理面板、客户区或日志中。',
    'help_settings_check_title' => '第 3 步 — 检查连接和电话字段（设置选项卡）',
    'help_settings_check_body' => '1) 打开附加模块、FlowDS、设置选项卡。2) API 连接状态框必须显示已连接，并显示您的基础 URL、API 密钥状态、刷新间隔和语言。如果显示未连接，请先' .
        '在第 2 步修正基础 URL 或 API 密钥——在此变为绿色之前，其他一切都无法工作。3) 在手机号码字段框中，选择在 FlowDS 中创建客户时从何处读取客户电话号码：默认手机号码字段，或客户自定义字段之一。选择' .
        '会立即保存。',
    'help_fields_title' => '第 4 步 — 产品组和九个服务字段',
    'help_fields_body' => '1) 仍在设置选项卡中，在产品框中选择您的独立服务器产品组。其产品会连同自定义字段状态一起列出。2) 对每个产品点击添加字段。这会创建服务所需的九个仅管理员可见的字段：' .
        'Server Name、Interface Type、Interface Name、Bandwidth Mbps、Monthly Traffic GB、Traffic Calc、Device、Monitor 和 ' .
        'IP Addresses。3) 对组中的每个产品重复此操作，每次创建新的独立服务器产品时也要重复。每个产品旁边的徽章显示其字段是否存在。添加字段和刷新设备/监控按钮仅对模块设置中模块已为 FlowDS 的产品启用（' .
        '第 6 步）；对任何其他产品，它们保持禁用并显示提示，因为管理员必须先在该产品的模块设置中选择 FlowDS 模块。',
    'help_refresh_title' => '第 5 步 — 刷新设备和监控选项',
    'help_refresh_body' => '每个服务上的 Device 和 Monitor 下拉列表从 FlowDS API 填充。每当在 FlowDS 中添加或重命名设备或监控时：1) 打开附加模块、FlowDS、设置，' .
        '选择产品组。2) 点击为整个组刷新设备/监控以一次更新所有产品，或使用单个产品行上的刷新设备/监控按钮。3) 新选项随后会出现在该产品服务的 Device 和 Monitor 字段中。选项仅通过此按钮刷新，不会实时刷' .
        '新。',
    'help_product_module_title' => '第 6 步 — 产品模块设置（手动设置）',
    'help_product_module_body' => '对每个独立服务器产品：1) 编辑产品并打开其模块设置选项卡。2) 将模块设置为 FlowDS。3) 将自动设置设为不要自动设置此产品。这是必需的：每个新服务都必须保' .
        '持待处理状态，直到管理员填写其九个字段并点击创建（第 9 步），这样就不会在 FlowDS 中以空值或错误值创建服务。4) 保存产品。',
    'help_traffic_addon_title' => '第 7 步 — 创建流量附加组件并设置其数量',
    'help_traffic_addon_body' => '1) 进入配置、产品附加组件，创建一个新附加组件。2) 将其类型设置为独立产品，定价/付款类型设置为一次性。一次性附加组件不能续订，也没有下次到期日。3) 将适用产品' .
        '仅设置为您的独立服务器产品。4) 打开附加组件产品的模块设置选项卡，将模块设置为 FlowDS Traffic Addon，并在 Traffic Amount (GB) 字段中输入购买一次此附加组件增加多少流量，以千' .
        '兆字节为单位，为正数（允许小数，例如 500 或 1.5）。此字段是设置数量的唯一位置——附加组件没有自定义字段，请勿创建。购买数量会乘以此数量。5) 将附加组件激活设置为付款后自动激活，这样已付款的购买会立即激活，' .
        '永远不会等待手动批准。6) 保存。对您销售的每个流量套餐重复此操作（例如 500 GB 和 2 TB 附加组件——2 TB 的输入 2000，数量始终以 GB 输入；显示值会自动缩放，因此 3000 GB 显示为 ' .
        '3 TB），每个套餐在其自己的模块设置选项卡中设置自己的数量。流量附加组件只能为活跃服务购买；结账、激活和队列都会强制执行这一点。7) 每次流量购买都带有一个与其 WHMCS 附加组件订单绑定的稳定幂等键，每次交付尝' .
        '试都发送相同的键：如果请求在 FlowDS 已应用流量后超时，重试会被识别为同一笔购买，流量永远不会被添加两次。',
    'help_cron_title' => '第 8 步 — WHMCS cron（每 5 分钟）和购买队列',
    'help_cron_body' => '1) 确保 WHMCS 系统 cron 每 5 分钟运行一次（配置、系统设置、自动化设置显示 cron 命令；如果尚未运行，请在服务器上安排它）。2) 已付款的流量购买不会在结账时发送' .
        '到 FlowDS：它们进入队列，由 cron 逐一交付，这样 FlowDS API 永远不会被淹没。3) 在设置选项卡中，处理队列框显示待处理、处理中、已完成和失败的数量以及上次处理时间。4) 要立即交付等待中的购' .
        '买，点击该框中的处理队列。5) 购买记录选项卡列出每次流量购买及其是否已应用。',
    'help_lifecycle_title' => '第 9 步 — 服务生命周期：待处理、创建、续订、暂停、终止',
    'help_lifecycle_body' => '1) 当客户订购独立服务器时，服务保持待处理状态（第 6 步）。2) 在 WHMCS 管理后台打开服务并填写全部九个字段：Server Name、Interface ' .
        'Type、Interface Name、Bandwidth Mbps、Monthly Traffic GB、Traffic Calc、Device、Monitor 和 IP Addresses。3) 点击创建。先在 ' .
        'FlowDS 中检查客户，缺失时自动创建（电话号码来自第 3 步选择的字段）；然后创建服务。客户代码是 WHMCS 用户 id，服务代码是 WHMCS 服务 id——没有前缀。4) 续订遵循 WHMCS 注册日期和下' .
        '次到期日；流量重置模式在每个产品的模块设置中选择（按账单、贾拉利月或无）。5) 暂停在 FlowDS 中阻止服务，取消暂停解除阻止，终止则在 FlowDS 中结束它。',
    'help_client_title' => '第 10 步 — 客户区和日常使用',
    'help_client_body' => '在客户区，客户可以看到其服务的已购、已用和剩余流量、使用图表及其流量购买记录，并可以为同一服务购买流量附加组件（仅限活跃服务）。在管理模块中，仪表盘显示总体统计和流量图表，客户选项' .
        '卡仅列出同时存在于 WHMCS 和 FlowDS 中的客户，服务选项卡同样仅列出同时存在于 WHMCS 和 FlowDS 中的服务，并显示每个服务的用量和剩余流量，购买记录跟踪每次流量购买及其应用状态。管理选项卡按' .
        '第 2 步设置的间隔自动刷新。当管理员在 WHMCS 中编辑服务的下次到期日（nextduedate）时，FlowDS 中的周期结束日期（ends_at）会在同一时刻被修正，使双方始终一致；同步是自动的，' .
        'FlowDS 失败仅写入 WHMCS 活动日志，永远不会破坏服务保存。',
    'help_calc_title' => '流量如何计算',
    'help_calc_body' => '计数基于原始字节，绝不四舍五入：设备报告的每个字节都按原样精确添加。单位为十进制，数字显示在单位之前，例如 100 GB 和 3 TB，其中 1000 GB 等于 1 TB。服务的总配' .
        '额是其每月配额加上任何已购买的流量附加组件数量。剩余流量等于总配额减去已用流量。所有计数和计算都在 FlowDS 内部进行；本模块仅显示 FlowDS 报告的数字，绝不重新计算或四舍五入。',
    'help_troubleshooting_title' => '故障排除',
    'help_troubleshooting_body' => 'API 未连接：检查基础 URL（必须以 /api/v1/ 结尾）、API 密钥及其权限，然后重新检查设置选项卡状态框。产品缺少字段：在设置选项卡选择其产品组并为' .
        '该产品点击添加字段（第 4 步）；如果该按钮被禁用，说明尚未为该产品选择 FlowDS 模块——先在产品模块设置中选择它（第 6 步）。Device 或 Monitor 列表为空：确认连接为绿色，然后点击为该组刷新设' .
        '备/监控（第 5 步）；如果仍为空，说明该设备或监控在 FlowDS 中尚不存在。流量购买未应用：在购买记录选项卡检查购买，在设置选项卡检查队列计数，确认 WHMCS cron 每 5 分钟运行，并点击处理队列立即交' .
        '付；同时确认附加组件产品的模块设置 Traffic Amount (GB) 已填写（第 7 步）——没有它，购买无法入队。父服务未活跃：流量只能为活跃服务购买，因此先激活或取消暂停服务，然后让客户重新购买。',
    'msg_error' => '发生错误，请重试。',
    'msg_success' => '操作已成功完成。',
    'msg_api_error' => 'FlowDS 响应无效。',
    'msg_api_unreachable' => '无法连接到 FlowDS。请检查基础 URL 和 API 密钥。',
    'msg_no_products' => '未找到此组的产品。',
    'msg_fields_added' => '自定义字段已成功添加。',
    'fields_exist' => '字段已添加',
    'fields_missing' => '尚无字段',
    'msg_fields_exist' => '此产品的自定义字段已存在。',
    'msg_options_refreshed' => '选项已成功刷新。',
    'msg_options_empty' => '警告：API 未返回任何设备或任何监控，因此该下拉列表保持为空。请检查 API 密钥权限（设备/监控读取）以及 FlowDS 中是否存在设备/监控。',
    'msg_invalid_token' => '安全令牌无效。请重新加载模块页面并重试。',
    'msg_queue_processed' => '队列已成功处理。',
    'msg_settings_saved' => '设置已成功保存。',
    'msg_module_not_selected' => '尚未为此产品选择 FlowDS 模块；管理员必须先在产品模块设置中选择 FlowDS 模块。',
    'msg_phone_field_saved' => '电话字段选择已保存。',
    'msg_invalid_request' => '请求无效。',
    'msg_permission_denied' => '您没有执行此操作的权限。',
    'msg_loading_error' => '加载数据失败。',
    'btn_save' => '保存',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => '加载中…',
    'no_data' => '没有可显示的数据。',
    'last_refresh' => '上次刷新',
    'refresh_every' => '自动刷新间隔为每',
    'minutes' => '分钟',
    'pager_prev' => '上一页',
    'pager_next' => '下一页',
    'pager_per_page' => '每页行数',
    'pager_all' => '全部',
    'pager_showing' => '显示第 {from}–{to} 条，共 {total} 条',
    'total' => '总计',
);
