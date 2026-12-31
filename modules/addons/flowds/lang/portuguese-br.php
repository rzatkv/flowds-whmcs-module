<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Gerenciamento do fluxo de tráfego de servidores dedicados',
    'tab_dashboard' => 'Painel',
    'tab_customers' => 'Clientes',
    'tab_services' => 'Serviços',
    'tab_settings' => 'Configurações',
    'tab_purchases' => 'Compras',
    'tab_about' => 'Sobre nós',
    'about_title' => 'Sobre o FlowDS',
    'about_tagline' => 'Gerenciamento de tráfego de servidores dedicados, conectado ao WHMCS',
    'about_card1_title' => 'Monitoramento de tráfego ao vivo',
    'about_card1_body' => 'O tráfego do servidor dedicado é medido com exatidão, byte a byte, sem nenhum ' .
        'arredondamento, e exibido ao vivo no WHMCS.',
    'about_card2_title' => 'Contagem permanente',
    'about_card2_body' => 'O uso continua se acumulando com segurança no banco de dados, de modo que uma interrupção ' .
        'ou um arquivo bruto excluído nunca faz o contador de um cliente se perder.',
    'about_card3_title' => 'Integração completa com o WHMCS',
    'about_card3_body' => 'Painel, clientes, serviços, compras de tráfego, alertas e configuração de produtos, em ' .
        'persa e inglês.',
    'about_foot' => 'Feito para uma contabilidade exata do tráfego: cada byte contado, cada contador de cliente ' .
        'seguro.',
    'about_credit' => 'Projetado e desenvolvido com ❤️ por Reza Karimi',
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
    'col_status' => 'Status',
    'col_used' => 'Utilizado',
    'col_remaining' => 'Restante',
    'col_percent' => 'Percentual de uso',
    'col_date' => 'Data',
    'col_amount' => 'Quantidade',
    'col_state' => 'Status de aplicação',
    'col_product' => 'Produto',
    'btn_view' => 'Ver',
    'btn_client_profile' => 'Perfil do cliente',
    'btn_view_service' => 'Ver serviço',
    'btn_add_fields' => 'Adicionar campos personalizados',
    'btn_refresh_options' => 'Atualizar opções',
    'btn_process_queue' => 'Processar fila',
    'btn_save' => 'Salvar',
    'btn_cancel' => 'Cancelar',
    'btn_close' => 'Fechar',
    'btn_search' => 'Buscar',
    'btn_filter' => 'Filtrar',
    'btn_reset' => 'Redefinir',
    'btn_retry' => 'Tentar novamente',
    'settings_api_status' => 'Status da conexão com a API',
    'settings_connected' => 'Conectado',
    'settings_not_connected' => 'Não conectado',
    'settings_base_url' => 'URL base da API',
    'settings_refresh' => 'Atualizar',
    'settings_group' => 'Grupo de produtos',
    'settings_products' => 'Produtos',
    'settings_queue' => 'Fila de processamento',
    'settings_api_key' => 'Chave da API',
    'settings_select_group' => 'Selecione um grupo de produtos',
    'settings_select_products' => 'Selecione produtos',
    'settings_refresh_interval' => 'Intervalo de atualização automática',
    'settings_queue_status' => 'Status da fila',
    'settings_phone_field' => 'Campo do telefone celular',
    'settings_phone_field_note' => 'O número de telefone do cliente é lido deste campo quando o cliente é criado no ' .
        'FlowDS: o campo padrão ou um dos campos personalizados do cliente.',
    'phone_field_default' => 'Campo do telefone celular padrão',
    'filter_applied' => 'Aplicado',
    'filter_not_applied' => 'Não aplicado',
    'filter_oldest' => 'Mais antigos primeiro',
    'filter_newest' => 'Mais recentes primeiro',
    'filter_all' => 'Todos',
    'filter_search_placeholder' => 'Buscar…',
    'state_applied' => 'Aplicado',
    'state_pending' => 'Pendente',
    'state_processing' => 'Processando',
    'state_done' => 'Concluído',
    'state_failed' => 'Falhou',
    'status_active' => 'Ativo',
    'status_suspended' => 'Suspenso',
    'status_terminated' => 'Encerrado',
    'status_pending' => 'Pendente',
    'status_cancelled' => 'Cancelado',
    'help_title' => 'Guia de instalação e uso',
    'help_install_title' => 'Passo 1 — Instale os arquivos',
    'help_install_body' => '1) Extraia o zip da versão na raiz do seu WHMCS, mantendo a estrutura de pastas ' .
        'exatamente como está. 2) Isso instala os três módulos em modules/ (o módulo adicional do FlowDS e os ' .
        'módulos de servidor FlowDS e FlowDS Traffic Addon) mais o arquivo de hooks includes/hooks/flowds.php. Os ' .
        'hooks ficam ali porque algumas instalações do WHMCS ignoram hooks colocados dentro da pasta de um módulo — ' .
        'não mova nem renomeie esse arquivo. 3) Ao atualizar de uma cópia antiga: se modules/addons/flowds/hooks.php ' .
        'ainda existir, exclua-o para que os hooks não sejam registrados duas vezes.',
    'help_activation_title' => 'Passo 2 — Ative o módulo adicional e conecte-se ao FlowDS',
    'help_activation_body' => '1) No admin do WHMCS, vá em Configuração, Configurações do sistema, Módulos ' .
        'adicionais. 2) Ative o FlowDS e clique em Configurar. 3) Informe a URL base da API (por exemplo ' .
        'https://panel.example.com/api/v1/), a chave da API do seu painel FlowDS, o intervalo de atualização do ' .
        'admin em minutos (padrão 2) e o idioma do módulo (persa ou inglês). 4) Atribua as funções de administrador ' .
        'que podem abrir este módulo. 5) Salve. A chave da API fica armazenada nas configurações do módulo adicional ' .
        'e nunca é exibida no painel administrativo, na área do cliente ou nos logs.',
    'help_settings_check_title' => 'Passo 3 — Verifique a conexão e o campo do telefone (aba Configurações)',
    'help_settings_check_body' => '1) Abra Adicionais, FlowDS, aba Configurações. 2) A caixa Status da conexão com a ' .
        'API deve mostrar Conectado, com a sua URL base, o status da chave da API, o intervalo de atualização e o ' .
        'idioma. Se mostrar Não conectado, corrija primeiro a URL base ou a chave da API no Passo 2 — nada mais ' .
        'funciona até isso ficar verde. 3) Na caixa Campo do telefone celular, escolha de onde o número de telefone ' .
        'do cliente é lido quando um cliente é criado no FlowDS: o campo do telefone celular padrão ou um dos campos ' .
        'personalizados do cliente. A escolha é salva imediatamente.',
    'help_fields_title' => 'Passo 4 — Grupo de produtos e os nove campos do serviço',
    'help_fields_body' => '1) Ainda na aba Configurações, na caixa Produtos, selecione o seu grupo de produtos de ' .
        'servidores dedicados. Os produtos dele são listados com o status dos campos personalizados. 2) Para cada ' .
        'produto, clique em Adicionar campos. Isso cria os nove campos somente para administradores de que um ' .
        'serviço precisa: Server Name, Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic ' .
        'Calc, Device, Monitor e IP Addresses. 3) Repita para cada produto do grupo, e novamente sempre que criar um ' .
        'novo produto de servidor dedicado. O selo ao lado de cada produto mostra se os campos dele existem. Os ' .
        'botões Adicionar campos e Atualizar dispositivos/monitores só ficam habilitados para produtos cujo módulo ' .
        'em Configurações do módulo já é o FlowDS (Passo 6); para qualquer outro produto, eles ficam desabilitados ' .
        'com um aviso, pois um administrador precisa primeiro selecionar o módulo FlowDS nas Configurações do módulo ' .
        'daquele produto.',
    'help_refresh_title' => 'Passo 5 — Atualize as opções de dispositivo e monitor',
    'help_refresh_body' => 'As listas suspensas Device e Monitor de cada serviço são preenchidas a partir da API do ' .
        'FlowDS. Sempre que um dispositivo ou monitor for adicionado ou renomeado no FlowDS: 1) Abra Adicionais, ' .
        'FlowDS, Configurações e selecione o grupo de produtos. 2) Clique em Atualizar dispositivos/monitores para o ' .
        'grupo inteiro para atualizar todos os produtos de uma vez, ou use o botão Atualizar dispositivos/monitores ' .
        'na linha de um único produto. 3) As novas opções então aparecem nos campos Device e Monitor dos serviços ' .
        'daquele produto. As opções são atualizadas somente por este botão, não ao vivo.',
    'help_product_module_title' => 'Passo 6 — Configurações do módulo do produto (configuração manual)',
    'help_product_module_body' => 'Para cada produto de servidor dedicado: 1) Edite o produto e abra a aba ' .
        'Configurações do módulo dele. 2) Defina o módulo como FlowDS. 3) Defina a configuração automática como Não ' .
        'configurar automaticamente este produto. Isso é obrigatório: cada novo serviço deve permanecer Pendente até ' .
        'que um administrador preencha os nove campos dele e clique em Criar (Passo 9), para que nenhum serviço seja ' .
        'criado no FlowDS com valores vazios ou errados. 4) Salve o produto.',
    'help_traffic_addon_title' => 'Passo 7 — Crie o adicional de tráfego e defina a quantidade dele',
    'help_traffic_addon_body' => '1) Vá em Configuração, Adicionais de produto e crie um novo adicional. 2) Defina o ' .
        'tipo dele como Produto independente e o tipo de preço/pagamento como Pagamento único. Um adicional de ' .
        'pagamento único não pode ser renovado e não tem próxima data de vencimento. 3) Defina Produtos aplicáveis ' .
        'somente para os seus produtos de servidores dedicados. 4) Abra a aba Configurações do módulo do produto ' .
        'adicional, defina o módulo como FlowDS Traffic Addon e, no campo Traffic Amount (GB), informe quanto ' .
        'tráfego uma compra deste adicional adiciona, em gigabytes, como um número positivo (decimais permitidos, ' .
        'por exemplo 500 ou 1.5). Este campo é o único lugar onde a quantidade é definida — o adicional não tem ' .
        'campo personalizado, então não crie um. A quantidade comprada multiplica essa quantidade. 5) Defina a ' .
        'ativação do adicional como automática após o pagamento, para que uma compra paga seja ativada de imediato e ' .
        'nunca aguarde aprovação manual. 6) Salve. Repita para cada pacote de tráfego que você vende (por exemplo ' .
        'adicionais de 500 GB e de 2 TB — informe 2000 para o de 2 TB; as quantidades são sempre informadas em GB; ' .
        'os valores exibidos se ajustam automaticamente, de modo que 3000 GB aparece como 3 TB), cada um com a sua ' .
        'quantidade na sua própria aba Configurações do módulo. Um adicional de tráfego só pode ser comprado para um ' .
        'serviço Ativo; a finalização da compra, a ativação e a fila impõem isso. 7) Cada compra de tráfego carrega ' .
        'uma chave de idempotência estável vinculada ao seu pedido de adicional do WHMCS, e a mesma chave é enviada ' .
        'em cada tentativa de entrega: se uma solicitação expirar depois que o FlowDS já aplicou o tráfego, a nova ' .
        'tentativa é reconhecida como a mesma compra e o tráfego nunca é adicionado duas vezes.',
    'help_cron_title' => 'Passo 8 — Cron do WHMCS (a cada 5 minutos) e a fila de compras',
    'help_cron_body' => '1) Certifique-se de que o cron do sistema do WHMCS roda a cada 5 minutos (Configuração, ' .
        'Configurações do sistema, Configurações de automação mostra o comando do cron; agende-o no servidor se ele ' .
        'ainda não estiver rodando). 2) Compras de tráfego pagas não são enviadas ao FlowDS na finalização da ' .
        'compra: elas entram em uma fila e o cron as entrega uma a uma, para que a API do FlowDS nunca seja ' .
        'sobrecarregada. 3) Na aba Configurações, a caixa Fila de processamento mostra as contagens de pendentes, ' .
        'processando, concluídas e falhas e o horário do último processamento. 4) Para entregar imediatamente as ' .
        'compras em espera, clique em Processar fila nessa caixa. 5) A aba Compras lista cada compra de tráfego e se ' .
        'ela foi aplicada.',
    'help_lifecycle_title' => 'Passo 9 — Ciclo de vida do serviço: Pendente, Criar, renovar, suspender, encerrar',
    'help_lifecycle_body' => '1) Quando um cliente pede um servidor dedicado, o serviço permanece Pendente (Passo ' .
        '6). 2) Abra o serviço no admin do WHMCS e preencha os nove campos: Server Name, Interface Type, Interface ' .
        'Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor e IP Addresses. 3) Clique em Criar. ' .
        'O cliente é verificado primeiro no FlowDS e criado automaticamente quando estiver faltando (o número de ' .
        'telefone vem do campo escolhido no Passo 3); depois o serviço é criado. O código do cliente é o id de ' .
        'usuário do WHMCS e o código do serviço é o id de serviço do WHMCS — sem prefixos. 4) A renovação segue as ' .
        'datas de registro e de próximo vencimento do WHMCS; o modo de redefinição do tráfego é escolhido por ' .
        'produto nas Configurações do módulo dele (faturamento, mensal jalali ou nenhum). 5) Suspender bloqueia o ' .
        'serviço no FlowDS, reativar desbloqueia, e encerrar o finaliza no FlowDS.',
    'help_client_title' => 'Passo 10 — Área do cliente e uso diário',
    'help_client_body' => 'Na área do cliente, o cliente vê o tráfego comprado, utilizado e restante do serviço ' .
        'dele, um gráfico de uso e as compras de tráfego dele, e pode comprar um adicional de tráfego para o mesmo ' .
        'serviço (somente serviços Ativos). No módulo administrativo, o Painel mostra estatísticas gerais e o ' .
        'gráfico de tráfego, a aba Clientes lista somente clientes presentes tanto no WHMCS quanto no FlowDS, a aba ' .
        'Serviços da mesma forma lista somente serviços presentes tanto no WHMCS quanto no FlowDS e mostra o uso e o ' .
        'tráfego restante por serviço, e Compras acompanha cada compra de tráfego e o seu status de aplicação. As ' .
        'abas administrativas se atualizam automaticamente no intervalo definido no Passo 2. Quando um administrador ' .
        'edita a próxima data de vencimento de um serviço (nextduedate) no WHMCS, a data de término do período ' .
        '(ends_at) no FlowDS é corrigida no mesmo momento para que os dois lados sempre concordem; a sincronização é ' .
        'automática e uma falha do FlowDS é apenas gravada no log de atividades do WHMCS, nunca quebrando o ' .
        'salvamento do serviço.',
    'help_calc_title' => 'Como o tráfego é calculado',
    'help_calc_body' => 'A contagem é baseada em bytes brutos e nunca é arredondada: cada byte que o dispositivo ' .
        'informa é adicionado exatamente como é. As unidades são decimais e exibidas com o número antes da unidade, ' .
        'por exemplo 100 GB e 3 TB, onde 1000 GB equivalem a 1 TB. A franquia total de um serviço é a cota mensal ' .
        'dele mais qualquer quantidade de adicional de tráfego comprada. O tráfego restante é a franquia total menos ' .
        'o tráfego utilizado. Toda a contagem e o cálculo acontecem dentro do FlowDS; este módulo apenas exibe os ' .
        'números que o FlowDS informa e nunca os recalcula nem arredonda.',
    'help_troubleshooting_title' => 'Solução de problemas',
    'help_troubleshooting_body' => 'API não conectada: verifique a URL base (ela deve terminar com /api/v1/), a ' .
        'chave da API e as permissões dela, e depois verifique novamente a caixa de status da aba Configurações. ' .
        'Campos faltando em um produto: selecione o grupo de produtos dele na aba Configurações e clique em ' .
        'Adicionar campos para aquele produto (Passo 4); se esse botão estiver desabilitado, o módulo FlowDS ainda ' .
        'não foi selecionado para o produto — selecione-o primeiro nas Configurações do módulo do produto (Passo 6). ' .
        'Lista de Device ou Monitor vazia: confirme que a conexão está verde e clique em Atualizar ' .
        'dispositivos/monitores para o grupo (Passo 5); se continuar vazia, o dispositivo ou monitor ainda não ' .
        'existe no FlowDS. Compra de tráfego não aplicada: verifique a compra na aba Compras e as contagens da fila ' .
        'na aba Configurações, confirme que o cron do WHMCS roda a cada 5 minutos e clique em Processar fila para ' .
        'entregá-la agora; confirme também que o campo Traffic Amount (GB) das Configurações do módulo do produto ' .
        'adicional está preenchido (Passo 7) — sem ele, a compra não pode entrar na fila. Serviço principal não ' .
        'ativo: o tráfego só pode ser comprado para um serviço Ativo, então ative ou reative primeiro o serviço e ' .
        'depois deixe o cliente comprar novamente.',
    'msg_error' => 'Ocorreu um erro. Tente novamente.',
    'msg_success' => 'A operação foi concluída com sucesso.',
    'msg_api_error' => 'A resposta do FlowDS é inválida.',
    'msg_api_unreachable' => 'Não foi possível conectar ao FlowDS. Verifique a URL base e a chave da API.',
    'msg_no_products' => 'Nenhum produto foi encontrado para este grupo.',
    'msg_fields_added' => 'Os campos personalizados foram adicionados com sucesso.',
    'fields_exist' => 'Campos adicionados',
    'fields_missing' => 'Ainda sem campos',
    'msg_fields_exist' => 'Os campos personalizados deste produto já existem.',
    'msg_options_refreshed' => 'As opções foram atualizadas com sucesso.',
    'msg_options_empty' => 'Aviso: a API não retornou nenhum dispositivo ou nenhum monitor, de modo que aquela lista ' .
        'suspensa permanece vazia. Verifique as permissões da chave da API (leitura de dispositivos/monitores) e se ' .
        'dispositivos/monitores existem no FlowDS.',
    'msg_invalid_token' => 'Token de segurança inválido. Recarregue a página do módulo e tente novamente.',
    'msg_queue_processed' => 'A fila foi processada com sucesso.',
    'msg_settings_saved' => 'As configurações foram salvas com sucesso.',
    'msg_module_not_selected' => 'O módulo FlowDS ainda não foi selecionado para este produto; um administrador ' .
        'precisa primeiro selecionar o módulo FlowDS nas Configurações do módulo do produto.',
    'msg_phone_field_saved' => 'A seleção do campo do telefone foi salva.',
    'msg_invalid_request' => 'A solicitação é inválida.',
    'msg_permission_denied' => 'Você não tem permissão para realizar esta ação.',
    'msg_loading_error' => 'Falha ao carregar os dados.',
    'btn_save' => 'Salvar',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Carregando…',
    'no_data' => 'Não há dados para exibir.',
    'last_refresh' => 'Última atualização',
    'refresh_every' => 'Atualiza automaticamente a cada',
    'minutes' => 'minutos',
    'pager_prev' => 'Anterior',
    'pager_next' => 'Próxima',
    'pager_per_page' => 'Linhas por página',
    'pager_all' => 'Todas',
    'pager_showing' => 'Exibindo {from}–{to} de {total}',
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
    'col_price' => 'Valor',
    'col_purchase_datetime' => 'Data e hora da compra de tráfego',
    'col_traffic_amount' => 'Quantidade de tráfego comprada',
    'report_title' => 'Relatório de compras de tráfego',
    'report_generated' => 'Data de geração do relatório',
    'report_period' => 'Período do relatório',
    'report_total_rows' => 'Número de compras',
    'report_total_traffic' => 'Total de tráfego comprado',
    'report_total_amount' => 'Valor total',
    'help_purchases_title' => 'Aba Compras: filtros e exportação para Excel e PDF',
    'help_purchases_body' => 'Na aba Compras, você pode filtrar as compras de tráfego por data inicial e final do ' .
        'calendário jalali e por cliente e serviço nas listas suspensas. Aplique o filtro para restringir a lista ou ' .
        'limpe-o para mostrar tudo novamente. As exportações para Excel e PDF contêm o nome e o e-mail do cliente, o ' .
        'serviço, a data e a hora da compra de tráfego, a quantidade de tráfego comprada e o valor. A exportação ' .
        'segue os filtros selecionados e o idioma atual do módulo. As exportações em persa e árabe são da direita ' .
        'para a esquerda, com uma fonte persa; todos os outros idiomas são da esquerda para a direita.',
    'help_language_title' => 'Idioma e direção de exibição',
    'help_language_body' => 'Não há nenhuma configuração de idioma dentro do módulo. Na área administrativa, o ' .
        'idioma vem do idioma do administrador do WHMCS e, na área do cliente, do idioma do cliente. As traduções de ' .
        'todos os idiomas do WHMCS são fornecidas como arquivos na pasta lang/ do módulo. Persa, árabe e hebraico ' .
        'são exibidos da direita para a esquerda; os outros idiomas, da esquerda para a direita. As exportações para ' .
        'Excel e PDF seguem o idioma atual.',
    'page_title' => 'Gerenciamento do FlowDS',
    'filter_sort' => 'Ordenar',
    'col_id' => 'ID',
    'language_name' => 'Português (Brasil)',
    'settings_language' => 'Idioma do módulo',
    'btn_view_services' => 'Ver serviços',
    'report_customer_services' => 'Serviços ativos do cliente',
    'filter_all_statuses' => 'Todos os status',
    'filter_all_devices' => 'Todos os dispositivos',
    'col_service_code' => 'Código do serviço',
);
