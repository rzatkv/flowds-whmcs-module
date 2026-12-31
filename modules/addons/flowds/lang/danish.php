<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Styring af trafikflow til dedikerede servere',
    'tab_dashboard' => 'Dashboard',
    'tab_customers' => 'Kunder',
    'tab_services' => 'Tjenester',
    'tab_settings' => 'Indstillinger',
    'tab_purchases' => 'Køb',
    'tab_about' => 'Om os',
    'about_title' => 'Om FlowDS',
    'about_tagline' => 'Trafikstyring til dedikerede servere, forbundet med WHMCS',
    'about_card1_title' => 'Live trafikovervågning',
    'about_card1_body' => 'Trafik på dedikerede servere måles nøjagtigt, byte for byte, uden afrunding og vises ' .
        'live i WHMCS.',
    'about_card2_title' => 'Altid i gang med at tælle',
    'about_card2_body' => 'Forbruget akkumuleres sikkert i databasen, så et hul eller en slettet rå fil aldrig ' .
        'mister en kundetæller.',
    'about_card3_title' => 'Fuld WHMCS-integration',
    'about_card3_body' => 'Dashboard, kunder, tjenester, trafikkøb, alarmer og produktopsætning, på persisk og ' .
        'engelsk.',
    'about_foot' => 'Lavet til nøjagtig trafikregnskab: hver byte talt, hver kundetæller sikker.',
    'about_credit' => 'Designet og udviklet med ❤️ af Reza Karimi',
    'tab_help' => 'Hjælp',
    'card_active_services' => 'Aktive tjenester',
    'card_purchased' => 'Købt trafik',
    'card_used' => 'Brugt trafik',
    'card_total_customers' => 'Kunder i alt',
    'card_total_services' => 'Tjenester i alt',
    'card_pending_queue' => 'Afventer i kø',
    'chart_title' => 'Diagram over købt vs. brugt trafik',
    'col_customer' => 'Kunde',
    'col_name' => 'Navn',
    'col_services' => 'Tjenester',
    'col_actions' => 'Handlinger',
    'col_service' => 'Tjeneste',
    'col_server' => 'Server',
    'col_status' => 'Status',
    'col_used' => 'Brugt',
    'col_remaining' => 'Tilbage',
    'col_percent' => 'Forbrugsprocent',
    'col_date' => 'Dato',
    'col_amount' => 'Mængde',
    'col_state' => 'Anvendt status',
    'col_product' => 'Produkt',
    'btn_view' => 'Vis',
    'btn_client_profile' => 'Kundeprofil',
    'btn_view_service' => 'Vis tjeneste',
    'btn_add_fields' => 'Tilføj brugerdefinerede felter',
    'btn_refresh_options' => 'Opdater indstillinger',
    'btn_process_queue' => 'Behandl kø',
    'btn_save' => 'Gem',
    'btn_cancel' => 'Annuller',
    'btn_close' => 'Luk',
    'btn_search' => 'Søg',
    'btn_filter' => 'Filtrer',
    'btn_reset' => 'Nulstil',
    'btn_retry' => 'Prøv igen',
    'settings_api_status' => 'API-forbindelsesstatus',
    'settings_connected' => 'Forbundet',
    'settings_not_connected' => 'Ikke forbundet',
    'settings_base_url' => 'API-basis-URL',
    'settings_refresh' => 'Opdater',
    'settings_group' => 'Produktgruppe',
    'settings_products' => 'Produkter',
    'settings_queue' => 'Behandlingskø',
    'settings_api_key' => 'API-nøgle',
    'settings_select_group' => 'Vælg en produktgruppe',
    'settings_select_products' => 'Vælg produkter',
    'settings_refresh_interval' => 'Interval for automatisk opdatering',
    'settings_queue_status' => 'Køstatus',
    'settings_phone_field' => 'Mobiltelefonfelt',
    'settings_phone_field_note' => 'Kundens telefonnummer læses fra dette felt, når kunden oprettes i FlowDS: ' .
        'standardfeltet eller et af de brugerdefinerede kundefelter.',
    'phone_field_default' => 'Standardfelt til mobiltelefon',
    'filter_applied' => 'Anvendt',
    'filter_not_applied' => 'Ikke anvendt',
    'filter_oldest' => 'Ældste først',
    'filter_newest' => 'Nyeste først',
    'filter_all' => 'Alle',
    'filter_search_placeholder' => 'Søg…',
    'state_applied' => 'Anvendt',
    'state_pending' => 'Afventer',
    'state_processing' => 'Behandles',
    'state_done' => 'Færdig',
    'state_failed' => 'Mislykket',
    'status_active' => 'Aktiv',
    'status_suspended' => 'Suspenderet',
    'status_terminated' => 'Afsluttet',
    'status_pending' => 'Afventer',
    'status_cancelled' => 'Annulleret',
    'help_title' => 'Vejledning til opsætning og brug',
    'help_install_title' => 'Trin 1 — Installer filerne',
    'help_install_body' => '1) Udpak release-zipfilen i WHMCS-roden, og bevar mappestrukturen nøjagtigt som den ' .
        'er. 2) Dette installerer de tre moduler under modules/ (FlowDS-addonmodulet samt servermodulerne FlowDS ' .
        'og FlowDS Traffic Addon) plus hooks-filen includes/hooks/flowds.php. Hooks ligger der, fordi nogle ' .
        'WHMCS-installationer ignorerer hooks placeret i en modulemappe — flyt eller omdøb ikke den fil. 3) ' .
        'Opgradering fra en ældre kopi: hvis modules/addons/flowds/hooks.php stadig findes, skal du slette den, så ' .
        'hooks ikke registreres to gange.',
    'help_activation_title' => 'Trin 2 — Aktiver addonmodulet og forbind til FlowDS',
    'help_activation_body' => '1) Gå i WHMCS-administrationen til Konfiguration, Systemindstillinger, ' .
        'Addonmoduler. 2) Aktiver FlowDS, og klik derefter på Konfigurer. 3) Indtast API-basis-URL (for eksempel ' .
        'https://panel.example.com/api/v1/), API-nøglen fra dit FlowDS-panel, opdateringsintervallet for ' .
        'administrationen i minutter (standard 2) og modulets sprog (persisk eller engelsk). 4) Tildel de ' .
        'administratorroller, der må åbne dette modul. 5) Gem. API-nøglen gemmes i addonmodulets indstillinger og ' .
        'vises aldrig i administrationspanelet, kundeområdet eller logfiler.',
    'help_settings_check_title' => 'Trin 3 — Kontroller forbindelsen og telefonfeltet (fanen Indstillinger)',
    'help_settings_check_body' => '1) Åbn Addons, FlowDS, fanen Indstillinger. 2) Boksen API-forbindelsesstatus ' .
        'skal vise Forbundet med din basis-URL, API-nøglens status, opdateringsinterval og sprog. Hvis den viser ' .
        'Ikke forbundet, skal du først rette basis-URL eller API-nøgle i trin 2 — intet andet virker, før dette er ' .
        'grønt. 3) Vælg i boksen Mobiltelefonfelt, hvor kundens telefonnummer læses fra, når en kunde oprettes i ' .
        'FlowDS: standardfeltet til mobiltelefon eller et af de brugerdefinerede kundefelter. Valget gemmes med ' .
        'det samme.',
    'help_fields_title' => 'Trin 4 — Produktgruppe og de ni tjenestefelter',
    'help_fields_body' => '1) Vælg stadig på fanen Indstillinger i boksen Produkter din produktgruppe til ' .
        'dedikerede servere. Dens produkter vises med status for deres brugerdefinerede felter. 2) Klik for hvert ' .
        'produkt på Tilføj felter. Dette opretter de ni felter, som en tjeneste har brug for, og som kun er ' .
        'synlige for administratorer: Servernavn, Grænsefladetype, Grænsefladenavn, Båndbredde Mbps, Månedlig ' .
        'trafik GB, Trafikberegning, Enhed, Monitor og IP-adresser. 3) Gentag for hvert produkt i gruppen og igen, ' .
        'hver gang du opretter et nyt produkt til dedikerede servere. Mærket ved siden af hvert produkt viser, om ' .
        'dets felter findes. Knapperne Tilføj felter og Opdater enheder/monitorer er kun aktiveret for produkter, ' .
        'hvis modul i Modulindstillinger allerede er FlowDS (trin 6); for alle andre produkter forbliver de ' .
        'deaktiveret med en bemærkning, fordi en administrator først skal vælge FlowDS-modulet i det pågældende ' .
        'produkts Modulindstillinger.',
    'help_refresh_title' => 'Trin 5 — Opdater indstillinger for enheder og monitorer',
    'help_refresh_body' => 'Rullelisterne Enhed og Monitor på hver tjeneste udfyldes fra FlowDS-API. Når en enhed ' .
        'eller monitor tilføjes eller omdøbes i FlowDS: 1) Åbn Addons, FlowDS, Indstillinger, og vælg ' .
        'produktgruppen. 2) Klik på Opdater enheder/monitorer for hele gruppen for at opdatere alle produkter på ' .
        'én gang, eller brug knappen Opdater enheder/monitorer på en enkelt produktrække. 3) De nye indstillinger ' .
        'vises derefter i felterne Enhed og Monitor på det pågældende produkts tjenester. Indstillinger opdateres ' .
        'kun med denne knap, ikke live.',
    'help_product_module_title' => 'Trin 6 — Produktets modulindstillinger (manuel opsætning)',
    'help_product_module_body' => 'For hvert produkt til dedikerede servere: 1) Rediger produktet, og åbn dets ' .
        'fane Modulindstillinger. 2) Indstil modulet til FlowDS. 3) Indstil automatisk opsætning til Opsæt ikke ' .
        'dette produkt automatisk. Dette er påkrævet: hver ny tjeneste skal forblive Afventer, indtil en ' .
        'administrator udfylder dens ni felter og klikker på Opret (trin 9), så ingen tjeneste oprettes i FlowDS ' .
        'med tomme eller forkerte værdier. 4) Gem produktet.',
    'help_traffic_addon_title' => 'Trin 7 — Opret trafikaddon og indstil dens mængde',
    'help_traffic_addon_body' => '1) Gå til Konfiguration, Produktaddons, og opret en ny addon. 2) Indstil dens ' .
        'type til Uafhængigt produkt og dens pris-/betalingstype til Engangsbetaling. En engangsaddon kan ikke ' .
        'fornyes og har ingen næste forfaldsdato. 3) Indstil Gældende produkter kun til dine produkter til ' .
        'dedikerede servere. 4) Åbn addonproduktets fane Modulindstillinger, indstil modulet til FlowDS Traffic ' .
        'Addon, og indtast i feltet Trafikmængde (GB), hvor meget trafik ét køb af denne addon tilføjer, i ' .
        'gigabyte, som et positivt tal (decimaler tilladt, for eksempel 500 eller 1,5). Dette felt er det eneste ' .
        'sted, hvor mængden indstilles — addonen har intet brugerdefineret felt, så opret ikke et. Den købte ' .
        'mængde multiplicerer denne mængde. 5) Indstil addonaktivering til automatisk efter betaling, så et betalt ' .
        'køb aktiveres med det samme og aldrig venter på manuel godkendelse. 6) Gem. Gentag for hver trafikpakke, ' .
        'du sælger (for eksempel addons på 500 GB og 2 TB — indtast 2000 for den på 2 TB, mængder indtastes altid ' .
        'i GB; viste værdier skaleres automatisk, så 3000 GB vises som 3 TB), hver med sin egen mængde på sin egen ' .
        'fane Modulindstillinger. En trafikaddon kan kun købes til en Aktiv tjeneste; betaling, aktivering og køen ' .
        'håndhæver alle dette. 7) Hvert trafikkøb har en stabil idempotensnøgle knyttet til dets WHMCS-addonordre, ' .
        'og den samme nøgle sendes ved hvert leveringsforsøg: hvis en anmodning får timeout, efter at FlowDS ' .
        'allerede har anvendt trafikken, genkendes genforsøget som det samme køb, og trafikken tilføjes aldrig to ' .
        'gange.',
    'help_cron_title' => 'Trin 8 — WHMCS-cron (hvert 5. minut) og købskøen',
    'help_cron_body' => '1) Sørg for, at WHMCS-systemcron kører hvert 5. minut (Konfiguration, ' .
        'Systemindstillinger, Automatiseringsindstillinger viser cron-kommandoen; planlæg den på serveren, hvis ' .
        'den ikke allerede kører). 2) Betalte trafikkøb sendes ikke til FlowDS ved betaling: de går i en kø, og ' .
        'cron leverer dem én efter én, så FlowDS-API aldrig oversvømmes. 3) På fanen Indstillinger viser boksen ' .
        'Behandlingskø antal for afventer, behandles, færdig og mislykket samt seneste behandlingstid. 4) Klik på ' .
        'Behandl kø i den boks for at levere ventende køb med det samme. 5) Fanen Køb viser hvert trafikkøb, og om ' .
        'det er blevet anvendt.',
    'help_lifecycle_title' => 'Trin 9 — Tjenestens livscyklus: Afventer, Opret, forny, suspender, afslut',
    'help_lifecycle_body' => '1) Når en kunde bestiller en dedikeret server, forbliver tjenesten Afventer (trin ' .
        '6). 2) Åbn tjenesten i WHMCS-administrationen, og udfyld alle ni felter: Servernavn, Grænsefladetype, ' .
        'Grænsefladenavn, Båndbredde Mbps, Månedlig trafik GB, Trafikberegning, Enhed, Monitor og IP-adresser. 3) ' .
        'Klik på Opret. Kunden kontrolleres først i FlowDS og oprettes automatisk, hvis den mangler ' .
        '(telefonnummeret kommer fra feltet valgt i trin 3); derefter oprettes tjenesten. Kundekoden er ' .
        'WHMCS-bruger-id, og tjenestekoden er WHMCS-tjeneste-id — ingen præfikser. 4) Fornyelse følger ' .
        'WHMCS-registrerings- og næste forfaldsdatoer; tilstanden for nulstilling af trafik vælges pr. produkt i ' .
        'dets Modulindstillinger (fakturering, månedlig Jalali eller ingen). 5) Suspender blokerer tjenesten i ' .
        'FlowDS, Ophæv suspendering fjerner blokeringen, og Afslut afslutter den i FlowDS.',
    'help_client_title' => 'Trin 10 — Kundeområde og daglig brug',
    'help_client_body' => 'I kundeområdet ser kunden den købte, brugte og resterende trafik for sin tjeneste, et ' .
        'forbrugsdiagram og sine trafikkøb og kan købe en trafikaddon til den samme tjeneste (kun Aktive ' .
        'tjenester). I administrationsmodulet viser Dashboard overordnet statistik og trafikdiagrammet, fanen ' .
        'Kunder viser kun kunder, der findes både i WHMCS og FlowDS, fanen Tjenester viser ligeledes kun ' .
        'tjenester, der findes både i WHMCS og FlowDS, og viser forbrug og resterende trafik pr. tjeneste, og Køb ' .
        'følger hvert trafikkøb og dets anvendte status. Administrationsfanerne opdateres automatisk med ' .
        'intervallet indstillet i trin 2. Når en administrator redigerer en tjenestes næste forfaldsdato ' .
        '(nextduedate) i WHMCS, rettes periodens slutdato (ends_at) i FlowDS i samme øjeblik, så begge sider altid ' .
        'stemmer overens; synkroniseringen er automatisk, og en FlowDS-fejl skrives kun til WHMCS-aktivitetsloggen ' .
        'og ødelægger aldrig gemningen af tjenesten.',
    'help_calc_title' => 'Sådan beregnes trafik',
    'help_calc_body' => 'Optællingen er baseret på rå bytes og afrundes aldrig: hver byte, enheden rapporterer, ' .
        'tilføjes nøjagtigt som den er. Enheder er decimaler og vises med tallet før enheden, for eksempel 100 GB ' .
        'og 3 TB, hvor 1000 GB svarer til 1 TB. En tjenestes samlede kvote er dens månedlige kvote plus en ' .
        'eventuel købt trafikaddonmængde. Resterende trafik er den samlede kvote minus den brugte trafik. Al ' .
        'optælling og beregning sker inde i FlowDS; dette modul viser kun de tal, FlowDS rapporterer, og ' .
        'genberegner eller afrunder dem aldrig.',
    'help_troubleshooting_title' => 'Fejlfinding',
    'help_troubleshooting_body' => 'API ikke forbundet: kontroller basis-URL (den skal ende med /api/v1/), ' .
        'API-nøglen og dens rettigheder, og kontroller derefter statusboksen på fanen Indstillinger igen. Felter ' .
        'mangler på et produkt: vælg dets produktgruppe på fanen Indstillinger, og klik på Tilføj felter for det ' .
        'produkt (trin 4); hvis den knap er deaktiveret, er FlowDS-modulet endnu ikke valgt for produktet — vælg ' .
        'det først i produktets Modulindstillinger (trin 6). Listen over enheder eller monitorer er tom: bekræft, ' .
        'at forbindelsen er grøn, og klik derefter på Opdater enheder/monitorer for gruppen (trin 5); hvis den ' .
        'forbliver tom, findes enheden eller monitoren endnu ikke i FlowDS. Trafikkøb ikke anvendt: kontroller ' .
        'købet på fanen Køb og køantallene på fanen Indstillinger, bekræft, at WHMCS-cron kører hvert 5. minut, og ' .
        'klik på Behandl kø for at levere det nu; bekræft også, at Trafikmængde (GB) i addonproduktets ' .
        'Modulindstillinger er udfyldt (trin 7) — uden den kan købet ikke sættes i kø. Hovedtjeneste ikke aktiv: ' .
        'trafik kan kun købes til en Aktiv tjeneste, så aktiver tjenesten eller ophæv dens suspendering først, og ' .
        'lad derefter kunden købe igen.',
    'msg_error' => 'Der opstod en fejl. Prøv igen.',
    'msg_success' => 'Handlingen blev gennemført.',
    'msg_api_error' => 'FlowDS-svaret er ugyldigt.',
    'msg_api_unreachable' => 'Kunne ikke forbinde til FlowDS. Kontroller basis-URL og API-nøgle.',
    'msg_no_products' => 'Der blev ikke fundet produkter for denne gruppe.',
    'msg_fields_added' => 'Brugerdefinerede felter blev tilføjet.',
    'fields_exist' => 'Felter tilføjet',
    'fields_missing' => 'Endnu ingen felter',
    'msg_fields_exist' => 'Brugerdefinerede felter for dette produkt findes allerede.',
    'msg_options_refreshed' => 'Indstillingerne blev opdateret.',
    'msg_options_empty' => 'Advarsel: API returnerede ingen enheder eller ingen monitorer, så den rulleliste ' .
        'forbliver tom. Kontroller API-nøglens rettigheder (læs enheder/monitorer), og at der findes ' .
        'enheder/monitorer i FlowDS.',
    'msg_invalid_token' => 'Ugyldigt sikkerhedstoken. Genindlæs modulsiden, og prøv igen.',
    'msg_queue_processed' => 'Køen blev behandlet.',
    'msg_settings_saved' => 'Indstillingerne blev gemt.',
    'msg_module_not_selected' => 'FlowDS-modulet er endnu ikke valgt for dette produkt; en administrator skal ' .
        'først vælge FlowDS-modulet i produktets Modulindstillinger.',
    'msg_phone_field_saved' => 'Valget af telefonfelt blev gemt.',
    'msg_invalid_request' => 'Anmodningen er ugyldig.',
    'msg_permission_denied' => 'Du har ikke tilladelse til at udføre denne handling.',
    'msg_loading_error' => 'Dataene kunne ikke indlæses.',
    'btn_save' => 'Gem',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Indlæser…',
    'no_data' => 'Der er ingen data at vise.',
    'last_refresh' => 'Sidst opdateret',
    'refresh_every' => 'Opdateres automatisk hver',
    'minutes' => 'minutter',
    'pager_prev' => 'Forrige',
    'pager_next' => 'Næste',
    'pager_per_page' => 'Rækker pr. side',
    'pager_all' => 'Alle',
    'pager_showing' => 'Viser {from}–{to} af {total}',
    'total' => 'I alt',

    'export_excel' => 'Eksportér til Excel',
    'export_pdf' => 'Eksportér til PDF',
    'filter_date_from' => 'Fra dato',
    'filter_date_to' => 'Til dato',
    'calendar_month' => 'Måned',
    'calendar_year' => 'År',
    'filter_customer' => 'Kunde',
    'filter_service' => 'Tjeneste',
    'filter_all_customers' => 'Alle kunder',
    'filter_all_services' => 'Alle tjenester',
    'filter_apply' => 'Anvend filter',
    'filter_clear' => 'Ryd',
    'col_email' => 'Kundens e-mail',
    'col_price' => 'Beløb',
    'col_purchase_datetime' => 'Dato og tid for trafikkøb',
    'col_traffic_amount' => 'Købt trafikmængde',
    'report_title' => 'Rapport over trafikkøb',
    'report_generated' => 'Rapportens udarbejdelsesdato',
    'report_period' => 'Rapportperiode',
    'report_total_rows' => 'Antal køb',
    'report_total_traffic' => 'Samlet købt trafik',
    'report_total_amount' => 'Samlet beløb',
    'help_purchases_title' => 'Fanen Køb: filtre og eksport til Excel og PDF',
    'help_purchases_body' => 'På fanen Køb kan du filtrere trafikkøb efter start- og slutdato i den jalaliske ' .
        'kalender samt efter kunde og tjeneste i rullemenuerne. Anvend filteret for at indsnævre listen, eller ryd ' .
        'det for at vise alt igen. Excel- og PDF-eksporterne indeholder kundens navn og e-mail, tjenesten, dato og ' .
        'tid for trafikkøbet, den købte trafikmængde og beløbet. Eksporten følger de filtre, du har valgt, og ' .
        'modulets aktuelle sprog. Eksport på persisk og arabisk er højre-til-venstre med en persisk skrifttype; alle ' .
        'andre sprog er venstre-til-højre.',
    'help_language_title' => 'Sprog og visningsretning',
    'help_language_body' => 'Der er ingen sprogindstilling i modulet. I administrationsområdet kommer sproget fra ' .
        'WHMCS-administratorens sprog, og i kundeområdet kommer det fra kundens sprog. Oversættelser til alle ' .
        'WHMCS-sprog leveres som filer i modulets lang/-mappe. Persisk, arabisk og hebraisk vises højre-til-venstre; ' .
        'de øvrige sprog vises venstre-til-højre. Excel- og PDF-eksport følger det aktuelle sprog.',
    'page_title' => 'FlowDS-administration',
    'filter_sort' => 'Sortering',
    'col_id' => 'ID',
    'language_name' => 'Dansk',
    'settings_language' => 'Modulsprog',
    'btn_view_services' => 'Vis tjenester',
    'report_customer_services' => 'Kundens aktive tjenester',
    'filter_all_statuses' => 'Alle statusser',
    'filter_all_devices' => 'Alle enheder',
    'col_service_code' => 'Tjenestekode',
);
