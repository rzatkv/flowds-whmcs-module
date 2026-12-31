<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Gestió del flux de trànsit de servidors dedicats',
    'tab_dashboard' => 'Tauler',
    'tab_customers' => 'Clients',
    'tab_services' => 'Serveis',
    'tab_settings' => 'Configuració',
    'tab_purchases' => 'Compres',
    'tab_about' => 'Quant a nosaltres',
    'about_title' => 'Quant a FlowDS',
    'about_tagline' => 'Gestió del trànsit de servidors dedicats, connectada a WHMCS',
    'about_card1_title' => 'Supervisió del trànsit en directe',
    'about_card1_body' => 'El trànsit del servidor dedicat es mesura amb exactitud, byte a byte, sense cap ' .
        'arrodoniment, i es mostra en directe a WHMCS.',
    'about_card2_title' => 'Comptatge permanent',
    'about_card2_body' => 'El consum continua acumulant-se de manera segura a la base de dades, de manera que una ' .
        'interrupció o l\'eliminació d\'un fitxer brut mai no fa perdre el comptador d\'un client.',
    'about_card3_title' => 'Integració completa amb WHMCS',
    'about_card3_body' => 'Tauler, clients, serveis, compres de trànsit, alertes i configuració de productes, en ' .
        'persa i anglès.',
    'about_foot' => 'Fet per a una comptabilitat exacta del trànsit: cada byte comptat, cada comptador de client ' .
        'segur.',
    'about_credit' => 'Dissenyat i desenvolupat amb ❤️ per Reza Karimi',
    'tab_help' => 'Ajuda',
    'card_active_services' => 'Serveis actius',
    'card_purchased' => 'Trànsit comprat',
    'card_used' => 'Trànsit utilitzat',
    'card_total_customers' => 'Total de clients',
    'card_total_services' => 'Total de serveis',
    'card_pending_queue' => 'Pendents a la cua',
    'chart_title' => 'Gràfic de trànsit comprat i utilitzat',
    'col_customer' => 'Client',
    'col_name' => 'Nom',
    'col_services' => 'Serveis',
    'col_actions' => 'Accions',
    'col_service' => 'Servei',
    'col_server' => 'Servidor',
    'col_status' => 'Estat',
    'col_used' => 'Utilitzat',
    'col_remaining' => 'Restant',
    'col_percent' => 'Percentatge d\'ús',
    'col_date' => 'Data',
    'col_amount' => 'Quantitat',
    'col_state' => 'Estat d\'aplicació',
    'col_product' => 'Producte',
    'btn_view' => 'Veure',
    'btn_client_profile' => 'Perfil del client',
    'btn_view_service' => 'Veure el servei',
    'btn_add_fields' => 'Afegeix camps personalitzats',
    'btn_refresh_options' => 'Actualitza les opcions',
    'btn_process_queue' => 'Processa la cua',
    'btn_save' => 'Desa',
    'btn_cancel' => 'Cancel·la',
    'btn_close' => 'Tanca',
    'btn_search' => 'Cerca',
    'btn_filter' => 'Filtra',
    'btn_reset' => 'Restableix',
    'btn_retry' => 'Torna-ho a provar',
    'settings_api_status' => 'Estat de la connexió amb l\'API',
    'settings_connected' => 'Connectat',
    'settings_not_connected' => 'No connectat',
    'settings_base_url' => 'URL base de l\'API',
    'settings_refresh' => 'Actualitza',
    'settings_group' => 'Grup de productes',
    'settings_products' => 'Productes',
    'settings_queue' => 'Cua de processament',
    'settings_api_key' => 'Clau de l\'API',
    'settings_select_group' => 'Selecciona un grup de productes',
    'settings_select_products' => 'Selecciona productes',
    'settings_refresh_interval' => 'Interval d\'actualització automàtica',
    'settings_queue_status' => 'Estat de la cua',
    'settings_phone_field' => 'Camp del telèfon mòbil',
    'settings_phone_field_note' => 'El número de telèfon del client es llegeix d\'aquest camp quan el client es crea ' .
        'a FlowDS: el camp per defecte o un dels camps personalitzats del client.',
    'phone_field_default' => 'Camp del telèfon mòbil per defecte',
    'filter_applied' => 'Aplicat',
    'filter_not_applied' => 'No aplicat',
    'filter_oldest' => 'Primer els més antics',
    'filter_newest' => 'Primer els més recents',
    'filter_all' => 'Tots',
    'filter_search_placeholder' => 'Cerca…',
    'state_applied' => 'Aplicat',
    'state_pending' => 'Pendent',
    'state_processing' => 'En processament',
    'state_done' => 'Fet',
    'state_failed' => 'Ha fallat',
    'status_active' => 'Actiu',
    'status_suspended' => 'Suspès',
    'status_terminated' => 'Finalitzat',
    'status_pending' => 'Pendent',
    'status_cancelled' => 'Cancel·lat',
    'help_title' => 'Guia d\'instal·lació i ús',
    'help_install_title' => 'Pas 1 — Instal·la els fitxers',
    'help_install_body' => '1) Extreu el zip de la versió a l\'arrel de WHMCS, mantenint l\'estructura de carpetes ' .
        'exactament com és. 2) Això instal·la els tres mòduls dins de modules/ (el mòdul complementari de FlowDS i ' .
        'els mòduls de servidor FlowDS i FlowDS Traffic Addon) més el fitxer de hooks includes/hooks/flowds.php. Els ' .
        'hooks viuen allà perquè algunes instal·lacions de WHMCS ignoren els hooks col·locats dins d\'una carpeta de ' .
        'mòdul; no moguis ni reanomenis aquest fitxer. 3) Si actualitzes des d\'una còpia antiga: si ' .
        'modules/addons/flowds/hooks.php encara existeix, elimina\'l perquè els hooks no es registrin dues vegades.',
    'help_activation_title' => 'Pas 2 — Activa el mòdul complementari i connecta\'t a FlowDS',
    'help_activation_body' => '1) A l\'administració de WHMCS ves a Configuració, Configuració del sistema, Mòduls ' .
        'complementaris. 2) Activa FlowDS i fes clic a Configura. 3) Introdueix la URL base de l\'API (per exemple ' .
        'https://panel.example.com/api/v1/), la clau de l\'API del teu panell de FlowDS, l\'interval ' .
        'd\'actualització de l\'administració en minuts (per defecte 2) i l\'idioma del mòdul (persa o anglès). 4) ' .
        'Assigna els rols d\'administrador que poden obrir aquest mòdul. 5) Desa. La clau de l\'API es desa a la ' .
        'configuració del mòdul complementari i mai no es mostra al panell d\'administració, a l\'àrea de client ni ' .
        'als registres.',
    'help_settings_check_title' => 'Pas 3 — Comprova la connexió i el camp del telèfon (pestanya Configuració)',
    'help_settings_check_body' => '1) Obre Complements, FlowDS, pestanya Configuració. 2) El quadre Estat de la ' .
        'connexió amb l\'API ha de mostrar Connectat, amb la teva URL base, l\'estat de la clau de l\'API, ' .
        'l\'interval d\'actualització i l\'idioma. Si mostra No connectat, corregeix primer la URL base o la clau de ' .
        'l\'API al Pas 2; res més no funcionarà fins que això estigui en verd. 3) Al quadre Camp del telèfon mòbil, ' .
        'tria d\'on es llegeix el número de telèfon del client quan es crea un client a FlowDS: el camp del telèfon ' .
        'mòbil per defecte o un dels camps personalitzats del client. La tria es desa immediatament.',
    'help_fields_title' => 'Pas 4 — Grup de productes i els nou camps del servei',
    'help_fields_body' => '1) Encara a la pestanya Configuració, al quadre Productes selecciona el grup de productes ' .
        'de servidors dedicats. Els seus productes es llisten amb l\'estat dels seus camps personalitzats. 2) Per a ' .
        'cada producte fes clic a Afegeix camps. Això crea els nou camps només per a administradors que necessita un ' .
        'servei: Server Name, Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, ' .
        'Device, Monitor i IP Addresses. 3) Repeteix-ho per a cada producte del grup, i de nou cada vegada que creïs ' .
        'un producte de servidor dedicat nou. La insígnia al costat de cada producte mostra si els seus camps ' .
        'existeixen. Els botons Afegeix camps i Actualitza dispositius/monitors només estan habilitats per als ' .
        'productes el mòdul dels quals a Configuració del mòdul ja és FlowDS (Pas 6); per a qualsevol altre producte ' .
        'romanen desactivats amb un avís, perquè un administrador primer ha de seleccionar el mòdul FlowDS a la ' .
        'Configuració del mòdul d\'aquell producte.',
    'help_refresh_title' => 'Pas 5 — Actualitza les opcions de dispositiu i monitor',
    'help_refresh_body' => 'Els desplegables Device i Monitor de cada servei s\'omplen des de l\'API de FlowDS. Cada ' .
        'vegada que s\'afegeix o es reanomena un dispositiu o un monitor a FlowDS: 1) Obre Complements, FlowDS, ' .
        'Configuració i selecciona el grup de productes. 2) Fes clic a Actualitza dispositius/monitors per a tot el ' .
        'grup per actualitzar tots els productes alhora, o utilitza el botó Actualitza dispositius/monitors d\'una ' .
        'sola fila de producte. 3) Les opcions noves apareixeran llavors als camps Device i Monitor dels serveis ' .
        'd\'aquell producte. Les opcions només s\'actualitzen amb aquest botó, no en directe.',
    'help_product_module_title' => 'Pas 6 — Configuració del mòdul del producte (configuració manual)',
    'help_product_module_body' => 'Per a cada producte de servidor dedicat: 1) Edita el producte i obre la seva ' .
        'pestanya Configuració del mòdul. 2) Estableix el mòdul a FlowDS. 3) Estableix la configuració automàtica a ' .
        'No configuris automàticament aquest producte. Això és obligatori: cada servei nou ha de romandre Pendent ' .
        'fins que un administrador ompli els seus nou camps i faci clic a Crea (Pas 9), de manera que cap servei es ' .
        'creï a FlowDS amb valors buits o incorrectes. 4) Desa el producte.',
    'help_traffic_addon_title' => 'Pas 7 — Crea el complement de trànsit i estableix-ne la quantitat',
    'help_traffic_addon_body' => '1) Ves a Configuració, Complements de producte i crea un complement nou. 2) ' .
        'Estableix-ne el tipus a Producte independent i el tipus de preu/pagament a Pagament únic. Un complement de ' .
        'pagament únic no es pot renovar i no té data de venciment següent. 3) Estableix Productes aplicables només ' .
        'als teus productes de servidors dedicats. 4) Obre la pestanya Configuració del mòdul del producte ' .
        'complementari, estableix el mòdul a FlowDS Traffic Addon i, al camp Traffic Amount (GB), introdueix quant ' .
        'trànsit afegeix una compra d\'aquest complement, en gigabytes, com a número positiu (s\'admeten decimals, ' .
        'per exemple 500 o 1.5). Aquest camp és l\'únic lloc on s\'estableix la quantitat; el complement no té cap ' .
        'camp personalitzat, així que no en creïs cap. La quantitat comprada multiplica aquesta quantitat. 5) ' .
        'Estableix l\'activació del complement com a automàtica després del pagament, perquè una compra pagada ' .
        's\'activi de seguida i mai no esperi una aprovació manual. 6) Desa. Repeteix-ho per a cada paquet de ' .
        'trànsit que venguis (per exemple complements de 500 GB i de 2 TB; introdueix 2000 per al de 2 TB, les ' .
        'quantitats sempre s\'introdueixen en GB; els valors mostrats s\'escalen automàticament, de manera que 3000 ' .
        'GB es mostra com a 3 TB), cadascun amb la seva quantitat a la seva pestanya Configuració del mòdul. Un ' .
        'complement de trànsit només es pot comprar per a un servei Actiu; la finalització de la compra, ' .
        'l\'activació i la cua ho exigeixen. 7) Cada compra de trànsit porta una clau d\'idempotència estable ' .
        'vinculada a la seva comanda de complement de WHMCS, i la mateixa clau s\'envia a cada intent de lliurament: ' .
        'si una sol·licitud expira després que FlowDS ja hagi aplicat el trànsit, el reintent es reconeix com la ' .
        'mateixa compra i el trànsit mai no s\'afegeix dues vegades.',
    'help_cron_title' => 'Pas 8 — Cron de WHMCS (cada 5 minuts) i la cua de compres',
    'help_cron_body' => '1) Assegura\'t que el cron del sistema de WHMCS s\'executi cada 5 minuts (Configuració, ' .
        'Configuració del sistema, Configuració d\'automatització mostra l\'ordre del cron; programa-la al servidor ' .
        'si encara no s\'executa). 2) Les compres de trànsit pagades no s\'envien a FlowDS en finalitzar la compra: ' .
        'entren en una cua i el cron les lliura una a una, de manera que l\'API de FlowDS mai no es satura. 3) A la ' .
        'pestanya Configuració, el quadre Cua de processament mostra els recomptes de pendents, en processament, ' .
        'fetes i fallades i l\'hora de l\'últim processament. 4) Per lliurar immediatament les compres en espera, ' .
        'fes clic a Processa la cua en aquell quadre. 5) La pestanya Compres llista cada compra de trànsit i si ' .
        's\'ha aplicat.',
    'help_lifecycle_title' => 'Pas 9 — Cicle de vida del servei: Pendent, Crea, renova, suspèn, finalitza',
    'help_lifecycle_body' => '1) Quan un client demana un servidor dedicat, el servei roman Pendent (Pas 6). 2) Obre ' .
        'el servei a l\'administració de WHMCS i omple els nou camps: Server Name, Interface Type, Interface Name, ' .
        'Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor i IP Addresses. 3) Fes clic a Crea. ' .
        'Primer es comprova el client a FlowDS i es crea automàticament si hi falta (el número de telèfon prové del ' .
        'camp triat al Pas 3); després es crea el servei. El codi de client és l\'id d\'usuari de WHMCS i el codi de ' .
        'servei és l\'id de servei de WHMCS, sense prefixos. 4) La renovació segueix les dates de registre i de ' .
        'venciment següent de WHMCS; el mode de restabliment del trànsit es tria per producte a la seva Configuració ' .
        'del mòdul (facturació, mensual jalali o cap). 5) Suspendre bloqueja el servei a FlowDS, deixar de suspendre ' .
        'el desbloqueja i finalitzar-lo l\'acaba a FlowDS.',
    'help_client_title' => 'Pas 10 — Àrea de client i ús diari',
    'help_client_body' => 'A l\'àrea de client, el client veu el trànsit comprat, utilitzat i restant del seu ' .
        'servei, un gràfic d\'ús i les seves compres de trànsit, i pot comprar un complement de trànsit per al ' .
        'mateix servei (només serveis Actius). Al mòdul d\'administració, el Tauler mostra estadístiques generals i ' .
        'el gràfic de trànsit, la pestanya Clients llista només els clients presents tant a WHMCS com a FlowDS, la ' .
        'pestanya Serveis igualment llista només els serveis presents tant a WHMCS com a FlowDS i mostra l\'ús i el ' .
        'trànsit restant per servei, i Compres fa el seguiment de cada compra de trànsit i el seu estat ' .
        'd\'aplicació. Les pestanyes d\'administració s\'actualitzen automàticament a l\'interval establert al Pas ' .
        '2. Quan un administrador edita la data de venciment següent d\'un servei (nextduedate) a WHMCS, la data de ' .
        'fi del període (ends_at) a FlowDS es corregeix en el mateix moment perquè ambdues parts sempre ' .
        'coincideixin; la sincronització és automàtica i una fallada de FlowDS només s\'escriu al registre ' .
        'd\'activitat de WHMCS, sense trencar mai el desament del servei.',
    'help_calc_title' => 'Com es calcula el trànsit',
    'help_calc_body' => 'El comptatge es basa en bytes bruts i mai no s\'arrodoneix: cada byte que informa el ' .
        'dispositiu s\'afegeix exactament tal com és. Les unitats són decimals i es mostren amb el número davant de ' .
        'la unitat, per exemple 100 GB i 3 TB, on 1000 GB equivalen a 1 TB. L\'assignació total d\'un servei és la ' .
        'seva quota mensual més qualsevol quantitat de complement de trànsit comprada. El trànsit restant és ' .
        'l\'assignació total menys el trànsit utilitzat. Tot el comptatge i el càlcul tenen lloc dins de FlowDS; ' .
        'aquest mòdul només mostra els números que informa FlowDS i mai no els recalcula ni els arrodoneix.',
    'help_troubleshooting_title' => 'Resolució de problemes',
    'help_troubleshooting_body' => 'API no connectada: comprova la URL base (ha d\'acabar amb /api/v1/), la clau de ' .
        'l\'API i els seus permisos, i torna a comprovar el quadre d\'estat de la pestanya Configuració. Camps ' .
        'absents en un producte: selecciona el seu grup de productes a la pestanya Configuració i fes clic a Afegeix ' .
        'camps per a aquell producte (Pas 4); si aquell botó està desactivat, el mòdul FlowDS encara no està ' .
        'seleccionat per al producte; selecciona\'l primer a la Configuració del mòdul del producte (Pas 6). Llista ' .
        'de Device o Monitor buida: confirma que la connexió està en verd i fes clic a Actualitza ' .
        'dispositius/monitors per al grup (Pas 5); si continua buida, el dispositiu o el monitor encara no existeix ' .
        'a FlowDS. Compra de trànsit no aplicada: comprova la compra a la pestanya Compres i els recomptes de la cua ' .
        'a la pestanya Configuració, confirma que el cron de WHMCS s\'executa cada 5 minuts i fes clic a Processa la ' .
        'cua per lliurar-la ara; confirma també que el camp Traffic Amount (GB) de la Configuració del mòdul del ' .
        'producte complementari està omplert (Pas 7); sense ell, la compra no es pot posar a la cua. Servei ' .
        'principal no actiu: el trànsit només es pot comprar per a un servei Actiu, així que activa o deixa de ' .
        'suspendre primer el servei i després deixa que el client torni a comprar.',
    'msg_error' => 'S\'ha produït un error. Torna-ho a provar.',
    'msg_success' => 'L\'operació s\'ha completat correctament.',
    'msg_api_error' => 'La resposta de FlowDS no és vàlida.',
    'msg_api_unreachable' => 'No s\'ha pogut connectar a FlowDS. Comprova la URL base i la clau de l\'API.',
    'msg_no_products' => 'No s\'han trobat productes per a aquest grup.',
    'msg_fields_added' => 'Els camps personalitzats s\'han afegit correctament.',
    'fields_exist' => 'Camps afegits',
    'fields_missing' => 'Encara no hi ha camps',
    'msg_fields_exist' => 'Els camps personalitzats d\'aquest producte ja existeixen.',
    'msg_options_refreshed' => 'Les opcions s\'han actualitzat correctament.',
    'msg_options_empty' => 'Avís: l\'API no ha retornat cap dispositiu o cap monitor, de manera que aquell ' .
        'desplegable roman buit. Comprova els permisos de la clau de l\'API (lectura de dispositius/monitors) i que ' .
        'els dispositius/monitors existeixin a FlowDS.',
    'msg_invalid_token' => 'Testimoni de seguretat no vàlid. Torna a carregar la pàgina del mòdul i torna-ho a provar.',
    'msg_queue_processed' => 'La cua s\'ha processat correctament.',
    'msg_settings_saved' => 'La configuració s\'ha desat correctament.',
    'msg_module_not_selected' => 'El mòdul FlowDS encara no està seleccionat per a aquest producte; un administrador ' .
        'primer ha de seleccionar el mòdul FlowDS a la Configuració del mòdul del producte.',
    'msg_phone_field_saved' => 'La selecció del camp del telèfon s\'ha desat.',
    'msg_invalid_request' => 'La sol·licitud no és vàlida.',
    'msg_permission_denied' => 'No tens permís per realitzar aquesta acció.',
    'msg_loading_error' => 'No s\'han pogut carregar les dades.',
    'btn_save' => 'Desa',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'S\'està carregant…',
    'no_data' => 'No hi ha dades per mostrar.',
    'last_refresh' => 'Última actualització',
    'refresh_every' => 'S\'actualitza automàticament cada',
    'minutes' => 'minuts',
    'pager_prev' => 'Anterior',
    'pager_next' => 'Següent',
    'pager_per_page' => 'Files per pàgina',
    'pager_all' => 'Totes',
    'pager_showing' => 'Mostrant {from}–{to} de {total}',
    'total' => 'Total',

    'export_excel' => 'Exporta a Excel',
    'export_pdf' => 'Exporta a PDF',
    'filter_date_from' => 'Des de la data',
    'filter_date_to' => 'Fins a la data',
    'calendar_month' => 'Mes',
    'calendar_year' => 'Any',
    'filter_customer' => 'Client',
    'filter_service' => 'Servei',
    'filter_all_customers' => 'Tots els clients',
    'filter_all_services' => 'Tots els serveis',
    'filter_apply' => 'Aplica el filtre',
    'filter_clear' => 'Esborra',
    'col_email' => 'Correu electrònic del client',
    'col_price' => 'Import',
    'col_purchase_datetime' => 'Data i hora de compra de trànsit',
    'col_traffic_amount' => 'Quantitat de trànsit comprada',
    'report_title' => 'Informe de compres de trànsit',
    'report_generated' => 'Data d\'elaboració de l\'informe',
    'report_period' => 'Període de l\'informe',
    'report_total_rows' => 'Nombre de compres',
    'report_total_traffic' => 'Total de trànsit comprat',
    'report_total_amount' => 'Import total',
    'help_purchases_title' => 'Pestanya de compres: filtres i exportació a Excel i PDF',
    'help_purchases_body' => 'A la pestanya de compres podeu filtrar les compres de trànsit per una data inicial i ' .
        'final del calendari jalalí i pel client i el servei mitjançant les llistes desplegables. Apliqueu el filtre ' .
        'per reduir la llista o esborreu-lo per tornar a mostrar-ho tot. Les exportacions a Excel i PDF contenen el ' .
        'nom i el correu electrònic del client, el servei, la data i l\'hora de compra de trànsit, la quantitat de ' .
        'trànsit comprada i l\'import. L\'exportació segueix els filtres que hàgiu seleccionat i l\'idioma actual ' .
        'del mòdul. Les exportacions en persa i àrab són de dreta a esquerra amb una font persa; totes les altres ' .
        'llengües són d\'esquerra a dreta.',
    'help_language_title' => 'Idioma i direcció de visualització',
    'help_language_body' => 'No hi ha cap configuració d\'idioma dins del mòdul. A l\'àrea d\'administració, ' .
        'l\'idioma prové de l\'idioma de l\'administrador de WHMCS, i a l\'àrea de client, de l\'idioma del client. ' .
        'Les traduccions de tots els idiomes de WHMCS s\'inclouen com a fitxers a la carpeta lang/ del mòdul. El ' .
        'persa, l\'àrab i l\'hebreu es mostren de dreta a esquerra; les altres llengües, d\'esquerra a dreta. Les ' .
        'exportacions a Excel i PDF segueixen l\'idioma actual.',
    'page_title' => 'Gestió de FlowDS',
    'filter_sort' => 'Ordena',
    'col_id' => 'ID',
    'language_name' => 'Català',
    'settings_language' => 'Idioma del mòdul',
    'btn_view_services' => 'Veure els serveis',
    'report_customer_services' => 'Serveis actius del client',
    'filter_all_statuses' => 'Tots els estats',
    'filter_all_devices' => 'Tots els dispositius',
    'col_service_code' => 'Codi del servei',
);
