<?php
/**
 * FlowDS Traffic Addon — Italian language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical to lang/farsi.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'Addon traffico FlowDS',
    'description' => 'Acquisto una tantum di traffico per un servizio FlowDS attivo. Il traffico acquistato viene ' .
        'messo in coda e applicato dalla coda cron di FlowDS; non viene mai applicato direttamente al checkout.',

    'config_traffic_amount' => 'Quantità di traffico (GB)',
    'config_traffic_amount_description' => 'Inserisci un numero positivo (decimali consentiti, ad esempio 500 o ' .
        '1.5). Quanto traffico aggiunge un acquisto di questo addon, in gigabyte; la quantità acquistata lo ' .
        'moltiplica. Imposta il tipo di prezzo di questo addon su Una tantum e la sua attivazione su automatica ' .
        'dopo il pagamento: un addon una tantum non è rinnovabile, non ha una data di scadenza successiva e questo ' .
        'modulo non lo rinnova mai. Il traffico può essere acquistato solo per un servizio Attivo.',

    'error_addon_not_found' => 'Impossibile trovare l’istanza dell’addon traffico FlowDS.',
    'error_parent_not_found' => 'Impossibile trovare il servizio principale di questo addon traffico.',
    'error_parent_not_active' => 'Il traffico può essere acquistato solo per un servizio attivo. Il servizio ' .
        'principale non è attivo.',
    'error_user_not_found' => 'Impossibile determinare il proprietario di questo addon traffico.',
    'error_invalid_traffic_amount' => 'La quantità di traffico per questo addon non è impostata. Apri il ' .
        'prodotto addon, vai alla sua scheda Impostazioni modulo, inserisci la Quantità di traffico (GB), salva e ' .
        'riprova.',
    'error_invalid_quantity' => 'La quantità di questo addon traffico non è un numero positivo.',
    'error_enqueue_failed' => 'Impossibile mettere in coda l’acquisto di traffico. Controlla le impostazioni ' .
        'del modulo addon FlowDS e riprova.',
    'error_generic' => 'Impossibile elaborare l’acquisto di traffico.',

    'client_title' => 'Traffico acquistato',
    'client_amount' => 'Quantità di traffico',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Stato',
    'client_status_queued' => 'In coda — verrà applicato a breve',
    'client_status_processing' => 'Applicazione in corso',
    'client_status_applied' => 'Applicato al tuo servizio',
    'client_status_failed' => 'Applicazione non riuscita — contatta l’assistenza',
    'client_status_cancelled' => 'Annullato',
    'client_status_unknown' => 'Conferma in attesa',
    'client_no_record' => 'Non è ancora stato trovato alcun record di applicazione del traffico per questo acquisto.',
    'client_note' => 'Questo è un acquisto di traffico una tantum. Non si rinnova automaticamente; acquista un ' .
        'nuovo addon traffico ogni volta che hai bisogno di altro traffico.',

    'cart_error_parent_not_active' => 'Gli addon traffico possono essere acquistati solo per un servizio attivo.',
    'terminate_cancelled_note' => 'Annullato dalla terminazione dell’addon traffico prima che il traffico ' .
        'fosse applicato.',
];
