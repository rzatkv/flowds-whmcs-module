<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Hantering av trafikflöde för dedikerade servrar',
    'tab_dashboard' => 'Instrumentpanel',
    'tab_customers' => 'Kunder',
    'tab_services' => 'Tjänster',
    'tab_settings' => 'Inställningar',
    'tab_purchases' => 'Köp',
    'tab_about' => 'Om oss',
    'about_title' => 'Om FlowDS',
    'about_tagline' => 'Trafikhantering för dedikerade servrar, kopplad till WHMCS',
    'about_card1_title' => 'Live trafikövervakning',
    'about_card1_body' => 'Trafik på dedikerade servrar mäts exakt, byte för byte, utan avrundning och visas live ' .
        'i WHMCS.',
    'about_card2_title' => 'Alltid räknande',
    'about_card2_body' => 'Förbrukningen fortsätter att ackumuleras säkert i databasen, så att ett avbrott eller ' .
        'en raderad råfil aldrig förlorar en kundräknare.',
    'about_card3_title' => 'Fullständig WHMCS-integrering',
    'about_card3_body' => 'Instrumentpanel, kunder, tjänster, trafikköp, aviseringar och produktinställningar, på ' .
        'persiska och engelska.',
    'about_foot' => 'Gjort för exakt trafikredovisning: varje byte räknad, varje kundräknare säker.',
    'about_credit' => 'Designad och utvecklad med ❤️ av Reza Karimi',
    'tab_help' => 'Hjälp',
    'card_active_services' => 'Aktiva tjänster',
    'card_purchased' => 'Köpt trafik',
    'card_used' => 'Använd trafik',
    'card_total_customers' => 'Kunder totalt',
    'card_total_services' => 'Tjänster totalt',
    'card_pending_queue' => 'Väntar i kö',
    'chart_title' => 'Diagram över köpt jämfört med använd trafik',
    'col_customer' => 'Kund',
    'col_name' => 'Namn',
    'col_services' => 'Tjänster',
    'col_actions' => 'Åtgärder',
    'col_service' => 'Tjänst',
    'col_server' => 'Server',
    'col_status' => 'Status',
    'col_used' => 'Använt',
    'col_remaining' => 'Kvar',
    'col_percent' => 'Förbrukningsprocent',
    'col_date' => 'Datum',
    'col_amount' => 'Mängd',
    'col_state' => 'Tillämpad status',
    'col_product' => 'Produkt',
    'btn_view' => 'Visa',
    'btn_client_profile' => 'Kundprofil',
    'btn_view_service' => 'Visa tjänst',
    'btn_add_fields' => 'Lägg till anpassade fält',
    'btn_refresh_options' => 'Uppdatera alternativ',
    'btn_process_queue' => 'Bearbeta kö',
    'btn_save' => 'Spara',
    'btn_cancel' => 'Avbryt',
    'btn_close' => 'Stäng',
    'btn_search' => 'Sök',
    'btn_filter' => 'Filtrera',
    'btn_reset' => 'Återställ',
    'btn_retry' => 'Försök igen',
    'settings_api_status' => 'API-anslutningsstatus',
    'settings_connected' => 'Ansluten',
    'settings_not_connected' => 'Inte ansluten',
    'settings_base_url' => 'API-bas-URL',
    'settings_refresh' => 'Uppdatera',
    'settings_group' => 'Produktgrupp',
    'settings_products' => 'Produkter',
    'settings_queue' => 'Bearbetningskö',
    'settings_api_key' => 'API-nyckel',
    'settings_select_group' => 'Välj en produktgrupp',
    'settings_select_products' => 'Välj produkter',
    'settings_refresh_interval' => 'Intervall för automatisk uppdatering',
    'settings_queue_status' => 'Köstatus',
    'settings_phone_field' => 'Mobiltelefonfält',
    'settings_phone_field_note' => 'Kundens telefonnummer läses från detta fält när kunden skapas i FlowDS: ' .
        'standardfältet eller ett av de anpassade kundfälten.',
    'phone_field_default' => 'Standardfält för mobiltelefon',
    'filter_applied' => 'Tillämpad',
    'filter_not_applied' => 'Inte tillämpad',
    'filter_oldest' => 'Äldst först',
    'filter_newest' => 'Nyast först',
    'filter_all' => 'Alla',
    'filter_search_placeholder' => 'Sök…',
    'state_applied' => 'Tillämpad',
    'state_pending' => 'Väntar',
    'state_processing' => 'Bearbetas',
    'state_done' => 'Klar',
    'state_failed' => 'Misslyckades',
    'status_active' => 'Aktiv',
    'status_suspended' => 'Avstängd',
    'status_terminated' => 'Avslutad',
    'status_pending' => 'Väntar',
    'status_cancelled' => 'Avbruten',
    'help_title' => 'Guide för installation och användning',
    'help_install_title' => 'Steg 1 — Installera filerna',
    'help_install_body' => '1) Packa upp release-zipfilen i WHMCS-roten och behåll mappstrukturen exakt som den ' .
        'är. 2) Detta installerar de tre modulerna under modules/ (FlowDS-tilläggsmodulen samt servermodulerna ' .
        'FlowDS och FlowDS Traffic Addon) plus hooks-filen includes/hooks/flowds.php. Hooks ligger där eftersom ' .
        'vissa WHMCS-installationer ignorerar hooks som placeras i en modulmapp — flytta eller byt inte namn på ' .
        'den filen. 3) Uppgradering från en äldre kopia: om modules/addons/flowds/hooks.php fortfarande finns, ta ' .
        'bort den så att hooks inte registreras två gånger.',
    'help_activation_title' => 'Steg 2 — Aktivera tilläggsmodulen och anslut till FlowDS',
    'help_activation_body' => '1) Gå i WHMCS-administrationen till Konfiguration, Systeminställningar, ' .
        'Tilläggsmoduler. 2) Aktivera FlowDS och klicka sedan på Konfigurera. 3) Ange API-bas-URL (till exempel ' .
        'https://panel.example.com/api/v1/), API-nyckeln från din FlowDS-panel, uppdateringsintervallet för ' .
        'administrationen i minuter (standard 2) och modulens språk (persiska eller engelska). 4) Tilldela de ' .
        'administratörsroller som får öppna denna modul. 5) Spara. API-nyckeln lagras i tilläggsmodulens ' .
        'inställningar och visas aldrig i administrationspanelen, kundområdet eller loggar.',
    'help_settings_check_title' => 'Steg 3 — Kontrollera anslutningen och telefonfältet (fliken Inställningar)',
    'help_settings_check_body' => '1) Öppna Tillägg, FlowDS, fliken Inställningar. 2) Rutan API-anslutningsstatus ' .
        'måste visa Ansluten, med din bas-URL, API-nyckelns status, uppdateringsintervall och språk. Om den visar ' .
        'Inte ansluten, åtgärda först bas-URL eller API-nyckel i steg 2 — ingenting annat fungerar förrän detta är ' .
        'grönt. 3) Välj i rutan Mobiltelefonfält var kundens telefonnummer läses ifrån när en kund skapas i ' .
        'FlowDS: standardfältet för mobiltelefon eller ett av de anpassade kundfälten. Valet sparas omedelbart.',
    'help_fields_title' => 'Steg 4 — Produktgrupp och de nio tjänstefälten',
    'help_fields_body' => '1) Välj fortfarande på fliken Inställningar, i rutan Produkter, din produktgrupp för ' .
        'dedikerade servrar. Dess produkter listas med status för deras anpassade fält. 2) Klicka för varje ' .
        'produkt på Lägg till fält. Detta skapar de nio fält som en tjänst behöver och som endast är synliga för ' .
        'administratörer: Servernamn, Gränssnittstyp, Gränssnittsnamn, Bandbredd Mbps, Månatlig trafik GB, ' .
        'Trafikberäkning, Enhet, Monitor och IP-adresser. 3) Upprepa för varje produkt i gruppen och igen varje ' .
        'gång du skapar en ny produkt för dedikerade servrar. Märket bredvid varje produkt visar om dess fält ' .
        'finns. Knapparna Lägg till fält och Uppdatera enheter/monitorer är endast aktiverade för produkter vars ' .
        'modul i Modulinställningar redan är FlowDS (steg 6); för alla andra produkter förblir de inaktiverade med ' .
        'ett meddelande, eftersom en administratör först måste välja FlowDS-modulen i den produktens ' .
        'Modulinställningar.',
    'help_refresh_title' => 'Steg 5 — Uppdatera alternativ för enheter och monitorer',
    'help_refresh_body' => 'Rullgardinslistorna Enhet och Monitor på varje tjänst fylls från FlowDS-API. När en ' .
        'enhet eller monitor läggs till eller byter namn i FlowDS: 1) Öppna Tillägg, FlowDS, Inställningar och ' .
        'välj produktgruppen. 2) Klicka på Uppdatera enheter/monitorer för hela gruppen för att uppdatera alla ' .
        'produkter på en gång, eller använd knappen Uppdatera enheter/monitorer på en enskild produktrad. 3) De ' .
        'nya alternativen visas sedan i fälten Enhet och Monitor för den produktens tjänster. Alternativ ' .
        'uppdateras endast med denna knapp, inte live.',
    'help_product_module_title' => 'Steg 6 — Produktens modulinställningar (manuell inställning)',
    'help_product_module_body' => 'För varje produkt för dedikerade servrar: 1) Redigera produkten och öppna dess ' .
        'flik Modulinställningar. 2) Ställ in modulen på FlowDS. 3) Ställ in automatisk installation på Installera ' .
        'inte denna produkt automatiskt. Detta krävs: varje ny tjänst måste förbli Väntar tills en administratör ' .
        'fyller i dess nio fält och klickar på Skapa (steg 9), så att ingen tjänst skapas i FlowDS med tomma eller ' .
        'felaktiga värden. 4) Spara produkten.',
    'help_traffic_addon_title' => 'Steg 7 — Skapa trafiktillägget och ställ in dess mängd',
    'help_traffic_addon_body' => '1) Gå till Konfiguration, Produkttillägg och skapa ett nytt tillägg. 2) Ställ in ' .
        'dess typ på Oberoende produkt och dess pris-/betalningstyp på Engångsbetalning. Ett engångstillägg kan ' .
        'inte förnyas och har inget nästa förfallodatum. 3) Ställ in Tillämpliga produkter endast på dina ' .
        'produkter för dedikerade servrar. 4) Öppna tilläggsproduktens flik Modulinställningar, ställ in modulen ' .
        'på FlowDS Traffic Addon och ange i fältet Trafikmängd (GB) hur mycket trafik ett köp av detta tillägg ' .
        'lägger till, i gigabyte, som ett positivt tal (decimaler tillåtna, till exempel 500 eller 1,5). Detta ' .
        'fält är den enda platsen där mängden ställs in — tillägget har inget anpassat fält, så skapa inte ett. ' .
        'Den köpta mängden multiplicerar denna mängd. 5) Ställ in tilläggets aktivering på automatisk efter ' .
        'betalning, så att ett betalt köp aktiveras direkt och aldrig väntar på manuell godkännande. 6) Spara. ' .
        'Upprepa för varje trafikpaket du säljer (till exempel tillägg på 500 GB och 2 TB — ange 2000 för det på 2 ' .
        'TB, mängder anges alltid i GB; visade värden skalas automatiskt, så 3000 GB visas som 3 TB), vart och ett ' .
        'med sin egen mängd på sin egen flik Modulinställningar. Ett trafiktillägg kan endast köpas för en Aktiv ' .
        'tjänst; kassa, aktivering och kön tillämpar alla detta. 7) Varje trafikköp har en stabil idempotensnyckel ' .
        'kopplad till dess WHMCS-tilläggsbeställning, och samma nyckel skickas vid varje leveransförsök: om en ' .
        'begäran får timeout efter att FlowDS redan har tillämpat trafiken, känns nytt försök igen som samma köp ' .
        'och trafiken läggs aldrig till två gånger.',
    'help_cron_title' => 'Steg 8 — WHMCS-cron (var 5:e minut) och köpkön',
    'help_cron_body' => '1) Se till att WHMCS-systemcron körs var 5:e minut (Konfiguration, Systeminställningar, ' .
        'Automatiseringsinställningar visar cron-kommandot; schemalägg det på servern om det inte redan körs). 2) ' .
        'Betalda trafikköp skickas inte till FlowDS vid kassan: de går in i en kö och cron levererar dem en efter ' .
        'en, så att FlowDS-API aldrig översvämmas. 3) På fliken Inställningar visar rutan Bearbetningskö antal för ' .
        'väntar, bearbetas, klar och misslyckades samt senaste bearbetningstid. 4) Klicka på Bearbeta kö i den ' .
        'rutan för att leverera väntande köp omedelbart. 5) Fliken Köp listar varje trafikköp och om det har ' .
        'tillämpats.',
    'help_lifecycle_title' => 'Steg 9 — Tjänstens livscykel: Väntar, Skapa, förnya, stäng av, avsluta',
    'help_lifecycle_body' => '1) När en kund beställer en dedikerad server förblir tjänsten Väntar (steg 6). 2) ' .
        'Öppna tjänsten i WHMCS-administrationen och fyll i alla nio fält: Servernamn, Gränssnittstyp, ' .
        'Gränssnittsnamn, Bandbredd Mbps, Månatlig trafik GB, Trafikberäkning, Enhet, Monitor och IP-adresser. 3) ' .
        'Klicka på Skapa. Kunden kontrolleras först i FlowDS och skapas automatiskt om den saknas (telefonnumret ' .
        'kommer från fältet som valdes i steg 3); sedan skapas tjänsten. Kundkoden är WHMCS-användar-id och ' .
        'tjänstekoden är WHMCS-tjänste-id — inga prefix. 4) Förnyelse följer WHMCS-registrerings- och nästa ' .
        'förfallodatum; läget för återställning av trafik väljs per produkt i dess Modulinställningar ' .
        '(fakturering, månatlig Jalali eller ingen). 5) Stäng av blockerar tjänsten i FlowDS, Återaktivera ' .
        'avblockerar den och Avsluta avslutar den i FlowDS.',
    'help_client_title' => 'Steg 10 — Kundområde och daglig användning',
    'help_client_body' => 'I kundområdet ser kunden den köpta, använda och kvarvarande trafiken för sin tjänst, ' .
        'ett förbrukningsdiagram och sina trafikköp och kan köpa ett trafiktillägg för samma tjänst (endast Aktiva ' .
        'tjänster). I administrationsmodulen visar Instrumentpanelen övergripande statistik och trafikdiagrammet, ' .
        'fliken Kunder listar endast kunder som finns i både WHMCS och FlowDS, fliken Tjänster listar likaså ' .
        'endast tjänster som finns i både WHMCS och FlowDS och visar förbrukning och kvarvarande trafik per ' .
        'tjänst, och Köp spårar varje trafikköp och dess tillämpade status. Administrationsflikarna uppdateras ' .
        'automatiskt med intervallet som ställdes in i steg 2. När en administratör redigerar en tjänsts nästa ' .
        'förfallodatum (nextduedate) i WHMCS korrigeras periodens slutdatum (ends_at) i FlowDS i samma ögonblick ' .
        'så att båda sidor alltid stämmer överens; synkroniseringen är automatisk och ett FlowDS-fel skrivs endast ' .
        'till WHMCS-aktivitetsloggen och bryter aldrig sparandet av tjänsten.',
    'help_calc_title' => 'Hur trafik beräknas',
    'help_calc_body' => 'Räkningen baseras på råa byte och avrundas aldrig: varje byte som enheten rapporterar ' .
        'läggs till exakt som den är. Enheter är decimala och visas med talet före enheten, till exempel 100 GB ' .
        'och 3 TB, där 1000 GB motsvarar 1 TB. En tjänsts totala kvot är dess månatliga kvot plus eventuell köpt ' .
        'trafiktilläggsmängd. Kvarvarande trafik är den totala kvoten minus den använda trafiken. All räkning och ' .
        'beräkning sker inne i FlowDS; denna modul visar endast de tal som FlowDS rapporterar och räknar aldrig om ' .
        'eller avrundar dem.',
    'help_troubleshooting_title' => 'Felsökning',
    'help_troubleshooting_body' => 'API inte ansluten: kontrollera bas-URL (den måste sluta med /api/v1/), ' .
        'API-nyckeln och dess behörigheter och kontrollera sedan statusrutan på fliken Inställningar igen. Fält ' .
        'saknas på en produkt: välj dess produktgrupp på fliken Inställningar och klicka på Lägg till fält för den ' .
        'produkten (steg 4); om den knappen är inaktiverad är FlowDS-modulen ännu inte vald för produkten — välj ' .
        'den först i produktens Modulinställningar (steg 6). Listan över enheter eller monitorer är tom: bekräfta ' .
        'att anslutningen är grön och klicka sedan på Uppdatera enheter/monitorer för gruppen (steg 5); om den ' .
        'förblir tom finns enheten eller monitorn ännu inte i FlowDS. Trafikköp inte tillämpat: kontrollera köpet ' .
        'på fliken Köp och köantalen på fliken Inställningar, bekräfta att WHMCS-cron körs var 5:e minut och ' .
        'klicka på Bearbeta kö för att leverera det nu; bekräfta också att Trafikmängd (GB) i tilläggsproduktens ' .
        'Modulinställningar är ifylld (steg 7) — utan den kan köpet inte köas. Huvudtjänst inte aktiv: trafik kan ' .
        'endast köpas för en Aktiv tjänst, så aktivera eller återaktivera tjänsten först och låt sedan kunden köpa ' .
        'igen.',
    'msg_error' => 'Ett fel uppstod. Försök igen.',
    'msg_success' => 'Åtgärden slutfördes.',
    'msg_api_error' => 'FlowDS-svaret är ogiltigt.',
    'msg_api_unreachable' => 'Det gick inte att ansluta till FlowDS. Kontrollera bas-URL och API-nyckel.',
    'msg_no_products' => 'Inga produkter hittades för denna grupp.',
    'msg_fields_added' => 'Anpassade fält lades till.',
    'fields_exist' => 'Fält tillagda',
    'fields_missing' => 'Inga fält ännu',
    'msg_fields_exist' => 'Anpassade fält för denna produkt finns redan.',
    'msg_options_refreshed' => 'Alternativen uppdaterades.',
    'msg_options_empty' => 'Varning: API returnerade inga enheter eller inga monitorer, så den rullgardinslistan ' .
        'förblir tom. Kontrollera API-nyckelns behörigheter (läs enheter/monitorer) och att enheter/monitorer ' .
        'finns i FlowDS.',
    'msg_invalid_token' => 'Ogiltig säkerhetstoken. Ladda om modulsidan och försök igen.',
    'msg_queue_processed' => 'Kön bearbetades.',
    'msg_settings_saved' => 'Inställningarna sparades.',
    'msg_module_not_selected' => 'FlowDS-modulen är ännu inte vald för denna produkt; en administratör måste först ' .
        'välja FlowDS-modulen i produktens Modulinställningar.',
    'msg_phone_field_saved' => 'Valet av telefonfält sparades.',
    'msg_invalid_request' => 'Begäran är ogiltig.',
    'msg_permission_denied' => 'Du har inte behörighet att utföra denna åtgärd.',
    'msg_loading_error' => 'Det gick inte att läsa in data.',
    'btn_save' => 'Spara',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Laddar…',
    'no_data' => 'Det finns ingen data att visa.',
    'last_refresh' => 'Senast uppdaterad',
    'refresh_every' => 'Uppdateras automatiskt var',
    'minutes' => 'minuter',
    'pager_prev' => 'Föregående',
    'pager_next' => 'Nästa',
    'pager_per_page' => 'Rader per sida',
    'pager_all' => 'Alla',
    'pager_showing' => 'Visar {from}–{to} av {total}',
    'total' => 'Totalt',

    'export_excel' => 'Exportera till Excel',
    'export_pdf' => 'Exportera till PDF',
    'filter_date_from' => 'Från datum',
    'filter_date_to' => 'Till datum',
    'calendar_month' => 'Månad',
    'calendar_year' => 'År',
    'filter_customer' => 'Kund',
    'filter_service' => 'Tjänst',
    'filter_all_customers' => 'Alla kunder',
    'filter_all_services' => 'Alla tjänster',
    'filter_apply' => 'Tillämpa filter',
    'filter_clear' => 'Rensa',
    'col_email' => 'Kundens e-post',
    'col_price' => 'Belopp',
    'col_purchase_datetime' => 'Datum och tid för trafikköp',
    'col_traffic_amount' => 'Köpt trafikmängd',
    'report_title' => 'Rapport över trafikköp',
    'report_generated' => 'Datum då rapporten skapades',
    'report_period' => 'Rapportperiod',
    'report_total_rows' => 'Antal köp',
    'report_total_traffic' => 'Totalt köpt trafik',
    'report_total_amount' => 'Totalbelopp',
    'help_purchases_title' => 'Fliken Köp: filter och export till Excel och PDF',
    'help_purchases_body' => 'På fliken Köp kan du filtrera trafikköp efter start- och slutdatum i den jalaliska ' .
        'kalendern samt efter kund och tjänst i rullgardinslistorna. Tillämpa filtret för att begränsa listan eller ' .
        'rensa det för att visa allt igen. Excel- och PDF-exporterna innehåller kundens namn och e-post, tjänsten, ' .
        'datum och tid för trafikköpet, den köpta trafikmängden och beloppet. Exporten följer filtren du har valt ' .
        'och modulens aktuella språk. Export på persiska och arabiska är höger-till-vänster med ett persiskt ' .
        'teckensnitt; alla andra språk är vänster-till-höger.',
    'help_language_title' => 'Språk och visningsriktning',
    'help_language_body' => 'Det finns ingen språkinställning i modulen. I administrationsområdet kommer språket ' .
        'från WHMCS-administratörens språk och i kundområdet från kundens språk. Översättningar för alla WHMCS-språk ' .
        'levereras som filer i modulens lang/-mapp. Persiska, arabiska och hebreiska visas höger-till-vänster; ' .
        'övriga språk visas vänster-till-höger. Excel- och PDF-export följer det aktuella språket.',
    'page_title' => 'FlowDS-hantering',
    'filter_sort' => 'Sortering',
    'col_id' => 'ID',
    'language_name' => 'Svenska',
    'settings_language' => 'Modulspråk',
    'btn_view_services' => 'Visa tjänster',
    'report_customer_services' => 'Kundens aktiva tjänster',
    'filter_all_statuses' => 'Alla statusar',
    'filter_all_devices' => 'Alla enheter',
    'col_service_code' => 'Tjänstkod',
);
