<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Gestione del flusso di traffico dei server dedicati',

    'tab_dashboard' => 'Pannello',
    'tab_customers' => 'Clienti',
    'tab_services' => 'Servizi',
    'tab_settings' => 'Impostazioni',
    'tab_purchases' => 'Acquisti',
    'tab_about' => 'Chi siamo',
    'about_title' => 'Informazioni su FlowDS',
    'about_tagline' => 'Gestione del traffico dei server dedicati, collegata a WHMCS',
    'about_card1_title' => 'Monitoraggio del traffico in tempo reale',
    'about_card1_body' => 'Il traffico dei server dedicati viene misurato esattamente, byte per byte, ' .
        'senza alcun arrotondamento, e mostrato in tempo reale in WHMCS.',
    'about_card2_title' => 'Conteggio continuo',
    'about_card2_body' => 'Il consumo continua ad accumularsi in sicurezza nel database, così un vuoto o ' .
        'un file grezzo eliminato non fa mai perdere il contatore di un cliente.',
    'about_card3_title' => 'Integrazione completa con WHMCS',
    'about_card3_body' => 'Pannello, clienti, servizi, acquisti di traffico, avvisi e ' .
        'configurazione dei prodotti, in persiano e inglese.',
    'about_foot' => 'Realizzato per una contabilità del traffico esatta: ogni byte contato, ogni ' .
        'contatore cliente al sicuro.',
    'about_credit' => 'Progettato e sviluppato con ❤️ da Reza Karimi',
    'tab_help' => 'Guida',

    'card_active_services' => 'Servizi attivi',
    'card_purchased' => 'Traffico acquistato',
    'card_used' => 'Traffico utilizzato',
    'card_total_customers' => 'Clienti totali',
    'card_total_services' => 'Servizi totali',
    'card_pending_queue' => 'In attesa nella coda',

    'chart_title' => 'Grafico traffico acquistato e utilizzato',

    'col_customer' => 'Cliente',
    'col_name' => 'Nome',
    'col_services' => 'Servizi',
    'col_actions' => 'Azioni',
    'col_service' => 'Servizio',
    'col_server' => 'Server',
    'col_status' => 'Stato',
    'col_used' => 'Utilizzato',
    'col_remaining' => 'Rimanente',
    'col_percent' => 'Percentuale di utilizzo',
    'col_date' => 'Data',
    'col_amount' => 'Quantità',
    'col_state' => 'Stato di applicazione',
    'col_product' => 'Prodotto',

    'btn_view' => 'Visualizza',
    'btn_client_profile' => 'Profilo cliente',
    'btn_view_service' => 'Visualizza servizio',
    'btn_add_fields' => 'Aggiungi campi personalizzati',
    'btn_refresh_options' => 'Aggiorna opzioni',
    'btn_process_queue' => 'Elabora coda',
    'btn_save' => 'Salva',
    'btn_cancel' => 'Annulla',
    'btn_close' => 'Chiudi',
    'btn_search' => 'Cerca',
    'btn_filter' => 'Filtra',
    'btn_reset' => 'Reimposta',
    'btn_retry' => 'Riprova',

    'settings_api_status' => 'Stato della connessione API',
    'settings_connected' => 'Connesso',
    'settings_not_connected' => 'Non connesso',
    'settings_base_url' => 'URL di base API',
    'settings_refresh' => 'Aggiorna',
    'settings_group' => 'Gruppo di prodotti',
    'settings_products' => 'Prodotti',
    'settings_queue' => 'Coda di elaborazione',
    'settings_api_key' => 'Chiave API',
    'settings_select_group' => 'Seleziona un gruppo di prodotti',
    'settings_select_products' => 'Seleziona prodotti',
    'settings_refresh_interval' => 'Intervallo di aggiornamento automatico',
    'settings_queue_status' => 'Stato della coda',
    'settings_phone_field' => 'Campo telefono cellulare',
    'settings_phone_field_note' => 'Il numero di telefono del cliente viene letto da questo campo quando il ' .
        'cliente viene creato in FlowDS: il campo predefinito o uno dei campi personalizzati del cliente.',
    'phone_field_default' => 'Campo telefono cellulare predefinito',

    'filter_applied' => 'Applicato',
    'filter_not_applied' => 'Non applicato',
    'filter_oldest' => 'Prima i più vecchi',
    'filter_newest' => 'Prima i più recenti',
    'filter_all' => 'Tutto',
    'filter_search_placeholder' => 'Cerca…',

    'state_applied' => 'Applicato',
    'state_pending' => 'In attesa',
    'state_processing' => 'In elaborazione',
    'state_done' => 'Completato',
    'state_failed' => 'Non riuscito',

    'status_active' => 'Attivo',
    'status_suspended' => 'Sospeso',
    'status_terminated' => 'Terminato',
    'status_pending' => 'In attesa',
    'status_cancelled' => 'Annullato',

    'help_title' => 'Guida all’installazione e all’uso',
    'help_install_title' => 'Passaggio 1 — Installare i file',
    'help_install_body' => '1) Estrai lo zip della release nella root del tuo WHMCS, mantenendo la struttura ' .
        'delle cartelle esattamente com’è. 2) Questo installa i tre moduli in modules/ (il modulo addon ' .
        'FlowDS e i moduli server FlowDS e Addon traffico FlowDS) più il file hooks ' .
        'includes/hooks/flowds.php. Gli hooks si trovano lì perché alcune installazioni WHMCS ignorano gli ' .
        'hooks inseriti nella cartella di un modulo: non spostare né rinominare quel file. 3) Aggiornamento ' .
        'da una copia precedente: se modules/addons/flowds/hooks.php esiste ancora, eliminalo in modo che gli ' .
        'hooks non vengano registrati due volte.',
    'help_activation_title' => 'Passaggio 2 — Attivare il modulo addon e collegarsi a FlowDS',
    'help_activation_body' => '1) Nell’amministrazione WHMCS vai a Configurazione, Impostazioni di sistema, ' .
        'Moduli addon. 2) Attiva FlowDS, quindi fai clic su Configura. 3) Inserisci l’URL di base API (ad ' .
        'esempio https://panel.example.com/api/v1/), la chiave API dal tuo pannello FlowDS, l’intervallo di ' .
        'aggiornamento amministrazione in minuti (predefinito 2) e la lingua del modulo (persiano o ' .
        'inglese). 4) Assegna i ruoli di amministratore che possono aprire questo modulo. 5) Salva. La chiave ' .
        'API viene salvata nelle impostazioni del modulo addon e non viene mai mostrata nel pannello di ' .
        'amministrazione, nell’area clienti o nei registri.',
    'help_settings_check_title' => 'Passaggio 3 — Controllare la connessione e il campo telefono (scheda Impostazioni)',
    'help_settings_check_body' => '1) Apri Addon, FlowDS, scheda Impostazioni. 2) Il riquadro Stato della ' .
        'connessione API deve mostrare Connesso, con il tuo URL di base, lo stato della chiave API, ' .
        'l’intervallo di aggiornamento e la lingua. Se mostra Non connesso, correggi prima l’URL di base o ' .
        'la chiave API nel passaggio 2: nient’altro funziona finché non è verde. 3) Nel riquadro Campo ' .
        'telefono cellulare, scegli da dove viene letto il numero di telefono del cliente quando un cliente ' .
        'viene creato in FlowDS: il campo telefono cellulare predefinito o uno dei campi personalizzati del ' .
        'cliente. La scelta viene salvata immediatamente.',
    'help_fields_title' => 'Passaggio 4 — Gruppo di prodotti e i nove campi del servizio',
    'help_fields_body' => '1) Sempre nella scheda Impostazioni, nel riquadro Prodotti seleziona il tuo gruppo ' .
        'di prodotti server dedicati. I suoi prodotti sono elencati con lo stato dei loro campi ' .
        'personalizzati. 2) Per ogni prodotto fai clic su Aggiungi campi. Questo crea i nove campi riservati ' .
        'agli amministratori di cui un servizio ha bisogno: Nome server, Tipo di interfaccia, Nome ' .
        'interfaccia, Banda Mbps, Traffico mensile GB, Calcolo traffico, Dispositivo, Monitor e Indirizzi ' .
        'IP. 3) Ripeti per ogni prodotto del gruppo, e di nuovo ogni volta che crei un nuovo prodotto server ' .
        'dedicato. Il badge accanto a ogni prodotto mostra se i suoi campi esistono. I pulsanti Aggiungi ' .
        'campi e Aggiorna dispositivi/monitor sono abilitati solo per i prodotti il cui modulo in ' .
        'Impostazioni modulo è già FlowDS (passaggio 6); per qualsiasi altro prodotto restano disabilitati ' .
        'con un avviso, perché un amministratore deve prima selezionare il modulo FlowDS nelle Impostazioni ' .
        'modulo di quel prodotto.',
    'help_refresh_title' => 'Passaggio 5 — Aggiornare le opzioni di dispositivi e monitor',
    'help_refresh_body' => 'I menu a discesa Dispositivo e Monitor di ogni servizio vengono compilati ' .
        'dall’API FlowDS. Ogni volta che un dispositivo o un monitor viene aggiunto o rinominato in FlowDS: ' .
        '1) Apri Addon, FlowDS, Impostazioni, seleziona il gruppo di prodotti. 2) Fai clic su Aggiorna ' .
        'dispositivi/monitor per l’intero gruppo per aggiornare tutti i prodotti in una volta, oppure usa il ' .
        'pulsante Aggiorna dispositivi/monitor sulla riga di un singolo prodotto. 3) Le nuove opzioni ' .
        'compaiono quindi nei campi Dispositivo e Monitor dei servizi di quel prodotto. Le opzioni vengono ' .
        'aggiornate solo con questo pulsante, non in tempo reale.',
    'help_product_module_title' => 'Passaggio 6 — Impostazioni modulo del prodotto (configurazione manuale)',
    'help_product_module_body' => 'Per ogni prodotto server dedicato: 1) Modifica il prodotto e apri la sua ' .
        'scheda Impostazioni modulo. 2) Imposta il modulo su FlowDS. 3) Imposta la configurazione ' .
        'automatica su Non configurare automaticamente questo prodotto. Questo è obbligatorio: ogni nuovo ' .
        'servizio deve restare In attesa finché un amministratore non compila i suoi nove campi e fa clic su ' .
        'Crea (passaggio 9), così nessun servizio viene creato in FlowDS con valori vuoti o errati. 4) Salva ' .
        'il prodotto.',
    'help_traffic_addon_title' => 'Passaggio 7 — Creare l’addon traffico e impostarne la quantità',
    'help_traffic_addon_body' => '1) Vai a Configurazione, Addon prodotti e crea un nuovo addon. 2) Imposta ' .
        'il suo tipo su Prodotto indipendente e il suo tipo di prezzo/pagamento su Una tantum. Un addon una ' .
        'tantum non può essere rinnovato e non ha una data di scadenza successiva. 3) Imposta Prodotti ' .
        'applicabili solo sui tuoi prodotti server dedicati. 4) Apri la scheda Impostazioni modulo del ' .
        'prodotto addon, imposta il modulo su Addon traffico FlowDS e nel campo Quantità di traffico (GB) ' .
        'inserisci quanto traffico aggiunge un acquisto di questo addon, in gigabyte, come numero positivo ' .
        '(decimali consentiti, ad esempio 500 o 1.5). Questo campo è l’unico posto in cui viene impostata la ' .
        'quantità: l’addon non ha un campo personalizzato, quindi non crearne uno. La quantità acquistata ' .
        'moltiplica questa quantità. 5) Imposta l’attivazione dell’addon su automatica dopo il pagamento, ' .
        'così un acquisto pagato viene attivato subito e non attende mai un’approvazione manuale. 6) Salva. ' .
        'Ripeti per ogni pacchetto di traffico che vendi (ad esempio addon da 500 GB e 2 TB: inserisci 2000 ' .
        'per quello da 2 TB, le quantità vengono sempre inserite in GB; i valori visualizzati si scalano ' .
        'automaticamente, così 3000 GB viene mostrato come 3 TB), ognuno con la propria quantità nella ' .
        'propria scheda Impostazioni modulo. Un addon traffico può essere acquistato solo per un servizio ' .
        'Attivo; checkout, attivazione e coda lo impongono tutti. 7) Ogni acquisto di traffico porta una ' .
        'chiave di idempotenza stabile legata al suo ordine addon WHMCS, e la stessa chiave viene inviata a ' .
        'ogni tentativo di consegna: se una richiesta va in timeout dopo che FlowDS ha già applicato il ' .
        'traffico, il nuovo tentativo viene riconosciuto come lo stesso acquisto e il traffico non viene mai ' .
        'aggiunto due volte.',
    'help_cron_title' => 'Passaggio 8 — Cron WHMCS (ogni 5 minuti) e coda degli acquisti',
    'help_cron_body' => '1) Assicurati che il cron di sistema WHMCS venga eseguito ogni 5 minuti ' .
        '(Configurazione, Impostazioni di sistema, Impostazioni di automazione mostra il comando cron; ' .
        'pianificalo sul server se non è ancora in esecuzione). 2) Gli acquisti di traffico pagati non ' .
        'vengono inviati a FlowDS al checkout: entrano in una coda e il cron li consegna uno alla volta, così ' .
        'l’API FlowDS non viene mai sommersa. 3) Nella scheda Impostazioni, il riquadro Coda di elaborazione ' .
        'mostra i conteggi in attesa, in elaborazione, completati e non riusciti e l’ora dell’ultima ' .
        'elaborazione. 4) Per consegnare subito gli acquisti in attesa, fai clic su Elabora coda in quel ' .
        'riquadro. 5) La scheda Acquisti elenca ogni acquisto di traffico e se è stato applicato.',
    'help_lifecycle_title' => 'Passaggio 9 — Ciclo di vita del servizio: In attesa, Crea, rinnova, sospendi, termina',
    'help_lifecycle_body' => '1) Quando un cliente ordina un server dedicato, il servizio resta In attesa ' .
        '(passaggio 6). 2) Apri il servizio nell’amministrazione WHMCS e compila tutti e nove i campi: Nome ' .
        'server, Tipo di interfaccia, Nome interfaccia, Banda Mbps, Traffico mensile GB, Calcolo traffico, ' .
        'Dispositivo, Monitor e Indirizzi IP. 3) Fai clic su Crea. Il cliente viene prima controllato in ' .
        'FlowDS e creato automaticamente se manca (il numero di telefono proviene dal campo scelto nel ' .
        'passaggio 3); poi viene creato il servizio. Il codice cliente è l’ID utente WHMCS e il codice ' .
        'servizio è l’ID servizio WHMCS, senza prefissi. 4) Il rinnovo segue le date di registrazione e di ' .
        'scadenza successiva WHMCS; la modalità di azzeramento del traffico viene scelta per prodotto nelle ' .
        'sue Impostazioni modulo (fatturazione, mensile jalali o nessuna). 5) Sospendi blocca il servizio in ' .
        'FlowDS, Riattiva lo sblocca e Termina lo conclude in FlowDS.',
    'help_client_title' => 'Passaggio 10 — Area clienti e uso quotidiano',
    'help_client_body' => 'Nell’area clienti il cliente vede il traffico acquistato, utilizzato e rimanente ' .
        'del suo servizio, un grafico dei consumi e i suoi acquisti di traffico, e può acquistare un addon ' .
        'traffico per lo stesso servizio (solo servizi Attivi). Nel modulo di amministrazione, il Pannello ' .
        'mostra le statistiche generali e il grafico del traffico, la scheda Clienti elenca solo i clienti ' .
        'presenti sia in WHMCS sia in FlowDS, la scheda Servizi elenca allo stesso modo solo i servizi ' .
        'presenti sia in WHMCS sia in FlowDS e mostra consumo e traffico rimanente per servizio, e Acquisti ' .
        'segue ogni acquisto di traffico e il suo stato di applicazione. Le schede di amministrazione si ' .
        'aggiornano automaticamente all’intervallo impostato nel passaggio 2. Quando un amministratore ' .
        'modifica la data di scadenza successiva di un servizio (nextduedate) in WHMCS, la data di fine ' .
        'periodo (ends_at) in FlowDS viene corretta nello stesso momento così entrambe le parti concordano ' .
        'sempre; la sincronizzazione è automatica e un errore FlowDS viene scritto solo nel registro attività ' .
        'WHMCS, senza mai interrompere il salvataggio del servizio.',
    'help_calc_title' => 'Come viene calcolato il traffico',
    'help_calc_body' => 'Il conteggio si basa sui byte grezzi e non viene mai arrotondato: ogni byte ' .
        'segnalato dal dispositivo viene aggiunto esattamente così com’è. Le unità sono decimali e mostrate ' .
        'con il numero prima dell’unità, ad esempio 100 GB e 3 TB, dove 1000 GB equivale a 1 TB. ' .
        'L’assegnazione totale di un servizio è la sua quota mensile più qualsiasi quantità di addon traffico ' .
        'acquistata. Il traffico rimanente è l’assegnazione totale meno il traffico utilizzato. Tutto il ' .
        'conteggio e il calcolo avviene dentro FlowDS; questo modulo mostra solo i numeri segnalati da ' .
        'FlowDS e non li ricalcola né li arrotonda mai.',
    'help_troubleshooting_title' => 'Risoluzione dei problemi',
    'help_troubleshooting_body' => 'API non connessa: controlla l’URL di base (deve terminare con /api/v1/), ' .
        'la chiave API e le sue autorizzazioni, poi ricontrolla il riquadro di stato nella scheda ' .
        'Impostazioni. Campi mancanti su un prodotto: seleziona il suo gruppo di prodotti nella scheda ' .
        'Impostazioni e fai clic su Aggiungi campi per quel prodotto (passaggio 4); se quel pulsante è ' .
        'disabilitato, il modulo FlowDS non è ancora selezionato per il prodotto: selezionalo prima nelle ' .
        'Impostazioni modulo del prodotto (passaggio 6). Elenco Dispositivo o Monitor vuoto: conferma che la ' .
        'connessione sia verde, poi fai clic su Aggiorna dispositivi/monitor per il gruppo (passaggio 5); se ' .
        'resta vuoto, il dispositivo o il monitor non esiste ancora in FlowDS. Acquisto di traffico non ' .
        'applicato: controlla l’acquisto nella scheda Acquisti e i conteggi della coda nella scheda ' .
        'Impostazioni, conferma che il cron WHMCS venga eseguito ogni 5 minuti e fai clic su Elabora coda ' .
        'per consegnarlo ora; conferma anche che la Quantità di traffico (GB) nelle Impostazioni modulo del ' .
        'prodotto addon sia compilata (passaggio 7): senza di essa l’acquisto non può essere messo in coda. ' .
        'Servizio principale non attivo: il traffico può essere acquistato solo per un servizio Attivo, ' .
        'quindi attiva o riattiva prima il servizio, poi lascia che il cliente acquisti di nuovo.',

    'msg_error' => 'Si è verificato un errore. Riprova.',
    'msg_success' => 'L’operazione è stata completata correttamente.',
    'msg_api_error' => 'La risposta di FlowDS non è valida.',
    'msg_api_unreachable' => 'Impossibile collegarsi a FlowDS. Controlla l’URL di base e la chiave API.',
    'msg_no_products' => 'Nessun prodotto trovato per questo gruppo.',
    'msg_fields_added' => 'I campi personalizzati sono stati aggiunti correttamente.',
    'fields_exist' => 'Campi aggiunti',
    'fields_missing' => 'Ancora nessun campo',
    'msg_fields_exist' => 'I campi personalizzati per questo prodotto esistono già.',
    'msg_options_refreshed' => 'Le opzioni sono state aggiornate correttamente.',
    'msg_options_empty' => 'Avviso: l’API non ha restituito dispositivi o monitor, quindi quel menu a ' .
        'discesa resta vuoto. Controlla le autorizzazioni della chiave API (lettura dispositivi/monitor) e ' .
        'che dispositivi/monitor esistano in FlowDS.',
    'msg_invalid_token' => 'Token di sicurezza non valido. Ricarica la pagina del modulo e riprova.',
    'msg_queue_processed' => 'La coda è stata elaborata correttamente.',
    'msg_settings_saved' => 'Le impostazioni sono state salvate correttamente.',
    'msg_module_not_selected' => 'Il modulo FlowDS non è ancora selezionato per questo prodotto; un ' .
        'amministratore deve prima selezionare il modulo FlowDS nelle Impostazioni modulo del prodotto.',
    'msg_phone_field_saved' => 'La selezione del campo telefono è stata salvata.',
    'msg_invalid_request' => 'La richiesta non è valida.',
    'msg_permission_denied' => 'Non hai l’autorizzazione per eseguire questa azione.',
    'msg_loading_error' => 'Caricamento dei dati non riuscito.',

    'btn_save' => 'Salva',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Caricamento…',
    'no_data' => 'Non ci sono dati da visualizzare.',
    'last_refresh' => 'Ultimo aggiornamento',
    'refresh_every' => 'Si aggiorna automaticamente ogni',
    'minutes' => 'minuti',
    'pager_prev' => 'Precedente',
    'pager_next' => 'Successivo',
    'pager_per_page' => 'Righe per pagina',
    'pager_all' => 'Tutto',
    'pager_showing' => 'Visualizzazione di {from}–{to} di {total}',
    'total' => 'Totale',

    'export_excel' => 'Esporta in Excel',
    'export_pdf' => 'Esporta in PDF',
    'filter_date_from' => 'Dalla data',
    'filter_date_to' => 'Alla data',
    'calendar_month' => 'Mese',
    'calendar_year' => 'Anno',
    'filter_customer' => 'Cliente',
    'filter_service' => 'Servizio',
    'filter_all_customers' => 'Tutti i clienti',
    'filter_all_services' => 'Tutti i servizi',
    'filter_apply' => 'Applica filtro',
    'filter_clear' => 'Cancella',
    'col_email' => 'E-mail del cliente',
    'col_price' => 'Importo',
    'col_purchase_datetime' => 'Data e ora di acquisto del traffico',
    'col_traffic_amount' => 'Quantità di traffico acquistata',
    'report_title' => 'Rapporto sugli acquisti di traffico',
    'report_generated' => 'Data di generazione del rapporto',
    'report_period' => 'Periodo del rapporto',
    'report_total_rows' => 'Numero di acquisti',
    'report_total_traffic' => 'Totale traffico acquistato',
    'report_total_amount' => 'Importo totale',
    'help_purchases_title' => 'Scheda Acquisti: filtri ed esportazione Excel e PDF',
    'help_purchases_body' => 'Nella scheda Acquisti puoi filtrare gli acquisti di traffico per data di inizio e fine ' .
        'del calendario jalali e per cliente e servizio tramite gli elenchi a discesa. Applica il filtro per ' .
        'restringere l’elenco o cancellalo per mostrare di nuovo tutto. Le esportazioni Excel e PDF contengono nome ' .
        'ed e-mail del cliente, servizio, data e ora di acquisto del traffico, quantità di traffico acquistata e ' .
        'importo. L’esportazione segue i filtri selezionati e la lingua attuale del modulo. Le esportazioni in ' .
        'persiano e arabo sono da destra a sinistra con un carattere persiano; tutte le altre lingue sono da ' .
        'sinistra a destra.',
    'help_language_title' => 'Lingua e direzione di visualizzazione',
    'help_language_body' => 'Non c’è alcuna impostazione della lingua all’interno del modulo. Nell’area di ' .
        'amministrazione la lingua proviene dalla lingua dell’amministratore WHMCS e nell’area clienti dalla lingua ' .
        'del cliente. Le traduzioni di tutte le lingue WHMCS sono incluse come file nella cartella lang/ del modulo. ' .
        'Persiano, arabo ed ebraico sono visualizzati da destra a sinistra; le altre lingue da sinistra a destra. Le ' .
        'esportazioni Excel e PDF seguono la lingua attuale.',
    'page_title' => 'Gestione FlowDS',
    'filter_sort' => 'Ordinamento',
    'col_id' => 'ID',
    'language_name' => 'Italiano',
    'settings_language' => 'Lingua del modulo',
    'btn_view_services' => 'Visualizza servizi',
    'report_customer_services' => 'Servizi attivi del cliente',
    'filter_all_statuses' => 'Tutti gli stati',
    'filter_all_devices' => 'Tutti i dispositivi',
    'col_service_code' => 'Codice servizio',
);
