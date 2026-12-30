<?php
/**
 * FlowDS Traffic Addon — French language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical to lang/farsi.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'Extension de trafic FlowDS',
    'description' => 'Achat ponctuel de trafic pour un service FlowDS actif. Le trafic acheté est mis en file ' .
        'd’attente et appliqué par la file cron de FlowDS ; il n’est jamais appliqué directement lors de la commande.',

    'config_traffic_amount' => 'Quantité de trafic (GB)',
    'config_traffic_amount_description' => 'Saisissez un nombre positif (décimales autorisées, par exemple 500 ' .
        'ou 1.5). Quantité de trafic, en gigaoctets, ajoutée par chaque achat de cette extension ; la quantité ' .
        'achetée la multiplie. Réglez le type de tarification de cette extension sur Ponctuel et son activation ' .
        'sur automatique après paiement : une extension ponctuelle n’est pas renouvelable, n’a pas de date ' .
        'd’échéance suivante et ce module ne la renouvelle jamais. Le trafic ne peut être acheté que pour un ' .
        'service Actif.',

    'error_addon_not_found' => 'L’instance de l’extension de trafic FlowDS est introuvable.',
    'error_parent_not_found' => 'Le service parent de cette extension de trafic est introuvable.',
    'error_parent_not_active' => 'Le trafic ne peut être acheté que pour un service actif. Le service parent ' .
        'n’est pas actif.',
    'error_user_not_found' => 'Le propriétaire de cette extension de trafic n’a pas pu être déterminé.',
    'error_invalid_traffic_amount' => 'La quantité de trafic de cette extension n’est pas définie. Ouvrez le ' .
        'produit de l’extension, allez dans son onglet Paramètres du module, saisissez la Quantité de trafic ' .
        '(GB), enregistrez, puis réessayez.',
    'error_invalid_quantity' => 'La quantité de cette extension de trafic n’est pas un nombre positif.',
    'error_enqueue_failed' => 'L’achat de trafic n’a pas pu être mis en file d’attente. Vérifiez les ' .
        'paramètres du module d’extension FlowDS et réessayez.',
    'error_generic' => 'L’achat de trafic n’a pas pu être traité.',

    'client_title' => 'Trafic acheté',
    'client_amount' => 'Quantité de trafic',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Statut',
    'client_status_queued' => 'En file d’attente — sera appliqué sous peu',
    'client_status_processing' => 'Application en cours',
    'client_status_applied' => 'Appliqué à votre service',
    'client_status_failed' => 'Échec de l’application — veuillez contacter l’assistance',
    'client_status_cancelled' => 'Annulé',
    'client_status_unknown' => 'Confirmation en attente',
    'client_no_record' => 'Aucun enregistrement d’application du trafic n’a encore été trouvé pour cet achat.',
    'client_note' => 'Il s’agit d’un achat ponctuel de trafic. Il ne se renouvelle pas automatiquement ; ' .
        'achetez une nouvelle extension de trafic dès que vous avez besoin de trafic supplémentaire.',

    'cart_error_parent_not_active' => 'Les extensions de trafic ne peuvent être achetées que pour un service actif.',
    'terminate_cancelled_note' => 'Annulé par la résiliation de l’extension de trafic avant l’application du trafic.',
];
