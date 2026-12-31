<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Administrasjon av trafikkflyt for dedikerte servere',
    'tab_dashboard' => 'Dashbord',
    'tab_customers' => 'Kunder',
    'tab_services' => 'Tjenester',
    'tab_settings' => 'Innstillinger',
    'tab_purchases' => 'Kjøp',
    'tab_about' => 'Om oss',
    'about_title' => 'Om FlowDS',
    'about_tagline' => 'Trafikkstyring for dedikerte servere, koblet til WHMCS',
    'about_card1_title' => 'Live trafikkovervåking',
    'about_card1_body' => 'Trafikk på dedikerte servere måles nøyaktig, byte for byte, uten avrunding og vises ' .
        'live i WHMCS.',
    'about_card2_title' => 'Alltid i gang med å telle',
    'about_card2_body' => 'Forbruket fortsetter å akkumuleres trygt i databasen, slik at et avbrudd eller en ' .
        'slettet råfil aldri mister en kundeteller.',
    'about_card3_title' => 'Full WHMCS-integrasjon',
    'about_card3_body' => 'Dashbord, kunder, tjenester, trafikkjøp, varsler og produktoppsett, på persisk og ' .
        'engelsk.',
    'about_foot' => 'Laget for nøyaktig trafikkregnskap: hver byte telt, hver kundeteller trygg.',
    'about_credit' => 'Designet og utviklet med ❤️ av Reza Karimi',
    'tab_help' => 'Hjelp',
    'card_active_services' => 'Aktive tjenester',
    'card_purchased' => 'Kjøpt trafikk',
    'card_used' => 'Brukt trafikk',
    'card_total_customers' => 'Kunder totalt',
    'card_total_services' => 'Tjenester totalt',
    'card_pending_queue' => 'Venter i kø',
    'chart_title' => 'Diagram over kjøpt vs. brukt trafikk',
    'col_customer' => 'Kunde',
    'col_name' => 'Navn',
    'col_services' => 'Tjenester',
    'col_actions' => 'Handlinger',
    'col_service' => 'Tjeneste',
    'col_server' => 'Server',
    'col_status' => 'Status',
    'col_used' => 'Brukt',
    'col_remaining' => 'Igjen',
    'col_percent' => 'Forbruksprosent',
    'col_date' => 'Dato',
    'col_amount' => 'Mengde',
    'col_state' => 'Anvendt status',
    'col_product' => 'Produkt',
    'btn_view' => 'Vis',
    'btn_client_profile' => 'Kundeprofil',
    'btn_view_service' => 'Vis tjeneste',
    'btn_add_fields' => 'Legg til egendefinerte felter',
    'btn_refresh_options' => 'Oppdater alternativer',
    'btn_process_queue' => 'Behandle kø',
    'btn_save' => 'Lagre',
    'btn_cancel' => 'Avbryt',
    'btn_close' => 'Lukk',
    'btn_search' => 'Søk',
    'btn_filter' => 'Filtrer',
    'btn_reset' => 'Tilbakestill',
    'btn_retry' => 'Prøv igjen',
    'settings_api_status' => 'API-tilkoblingsstatus',
    'settings_connected' => 'Tilkoblet',
    'settings_not_connected' => 'Ikke tilkoblet',
    'settings_base_url' => 'API-basis-URL',
    'settings_refresh' => 'Oppdater',
    'settings_group' => 'Produktgruppe',
    'settings_products' => 'Produkter',
    'settings_queue' => 'Behandlingskø',
    'settings_api_key' => 'API-nøkkel',
    'settings_select_group' => 'Velg en produktgruppe',
    'settings_select_products' => 'Velg produkter',
    'settings_refresh_interval' => 'Intervall for automatisk oppdatering',
    'settings_queue_status' => 'Køstatus',
    'settings_phone_field' => 'Mobiltelefonfelt',
    'settings_phone_field_note' => 'Kundens telefonnummer leses fra dette feltet når kunden opprettes i FlowDS: ' .
        'standardfeltet eller ett av de egendefinerte kundefeltene.',
    'phone_field_default' => 'Standardfelt for mobiltelefon',
    'filter_applied' => 'Anvendt',
    'filter_not_applied' => 'Ikke anvendt',
    'filter_oldest' => 'Eldste først',
    'filter_newest' => 'Nyeste først',
    'filter_all' => 'Alle',
    'filter_search_placeholder' => 'Søk…',
    'state_applied' => 'Anvendt',
    'state_pending' => 'Venter',
    'state_processing' => 'Behandles',
    'state_done' => 'Ferdig',
    'state_failed' => 'Mislyktes',
    'status_active' => 'Aktiv',
    'status_suspended' => 'Suspendert',
    'status_terminated' => 'Avsluttet',
    'status_pending' => 'Venter',
    'status_cancelled' => 'Kansellert',
    'help_title' => 'Veiledning for oppsett og bruk',
    'help_install_title' => 'Trinn 1 — Installer filene',
    'help_install_body' => '1) Pakk ut release-zipfilen i WHMCS-roten og behold mappestrukturen nøyaktig som den ' .
        'er. 2) Dette installerer de tre modulene under modules/ (FlowDS-tilleggsmodulen samt servermodulene ' .
        'FlowDS og FlowDS Traffic Addon) pluss hooks-filen includes/hooks/flowds.php. Hooks ligger der fordi noen ' .
        'WHMCS-installasjoner ignorerer hooks plassert i en modulemappe — ikke flytt eller gi nytt navn til den ' .
        'filen. 3) Oppgradering fra en eldre kopi: hvis modules/addons/flowds/hooks.php fortsatt finnes, slett den ' .
        'slik at hooks ikke registreres to ganger.',
    'help_activation_title' => 'Trinn 2 — Aktiver tilleggsmodulen og koble til FlowDS',
    'help_activation_body' => '1) Gå i WHMCS-administrasjonen til Konfigurasjon, Systeminnstillinger, ' .
        'Tilleggsmoduler. 2) Aktiver FlowDS, og klikk deretter på Konfigurer. 3) Skriv inn API-basis-URL (for ' .
        'eksempel https://panel.example.com/api/v1/), API-nøkkelen fra FlowDS-panelet ditt, ' .
        'oppdateringsintervallet for administrasjonen i minutter (standard 2) og modulets språk (persisk eller ' .
        'engelsk). 4) Tildel administratorrollene som kan åpne denne modulen. 5) Lagre. API-nøkkelen lagres i ' .
        'tilleggsmodulets innstillinger og vises aldri i administrasjonspanelet, kundeområdet eller logger.',
    'help_settings_check_title' => 'Trinn 3 — Kontroller tilkoblingen og telefonfeltet (fanen Innstillinger)',
    'help_settings_check_body' => '1) Åpne Tillegg, FlowDS, fanen Innstillinger. 2) Boksen API-tilkoblingsstatus ' .
        'må vise Tilkoblet, med basis-URL, API-nøkkelstatus, oppdateringsintervall og språk. Hvis den viser Ikke ' .
        'tilkoblet, rett først basis-URL eller API-nøkkel i trinn 2 — ingenting annet virker før dette er grønt. ' .
        '3) Velg i boksen Mobiltelefonfelt hvor kundens telefonnummer leses fra når en kunde opprettes i FlowDS: ' .
        'standardfeltet for mobiltelefon eller ett av de egendefinerte kundefeltene. Valget lagres umiddelbart.',
    'help_fields_title' => 'Trinn 4 — Produktgruppe og de ni tjenestefeltene',
    'help_fields_body' => '1) Velg fortsatt på fanen Innstillinger, i boksen Produkter, produktgruppen din for ' .
        'dedikerte servere. Produktene dens vises med status for de egendefinerte feltene. 2) Klikk for hvert ' .
        'produkt på Legg til felter. Dette oppretter de ni feltene en tjeneste trenger, og som bare er synlige for ' .
        'administratorer: Servernavn, Grensesnitttype, Grensesnittnavn, Båndbredde Mbps, Månedlig trafikk GB, ' .
        'Trafikkberegning, Enhet, Monitor og IP-adresser. 3) Gjenta for hvert produkt i gruppen, og på nytt hver ' .
        'gang du oppretter et nytt produkt for dedikerte servere. Merket ved siden av hvert produkt viser om ' .
        'feltene finnes. Knappene Legg til felter og Oppdater enheter/monitorer er bare aktivert for produkter der ' .
        'modulen i Modulinnstillinger allerede er FlowDS (trinn 6); for alle andre produkter forblir de deaktivert ' .
        'med en merknad, fordi en administrator først må velge FlowDS-modulen i det produktets Modulinnstillinger.',
    'help_refresh_title' => 'Trinn 5 — Oppdater alternativer for enheter og monitorer',
    'help_refresh_body' => 'Nedtrekkslistene Enhet og Monitor på hver tjeneste fylles fra FlowDS-API. Når en enhet ' .
        'eller monitor legges til eller gis nytt navn i FlowDS: 1) Åpne Tillegg, FlowDS, Innstillinger, og velg ' .
        'produktgruppen. 2) Klikk på Oppdater enheter/monitorer for hele gruppen for å oppdatere alle produkter ' .
        'samtidig, eller bruk knappen Oppdater enheter/monitorer på en enkelt produktrad. 3) De nye alternativene ' .
        'vises deretter i feltene Enhet og Monitor på det produktets tjenester. Alternativer oppdateres bare med ' .
        'denne knappen, ikke live.',
    'help_product_module_title' => 'Trinn 6 — Produktets modulinnstillinger (manuelt oppsett)',
    'help_product_module_body' => 'For hvert produkt for dedikerte servere: 1) Rediger produktet og åpne fanen ' .
        'Modulinnstillinger. 2) Sett modulen til FlowDS. 3) Sett automatisk oppsett til Ikke sett opp dette ' .
        'produktet automatisk. Dette er påkrevd: hver ny tjeneste må forbli Venter til en administrator fyller ut ' .
        'de ni feltene og klikker på Opprett (trinn 9), slik at ingen tjeneste opprettes i FlowDS med tomme eller ' .
        'feil verdier. 4) Lagre produktet.',
    'help_traffic_addon_title' => 'Trinn 7 — Opprett trafikktillegget og sett mengden',
    'help_traffic_addon_body' => '1) Gå til Konfigurasjon, Produkttillegg og opprett et nytt tillegg. 2) Sett ' .
        'typen til Uavhengig produkt og pris-/betalingstypen til Engangsbetaling. Et engangstillegg kan ikke ' .
        'fornyes og har ingen neste forfallsdato. 3) Sett Gjeldende produkter bare til produktene dine for ' .
        'dedikerte servere. 4) Åpne tilleggsproduktets fane Modulinnstillinger, sett modulen til FlowDS Traffic ' .
        'Addon, og skriv i feltet Trafikkmengde (GB) inn hvor mye trafikk ett kjøp av dette tillegget legger til, ' .
        'i gigabyte, som et positivt tall (desimaler tillatt, for eksempel 500 eller 1,5). Dette feltet er det ' .
        'eneste stedet mengden settes — tillegget har ikke noe egendefinert felt, så ikke opprett ett. Den kjøpte ' .
        'mengden multipliserer denne mengden. 5) Sett tilleggets aktivering til automatisk etter betaling, slik at ' .
        'et betalt kjøp aktiveres med en gang og aldri venter på manuell godkjenning. 6) Lagre. Gjenta for hver ' .
        'trafikkpakke du selger (for eksempel tillegg på 500 GB og 2 TB — skriv 2000 for det på 2 TB, mengder ' .
        'skrives alltid inn i GB; viste verdier skaleres automatisk, slik at 3000 GB vises som 3 TB), hver med sin ' .
        'egen mengde på sin egen fane Modulinnstillinger. Et trafikktillegg kan bare kjøpes for en Aktiv tjeneste; ' .
        'kasse, aktivering og køen håndhever alle dette. 7) Hvert trafikkjøp har en stabil idempotensnøkkel ' .
        'knyttet til WHMCS-tilleggsbestillingen, og den samme nøkkelen sendes ved hvert leveringsforsøk: hvis en ' .
        'forespørsel får tidsavbrudd etter at FlowDS allerede har anvendt trafikken, gjenkjennes nytt forsøk som ' .
        'det samme kjøpet, og trafikken legges aldri til to ganger.',
    'help_cron_title' => 'Trinn 8 — WHMCS-cron (hvert 5. minutt) og kjøpskøen',
    'help_cron_body' => '1) Sørg for at WHMCS-systemcron kjører hvert 5. minutt (Konfigurasjon, ' .
        'Systeminnstillinger, Automatiseringsinnstillinger viser cron-kommandoen; planlegg den på serveren hvis ' .
        'den ikke allerede kjører). 2) Betalte trafikkjøp sendes ikke til FlowDS i kassen: de går inn i en kø, og ' .
        'cron leverer dem ett etter ett, slik at FlowDS-API aldri oversvømmes. 3) På fanen Innstillinger viser ' .
        'boksen Behandlingskø antall for venter, behandles, ferdig og mislyktes samt siste behandlingstid. 4) ' .
        'Klikk på Behandle kø i den boksen for å levere ventende kjøp umiddelbart. 5) Fanen Kjøp viser hvert ' .
        'trafikkjøp og om det er anvendt.',
    'help_lifecycle_title' => 'Trinn 9 — Tjenestens livssyklus: Venter, Opprett, forny, suspender, avslutt',
    'help_lifecycle_body' => '1) Når en kunde bestiller en dedikert server, forblir tjenesten Venter (trinn 6). 2) ' .
        'Åpne tjenesten i WHMCS-administrasjonen og fyll ut alle ni felter: Servernavn, Grensesnitttype, ' .
        'Grensesnittnavn, Båndbredde Mbps, Månedlig trafikk GB, Trafikkberegning, Enhet, Monitor og IP-adresser. ' .
        '3) Klikk på Opprett. Kunden kontrolleres først i FlowDS og opprettes automatisk hvis den mangler ' .
        '(telefonnummeret kommer fra feltet valgt i trinn 3); deretter opprettes tjenesten. Kundekoden er ' .
        'WHMCS-bruker-ID og tjenestekoden er WHMCS-tjeneste-ID — ingen prefikser. 4) Fornyelse følger ' .
        'WHMCS-registrerings- og neste forfallsdatoer; modusen for tilbakestilling av trafikk velges per produkt i ' .
        'Modulinnstillingene (fakturering, månedlig Jalali eller ingen). 5) Suspender blokkerer tjenesten i ' .
        'FlowDS, Opphev suspendering fjerner blokkeringen, og Avslutt avslutter den i FlowDS.',
    'help_client_title' => 'Trinn 10 — Kundeområde og daglig bruk',
    'help_client_body' => 'I kundeområdet ser kunden den kjøpte, brukte og gjenværende trafikken for tjenesten ' .
        'sin, et forbruksdiagram og trafikkjøpene sine, og kan kjøpe et trafikktillegg for den samme tjenesten ' .
        '(bare Aktive tjenester). I administrasjonsmodulen viser Dashbord overordnet statistikk og ' .
        'trafikkdiagrammet, fanen Kunder viser bare kunder som finnes i både WHMCS og FlowDS, fanen Tjenester ' .
        'viser likeledes bare tjenester som finnes i både WHMCS og FlowDS og viser forbruk og gjenværende trafikk ' .
        'per tjeneste, og Kjøp følger hvert trafikkjøp og den anvendte statusen. Administrasjonsfanene oppdateres ' .
        'automatisk med intervallet satt i trinn 2. Når en administrator redigerer en tjenestes neste forfallsdato ' .
        '(nextduedate) i WHMCS, korrigeres periodens sluttdato (ends_at) i FlowDS i samme øyeblikk, slik at begge ' .
        'sider alltid stemmer overens; synkroniseringen er automatisk, og en FlowDS-feil skrives bare til ' .
        'WHMCS-aktivitetsloggen og bryter aldri lagringen av tjenesten.',
    'help_calc_title' => 'Slik beregnes trafikk',
    'help_calc_body' => 'Tellingen er basert på rå byte og avrundes aldri: hver byte enheten rapporterer, legges ' .
        'til nøyaktig som den er. Enheter er desimaler og vises med tallet før enheten, for eksempel 100 GB og 3 ' .
        'TB, der 1000 GB tilsvarer 1 TB. En tjenestes totale kvote er den månedlige kvoten pluss en eventuell ' .
        'kjøpt trafikktilleggsmengde. Gjenværende trafikk er den totale kvoten minus den brukte trafikken. All ' .
        'telling og beregning skjer inne i FlowDS; denne modulen viser bare tallene FlowDS rapporterer, og ' .
        'beregner eller avrunder dem aldri på nytt.',
    'help_troubleshooting_title' => 'Feilsøking',
    'help_troubleshooting_body' => 'API ikke tilkoblet: kontroller basis-URL (den må slutte med /api/v1/), ' .
        'API-nøkkelen og rettighetene, og kontroller deretter statusboksen på fanen Innstillinger på nytt. Felter ' .
        'mangler på et produkt: velg produktgruppen på fanen Innstillinger og klikk på Legg til felter for det ' .
        'produktet (trinn 4); hvis den knappen er deaktivert, er FlowDS-modulen ennå ikke valgt for produktet — ' .
        'velg den først i produktets Modulinnstillinger (trinn 6). Listen over enheter eller monitorer er tom: ' .
        'bekreft at tilkoblingen er grønn, og klikk deretter på Oppdater enheter/monitorer for gruppen (trinn 5); ' .
        'hvis den forblir tom, finnes enheten eller monitoren ennå ikke i FlowDS. Trafikkjøp ikke anvendt: ' .
        'kontroller kjøpet på fanen Kjøp og køantallene på fanen Innstillinger, bekreft at WHMCS-cron kjører hvert ' .
        '5. minutt, og klikk på Behandle kø for å levere det nå; bekreft også at trafikkmengden (GB) i ' .
        'tilleggsproduktets Modulinnstillinger er fylt ut (trinn 7) — uten den kan kjøpet ikke settes i kø. ' .
        'Hovedtjeneste ikke aktiv: trafikk kan bare kjøpes for en Aktiv tjeneste, så aktiver tjenesten eller ' .
        'opphev suspenderingen først, og la deretter kunden kjøpe igjen.',
    'msg_error' => 'Det oppstod en feil. Prøv igjen.',
    'msg_success' => 'Operasjonen ble fullført.',
    'msg_api_error' => 'FlowDS-svaret er ugyldig.',
    'msg_api_unreachable' => 'Kunne ikke koble til FlowDS. Kontroller basis-URL og API-nøkkel.',
    'msg_no_products' => 'Ingen produkter ble funnet for denne gruppen.',
    'msg_fields_added' => 'Egendefinerte felter ble lagt til.',
    'fields_exist' => 'Felter lagt til',
    'fields_missing' => 'Ingen felter ennå',
    'msg_fields_exist' => 'Egendefinerte felter for dette produktet finnes allerede.',
    'msg_options_refreshed' => 'Alternativene ble oppdatert.',
    'msg_options_empty' => 'Advarsel: API returnerte ingen enheter eller ingen monitorer, så den nedtrekkslisten ' .
        'forblir tom. Kontroller API-nøkkelens rettigheter (les enheter/monitorer) og at det finnes ' .
        'enheter/monitorer i FlowDS.',
    'msg_invalid_token' => 'Ugyldig sikkerhetstoken. Last modulsiden på nytt og prøv igjen.',
    'msg_queue_processed' => 'Køen ble behandlet.',
    'msg_settings_saved' => 'Innstillingene ble lagret.',
    'msg_module_not_selected' => 'FlowDS-modulen er ennå ikke valgt for dette produktet; en administrator må først ' .
        'velge FlowDS-modulen i produktets Modulinnstillinger.',
    'msg_phone_field_saved' => 'Valget av telefonfelt ble lagret.',
    'msg_invalid_request' => 'Forespørselen er ugyldig.',
    'msg_permission_denied' => 'Du har ikke tillatelse til å utføre denne handlingen.',
    'msg_loading_error' => 'Kunne ikke laste inn dataene.',
    'btn_save' => 'Lagre',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Laster…',
    'no_data' => 'Det er ingen data å vise.',
    'last_refresh' => 'Sist oppdatert',
    'refresh_every' => 'Oppdateres automatisk hvert',
    'minutes' => 'minutter',
    'pager_prev' => 'Forrige',
    'pager_next' => 'Neste',
    'pager_per_page' => 'Rader per side',
    'pager_all' => 'Alle',
    'pager_showing' => 'Viser {from}–{to} av {total}',
    'total' => 'Totalt',

    'export_excel' => 'Eksporter til Excel',
    'export_pdf' => 'Eksporter til PDF',
    'filter_date_from' => 'Fra dato',
    'filter_date_to' => 'Til dato',
    'calendar_month' => 'Måned',
    'calendar_year' => 'År',
    'filter_customer' => 'Kunde',
    'filter_service' => 'Tjeneste',
    'filter_all_customers' => 'Alle kunder',
    'filter_all_services' => 'Alle tjenester',
    'filter_apply' => 'Bruk filter',
    'filter_clear' => 'Tøm',
    'col_email' => 'Kundens e-post',
    'col_price' => 'Beløp',
    'col_purchase_datetime' => 'Dato og tid for trafikkjøp',
    'col_traffic_amount' => 'Kjøpt trafikkmengde',
    'report_title' => 'Rapport over trafikkjøp',
    'report_generated' => 'Dato rapporten ble laget',
    'report_period' => 'Rapportperiode',
    'report_total_rows' => 'Antall kjøp',
    'report_total_traffic' => 'Samlet kjøpt trafikk',
    'report_total_amount' => 'Totalbeløp',
    'help_purchases_title' => 'Fanen Kjøp: filtre og eksport til Excel og PDF',
    'help_purchases_body' => 'På fanen Kjøp kan du filtrere trafikkjøp etter start- og sluttdato i den jalaliske ' .
        'kalenderen og etter kunde og tjeneste i rullegardinlistene. Bruk filteret for å snevre inn listen, eller ' .
        'tøm det for å vise alt igjen. Excel- og PDF-eksportene inneholder kundens navn og e-post, tjenesten, dato ' .
        'og tid for trafikkjøpet, den kjøpte trafikkmengden og beløpet. Eksporten følger filtrene du har valgt, og ' .
        'modulets nåværende språk. Eksport på persisk og arabisk er høyre-til-venstre med en persisk skrifttype; ' .
        'alle andre språk er venstre-til-høyre.',
    'help_language_title' => 'Språk og visningsretning',
    'help_language_body' => 'Det finnes ingen språkinnstilling i modulen. I administrasjonsområdet kommer språket ' .
        'fra WHMCS-administratorens språk, og i kundeområdet kommer det fra kundens språk. Oversettelser for alle ' .
        'WHMCS-språk leveres som filer i modulens lang/-mappe. Persisk, arabisk og hebraisk vises høyre-til-venstre; ' .
        'de andre språkene vises venstre-til-høyre. Excel- og PDF-eksport følger det nåværende språket.',
    'page_title' => 'FlowDS-administrasjon',
    'filter_sort' => 'Sortering',
    'col_id' => 'ID',
    'language_name' => 'Norsk',
    'settings_language' => 'Modulspråk',
    'btn_view_services' => 'Vis tjenester',
    'report_customer_services' => 'Kundens aktive tjenester',
    'filter_all_statuses' => 'Alle statuser',
    'filter_all_devices' => 'Alle enheter',
    'col_service_code' => 'Tjenestekode',
);
