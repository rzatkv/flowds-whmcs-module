<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Gestion du flux de trafic des serveurs dédiés',

    'tab_dashboard' => 'Tableau de bord',
    'tab_customers' => 'Clients',
    'tab_services' => 'Services',
    'tab_settings' => 'Paramètres',
    'tab_purchases' => 'Achats',
    'tab_about' => 'À propos',
    'about_title' => 'À propos de FlowDS',
    'about_tagline' => 'Gestion du trafic des serveurs dédiés, connectée à WHMCS',
    'about_card1_title' => 'Surveillance du trafic en direct',
    'about_card1_body' => 'Le trafic des serveurs dédiés est mesuré exactement, octet par octet, ' .
        'sans aucun arrondi, et affiché en direct dans WHMCS.',
    'about_card2_title' => 'Comptage permanent',
    'about_card2_body' => 'La consommation continue de s’accumuler en toute sécurité dans la base de ' .
        'données, de sorte qu’un écart ou un fichier brut supprimé ne fait jamais perdre le compteur d’un client.',
    'about_card3_title' => 'Intégration complète à WHMCS',
    'about_card3_body' => 'Tableau de bord, clients, services, achats de trafic, alertes et ' .
        'configuration des produits, en persan et en anglais.',
    'about_foot' => 'Conçu pour une comptabilité du trafic exacte : chaque octet compté, chaque ' .
        'compteur client en sécurité.',
    'about_credit' => 'Conçu et développé avec ❤️ par Reza Karimi',
    'tab_help' => 'Aide',

    'card_active_services' => 'Services actifs',
    'card_purchased' => 'Trafic acheté',
    'card_used' => 'Trafic utilisé',
    'card_total_customers' => 'Total des clients',
    'card_total_services' => 'Total des services',
    'card_pending_queue' => 'En attente dans la file',

    'chart_title' => 'Graphique du trafic acheté et utilisé',

    'col_customer' => 'Client',
    'col_name' => 'Nom',
    'col_services' => 'Services',
    'col_actions' => 'Actions',
    'col_service' => 'Service',
    'col_server' => 'Serveur',
    'col_status' => 'Statut',
    'col_used' => 'Utilisé',
    'col_remaining' => 'Restant',
    'col_percent' => 'Pourcentage d’utilisation',
    'col_date' => 'Date',
    'col_amount' => 'Quantité',
    'col_state' => 'État d’application',
    'col_product' => 'Produit',

    'btn_view' => 'Afficher',
    'btn_client_profile' => 'Profil du client',
    'btn_view_service' => 'Afficher le service',
    'btn_add_fields' => 'Ajouter les champs personnalisés',
    'btn_refresh_options' => 'Actualiser les options',
    'btn_process_queue' => 'Traiter la file d’attente',
    'btn_save' => 'Enregistrer',
    'btn_cancel' => 'Annuler',
    'btn_close' => 'Fermer',
    'btn_search' => 'Rechercher',
    'btn_filter' => 'Filtrer',
    'btn_reset' => 'Réinitialiser',
    'btn_retry' => 'Réessayer',

    'settings_api_status' => 'État de la connexion API',
    'settings_connected' => 'Connecté',
    'settings_not_connected' => 'Non connecté',
    'settings_base_url' => 'URL de base de l’API',
    'settings_refresh' => 'Actualiser',
    'settings_group' => 'Groupe de produits',
    'settings_products' => 'Produits',
    'settings_queue' => 'File de traitement',
    'settings_api_key' => 'Clé API',
    'settings_select_group' => 'Sélectionnez un groupe de produits',
    'settings_select_products' => 'Sélectionnez des produits',
    'settings_refresh_interval' => 'Intervalle d’actualisation automatique',
    'settings_queue_status' => 'État de la file d’attente',
    'settings_phone_field' => 'Champ du numéro de mobile',
    'settings_phone_field_note' => 'Le numéro de téléphone du client est lu dans ce champ lorsque le client est ' .
        'créé dans FlowDS : le champ par défaut ou l’un des champs personnalisés du client.',
    'phone_field_default' => 'Champ du numéro de mobile par défaut',

    'filter_applied' => 'Appliqué',
    'filter_not_applied' => 'Non appliqué',
    'filter_oldest' => 'Plus anciens d’abord',
    'filter_newest' => 'Plus récents d’abord',
    'filter_all' => 'Tout',
    'filter_search_placeholder' => 'Rechercher…',

    'state_applied' => 'Appliqué',
    'state_pending' => 'En attente',
    'state_processing' => 'En cours de traitement',
    'state_done' => 'Terminé',
    'state_failed' => 'Échoué',

    'status_active' => 'Actif',
    'status_suspended' => 'Suspendu',
    'status_terminated' => 'Résilié',
    'status_pending' => 'En attente',
    'status_cancelled' => 'Annulé',

    'help_title' => 'Guide d’installation et d’utilisation',
    'help_install_title' => 'Étape 1 — Installer les fichiers',
    'help_install_body' => '1) Extrayez le zip de la version à la racine de votre WHMCS, en conservant la ' .
        'structure des dossiers exactement telle quelle. 2) Cela installe les trois modules sous modules/ ' .
        '(le module d’extension FlowDS et les modules serveur FlowDS et Extension de trafic FlowDS) ainsi que ' .
        'le fichier de hooks includes/hooks/flowds.php. Les hooks se trouvent là parce que certaines ' .
        'installations WHMCS ignorent les hooks placés dans le dossier d’un module — ne déplacez ni ne ' .
        'renommez ce fichier. 3) Mise à niveau depuis une ancienne copie : si modules/addons/flowds/hooks.php ' .
        'existe encore, supprimez-le afin que les hooks ne soient pas enregistrés deux fois.',
    'help_activation_title' => 'Étape 2 — Activer le module d’extension et se connecter à FlowDS',
    'help_activation_body' => '1) Dans l’administration WHMCS, allez dans Configuration, Paramètres système, ' .
        'Modules d’extension. 2) Activez FlowDS, puis cliquez sur Configurer. 3) Saisissez l’URL de base de ' .
        'l’API (par exemple https://panel.example.com/api/v1/), la clé API de votre panneau FlowDS, ' .
        'l’intervalle d’actualisation de l’administration en minutes (2 par défaut) et la langue du module ' .
        '(persan ou anglais). 4) Attribuez les rôles d’administrateur autorisés à ouvrir ce module. 5) ' .
        'Enregistrez. La clé API est stockée dans les paramètres du module d’extension et n’est jamais ' .
        'affichée dans le panneau d’administration, l’espace client ni les journaux.',
    'help_settings_check_title' => 'Étape 3 — Vérifier la connexion et le champ téléphone (onglet Paramètres)',
    'help_settings_check_body' => '1) Ouvrez Extensions, FlowDS, onglet Paramètres. 2) L’encadré État de la ' .
        'connexion API doit afficher Connecté, avec votre URL de base, l’état de la clé API, l’intervalle ' .
        'd’actualisation et la langue. S’il affiche Non connecté, corrigez d’abord l’URL de base ou la clé ' .
        'API à l’étape 2 — rien d’autre ne fonctionne tant que ce n’est pas au vert. 3) Dans l’encadré Champ ' .
        'du numéro de mobile, choisissez où le numéro de téléphone du client est lu lorsqu’un client est créé ' .
        'dans FlowDS : le champ du numéro de mobile par défaut ou l’un des champs personnalisés du client. Le ' .
        'choix est enregistré immédiatement.',
    'help_fields_title' => 'Étape 4 — Groupe de produits et les neuf champs du service',
    'help_fields_body' => '1) Toujours dans l’onglet Paramètres, dans l’encadré Produits, sélectionnez votre ' .
        'groupe de produits serveurs dédiés. Ses produits sont listés avec l’état de leurs champs ' .
        'personnalisés. 2) Pour chaque produit, cliquez sur Ajouter les champs. Cela crée les neuf champs ' .
        'réservés aux administrateurs dont un service a besoin : Nom du serveur, Type d’interface, Nom de ' .
        'l’interface, Bande passante Mbps, Trafic mensuel GB, Calcul du trafic, Appareil, Moniteur et Adresses ' .
        'IP. 3) Répétez l’opération pour chaque produit du groupe, et à nouveau chaque fois que vous créez un ' .
        'nouveau produit serveur dédié. Le badge à côté de chaque produit indique si ses champs existent. Les ' .
        'boutons Ajouter les champs et Actualiser les appareils/moniteurs ne sont activés que pour les ' .
        'produits dont le module des Paramètres du module est déjà FlowDS (étape 6) ; pour tout autre produit, ' .
        'ils restent désactivés avec un avis, car un administrateur doit d’abord sélectionner le module FlowDS ' .
        'dans les Paramètres du module de ce produit.',
    'help_refresh_title' => 'Étape 5 — Actualiser les options d’appareils et de moniteurs',
    'help_refresh_body' => 'Les listes déroulantes Appareil et Moniteur de chaque service sont remplies à ' .
        'partir de l’API FlowDS. Chaque fois qu’un appareil ou un moniteur est ajouté ou renommé dans FlowDS : ' .
        '1) Ouvrez Extensions, FlowDS, Paramètres, sélectionnez le groupe de produits. 2) Cliquez sur ' .
        'Actualiser les appareils/moniteurs pour tout le groupe afin de mettre à jour tous les produits en une ' .
        'fois, ou utilisez le bouton Actualiser les appareils/moniteurs sur la ligne d’un seul produit. 3) Les ' .
        'nouvelles options apparaissent alors dans les champs Appareil et Moniteur des services de ce produit. ' .
        'Les options ne sont actualisées que par ce bouton, pas en direct.',
    'help_product_module_title' => 'Étape 6 — Paramètres du module du produit (configuration manuelle)',
    'help_product_module_body' => 'Pour chaque produit serveur dédié : 1) Modifiez le produit et ouvrez son ' .
        'onglet Paramètres du module. 2) Réglez le module sur FlowDS. 3) Réglez la configuration automatique ' .
        'sur Ne pas configurer automatiquement ce produit. C’est obligatoire : chaque nouveau service doit ' .
        'rester En attente jusqu’à ce qu’un administrateur remplisse ses neuf champs et clique sur Créer ' .
        '(étape 9), afin qu’aucun service ne soit créé dans FlowDS avec des valeurs vides ou incorrectes. 4) ' .
        'Enregistrez le produit.',
    'help_traffic_addon_title' => 'Étape 7 — Créer l’extension de trafic et définir sa quantité',
    'help_traffic_addon_body' => '1) Allez dans Configuration, Extensions de produits et créez une nouvelle ' .
        'extension. 2) Réglez son type sur Produit indépendant et son type de tarification/paiement sur ' .
        'Ponctuel. Une extension ponctuelle ne peut pas être renouvelée et n’a pas de date d’échéance ' .
        'suivante. 3) Réglez Produits applicables sur vos produits serveurs dédiés uniquement. 4) Ouvrez ' .
        'l’onglet Paramètres du module du produit d’extension, réglez le module sur Extension de trafic ' .
        'FlowDS, et dans le champ Quantité de trafic (GB) saisissez la quantité de trafic qu’un achat de ' .
        'cette extension ajoute, en gigaoctets, sous forme de nombre positif (décimales autorisées, par ' .
        'exemple 500 ou 1.5). Ce champ est le seul endroit où la quantité est définie — l’extension n’a pas ' .
        'de champ personnalisé, n’en créez donc pas. La quantité achetée multiplie cette quantité. 5) Réglez ' .
        'l’activation de l’extension sur automatique après paiement, afin qu’un achat payé soit activé ' .
        'aussitôt et n’attende jamais une approbation manuelle. 6) Enregistrez. Répétez l’opération pour ' .
        'chaque forfait de trafic que vous vendez (par exemple des extensions de 500 GB et 2 TB — saisissez ' .
        '2000 pour celle de 2 TB, les quantités sont toujours saisies en GB ; les valeurs affichées ' .
        's’adaptent automatiquement, ainsi 3000 GB s’affiche comme 3 TB), chacune avec sa propre quantité dans ' .
        'son propre onglet Paramètres du module. Une extension de trafic ne peut être achetée que pour un ' .
        'service Actif ; la commande, l’activation et la file d’attente l’imposent toutes. 7) Chaque achat de ' .
        'trafic porte une clé d’idempotence stable liée à sa commande d’extension WHMCS, et la même clé est ' .
        'envoyée à chaque tentative de livraison : si une requête expire après que FlowDS a déjà appliqué le ' .
        'trafic, la nouvelle tentative est reconnue comme le même achat et le trafic n’est jamais ajouté deux fois.',
    'help_cron_title' => 'Étape 8 — Cron WHMCS (toutes les 5 minutes) et file d’attente des achats',
    'help_cron_body' => '1) Assurez-vous que le cron système WHMCS s’exécute toutes les 5 minutes ' .
        '(Configuration, Paramètres système, Paramètres d’automatisation affiche la commande cron ; ' .
        'planifiez-la sur le serveur si elle ne s’exécute pas encore). 2) Les achats de trafic payés ne sont ' .
        'pas envoyés à FlowDS lors de la commande : ils entrent dans une file d’attente et le cron les livre ' .
        'un par un, afin que l’API FlowDS ne soit jamais inondée. 3) Dans l’onglet Paramètres, l’encadré ' .
        'File de traitement affiche les nombres en attente, en cours de traitement, terminés et échoués ainsi ' .
        'que l’heure du dernier traitement. 4) Pour livrer immédiatement les achats en attente, cliquez sur ' .
        'Traiter la file d’attente dans cet encadré. 5) L’onglet Achats liste chaque achat de trafic et ' .
        'indique s’il a été appliqué.',
    'help_lifecycle_title' => 'Étape 9 — Cycle de vie du service : En attente, Créer, renouveler, suspendre, résilier',
    'help_lifecycle_body' => '1) Lorsqu’un client commande un serveur dédié, le service reste En attente ' .
        '(étape 6). 2) Ouvrez le service dans l’administration WHMCS et remplissez les neuf champs : Nom du ' .
        'serveur, Type d’interface, Nom de l’interface, Bande passante Mbps, Trafic mensuel GB, Calcul du ' .
        'trafic, Appareil, Moniteur et Adresses IP. 3) Cliquez sur Créer. Le client est d’abord vérifié dans ' .
        'FlowDS et créé automatiquement s’il est absent (le numéro de téléphone provient du champ choisi à ' .
        'l’étape 3) ; ensuite le service est créé. Le code client est l’identifiant utilisateur WHMCS et le ' .
        'code service est l’identifiant de service WHMCS — sans préfixes. 4) Le renouvellement suit les dates ' .
        'd’inscription et d’échéance suivante de WHMCS ; le mode de réinitialisation du trafic est choisi par ' .
        'produit dans ses Paramètres du module (facturation, mensuel jalali ou aucun). 5) Suspendre bloque le ' .
        'service dans FlowDS, Lever la suspension le débloque, et Résilier y met fin dans FlowDS.',
    'help_client_title' => 'Étape 10 — Espace client et utilisation quotidienne',
    'help_client_body' => 'Dans l’espace client, le client voit le trafic acheté, utilisé et restant de son ' .
        'service, un graphique de consommation et ses achats de trafic, et peut acheter une extension de ' .
        'trafic pour le même service (services Actifs uniquement). Dans le module d’administration, le Tableau ' .
        'de bord affiche les statistiques générales et le graphique du trafic, l’onglet Clients ne liste que ' .
        'les clients présents à la fois dans WHMCS et FlowDS, l’onglet Services liste de même uniquement les ' .
        'services présents à la fois dans WHMCS et FlowDS et affiche la consommation et le trafic restant par ' .
        'service, et Achats suit chaque achat de trafic et son état d’application. Les onglets ' .
        'd’administration s’actualisent automatiquement à l’intervalle défini à l’étape 2. Lorsqu’un ' .
        'administrateur modifie la date d’échéance suivante d’un service (nextduedate) dans WHMCS, la date de ' .
        'fin de période (ends_at) dans FlowDS est corrigée au même moment afin que les deux côtés concordent ' .
        'toujours ; la synchronisation est automatique et un échec de FlowDS est seulement écrit dans le ' .
        'journal d’activité WHMCS, sans jamais interrompre l’enregistrement du service.',
    'help_calc_title' => 'Comment le trafic est calculé',
    'help_calc_body' => 'Le comptage est basé sur les octets bruts et n’est jamais arrondi : chaque octet ' .
        'rapporté par l’appareil est ajouté exactement tel quel. Les unités sont décimales et affichées avec ' .
        'le nombre avant l’unité, par exemple 100 GB et 3 TB, où 1000 GB équivaut à 1 TB. L’allocation ' .
        'totale d’un service est son quota mensuel plus toute quantité d’extension de trafic achetée. Le ' .
        'trafic restant est l’allocation totale moins le trafic utilisé. Tout le comptage et le calcul se ' .
        'font dans FlowDS ; ce module affiche seulement les nombres rapportés par FlowDS et ne les recalcule ' .
        'ni ne les arrondit jamais.',
    'help_troubleshooting_title' => 'Dépannage',
    'help_troubleshooting_body' => 'API non connectée : vérifiez l’URL de base (elle doit se terminer par ' .
        '/api/v1/), la clé API et ses autorisations, puis revérifiez l’encadré d’état de l’onglet Paramètres. ' .
        'Champs manquants sur un produit : sélectionnez son groupe de produits dans l’onglet Paramètres et ' .
        'cliquez sur Ajouter les champs pour ce produit (étape 4) ; si ce bouton est désactivé, le module ' .
        'FlowDS n’est pas encore sélectionné pour le produit — sélectionnez-le d’abord dans les Paramètres du ' .
        'module du produit (étape 6). Liste Appareil ou Moniteur vide : confirmez que la connexion est au ' .
        'vert, puis cliquez sur Actualiser les appareils/moniteurs pour le groupe (étape 5) ; si elle reste ' .
        'vide, l’appareil ou le moniteur n’existe pas encore dans FlowDS. Achat de trafic non appliqué : ' .
        'vérifiez l’achat dans l’onglet Achats et les nombres de la file dans l’onglet Paramètres, confirmez ' .
        'que le cron WHMCS s’exécute toutes les 5 minutes, et cliquez sur Traiter la file d’attente pour le ' .
        'livrer maintenant ; confirmez aussi que la Quantité de trafic (GB) des Paramètres du module du ' .
        'produit d’extension est remplie (étape 7) — sans elle, l’achat ne peut pas être mis en file ' .
        'd’attente. Service parent non actif : le trafic ne peut être acheté que pour un service Actif, ' .
        'activez donc ou levez la suspension du service d’abord, puis laissez le client acheter à nouveau.',

    'msg_error' => 'Une erreur s’est produite. Veuillez réessayer.',
    'msg_success' => 'L’opération s’est terminée avec succès.',
    'msg_api_error' => 'La réponse de FlowDS est invalide.',
    'msg_api_unreachable' => 'Impossible de se connecter à FlowDS. Vérifiez l’URL de base et la clé API.',
    'msg_no_products' => 'Aucun produit n’a été trouvé pour ce groupe.',
    'msg_fields_added' => 'Les champs personnalisés ont été ajoutés avec succès.',
    'fields_exist' => 'Champs ajoutés',
    'fields_missing' => 'Aucun champ pour le moment',
    'msg_fields_exist' => 'Les champs personnalisés de ce produit existent déjà.',
    'msg_options_refreshed' => 'Les options ont été actualisées avec succès.',
    'msg_options_empty' => 'Avertissement : l’API n’a renvoyé aucun appareil ou aucun moniteur, cette liste ' .
        'déroulante reste donc vide. Vérifiez les autorisations de la clé API (lecture des ' .
        'appareils/moniteurs) et que des appareils/moniteurs existent dans FlowDS.',
    'msg_invalid_token' => 'Jeton de sécurité invalide. Rechargez la page du module et réessayez.',
    'msg_queue_processed' => 'La file d’attente a été traitée avec succès.',
    'msg_settings_saved' => 'Les paramètres ont été enregistrés avec succès.',
    'msg_module_not_selected' => 'Le module FlowDS n’est pas encore sélectionné pour ce produit ; un ' .
        'administrateur doit d’abord sélectionner le module FlowDS dans les Paramètres du module du produit.',
    'msg_phone_field_saved' => 'La sélection du champ téléphone a été enregistrée.',
    'msg_invalid_request' => 'La requête est invalide.',
    'msg_permission_denied' => 'Vous n’avez pas la permission d’effectuer cette action.',
    'msg_loading_error' => 'Échec du chargement des données.',

    'btn_save' => 'Enregistrer',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Chargement…',
    'no_data' => 'Il n’y a aucune donnée à afficher.',
    'last_refresh' => 'Dernière actualisation',
    'refresh_every' => 'Actualisation automatique toutes les',
    'minutes' => 'minutes',
    'pager_prev' => 'Précédent',
    'pager_next' => 'Suivant',
    'pager_per_page' => 'Lignes par page',
    'pager_all' => 'Tout',
    'pager_showing' => 'Affichage de {from} à {to} sur {total}',
    'total' => 'Total',

    'export_excel' => 'Exporter vers Excel',
    'export_pdf' => 'Exporter vers PDF',
    'filter_date_from' => 'Date de début',
    'filter_date_to' => 'Date de fin',
    'calendar_month' => 'Mois',
    'calendar_year' => 'Année',
    'filter_customer' => 'Client',
    'filter_service' => 'Service',
    'filter_all_customers' => 'Tous les clients',
    'filter_all_services' => 'Tous les services',
    'filter_apply' => 'Appliquer le filtre',
    'filter_clear' => 'Effacer',
    'col_email' => 'E-mail du client',
    'col_price' => 'Montant',
    'col_purchase_datetime' => 'Date et heure d’achat de trafic',
    'col_traffic_amount' => 'Quantité de trafic achetée',
    'report_title' => 'Rapport des achats de trafic',
    'report_generated' => 'Date d’établissement du rapport',
    'report_period' => 'Période du rapport',
    'report_total_rows' => 'Nombre d’achats',
    'report_total_traffic' => 'Total du trafic acheté',
    'report_total_amount' => 'Montant total',
    'help_purchases_title' => 'Onglet Achats : filtres et export Excel et PDF',
    'help_purchases_body' => 'Dans l’onglet Achats, vous pouvez filtrer les achats de trafic par date de début et de ' .
        'fin du calendrier jalali, ainsi que par client et par service à l’aide des listes déroulantes. Appliquez le ' .
        'filtre pour restreindre la liste ou effacez-le pour tout afficher à nouveau. Les exports Excel et PDF ' .
        'contiennent le nom et l’e-mail du client, le service, la date et l’heure d’achat de trafic, la quantité de ' .
        'trafic achetée et le montant. L’export suit les filtres que vous avez sélectionnés et la langue actuelle du ' .
        'module. Les exports en persan et en arabe sont de droite à gauche avec une police persane ; toutes les ' .
        'autres langues sont de gauche à droite.',
    'help_language_title' => 'Langue et sens d’affichage',
    'help_language_body' => 'Il n’y a aucun réglage de langue dans le module. Dans l’espace d’administration, la ' .
        'langue vient de la langue de l’administrateur WHMCS, et dans l’espace client, de la langue du client. Les ' .
        'traductions de toutes les langues de WHMCS sont fournies sous forme de fichiers dans le dossier lang/ du ' .
        'module. Le persan, l’arabe et l’hébreu s’affichent de droite à gauche ; les autres langues de gauche à ' .
        'droite. Les exports Excel et PDF suivent la langue actuelle.',
    'page_title' => 'Gestion FlowDS',
    'filter_sort' => 'Tri',
    'col_id' => 'ID',
    'language_name' => 'Français',
    'settings_language' => 'Langue du module',
    'btn_view_services' => 'Afficher les services',
    'report_customer_services' => 'Services actifs du client',
    'filter_all_statuses' => 'Tous les statuts',
    'filter_all_devices' => 'Tous les appareils',
    'col_service_code' => 'Code du service',
);
