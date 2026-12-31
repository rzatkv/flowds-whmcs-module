<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Gestão do fluxo de tráfego de servidores dedicados',
    'tab_dashboard' => 'Painel',
    'tab_customers' => 'Clientes',
    'tab_services' => 'Serviços',
    'tab_settings' => 'Definições',
    'tab_purchases' => 'Compras',
    'tab_about' => 'Sobre nós',
    'about_title' => 'Sobre o FlowDS',
    'about_tagline' => 'Gestão de tráfego de servidores dedicados, ligada ao WHMCS',
    'about_card1_title' => 'Monitorização de tráfego em direto',
    'about_card1_body' => 'O tráfego do servidor dedicado é medido com exatidão, byte a byte, sem qualquer ' .
        'arredondamento, e apresentado em direto no WHMCS.',
    'about_card2_title' => 'Contagem permanente',
    'about_card2_body' => 'A utilização continua a acumular-se em segurança na base de dados, de modo que uma ' .
        'interrupção ou um ficheiro bruto eliminado nunca faz perder o contador de um cliente.',
    'about_card3_title' => 'Integração completa com o WHMCS',
    'about_card3_body' => 'Painel, clientes, serviços, compras de tráfego, alertas e configuração de produtos, em ' .
        'persa e inglês.',
    'about_foot' => 'Feito para uma contabilidade exata do tráfego: cada byte contado, cada contador de cliente ' .
        'seguro.',
    'about_credit' => 'Concebido e desenvolvido com ❤️ por Reza Karimi',
    'tab_help' => 'Ajuda',
    'card_active_services' => 'Serviços ativos',
    'card_purchased' => 'Tráfego comprado',
    'card_used' => 'Tráfego utilizado',
    'card_total_customers' => 'Total de clientes',
    'card_total_services' => 'Total de serviços',
    'card_pending_queue' => 'Pendentes na fila',
    'chart_title' => 'Gráfico de tráfego comprado e utilizado',
    'col_customer' => 'Cliente',
    'col_name' => 'Nome',
    'col_services' => 'Serviços',
    'col_actions' => 'Ações',
    'col_service' => 'Serviço',
    'col_server' => 'Servidor',
    'col_status' => 'Estado',
    'col_used' => 'Utilizado',
    'col_remaining' => 'Restante',
    'col_percent' => 'Percentagem de utilização',
    'col_date' => 'Data',
    'col_amount' => 'Quantidade',
    'col_state' => 'Estado de aplicação',
    'col_product' => 'Produto',
    'btn_view' => 'Ver',
    'btn_client_profile' => 'Perfil do cliente',
    'btn_view_service' => 'Ver serviço',
    'btn_add_fields' => 'Adicionar campos personalizados',
    'btn_refresh_options' => 'Atualizar opções',
    'btn_process_queue' => 'Processar fila',
    'btn_save' => 'Guardar',
    'btn_cancel' => 'Cancelar',
    'btn_close' => 'Fechar',
    'btn_search' => 'Pesquisar',
    'btn_filter' => 'Filtrar',
    'btn_reset' => 'Repor',
    'btn_retry' => 'Tentar novamente',
    'settings_api_status' => 'Estado da ligação à API',
    'settings_connected' => 'Ligado',
    'settings_not_connected' => 'Não ligado',
    'settings_base_url' => 'URL base da API',
    'settings_refresh' => 'Atualizar',
    'settings_group' => 'Grupo de produtos',
    'settings_products' => 'Produtos',
    'settings_queue' => 'Fila de processamento',
    'settings_api_key' => 'Chave da API',
    'settings_select_group' => 'Selecione um grupo de produtos',
    'settings_select_products' => 'Selecione produtos',
    'settings_refresh_interval' => 'Intervalo de atualização automática',
    'settings_queue_status' => 'Estado da fila',
    'settings_phone_field' => 'Campo do telemóvel',
    'settings_phone_field_note' => 'O número de telefone do cliente é lido deste campo quando o cliente é criado no ' .
        'FlowDS: o campo predefinido ou um dos campos personalizados do cliente.',
    'phone_field_default' => 'Campo do telemóvel predefinido',
    'filter_applied' => 'Aplicado',
    'filter_not_applied' => 'Não aplicado',
    'filter_oldest' => 'Mais antigos primeiro',
    'filter_newest' => 'Mais recentes primeiro',
    'filter_all' => 'Todos',
    'filter_search_placeholder' => 'Pesquisar…',
    'state_applied' => 'Aplicado',
    'state_pending' => 'Pendente',
    'state_processing' => 'Em processamento',
    'state_done' => 'Concluído',
    'state_failed' => 'Falhou',
    'status_active' => 'Ativo',
    'status_suspended' => 'Suspenso',
    'status_terminated' => 'Terminado',
    'status_pending' => 'Pendente',
    'status_cancelled' => 'Cancelado',
    'help_title' => 'Guia de instalação e utilização',
    'help_install_title' => 'Passo 1 — Instale os ficheiros',
    'help_install_body' => '1) Extraia o zip da versão na raiz do seu WHMCS, mantendo a estrutura de pastas ' .
        'exatamente como está. 2) Isto instala os três módulos em modules/ (o módulo complementar do FlowDS e os ' .
        'módulos de servidor FlowDS e FlowDS Traffic Addon) mais o ficheiro de hooks includes/hooks/flowds.php. Os ' .
        'hooks vivem ali porque algumas instalações do WHMCS ignoram hooks colocados dentro da pasta de um módulo — ' .
        'não desloque nem mude o nome desse ficheiro. 3) Ao atualizar a partir de uma cópia antiga: se ' .
        'modules/addons/flowds/hooks.php ainda existir, elimine-o para que os hooks não sejam registados duas vezes.',
    'help_activation_title' => 'Passo 2 — Ative o módulo complementar e ligue-se ao FlowDS',
    'help_activation_body' => '1) Na administração do WHMCS, aceda a Configuração, Definições do sistema, Módulos ' .
        'complementares. 2) Ative o FlowDS e clique em Configurar. 3) Introduza o URL base da API (por exemplo ' .
        'https://panel.example.com/api/v1/), a chave da API do seu painel FlowDS, o intervalo de atualização da ' .
        'administração em minutos (predefinição 2) e o idioma do módulo (persa ou inglês). 4) Atribua as funções de ' .
        'administrador que podem abrir este módulo. 5) Guarde. A chave da API fica guardada nas definições do módulo ' .
        'complementar e nunca é apresentada no painel de administração, na área de cliente ou nos registos.',
    'help_settings_check_title' => 'Passo 3 — Verifique a ligação e o campo do telefone (separador Definições)',
    'help_settings_check_body' => '1) Abra Complementos, FlowDS, separador Definições. 2) A caixa Estado da ligação ' .
        'à API tem de apresentar Ligado, com o seu URL base, o estado da chave da API, o intervalo de atualização e ' .
        'o idioma. Se apresentar Não ligado, corrija primeiro o URL base ou a chave da API no Passo 2 — nada mais ' .
        'funciona até isto ficar verde. 3) Na caixa Campo do telemóvel, escolha de onde o número de telefone do ' .
        'cliente é lido quando um cliente é criado no FlowDS: o campo do telemóvel predefinido ou um dos campos ' .
        'personalizados do cliente. A escolha é guardada imediatamente.',
    'help_fields_title' => 'Passo 4 — Grupo de produtos e os nove campos do serviço',
    'help_fields_body' => '1) Ainda no separador Definições, na caixa Produtos, selecione o seu grupo de produtos de ' .
        'servidores dedicados. Os produtos dele são listados com o estado dos campos personalizados. 2) Para cada ' .
        'produto, clique em Adicionar campos. Isto cria os nove campos apenas para administradores de que um serviço ' .
        'precisa: Server Name, Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, ' .
        'Device, Monitor e IP Addresses. 3) Repita para cada produto do grupo, e novamente sempre que criar um novo ' .
        'produto de servidor dedicado. O distintivo ao lado de cada produto mostra se os campos dele existem. Os ' .
        'botões Adicionar campos e Atualizar dispositivos/monitores só estão ativados para produtos cujo módulo nas ' .
        'Definições do módulo já é o FlowDS (Passo 6); para qualquer outro produto, ficam desativados com um aviso, ' .
        'pois um administrador tem primeiro de selecionar o módulo FlowDS nas Definições do módulo desse produto.',
    'help_refresh_title' => 'Passo 5 — Atualize as opções de dispositivo e monitor',
    'help_refresh_body' => 'As listas pendentes Device e Monitor de cada serviço são preenchidas a partir da API do ' .
        'FlowDS. Sempre que um dispositivo ou monitor for adicionado ou mudar de nome no FlowDS: 1) Abra ' .
        'Complementos, FlowDS, Definições e selecione o grupo de produtos. 2) Clique em Atualizar ' .
        'dispositivos/monitores para o grupo inteiro para atualizar todos os produtos de uma vez, ou utilize o botão ' .
        'Atualizar dispositivos/monitores na linha de um único produto. 3) As novas opções passam então a aparecer ' .
        'nos campos Device e Monitor dos serviços desse produto. As opções são atualizadas apenas por este botão, ' .
        'não em direto.',
    'help_product_module_title' => 'Passo 6 — Definições do módulo do produto (configuração manual)',
    'help_product_module_body' => 'Para cada produto de servidor dedicado: 1) Edite o produto e abra o separador ' .
        'Definições do módulo dele. 2) Defina o módulo como FlowDS. 3) Defina a configuração automática como Não ' .
        'configurar automaticamente este produto. Isto é obrigatório: cada novo serviço tem de permanecer Pendente ' .
        'até que um administrador preencha os nove campos dele e clique em Criar (Passo 9), para que nenhum serviço ' .
        'seja criado no FlowDS com valores vazios ou errados. 4) Guarde o produto.',
    'help_traffic_addon_title' => 'Passo 7 — Crie o complemento de tráfego e defina a quantidade dele',
    'help_traffic_addon_body' => '1) Aceda a Configuração, Complementos de produto e crie um novo complemento. 2) ' .
        'Defina o tipo dele como Produto independente e o tipo de preço/pagamento como Pagamento único. Um ' .
        'complemento de pagamento único não pode ser renovado e não tem próxima data de vencimento. 3) Defina ' .
        'Produtos aplicáveis apenas para os seus produtos de servidores dedicados. 4) Abra o separador Definições do ' .
        'módulo do produto complementar, defina o módulo como FlowDS Traffic Addon e, no campo Traffic Amount (GB), ' .
        'introduza quanto tráfego uma compra deste complemento adiciona, em gigabytes, como um número positivo ' .
        '(decimais permitidos, por exemplo 500 ou 1.5). Este campo é o único local onde a quantidade é definida — o ' .
        'complemento não tem campo personalizado, por isso não crie um. A quantidade comprada multiplica essa ' .
        'quantidade. 5) Defina a ativação do complemento como automática após o pagamento, para que uma compra paga ' .
        'seja ativada de imediato e nunca aguarde aprovação manual. 6) Guarde. Repita para cada pacote de tráfego ' .
        'que vende (por exemplo complementos de 500 GB e de 2 TB — introduza 2000 para o de 2 TB; as quantidades são ' .
        'sempre introduzidas em GB; os valores apresentados ajustam-se automaticamente, de modo que 3000 GB aparece ' .
        'como 3 TB), cada um com a sua quantidade no seu próprio separador Definições do módulo. Um complemento de ' .
        'tráfego só pode ser comprado para um serviço Ativo; a finalização da compra, a ativação e a fila impõem ' .
        'isto. 7) Cada compra de tráfego transporta uma chave de idempotência estável ligada à sua encomenda de ' .
        'complemento do WHMCS, e a mesma chave é enviada em cada tentativa de entrega: se um pedido expirar depois ' .
        'de o FlowDS já ter aplicado o tráfego, a nova tentativa é reconhecida como a mesma compra e o tráfego nunca ' .
        'é adicionado duas vezes.',
    'help_cron_title' => 'Passo 8 — Cron do WHMCS (a cada 5 minutos) e a fila de compras',
    'help_cron_body' => '1) Certifique-se de que o cron do sistema do WHMCS corre a cada 5 minutos (Configuração, ' .
        'Definições do sistema, Definições de automatização apresenta o comando do cron; agende-o no servidor se ' .
        'ainda não estiver a correr). 2) As compras de tráfego pagas não são enviadas ao FlowDS na finalização da ' .
        'compra: entram numa fila e o cron entrega-as uma a uma, para que a API do FlowDS nunca seja sobrecarregada. ' .
        '3) No separador Definições, a caixa Fila de processamento apresenta as contagens de pendentes, em ' .
        'processamento, concluídas e falhadas e a hora do último processamento. 4) Para entregar imediatamente as ' .
        'compras em espera, clique em Processar fila nessa caixa. 5) O separador Compras lista cada compra de ' .
        'tráfego e se ela foi aplicada.',
    'help_lifecycle_title' => 'Passo 9 — Ciclo de vida do serviço: Pendente, Criar, renovar, suspender, terminar',
    'help_lifecycle_body' => '1) Quando um cliente encomenda um servidor dedicado, o serviço permanece Pendente ' .
        '(Passo 6). 2) Abra o serviço na administração do WHMCS e preencha os nove campos: Server Name, Interface ' .
        'Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor e IP Addresses. 3) ' .
        'Clique em Criar. O cliente é verificado primeiro no FlowDS e criado automaticamente quando estiver em falta ' .
        '(o número de telefone vem do campo escolhido no Passo 3); depois o serviço é criado. O código do cliente é ' .
        'o id de utilizador do WHMCS e o código do serviço é o id de serviço do WHMCS — sem prefixos. 4) A renovação ' .
        'segue as datas de registo e de próximo vencimento do WHMCS; o modo de reposição do tráfego é escolhido por ' .
        'produto nas Definições do módulo dele (faturação, mensal jalali ou nenhum). 5) Suspender bloqueia o serviço ' .
        'no FlowDS, reativar desbloqueia-o, e terminar encerra-o no FlowDS.',
    'help_client_title' => 'Passo 10 — Área de cliente e utilização diária',
    'help_client_body' => 'Na área de cliente, o cliente vê o tráfego comprado, utilizado e restante do serviço ' .
        'dele, um gráfico de utilização e as compras de tráfego dele, e pode comprar um complemento de tráfego para ' .
        'o mesmo serviço (apenas serviços Ativos). No módulo de administração, o Painel apresenta estatísticas ' .
        'gerais e o gráfico de tráfego, o separador Clientes lista apenas clientes presentes tanto no WHMCS como no ' .
        'FlowDS, o separador Serviços da mesma forma lista apenas serviços presentes tanto no WHMCS como no FlowDS e ' .
        'apresenta a utilização e o tráfego restante por serviço, e Compras acompanha cada compra de tráfego e o seu ' .
        'estado de aplicação. Os separadores de administração atualizam-se automaticamente no intervalo definido no ' .
        'Passo 2. Quando um administrador edita a próxima data de vencimento de um serviço (nextduedate) no WHMCS, a ' .
        'data de fim do período (ends_at) no FlowDS é corrigida no mesmo momento para que os dois lados estejam ' .
        'sempre de acordo; a sincronização é automática e uma falha do FlowDS é apenas escrita no registo de ' .
        'atividades do WHMCS, nunca quebrando a gravação do serviço.',
    'help_calc_title' => 'Como o tráfego é calculado',
    'help_calc_body' => 'A contagem baseia-se em bytes brutos e nunca é arredondada: cada byte que o dispositivo ' .
        'comunica é adicionado exatamente como é. As unidades são decimais e apresentadas com o número antes da ' .
        'unidade, por exemplo 100 GB e 3 TB, onde 1000 GB equivalem a 1 TB. A franquia total de um serviço é a quota ' .
        'mensal dele mais qualquer quantidade de complemento de tráfego comprada. O tráfego restante é a franquia ' .
        'total menos o tráfego utilizado. Toda a contagem e o cálculo acontecem dentro do FlowDS; este módulo apenas ' .
        'apresenta os números que o FlowDS comunica e nunca os recalcula nem arredonda.',
    'help_troubleshooting_title' => 'Resolução de problemas',
    'help_troubleshooting_body' => 'API não ligada: verifique o URL base (tem de terminar com /api/v1/), a chave da ' .
        'API e as permissões dela, e depois verifique novamente a caixa de estado do separador Definições. Campos em ' .
        'falta num produto: selecione o grupo de produtos dele no separador Definições e clique em Adicionar campos ' .
        'para esse produto (Passo 4); se esse botão estiver desativado, o módulo FlowDS ainda não foi selecionado ' .
        'para o produto — selecione-o primeiro nas Definições do módulo do produto (Passo 6). Lista de Device ou ' .
        'Monitor vazia: confirme que a ligação está verde e clique em Atualizar dispositivos/monitores para o grupo ' .
        '(Passo 5); se continuar vazia, o dispositivo ou monitor ainda não existe no FlowDS. Compra de tráfego não ' .
        'aplicada: verifique a compra no separador Compras e as contagens da fila no separador Definições, confirme ' .
        'que o cron do WHMCS corre a cada 5 minutos e clique em Processar fila para a entregar agora; confirme ' .
        'também que o campo Traffic Amount (GB) das Definições do módulo do produto complementar está preenchido ' .
        '(Passo 7) — sem ele, a compra não pode entrar na fila. Serviço principal não ativo: o tráfego só pode ser ' .
        'comprado para um serviço Ativo, por isso ative ou reative primeiro o serviço e depois deixe o cliente ' .
        'comprar novamente.',
    'msg_error' => 'Ocorreu um erro. Tente novamente.',
    'msg_success' => 'A operação foi concluída com sucesso.',
    'msg_api_error' => 'A resposta do FlowDS é inválida.',
    'msg_api_unreachable' => 'Não foi possível ligar ao FlowDS. Verifique o URL base e a chave da API.',
    'msg_no_products' => 'Não foram encontrados produtos para este grupo.',
    'msg_fields_added' => 'Os campos personalizados foram adicionados com sucesso.',
    'fields_exist' => 'Campos adicionados',
    'fields_missing' => 'Ainda sem campos',
    'msg_fields_exist' => 'Os campos personalizados deste produto já existem.',
    'msg_options_refreshed' => 'As opções foram atualizadas com sucesso.',
    'msg_options_empty' => 'Aviso: a API não devolveu nenhum dispositivo ou nenhum monitor, de modo que essa lista ' .
        'pendente permanece vazia. Verifique as permissões da chave da API (leitura de dispositivos/monitores) e se ' .
        'dispositivos/monitores existem no FlowDS.',
    'msg_invalid_token' => 'Token de segurança inválido. Recarregue a página do módulo e tente novamente.',
    'msg_queue_processed' => 'A fila foi processada com sucesso.',
    'msg_settings_saved' => 'As definições foram guardadas com sucesso.',
    'msg_module_not_selected' => 'O módulo FlowDS ainda não foi selecionado para este produto; um administrador tem ' .
        'primeiro de selecionar o módulo FlowDS nas Definições do módulo do produto.',
    'msg_phone_field_saved' => 'A seleção do campo do telefone foi guardada.',
    'msg_invalid_request' => 'O pedido é inválido.',
    'msg_permission_denied' => 'Não tem permissão para realizar esta ação.',
    'msg_loading_error' => 'Falha ao carregar os dados.',
    'btn_save' => 'Guardar',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'A carregar…',
    'no_data' => 'Não há dados para apresentar.',
    'last_refresh' => 'Última atualização',
    'refresh_every' => 'Atualiza automaticamente a cada',
    'minutes' => 'minutos',
    'pager_prev' => 'Anterior',
    'pager_next' => 'Seguinte',
    'pager_per_page' => 'Linhas por página',
    'pager_all' => 'Todas',
    'pager_showing' => 'A apresentar {from}–{to} de {total}',
    'total' => 'Total',

    'export_excel' => 'Exportar para Excel',
    'export_pdf' => 'Exportar para PDF',
    'filter_date_from' => 'Data inicial',
    'filter_date_to' => 'Data final',
    'calendar_month' => 'Mês',
    'calendar_year' => 'Ano',
    'filter_customer' => 'Cliente',
    'filter_service' => 'Serviço',
    'filter_all_customers' => 'Todos os clientes',
    'filter_all_services' => 'Todos os serviços',
    'filter_apply' => 'Aplicar filtro',
    'filter_clear' => 'Limpar',
    'col_email' => 'E-mail do cliente',
    'col_price' => 'Montante',
    'col_purchase_datetime' => 'Data e hora da compra de tráfego',
    'col_traffic_amount' => 'Quantidade de tráfego comprada',
    'report_title' => 'Relatório de compras de tráfego',
    'report_generated' => 'Data de elaboração do relatório',
    'report_period' => 'Período do relatório',
    'report_total_rows' => 'Número de compras',
    'report_total_traffic' => 'Total de tráfego comprado',
    'report_total_amount' => 'Montante total',
    'help_purchases_title' => 'Separador Compras: filtros e exportação para Excel e PDF',
    'help_purchases_body' => 'No separador Compras pode filtrar as compras de tráfego por data inicial e final do ' .
        'calendário jalali e por cliente e serviço nas listas pendentes. Aplique o filtro para restringir a lista ou ' .
        'limpe-o para mostrar tudo novamente. As exportações para Excel e PDF contêm o nome e o e-mail do cliente, o ' .
        'serviço, a data e a hora da compra de tráfego, a quantidade de tráfego comprada e o montante. A exportação ' .
        'segue os filtros que selecionou e o idioma atual do módulo. As exportações em persa e árabe são da direita ' .
        'para a esquerda, com uma fonte persa; todos os outros idiomas são da esquerda para a direita.',
    'help_language_title' => 'Idioma e direção de apresentação',
    'help_language_body' => 'Não existe nenhuma definição de idioma dentro do módulo. Na área de administração, o ' .
        'idioma vem do idioma do administrador do WHMCS e, na área de cliente, do idioma do cliente. As traduções de ' .
        'todos os idiomas do WHMCS são fornecidas como ficheiros na pasta lang/ do módulo. O persa, o árabe e o ' .
        'hebraico são apresentados da direita para a esquerda; os outros idiomas, da esquerda para a direita. As ' .
        'exportações para Excel e PDF seguem o idioma atual.',
    'page_title' => 'Gestão do FlowDS',
    'filter_sort' => 'Ordenar',
    'col_id' => 'ID',
    'language_name' => 'Português',
    'settings_language' => 'Idioma do módulo',
    'btn_view_services' => 'Ver serviços',
    'report_customer_services' => 'Serviços ativos do cliente',
    'filter_all_statuses' => 'Todos os estados',
    'filter_all_devices' => 'Todos os dispositivos',
    'col_service_code' => 'Código do serviço',
);
