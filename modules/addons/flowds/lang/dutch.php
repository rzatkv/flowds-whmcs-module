<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Beheer van verkeersstroom voor dedicated servers',
    'tab_dashboard' => 'Dashboard',
    'tab_customers' => 'Klanten',
    'tab_services' => 'Diensten',
    'tab_settings' => 'Instellingen',
    'tab_purchases' => 'Aankopen',
    'tab_about' => 'Over ons',
    'about_title' => 'Over FlowDS',
    'about_tagline' => 'Verkeersbeheer voor dedicated servers, verbonden met WHMCS',
    'about_card1_title' => 'Live verkeersmonitoring',
    'about_card1_body' => 'Het verkeer van dedicated servers wordt exact gemeten, byte voor byte, zonder ' .
        'afronding, en live weergegeven in WHMCS.',
    'about_card2_title' => 'Altijd aan het tellen',
    'about_card2_body' => 'Het verbruik blijft veilig oplopen in de database, zodat een onderbreking of een ' .
        'verwijderd ruw bestand nooit een klantenteller kwijtraakt.',
    'about_card3_title' => 'Volledige WHMCS-integratie',
    'about_card3_body' => 'Dashboard, klanten, diensten, verkeersaankopen, meldingen en productinstellingen, in ' .
        'het Perzisch en Engels.',
    'about_foot' => 'Gemaakt voor exacte verkeersadministratie: elke byte geteld, elke klantenteller veilig.',
    'about_credit' => 'Ontworpen en ontwikkeld met ❤️ door Reza Karimi',
    'tab_help' => 'Help',
    'card_active_services' => 'Actieve diensten',
    'card_purchased' => 'Gekocht verkeer',
    'card_used' => 'Verbruikt verkeer',
    'card_total_customers' => 'Totaal aantal klanten',
    'card_total_services' => 'Totaal aantal diensten',
    'card_pending_queue' => 'In behandeling in wachtrij',
    'chart_title' => 'Grafiek gekocht versus verbruikt verkeer',
    'col_customer' => 'Klant',
    'col_name' => 'Naam',
    'col_services' => 'Diensten',
    'col_actions' => 'Acties',
    'col_service' => 'Dienst',
    'col_server' => 'Server',
    'col_status' => 'Status',
    'col_used' => 'Verbruikt',
    'col_remaining' => 'Resterend',
    'col_percent' => 'Verbruikspercentage',
    'col_date' => 'Datum',
    'col_amount' => 'Hoeveelheid',
    'col_state' => 'Toegepaste status',
    'col_product' => 'Product',
    'btn_view' => 'Bekijken',
    'btn_client_profile' => 'Klantprofiel',
    'btn_view_service' => 'Dienst bekijken',
    'btn_add_fields' => 'Aangepaste velden toevoegen',
    'btn_refresh_options' => 'Opties vernieuwen',
    'btn_process_queue' => 'Wachtrij verwerken',
    'btn_save' => 'Opslaan',
    'btn_cancel' => 'Annuleren',
    'btn_close' => 'Sluiten',
    'btn_search' => 'Zoeken',
    'btn_filter' => 'Filteren',
    'btn_reset' => 'Resetten',
    'btn_retry' => 'Opnieuw proberen',
    'settings_api_status' => 'API-verbindingsstatus',
    'settings_connected' => 'Verbonden',
    'settings_not_connected' => 'Niet verbonden',
    'settings_base_url' => 'API-basis-URL',
    'settings_refresh' => 'Vernieuwen',
    'settings_group' => 'Productgroep',
    'settings_products' => 'Producten',
    'settings_queue' => 'Verwerkingswachtrij',
    'settings_api_key' => 'API-sleutel',
    'settings_select_group' => 'Selecteer een productgroep',
    'settings_select_products' => 'Selecteer producten',
    'settings_refresh_interval' => 'Interval voor automatisch vernieuwen',
    'settings_queue_status' => 'Wachtrijstatus',
    'settings_phone_field' => 'Mobiel telefoonveld',
    'settings_phone_field_note' => 'Het telefoonnummer van de klant wordt uit dit veld gelezen wanneer de klant in ' .
        'FlowDS wordt aangemaakt: het standaardveld of een van de aangepaste klantvelden.',
    'phone_field_default' => 'Standaardveld voor mobiel telefoonnummer',
    'filter_applied' => 'Toegepast',
    'filter_not_applied' => 'Niet toegepast',
    'filter_oldest' => 'Oudste eerst',
    'filter_newest' => 'Nieuwste eerst',
    'filter_all' => 'Alle',
    'filter_search_placeholder' => 'Zoeken…',
    'state_applied' => 'Toegepast',
    'state_pending' => 'In behandeling',
    'state_processing' => 'Wordt verwerkt',
    'state_done' => 'Voltooid',
    'state_failed' => 'Mislukt',
    'status_active' => 'Actief',
    'status_suspended' => 'Opgeschort',
    'status_terminated' => 'Beëindigd',
    'status_pending' => 'In behandeling',
    'status_cancelled' => 'Geannuleerd',
    'help_title' => 'Handleiding voor installatie en gebruik',
    'help_install_title' => 'Stap 1 — Installeer de bestanden',
    'help_install_body' => '1) Pak het release-zipbestand uit in de hoofdmap van WHMCS en behoud de mapstructuur ' .
        'precies zoals deze is. 2) Hiermee worden de drie modules onder modules/ geïnstalleerd (de ' .
        'FlowDS-addonmodule en de servermodules FlowDS en FlowDS Traffic Addon) plus het hooks-bestand ' .
        'includes/hooks/flowds.php. De hooks staan daar omdat sommige WHMCS-installaties hooks in een modulemap ' .
        'negeren — verplaats of hernoem dat bestand niet. 3) Upgrade vanaf een oudere kopie: als ' .
        'modules/addons/flowds/hooks.php nog bestaat, verwijder het dan zodat de hooks niet dubbel worden ' .
        'geregistreerd.',
    'help_activation_title' => 'Stap 2 — Activeer de addonmodule en verbind met FlowDS',
    'help_activation_body' => '1) Ga in het WHMCS-beheer naar Configuratie, Systeeminstellingen, Addonmodules. 2) ' .
        'Activeer FlowDS en klik vervolgens op Configureren. 3) Voer de API-basis-URL in (bijvoorbeeld ' .
        'https://panel.example.com/api/v1/), de API-sleutel uit uw FlowDS-paneel, het vernieuwingsinterval voor ' .
        'het beheer in minuten (standaard 2) en de moduletaal (Perzisch of Engels). 4) Wijs de beheerdersrollen ' .
        'toe die deze module mogen openen. 5) Sla op. De API-sleutel wordt opgeslagen in de instellingen van de ' .
        'addonmodule en wordt nooit getoond in het beheerpaneel, het klantgebied of de logbestanden.',
    'help_settings_check_title' => 'Stap 3 — Controleer de verbinding en het telefoonveld (tabblad Instellingen)',
    'help_settings_check_body' => '1) Open Addons, FlowDS, tabblad Instellingen. 2) Het vak API-verbindingsstatus ' .
        'moet Verbonden tonen, met uw basis-URL, de status van de API-sleutel, het vernieuwingsinterval en de ' .
        'taal. Als er Niet verbonden staat, corrigeer dan eerst de basis-URL of API-sleutel in stap 2 — niets ' .
        'anders werkt totdat dit groen is. 3) Kies in het vak Mobiel telefoonveld waar het telefoonnummer van de ' .
        'klant wordt gelezen wanneer een klant in FlowDS wordt aangemaakt: het standaardveld voor mobiele ' .
        'telefoons of een van de aangepaste klantvelden. De keuze wordt direct opgeslagen.',
    'help_fields_title' => 'Stap 4 — Productgroep en de negen dienstvelden',
    'help_fields_body' => '1) Selecteer nog steeds op het tabblad Instellingen, in het vak Producten, uw ' .
        'productgroep voor dedicated servers. De producten daarvan worden weergegeven met de status van hun ' .
        'aangepaste velden. 2) Klik voor elk product op Velden toevoegen. Hiermee worden de negen velden ' .
        'aangemaakt die een dienst nodig heeft en die alleen voor beheerders zichtbaar zijn: Servernaam, ' .
        'Interfacetype, Interfacenaam, Bandbreedte Mbps, Maandelijks verkeer GB, Verkeersberekening, Apparaat, ' .
        'Monitor en IP-adressen. 3) Herhaal dit voor elk product in de groep, en opnieuw telkens wanneer u een ' .
        'nieuw product voor dedicated servers aanmaakt. De badge naast elk product toont of de velden ervan ' .
        'bestaan. De knoppen Velden toevoegen en Apparaten/monitors vernieuwen zijn alleen ingeschakeld voor ' .
        'producten waarvan de module in de Module-instellingen al FlowDS is (stap 6); voor elk ander product ' .
        'blijven ze uitgeschakeld met een melding, omdat een beheerder eerst de FlowDS-module moet selecteren in ' .
        'de Module-instellingen van dat product.',
    'help_refresh_title' => 'Stap 5 — Vernieuw de opties voor apparaten en monitors',
    'help_refresh_body' => 'De vervolgkeuzelijsten Apparaat en Monitor bij elke dienst worden gevuld vanuit de ' .
        'FlowDS-API. Telkens wanneer een apparaat of monitor in FlowDS wordt toegevoegd of hernoemd: 1) Open ' .
        'Addons, FlowDS, Instellingen en selecteer de productgroep. 2) Klik op Apparaten/monitors vernieuwen voor ' .
        'de hele groep om alle producten tegelijk bij te werken, of gebruik de knop Apparaten/monitors vernieuwen ' .
        'op de rij van één product. 3) De nieuwe opties verschijnen dan in de velden Apparaat en Monitor van de ' .
        'diensten van dat product. Opties worden alleen met deze knop vernieuwd, niet live.',
    'help_product_module_title' => 'Stap 6 — Module-instellingen van het product (handmatige instelling)',
    'help_product_module_body' => 'Voor elk product voor dedicated servers: 1) Bewerk het product en open het ' .
        'tabblad Module-instellingen. 2) Stel de module in op FlowDS. 3) Stel de automatische installatie in op ' .
        'Dit product niet automatisch installeren. Dit is vereist: elke nieuwe dienst moet In behandeling blijven ' .
        'totdat een beheerder de negen velden invult en op Aanmaken klikt (stap 9), zodat er geen dienst in FlowDS ' .
        'wordt aangemaakt met lege of verkeerde waarden. 4) Sla het product op.',
    'help_traffic_addon_title' => 'Stap 7 — Maak de verkeersaddon aan en stel de hoeveelheid in',
    'help_traffic_addon_body' => '1) Ga naar Configuratie, Productaddons en maak een nieuwe addon aan. 2) Stel het ' .
        'type in op Onafhankelijk product en het prijs-/betalingstype op Eenmalig. Een eenmalige addon kan niet ' .
        'worden verlengd en heeft geen volgende vervaldatum. 3) Stel Toepasbare producten alleen in op uw ' .
        'producten voor dedicated servers. 4) Open het tabblad Module-instellingen van het addonproduct, stel de ' .
        'module in op FlowDS Traffic Addon en voer in het veld Verkeershoeveelheid (GB) in hoeveel verkeer één ' .
        'aankoop van deze addon toevoegt, in gigabytes, als positief getal (decimalen toegestaan, bijvoorbeeld 500 ' .
        'of 1,5). Dit veld is de enige plaats waar de hoeveelheid wordt ingesteld — de addon heeft geen aangepast ' .
        'veld, maak er dus geen aan. De gekochte hoeveelheid vermenigvuldigt deze hoeveelheid. 5) Stel de ' .
        'activering van de addon in op automatisch na betaling, zodat een betaalde aankoop direct wordt ' .
        'geactiveerd en nooit wacht op handmatige goedkeuring. 6) Sla op. Herhaal dit voor elk verkeerspakket dat ' .
        'u verkoopt (bijvoorbeeld addons van 500 GB en 2 TB — voer 2000 in voor die van 2 TB, hoeveelheden worden ' .
        'altijd in GB ingevoerd; weergegeven waarden schalen automatisch, zodat 3000 GB als 3 TB wordt getoond), ' .
        'elk met de eigen hoeveelheid in het eigen tabblad Module-instellingen. Een verkeersaddon kan alleen ' .
        'worden gekocht voor een Actieve dienst; afrekenen, activering en de wachtrij dwingen dit allemaal af. 7) ' .
        'Elke verkeersaankoop heeft een stabiele idempotentiesleutel die aan de WHMCS-addonbestelling is ' .
        'gekoppeld, en dezelfde sleutel wordt bij elke leveringspoging verzonden: als een verzoek een time-out ' .
        'krijgt nadat FlowDS het verkeer al heeft toegepast, wordt de nieuwe poging herkend als dezelfde aankoop ' .
        'en wordt het verkeer nooit dubbel toegevoegd.',
    'help_cron_title' => 'Stap 8 — WHMCS-cron (elke 5 minuten) en de aankoopwachtrij',
    'help_cron_body' => '1) Zorg ervoor dat de WHMCS-systeemcron elke 5 minuten draait (Configuratie, ' .
        'Systeeminstellingen, Automatiseringsinstellingen toont de cron-opdracht; plan deze op de server als deze ' .
        'nog niet draait). 2) Betaalde verkeersaankopen worden bij het afrekenen niet naar FlowDS verzonden: ze ' .
        'komen in een wachtrij en de cron levert ze één voor één, zodat de FlowDS-API nooit wordt overspoeld. 3) ' .
        'Op het tabblad Instellingen toont het vak Verwerkingswachtrij de aantallen in behandeling, wordt ' .
        'verwerkt, voltooid en mislukt en de laatst verwerkte tijd. 4) Klik in dat vak op Wachtrij verwerken om ' .
        'wachtende aankopen direct te leveren. 5) Het tabblad Aankopen vermeldt elke verkeersaankoop en of deze is ' .
        'toegepast.',
    'help_lifecycle_title' => 'Stap 9 — Levenscyclus van de dienst: In behandeling, Aanmaken, verlengen, ' .
        'opschorten, beëindigen',
    'help_lifecycle_body' => '1) Wanneer een klant een dedicated server bestelt, blijft de dienst In behandeling ' .
        '(stap 6). 2) Open de dienst in het WHMCS-beheer en vul alle negen velden in: Servernaam, Interfacetype, ' .
        'Interfacenaam, Bandbreedte Mbps, Maandelijks verkeer GB, Verkeersberekening, Apparaat, Monitor en ' .
        'IP-adressen. 3) Klik op Aanmaken. De klant wordt eerst in FlowDS gecontroleerd en automatisch aangemaakt ' .
        'als deze ontbreekt (het telefoonnummer komt uit het veld dat in stap 3 is gekozen); daarna wordt de ' .
        'dienst aangemaakt. De klantcode is het WHMCS-gebruikers-id en de dienstcode is het WHMCS-dienst-id — geen ' .
        'voorvoegsels. 4) Verlenging volgt de WHMCS-registratie- en volgende vervaldata; de modus voor het ' .
        'resetten van verkeer wordt per product gekozen in de Module-instellingen (facturering, maandelijks Jalali ' .
        'of geen). 5) Opschorten blokkeert de dienst in FlowDS, Opschorting opheffen deblokkeert deze en ' .
        'Beëindigen sluit deze af in FlowDS.',
    'help_client_title' => 'Stap 10 — Klantgebied en dagelijks gebruik',
    'help_client_body' => 'In het klantgebied ziet de klant het gekochte, verbruikte en resterende verkeer van de ' .
        'dienst, een verbruiksgrafiek en de verkeersaankopen, en kan een verkeersaddon kopen voor dezelfde dienst ' .
        '(alleen Actieve diensten). In de beheermodule toont het Dashboard algemene statistieken en de ' .
        'verkeersgrafiek, vermeldt het tabblad Klanten alleen klanten die zowel in WHMCS als in FlowDS aanwezig ' .
        'zijn, vermeldt het tabblad Diensten eveneens alleen diensten die zowel in WHMCS als in FlowDS aanwezig ' .
        'zijn en toont het verbruik en resterend verkeer per dienst, en volgt Aankopen elke verkeersaankoop en de ' .
        'toegepaste status ervan. De beheertabbladen vernieuwen automatisch met het interval dat in stap 2 is ' .
        'ingesteld. Wanneer een beheerder de volgende vervaldatum van een dienst (nextduedate) in WHMCS bewerkt, ' .
        'wordt de einddatum van de periode (ends_at) in FlowDS op hetzelfde moment gecorrigeerd, zodat beide ' .
        'kanten altijd overeenkomen; de synchronisatie is automatisch en een FlowDS-fout wordt alleen in het ' .
        'WHMCS-activiteitenlogboek geschreven en breekt nooit het opslaan van de dienst.',
    'help_calc_title' => 'Hoe verkeer wordt berekend',
    'help_calc_body' => 'Het tellen is gebaseerd op ruwe bytes en wordt nooit afgerond: elke byte die het apparaat ' .
        'rapporteert, wordt exact zoals deze is toegevoegd. Eenheden zijn decimaal en worden getoond met het getal ' .
        'vóór de eenheid, bijvoorbeeld 100 GB en 3 TB, waarbij 1000 GB gelijk is aan 1 TB. De totale toelage van ' .
        'een dienst is het maandquotum plus een eventuele gekochte hoeveelheid verkeersaddon. Resterend verkeer is ' .
        'de totale toelage min het verbruikte verkeer. Al het tellen en berekenen gebeurt binnen FlowDS; deze ' .
        'module toont alleen de getallen die FlowDS rapporteert en berekent of rondt deze nooit opnieuw af.',
    'help_troubleshooting_title' => 'Problemen oplossen',
    'help_troubleshooting_body' => 'API niet verbonden: controleer de basis-URL (deze moet eindigen op /api/v1/), ' .
        'de API-sleutel en de rechten ervan, en controleer vervolgens opnieuw het statusvak op het tabblad ' .
        'Instellingen. Velden ontbreken bij een product: selecteer de productgroep op het tabblad Instellingen en ' .
        'klik op Velden toevoegen voor dat product (stap 4); als die knop is uitgeschakeld, is de FlowDS-module ' .
        'nog niet voor het product geselecteerd — selecteer deze eerst in de Module-instellingen van het product ' .
        '(stap 6). Lijst met apparaten of monitors leeg: bevestig dat de verbinding groen is en klik vervolgens op ' .
        'Apparaten/monitors vernieuwen voor de groep (stap 5); als deze leeg blijft, bestaat het apparaat of de ' .
        'monitor nog niet in FlowDS. Verkeersaankoop niet toegepast: controleer de aankoop op het tabblad Aankopen ' .
        'en de wachtrijaantallen op het tabblad Instellingen, bevestig dat de WHMCS-cron elke 5 minuten draait en ' .
        'klik op Wachtrij verwerken om deze nu te leveren; bevestig ook dat de Verkeershoeveelheid (GB) in de ' .
        'Module-instellingen van het addonproduct is ingevuld (stap 7) — zonder deze kan de aankoop niet in de ' .
        'wachtrij worden geplaatst. Hoofddienst niet actief: verkeer kan alleen worden gekocht voor een Actieve ' .
        'dienst, dus activeer of hef de opschorting van de dienst eerst op en laat de klant daarna opnieuw kopen.',
    'msg_error' => 'Er is een fout opgetreden. Probeer het opnieuw.',
    'msg_success' => 'De bewerking is succesvol voltooid.',
    'msg_api_error' => 'Het FlowDS-antwoord is ongeldig.',
    'msg_api_unreachable' => 'Kon geen verbinding maken met FlowDS. Controleer de basis-URL en API-sleutel.',
    'msg_no_products' => 'Er zijn geen producten gevonden voor deze groep.',
    'msg_fields_added' => 'Aangepaste velden zijn succesvol toegevoegd.',
    'fields_exist' => 'Velden toegevoegd',
    'fields_missing' => 'Nog geen velden',
    'msg_fields_exist' => 'Aangepaste velden voor dit product bestaan al.',
    'msg_options_refreshed' => 'Opties zijn succesvol vernieuwd.',
    'msg_options_empty' => 'Waarschuwing: de API heeft geen apparaten of geen monitors geretourneerd, dus die ' .
        'vervolgkeuzelijst blijft leeg. Controleer de rechten van de API-sleutel (apparaten/monitors lezen) en of ' .
        'er apparaten/monitors in FlowDS bestaan.',
    'msg_invalid_token' => 'Ongeldig beveiligingstoken. Laad de modulepagina opnieuw en probeer het opnieuw.',
    'msg_queue_processed' => 'De wachtrij is succesvol verwerkt.',
    'msg_settings_saved' => 'Instellingen zijn succesvol opgeslagen.',
    'msg_module_not_selected' => 'De FlowDS-module is nog niet voor dit product geselecteerd; een beheerder moet ' .
        'eerst de FlowDS-module selecteren in de Module-instellingen van het product.',
    'msg_phone_field_saved' => 'De keuze van het telefoonveld is opgeslagen.',
    'msg_invalid_request' => 'Het verzoek is ongeldig.',
    'msg_permission_denied' => 'U hebt geen toestemming om deze actie uit te voeren.',
    'msg_loading_error' => 'Het laden van de gegevens is mislukt.',
    'btn_save' => 'Opslaan',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Laden…',
    'no_data' => 'Er zijn geen gegevens om weer te geven.',
    'last_refresh' => 'Laatst vernieuwd',
    'refresh_every' => 'Vernieuwt automatisch elke',
    'minutes' => 'minuten',
    'pager_prev' => 'Vorige',
    'pager_next' => 'Volgende',
    'pager_per_page' => 'Rijen per pagina',
    'pager_all' => 'Alle',
    'pager_showing' => '{from}–{to} van {total} weergegeven',
    'total' => 'Totaal',

    'export_excel' => 'Exporteren naar Excel',
    'export_pdf' => 'Exporteren naar PDF',
    'filter_date_from' => 'Van datum',
    'filter_date_to' => 'Tot datum',
    'calendar_month' => 'Maand',
    'calendar_year' => 'Jaar',
    'filter_customer' => 'Klant',
    'filter_service' => 'Dienst',
    'filter_all_customers' => 'Alle klanten',
    'filter_all_services' => 'Alle diensten',
    'filter_apply' => 'Filter toepassen',
    'filter_clear' => 'Wissen',
    'col_email' => 'E-mailadres van klant',
    'col_price' => 'Bedrag',
    'col_purchase_datetime' => 'Datum en tijd van verkeersaankoop',
    'col_traffic_amount' => 'Gekochte hoeveelheid verkeer',
    'report_title' => 'Rapport verkeersaankopen',
    'report_generated' => 'Datum rapport opgesteld',
    'report_period' => 'Rapportperiode',
    'report_total_rows' => 'Aantal aankopen',
    'report_total_traffic' => 'Totaal gekocht verkeer',
    'report_total_amount' => 'Totaalbedrag',
    'help_purchases_title' => 'Tabblad Aankopen: filters en export naar Excel en PDF',
    'help_purchases_body' => 'Op het tabblad Aankopen kunt u verkeersaankopen filteren op een begin- en einddatum in ' .
        'de Jalali-kalender en op klant en dienst via de keuzelijsten. Pas het filter toe om de lijst te beperken, ' .
        'of wis het om alles weer te tonen. De Excel- en PDF-export bevatten de naam en het e-mailadres van de ' .
        'klant, de dienst, de datum en tijd van de verkeersaankoop, de gekochte hoeveelheid verkeer en het bedrag. ' .
        'De export volgt de filters die u hebt geselecteerd en de huidige taal van de module. Export in het Perzisch ' .
        'en Arabisch is van rechts naar links met een Perzisch lettertype; alle andere talen zijn van links naar ' .
        'rechts.',
    'help_language_title' => 'Taal en weergaverichting',
    'help_language_body' => 'Er is geen taalinstelling in de module. In het beheerdersgebied komt de taal van de ' .
        'WHMCS-beheerderstaal en in het klantgebied van de taal van de klant. Vertalingen voor alle WHMCS-talen ' .
        'worden als bestanden meegeleverd in de map lang/ van de module. Perzisch, Arabisch en Hebreeuws worden van ' .
        'rechts naar links weergegeven; de andere talen van links naar rechts. Excel- en PDF-export volgen de ' .
        'huidige taal.',
    'page_title' => 'FlowDS-beheer',
    'filter_sort' => 'Sorteren',
    'col_id' => 'ID',
    'language_name' => 'Nederlands',
    'settings_language' => 'Moduletaal',
    'btn_view_services' => 'Diensten bekijken',
    'report_customer_services' => 'Actieve diensten van klant',
    'filter_all_statuses' => 'Alle statussen',
    'filter_all_devices' => 'Alle apparaten',
    'col_service_code' => 'Dienstcode',
);
