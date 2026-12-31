<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Gestión del flujo de tráfico de servidores dedicados',

    'tab_dashboard' => 'Panel',
    'tab_customers' => 'Clientes',
    'tab_services' => 'Servicios',
    'tab_settings' => 'Ajustes',
    'tab_purchases' => 'Compras',
    'tab_about' => 'Acerca de',
    'about_title' => 'Acerca de FlowDS',
    'about_tagline' => 'Gestión de tráfico de servidores dedicados, conectada a WHMCS',
    'about_card1_title' => 'Supervisión de tráfico en vivo',
    'about_card1_body' => 'El tráfico de los servidores dedicados se mide exactamente, byte a byte, ' .
        'sin ningún redondeo, y se muestra en vivo en WHMCS.',
    'about_card2_title' => 'Contando siempre',
    'about_card2_body' => 'El consumo sigue acumulándose de forma segura en la base de datos, de modo que ' .
        'un hueco o un archivo sin procesar eliminado nunca hace perder el contador de un cliente.',
    'about_card3_title' => 'Integración completa con WHMCS',
    'about_card3_body' => 'Panel, clientes, servicios, compras de tráfico, alertas y ' .
        'configuración de productos, en persa e inglés.',
    'about_foot' => 'Creado para una contabilidad de tráfico exacta: cada byte contado, cada ' .
        'contador de cliente seguro.',
    'about_credit' => 'Diseñado y desarrollado con ❤️ por Reza Karimi',
    'tab_help' => 'Ayuda',

    'card_active_services' => 'Servicios activos',
    'card_purchased' => 'Tráfico comprado',
    'card_used' => 'Tráfico utilizado',
    'card_total_customers' => 'Total de clientes',
    'card_total_services' => 'Total de servicios',
    'card_pending_queue' => 'Pendientes en la cola',

    'chart_title' => 'Gráfico de tráfico comprado frente a utilizado',

    'col_customer' => 'Cliente',
    'col_name' => 'Nombre',
    'col_services' => 'Servicios',
    'col_actions' => 'Acciones',
    'col_service' => 'Servicio',
    'col_server' => 'Servidor',
    'col_status' => 'Estado',
    'col_used' => 'Utilizado',
    'col_remaining' => 'Restante',
    'col_percent' => 'Porcentaje de uso',
    'col_date' => 'Fecha',
    'col_amount' => 'Cantidad',
    'col_state' => 'Estado de aplicación',
    'col_product' => 'Producto',

    'btn_view' => 'Ver',
    'btn_client_profile' => 'Perfil del cliente',
    'btn_view_service' => 'Ver servicio',
    'btn_add_fields' => 'Añadir campos personalizados',
    'btn_refresh_options' => 'Actualizar opciones',
    'btn_process_queue' => 'Procesar cola',
    'btn_save' => 'Guardar',
    'btn_cancel' => 'Cancelar',
    'btn_close' => 'Cerrar',
    'btn_search' => 'Buscar',
    'btn_filter' => 'Filtrar',
    'btn_reset' => 'Restablecer',
    'btn_retry' => 'Reintentar',

    'settings_api_status' => 'Estado de la conexión API',
    'settings_connected' => 'Conectado',
    'settings_not_connected' => 'No conectado',
    'settings_base_url' => 'URL base de la API',
    'settings_refresh' => 'Actualizar',
    'settings_group' => 'Grupo de productos',
    'settings_products' => 'Productos',
    'settings_queue' => 'Cola de procesamiento',
    'settings_api_key' => 'Clave API',
    'settings_select_group' => 'Seleccione un grupo de productos',
    'settings_select_products' => 'Seleccione productos',
    'settings_refresh_interval' => 'Intervalo de actualización automática',
    'settings_queue_status' => 'Estado de la cola',
    'settings_phone_field' => 'Campo de teléfono móvil',
    'settings_phone_field_note' => 'El número de teléfono del cliente se lee de este campo cuando el cliente ' .
        'se crea en FlowDS: el campo predeterminado o uno de los campos personalizados del cliente.',
    'phone_field_default' => 'Campo de teléfono móvil predeterminado',

    'filter_applied' => 'Aplicado',
    'filter_not_applied' => 'No aplicado',
    'filter_oldest' => 'Más antiguos primero',
    'filter_newest' => 'Más recientes primero',
    'filter_all' => 'Todo',
    'filter_search_placeholder' => 'Buscar…',

    'state_applied' => 'Aplicado',
    'state_pending' => 'Pendiente',
    'state_processing' => 'Procesando',
    'state_done' => 'Hecho',
    'state_failed' => 'Fallido',

    'status_active' => 'Activo',
    'status_suspended' => 'Suspendido',
    'status_terminated' => 'Terminado',
    'status_pending' => 'Pendiente',
    'status_cancelled' => 'Cancelado',

    'help_title' => 'Guía de instalación y uso',
    'help_install_title' => 'Paso 1 — Instalar los archivos',
    'help_install_body' => '1) Extraiga el zip de la versión en la raíz de su WHMCS, manteniendo la ' .
        'estructura de carpetas exactamente como está. 2) Esto instala los tres módulos en modules/ (el ' .
        'módulo complemento de FlowDS y los módulos de servidor FlowDS y Complemento de tráfico de FlowDS) ' .
        'más el archivo de hooks includes/hooks/flowds.php. Los hooks están ahí porque algunas instalaciones ' .
        'de WHMCS ignoran los hooks colocados dentro de la carpeta de un módulo: no mueva ni renombre ese ' .
        'archivo. 3) Al actualizar desde una copia anterior: si modules/addons/flowds/hooks.php aún existe, ' .
        'elimínelo para que los hooks no se registren dos veces.',
    'help_activation_title' => 'Paso 2 — Activar el módulo complemento y conectarse a FlowDS',
    'help_activation_body' => '1) En la administración de WHMCS vaya a Configuración, Ajustes del sistema, ' .
        'Módulos complementos. 2) Active FlowDS y luego haga clic en Configurar. 3) Introduzca la URL base de ' .
        'la API (por ejemplo https://panel.example.com/api/v1/), la clave API de su panel FlowDS, el ' .
        'intervalo de actualización de administración en minutos (2 por defecto) y el idioma del módulo ' .
        '(persa o inglés). 4) Asigne los roles de administrador que pueden abrir este módulo. 5) Guarde. La ' .
        'clave API se guarda en los ajustes del módulo complemento y nunca se muestra en el panel de ' .
        'administración, el área de clientes ni los registros.',
    'help_settings_check_title' => 'Paso 3 — Comprobar la conexión y el campo de teléfono (pestaña Ajustes)',
    'help_settings_check_body' => '1) Abra Complementos, FlowDS, pestaña Ajustes. 2) El cuadro Estado de la ' .
        'conexión API debe mostrar Conectado, con su URL base, el estado de la clave API, el intervalo de ' .
        'actualización y el idioma. Si muestra No conectado, corrija primero la URL base o la clave API en ' .
        'el paso 2: nada más funciona hasta que esto esté en verde. 3) En el cuadro Campo de teléfono móvil, ' .
        'elija de dónde se lee el número de teléfono del cliente cuando se crea un cliente en FlowDS: el ' .
        'campo de teléfono móvil predeterminado o uno de los campos personalizados del cliente. La elección ' .
        'se guarda de inmediato.',
    'help_fields_title' => 'Paso 4 — Grupo de productos y los nueve campos del servicio',
    'help_fields_body' => '1) Todavía en la pestaña Ajustes, en el cuadro Productos seleccione su grupo de ' .
        'productos de servidores dedicados. Sus productos se enumeran con el estado de sus campos ' .
        'personalizados. 2) Para cada producto haga clic en Añadir campos. Esto crea los nueve campos solo ' .
        'para administradores que necesita un servicio: Nombre del servidor, Tipo de interfaz, Nombre de la ' .
        'interfaz, Ancho de banda Mbps, Tráfico mensual GB, Cálculo de tráfico, Dispositivo, Monitor y ' .
        'Direcciones IP. 3) Repita para cada producto del grupo, y de nuevo cada vez que cree un nuevo ' .
        'producto de servidor dedicado. La insignia junto a cada producto muestra si sus campos existen. Los ' .
        'botones Añadir campos y Actualizar dispositivos/monitores solo están habilitados para productos ' .
        'cuyo módulo en Ajustes del módulo ya es FlowDS (paso 6); para cualquier otro producto permanecen ' .
        'deshabilitados con un aviso, porque un administrador debe seleccionar primero el módulo FlowDS en ' .
        'los Ajustes del módulo de ese producto.',
    'help_refresh_title' => 'Paso 5 — Actualizar las opciones de dispositivos y monitores',
    'help_refresh_body' => 'Los desplegables Dispositivo y Monitor de cada servicio se rellenan desde la API ' .
        'de FlowDS. Cada vez que se añada o renombre un dispositivo o monitor en FlowDS: 1) Abra Complementos, ' .
        'FlowDS, Ajustes, seleccione el grupo de productos. 2) Haga clic en Actualizar ' .
        'dispositivos/monitores para todo el grupo para actualizar todos los productos a la vez, o use el ' .
        'botón Actualizar dispositivos/monitores en la fila de un solo producto. 3) Las nuevas opciones ' .
        'aparecen entonces en los campos Dispositivo y Monitor de los servicios de ese producto. Las ' .
        'opciones se actualizan solo con este botón, no en vivo.',
    'help_product_module_title' => 'Paso 6 — Ajustes del módulo del producto (configuración manual)',
    'help_product_module_body' => 'Para cada producto de servidor dedicado: 1) Edite el producto y abra su ' .
        'pestaña Ajustes del módulo. 2) Configure el módulo como FlowDS. 3) Configure la instalación ' .
        'automática como No instalar automáticamente este producto. Esto es obligatorio: cada nuevo servicio ' .
        'debe permanecer Pendiente hasta que un administrador rellene sus nueve campos y haga clic en Crear ' .
        '(paso 9), para que ningún servicio se cree en FlowDS con valores vacíos o incorrectos. 4) Guarde el ' .
        'producto.',
    'help_traffic_addon_title' => 'Paso 7 — Crear el complemento de tráfico y configurar su cantidad',
    'help_traffic_addon_body' => '1) Vaya a Configuración, Complementos de productos y cree un nuevo ' .
        'complemento. 2) Configure su tipo como Producto independiente y su tipo de precio/pago como Único. ' .
        'Un complemento único no puede renovarse y no tiene fecha de vencimiento siguiente. 3) Configure ' .
        'Productos aplicables solo con sus productos de servidores dedicados. 4) Abra la pestaña Ajustes del ' .
        'módulo del producto complemento, configure el módulo como Complemento de tráfico de FlowDS, y en el ' .
        'campo Cantidad de tráfico (GB) introduzca cuánto tráfico añade una compra de este complemento, en ' .
        'gigabytes, como un número positivo (se permiten decimales, por ejemplo 500 o 1.5). Este campo es el ' .
        'único lugar donde se configura la cantidad: el complemento no tiene campo personalizado, así que no ' .
        'cree ninguno. La cantidad comprada multiplica esta cantidad. 5) Configure la activación del ' .
        'complemento como automática tras el pago, para que una compra pagada se active al instante y nunca ' .
        'espere aprobación manual. 6) Guarde. Repita para cada paquete de tráfico que venda (por ejemplo ' .
        'complementos de 500 GB y 2 TB: introduzca 2000 para el de 2 TB, las cantidades siempre se ' .
        'introducen en GB; los valores mostrados se escalan automáticamente, de modo que 3000 GB se muestra ' .
        'como 3 TB), cada uno con su propia cantidad en su propia pestaña Ajustes del módulo. Un complemento ' .
        'de tráfico solo puede comprarse para un servicio Activo; la compra, la activación y la cola lo ' .
        'imponen. 7) Cada compra de tráfico lleva una clave de idempotencia estable vinculada a su pedido de ' .
        'complemento de WHMCS, y la misma clave se envía en cada intento de entrega: si una solicitud agota ' .
        'el tiempo de espera después de que FlowDS ya aplicó el tráfico, el reintento se reconoce como la ' .
        'misma compra y el tráfico nunca se añade dos veces.',
    'help_cron_title' => 'Paso 8 — Cron de WHMCS (cada 5 minutos) y la cola de compras',
    'help_cron_body' => '1) Asegúrese de que el cron del sistema WHMCS se ejecuta cada 5 minutos ' .
        '(Configuración, Ajustes del sistema, Ajustes de automatización muestra el comando cron; prográmelo ' .
        'en el servidor si aún no se ejecuta). 2) Las compras de tráfico pagadas no se envían a FlowDS al ' .
        'finalizar la compra: entran en una cola y el cron las entrega una a una, para que la API de FlowDS ' .
        'nunca se sature. 3) En la pestaña Ajustes, el cuadro Cola de procesamiento muestra los conteos de ' .
        'pendientes, procesando, hechos y fallidos y la hora del último procesamiento. 4) Para entregar de ' .
        'inmediato las compras en espera, haga clic en Procesar cola en ese cuadro. 5) La pestaña Compras ' .
        'enumera cada compra de tráfico y si se ha aplicado.',
    'help_lifecycle_title' => 'Paso 9 — Ciclo de vida del servicio: Pendiente, Crear, renovar, suspender, terminar',
    'help_lifecycle_body' => '1) Cuando un cliente pide un servidor dedicado, el servicio permanece ' .
        'Pendiente (paso 6). 2) Abra el servicio en la administración de WHMCS y rellene los nueve campos: ' .
        'Nombre del servidor, Tipo de interfaz, Nombre de la interfaz, Ancho de banda Mbps, Tráfico mensual ' .
        'GB, Cálculo de tráfico, Dispositivo, Monitor y Direcciones IP. 3) Haga clic en Crear. Primero se ' .
        'comprueba el cliente en FlowDS y se crea automáticamente cuando falta (el número de teléfono ' .
        'procede del campo elegido en el paso 3); luego se crea el servicio. El código de cliente es el ID ' .
        'de usuario de WHMCS y el código de servicio es el ID de servicio de WHMCS, sin prefijos. 4) La ' .
        'renovación sigue las fechas de registro y de vencimiento siguiente de WHMCS; el modo de reinicio ' .
        'del tráfico se elige por producto en sus Ajustes del módulo (facturación, mensual jalali o ninguno). ' .
        '5) Suspender bloquea el servicio en FlowDS, Reactivar lo desbloquea y Terminar lo finaliza en FlowDS.',
    'help_client_title' => 'Paso 10 — Área de clientes y uso diario',
    'help_client_body' => 'En el área de clientes, el cliente ve el tráfico comprado, utilizado y restante ' .
        'de su servicio, un gráfico de consumo y sus compras de tráfico, y puede comprar un complemento de ' .
        'tráfico para el mismo servicio (solo servicios Activos). En el módulo de administración, el Panel ' .
        'muestra estadísticas generales y el gráfico de tráfico, la pestaña Clientes enumera solo clientes ' .
        'presentes tanto en WHMCS como en FlowDS, la pestaña Servicios enumera igualmente solo servicios ' .
        'presentes tanto en WHMCS como en FlowDS y muestra el consumo y el tráfico restante por servicio, y ' .
        'Compras sigue cada compra de tráfico y su estado de aplicación. Las pestañas de administración se ' .
        'actualizan automáticamente en el intervalo configurado en el paso 2. Cuando un administrador edita ' .
        'la fecha de vencimiento siguiente de un servicio (nextduedate) en WHMCS, la fecha de fin del ' .
        'periodo (ends_at) en FlowDS se corrige en el mismo momento para que ambos lados siempre coincidan; ' .
        'la sincronización es automática y un fallo de FlowDS solo se escribe en el registro de actividad de ' .
        'WHMCS, sin romper nunca el guardado del servicio.',
    'help_calc_title' => 'Cómo se calcula el tráfico',
    'help_calc_body' => 'El conteo se basa en bytes sin procesar y nunca se redondea: cada byte que ' .
        'informa el dispositivo se añade exactamente tal cual. Las unidades son decimales y se muestran con ' .
        'el número antes de la unidad, por ejemplo 100 GB y 3 TB, donde 1000 GB equivale a 1 TB. La ' .
        'asignación total de un servicio es su cuota mensual más cualquier cantidad de complemento de ' .
        'tráfico comprada. El tráfico restante es la asignación total menos el tráfico utilizado. Todo el ' .
        'conteo y cálculo ocurre dentro de FlowDS; este módulo solo muestra los números que informa FlowDS y ' .
        'nunca los recalcula ni redondea.',
    'help_troubleshooting_title' => 'Solución de problemas',
    'help_troubleshooting_body' => 'API no conectada: compruebe la URL base (debe terminar en /api/v1/), la ' .
        'clave API y sus permisos, y vuelva a comprobar el cuadro de estado de la pestaña Ajustes. Campos ' .
        'faltantes en un producto: seleccione su grupo de productos en la pestaña Ajustes y haga clic en ' .
        'Añadir campos para ese producto (paso 4); si ese botón está deshabilitado, el módulo FlowDS aún no ' .
        'está seleccionado para el producto: selecciónelo primero en los Ajustes del módulo del producto ' .
        '(paso 6). Lista de Dispositivo o Monitor vacía: confirme que la conexión está en verde y luego haga ' .
        'clic en Actualizar dispositivos/monitores para el grupo (paso 5); si sigue vacía, el dispositivo o ' .
        'monitor aún no existe en FlowDS. Compra de tráfico no aplicada: compruebe la compra en la pestaña ' .
        'Compras y los conteos de la cola en la pestaña Ajustes, confirme que el cron de WHMCS se ejecuta ' .
        'cada 5 minutos y haga clic en Procesar cola para entregarla ahora; confirme también que la Cantidad ' .
        'de tráfico (GB) en los Ajustes del módulo del producto complemento está rellena (paso 7): sin ella ' .
        'la compra no puede ponerse en cola. Servicio principal no activo: el tráfico solo puede comprarse ' .
        'para un servicio Activo, así que active o reactive el servicio primero y luego deje que el cliente ' .
        'compre de nuevo.',

    'msg_error' => 'Se produjo un error. Inténtelo de nuevo.',
    'msg_success' => 'La operación se completó correctamente.',
    'msg_api_error' => 'La respuesta de FlowDS no es válida.',
    'msg_api_unreachable' => 'No se pudo conectar con FlowDS. Compruebe la URL base y la clave API.',
    'msg_no_products' => 'No se encontraron productos para este grupo.',
    'msg_fields_added' => 'Los campos personalizados se añadieron correctamente.',
    'fields_exist' => 'Campos añadidos',
    'fields_missing' => 'Aún sin campos',
    'msg_fields_exist' => 'Los campos personalizados de este producto ya existen.',
    'msg_options_refreshed' => 'Las opciones se actualizaron correctamente.',
    'msg_options_empty' => 'Advertencia: la API no devolvió dispositivos ni monitores, por lo que ese ' .
        'desplegable permanece vacío. Compruebe los permisos de la clave API (lectura de ' .
        'dispositivos/monitores) y que existan dispositivos/monitores en FlowDS.',
    'msg_invalid_token' => 'Token de seguridad no válido. Recargue la página del módulo e inténtelo de nuevo.',
    'msg_queue_processed' => 'La cola se procesó correctamente.',
    'msg_settings_saved' => 'Los ajustes se guardaron correctamente.',
    'msg_module_not_selected' => 'El módulo FlowDS aún no está seleccionado para este producto; un ' .
        'administrador debe seleccionar primero el módulo FlowDS en los Ajustes del módulo del producto.',
    'msg_phone_field_saved' => 'La selección del campo de teléfono se guardó.',
    'msg_invalid_request' => 'La solicitud no es válida.',
    'msg_permission_denied' => 'No tiene permiso para realizar esta acción.',
    'msg_loading_error' => 'No se pudieron cargar los datos.',

    'btn_save' => 'Guardar',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Cargando…',
    'no_data' => 'No hay datos para mostrar.',
    'last_refresh' => 'Última actualización',
    'refresh_every' => 'Se actualiza automáticamente cada',
    'minutes' => 'minutos',
    'pager_prev' => 'Anterior',
    'pager_next' => 'Siguiente',
    'pager_per_page' => 'Filas por página',
    'pager_all' => 'Todo',
    'pager_showing' => 'Mostrando {from}–{to} de {total}',
    'total' => 'Total',

    'export_excel' => 'Exportar a Excel',
    'export_pdf' => 'Exportar a PDF',
    'filter_date_from' => 'Fecha desde',
    'filter_date_to' => 'Fecha hasta',
    'calendar_month' => 'Mes',
    'calendar_year' => 'Año',
    'filter_customer' => 'Cliente',
    'filter_service' => 'Servicio',
    'filter_all_customers' => 'Todos los clientes',
    'filter_all_services' => 'Todos los servicios',
    'filter_apply' => 'Aplicar filtro',
    'filter_clear' => 'Borrar',
    'col_email' => 'Correo electrónico del cliente',
    'col_price' => 'Importe',
    'col_purchase_datetime' => 'Fecha y hora de compra de tráfico',
    'col_traffic_amount' => 'Cantidad de tráfico comprada',
    'report_title' => 'Informe de compras de tráfico',
    'report_generated' => 'Fecha de elaboración del informe',
    'report_period' => 'Período del informe',
    'report_total_rows' => 'Número de compras',
    'report_total_traffic' => 'Total de tráfico comprado',
    'report_total_amount' => 'Importe total',
    'help_purchases_title' => 'Pestaña Compras: filtros y exportación a Excel y PDF',
    'help_purchases_body' => 'En la pestaña Compras puede filtrar las compras de tráfico por fecha inicial y final ' .
        'del calendario jalalí y por cliente y servicio en las listas desplegables. Aplique el filtro para reducir ' .
        'la lista o bórrelo para mostrarlo todo de nuevo. Las exportaciones a Excel y PDF contienen el nombre y el ' .
        'correo electrónico del cliente, el servicio, la fecha y hora de compra de tráfico, la cantidad de tráfico ' .
        'comprada y el importe. La exportación sigue los filtros seleccionados y el idioma actual del módulo. Las ' .
        'exportaciones en persa y árabe son de derecha a izquierda con una fuente persa; todos los demás idiomas son ' .
        'de izquierda a derecha.',
    'help_language_title' => 'Idioma y dirección de visualización',
    'help_language_body' => 'No hay ningún ajuste de idioma dentro del módulo. En el área de administración, el ' .
        'idioma procede del idioma del administrador de WHMCS, y en el área de cliente, del idioma del cliente. Las ' .
        'traducciones de todos los idiomas de WHMCS se incluyen como archivos en la carpeta lang/ del módulo. El ' .
        'persa, el árabe y el hebreo se muestran de derecha a izquierda; los demás idiomas, de izquierda a derecha. ' .
        'Las exportaciones a Excel y PDF siguen el idioma actual.',
    'page_title' => 'Gestión de FlowDS',
    'filter_sort' => 'Ordenar',
    'col_id' => 'ID',
    'language_name' => 'Español',
    'settings_language' => 'Idioma del módulo',
    'btn_view_services' => 'Ver servicios',
    'report_customer_services' => 'Servicios activos del cliente',
    'filter_all_statuses' => 'Todos los estados',
    'filter_all_devices' => 'Todos los dispositivos',
    'col_service_code' => 'Código del servicio',
);
