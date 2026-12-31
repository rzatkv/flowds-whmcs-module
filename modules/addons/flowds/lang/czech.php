<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Správa toku provozu dedikovaných serverů',
    'tab_dashboard' => 'Přehled',
    'tab_customers' => 'Zákazníci',
    'tab_services' => 'Služby',
    'tab_settings' => 'Nastavení',
    'tab_purchases' => 'Nákupy',
    'tab_about' => 'O nás',
    'about_title' => 'O FlowDS',
    'about_tagline' => 'Správa provozu dedikovaných serverů propojená s WHMCS',
    'about_card1_title' => 'Živé monitorování provozu',
    'about_card1_body' => 'Provoz dedikovaných serverů se měří přesně, bajt po bajtu, bez zaokrouhlování, a ' .
        'zobrazuje se živě ve WHMCS.',
    'about_card2_title' => 'Počítání bez přerušení',
    'about_card2_body' => 'Spotřeba se bezpečně sčítá v databázi, takže výpadek ani smazaný nezpracovaný soubor ' .
        'nikdy nezpůsobí ztrátu zákazníkova počítadla.',
    'about_card3_title' => 'Plná integrace s WHMCS',
    'about_card3_body' => 'Přehled, zákazníci, služby, nákupy provozu, upozornění a nastavení produktů, v perštině a ' .
        'angličtině.',
    'about_foot' => 'Vytvořeno pro přesné účtování provozu: každý bajt se počítá, každé zákazníkovo počítadlo je v ' .
        'bezpečí.',
    'about_credit' => 'Navrhl a vyvinul s ❤️ Reza Karimi',
    'tab_help' => 'Nápověda',
    'card_active_services' => 'Aktivní služby',
    'card_purchased' => 'Zakoupený provoz',
    'card_used' => 'Využitý provoz',
    'card_total_customers' => 'Celkem zákazníků',
    'card_total_services' => 'Celkem služeb',
    'card_pending_queue' => 'Čeká ve frontě',
    'chart_title' => 'Graf zakoupeného a využitého provozu',
    'col_customer' => 'Zákazník',
    'col_name' => 'Jméno',
    'col_services' => 'Služby',
    'col_actions' => 'Akce',
    'col_service' => 'Služba',
    'col_server' => 'Server',
    'col_status' => 'Stav',
    'col_used' => 'Využito',
    'col_remaining' => 'Zbývá',
    'col_percent' => 'Procento využití',
    'col_date' => 'Datum',
    'col_amount' => 'Množství',
    'col_state' => 'Stav aplikace',
    'col_product' => 'Produkt',
    'btn_view' => 'Zobrazit',
    'btn_client_profile' => 'Profil klienta',
    'btn_view_service' => 'Zobrazit službu',
    'btn_add_fields' => 'Přidat vlastní pole',
    'btn_refresh_options' => 'Obnovit možnosti',
    'btn_process_queue' => 'Zpracovat frontu',
    'btn_save' => 'Uložit',
    'btn_cancel' => 'Zrušit',
    'btn_close' => 'Zavřít',
    'btn_search' => 'Hledat',
    'btn_filter' => 'Filtrovat',
    'btn_reset' => 'Resetovat',
    'btn_retry' => 'Zkusit znovu',
    'settings_api_status' => 'Stav připojení API',
    'settings_connected' => 'Připojeno',
    'settings_not_connected' => 'Nepřipojeno',
    'settings_base_url' => 'Základní URL API',
    'settings_refresh' => 'Obnovit',
    'settings_group' => 'Skupina produktů',
    'settings_products' => 'Produkty',
    'settings_queue' => 'Fronta zpracování',
    'settings_api_key' => 'Klíč API',
    'settings_select_group' => 'Vyberte skupinu produktů',
    'settings_select_products' => 'Vyberte produkty',
    'settings_refresh_interval' => 'Interval automatického obnovení',
    'settings_queue_status' => 'Stav fronty',
    'settings_phone_field' => 'Pole mobilního telefonu',
    'settings_phone_field_note' => 'Telefonní číslo zákazníka se při vytvoření zákazníka ve FlowDS načítá z tohoto ' .
        'pole: z výchozího pole nebo z jednoho z vlastních polí klienta.',
    'phone_field_default' => 'Výchozí pole mobilního telefonu',
    'filter_applied' => 'Aplikováno',
    'filter_not_applied' => 'Neaplikováno',
    'filter_oldest' => 'Nejstarší první',
    'filter_newest' => 'Nejnovější první',
    'filter_all' => 'Vše',
    'filter_search_placeholder' => 'Hledat…',
    'state_applied' => 'Aplikováno',
    'state_pending' => 'Čeká',
    'state_processing' => 'Zpracovává se',
    'state_done' => 'Hotovo',
    'state_failed' => 'Selhalo',
    'status_active' => 'Aktivní',
    'status_suspended' => 'Pozastaveno',
    'status_terminated' => 'Ukončeno',
    'status_pending' => 'Čeká na vyřízení',
    'status_cancelled' => 'Zrušeno',
    'help_title' => 'Průvodce nastavením a používáním',
    'help_install_title' => 'Krok 1 — Instalace souborů',
    'help_install_body' => '1) Rozbalte zip s vydáním do kořenového adresáře WHMCS a zachovejte strukturu složek ' .
        'přesně tak, jak je. 2) Tím se nainstalují tři moduly ve složce modules/ (doplňkový modul FlowDS a serverové ' .
        'moduly FlowDS a FlowDS Traffic Addon) a soubor s háčky includes/hooks/flowds.php. Háčky jsou tam proto, že ' .
        'některé instalace WHMCS ignorují háčky umístěné ve složce modulu — tento soubor nepřesouvejte ani ' .
        'nepřejmenovávejte. 3) Při upgradu ze starší kopie: pokud soubor modules/addons/flowds/hooks.php stále ' .
        'existuje, smažte ho, aby se háčky neregistrovaly dvakrát.',
    'help_activation_title' => 'Krok 2 — Aktivace doplňkového modulu a připojení k FlowDS',
    'help_activation_body' => '1) V administraci WHMCS přejděte do Konfigurace, Systémová nastavení, Doplňkové ' .
        'moduly. 2) Aktivujte FlowDS a poté klikněte na Konfigurovat. 3) Zadejte základní URL API (například ' .
        'https://panel.example.com/api/v1/), klíč API z vašeho panelu FlowDS, interval obnovení administrace v ' .
        'minutách (výchozí 2) a jazyk modulu (perština nebo angličtina). 4) Přiřaďte role administrátorů, které ' .
        'smějí tento modul otevřít. 5) Uložte. Klíč API je uložen v nastavení doplňkového modulu a nikdy se ' .
        'nezobrazuje v administračním panelu, klientské sekci ani v protokolech.',
    'help_settings_check_title' => 'Krok 3 — Kontrola připojení a pole telefonu (karta Nastavení)',
    'help_settings_check_body' => '1) Otevřete Doplňky, FlowDS, kartu Nastavení. 2) Pole Stav připojení API musí ' .
        'zobrazovat Připojeno spolu s vaší základní URL, stavem klíče API, intervalem obnovení a jazykem. Pokud ' .
        'zobrazuje Nepřipojeno, nejprve v kroku 2 opravte základní URL nebo klíč API — dokud toto není zelené, nic ' .
        'dalšího nefunguje. 3) V poli Pole mobilního telefonu zvolte, odkud se při vytvoření zákazníka ve FlowDS ' .
        'načte telefonní číslo zákazníka: z výchozího pole mobilního telefonu, nebo z jednoho z vlastních polí ' .
        'klienta. Volba se uloží okamžitě.',
    'help_fields_title' => 'Krok 4 — Skupina produktů a devět polí služby',
    'help_fields_body' => '1) Stále na kartě Nastavení, v poli Produkty vyberte skupinu produktů dedikovaných ' .
        'serverů. Její produkty se vypíší se stavem svých vlastních polí. 2) U každého produktu klikněte na Přidat ' .
        'pole. Tím se vytvoří devět polí pouze pro administrátory, která služba potřebuje: Název serveru, Typ ' .
        'rozhraní, Název rozhraní, Šířka pásma Mbps, Měsíční provoz GB, Výpočet provozu, Zařízení, Monitor a IP ' .
        'adresy. 3) Opakujte pro každý produkt ve skupině a znovu vždy, když vytvoříte nový produkt dedikovaného ' .
        'serveru. Odznak vedle každého produktu ukazuje, zda jeho pole existují. Tlačítka Přidat pole a Obnovit ' .
        'zařízení/monitory jsou povolena pouze pro produkty, jejichž modul v Nastavení modulu je již FlowDS (krok ' .
        '6); u každého jiného produktu zůstávají zakázaná s upozorněním, protože administrátor musí nejprve vybrat ' .
        'modul FlowDS v Nastavení modulu daného produktu.',
    'help_refresh_title' => 'Krok 5 — Obnovení možností zařízení a monitorů',
    'help_refresh_body' => 'Rozbalovací nabídky Zařízení a Monitor u každé služby se plní z API FlowDS. Kdykoli je ' .
        'zařízení nebo monitor ve FlowDS přidán nebo přejmenován: 1) Otevřete Doplňky, FlowDS, Nastavení a vyberte ' .
        'skupinu produktů. 2) Klikněte na Obnovit zařízení/monitory pro celou skupinu, abyste aktualizovali všechny ' .
        'produkty najednou, nebo použijte tlačítko Obnovit zařízení/monitory na řádku jednoho produktu. 3) Nové ' .
        'možnosti se poté zobrazí v polích Zařízení a Monitor u služeb daného produktu. Možnosti se obnovují pouze ' .
        'tímto tlačítkem, ne živě.',
    'help_product_module_title' => 'Krok 6 — Nastavení modulu produktu (ruční nastavení)',
    'help_product_module_body' => 'U každého produktu dedikovaného serveru: 1) Upravte produkt a otevřete jeho kartu ' .
        'Nastavení modulu. 2) Nastavte modul na FlowDS. 3) Automatické nastavení nastavte na Nenastavovat tento ' .
        'produkt automaticky. To je nutné: každá nová služba musí zůstat ve stavu Čeká na vyřízení, dokud ' .
        'administrátor nevyplní jejích devět polí a neklikne na Vytvořit (krok 9), aby žádná služba nebyla ve FlowDS ' .
        'vytvořena s prázdnými nebo nesprávnými hodnotami. 4) Produkt uložte.',
    'help_traffic_addon_title' => 'Krok 7 — Vytvoření doplňku provozu a nastavení jeho množství',
    'help_traffic_addon_body' => '1) Přejděte do Konfigurace, Doplňky produktů a vytvořte nový doplněk. 2) Jeho typ ' .
        'nastavte na Nezávislý produkt a typ ceny/platby na Jednorázově. Jednorázový doplněk nelze obnovit a nemá ' .
        'datum další splatnosti. 3) Použitelné produkty nastavte pouze na své produkty dedikovaných serverů. 4) ' .
        'Otevřete kartu Nastavení modulu produktu doplňku, nastavte modul na FlowDS Traffic Addon a do pole Množství ' .
        'provozu (GB) zadejte, kolik provozu jeden nákup tohoto doplňku přidá, v gigabajtech, jako kladné číslo ' .
        '(desetinná místa jsou povolena, například 500 nebo 1,5). Toto pole je jediné místo, kde se množství ' .
        'nastavuje — doplněk nemá žádné vlastní pole, takže žádné nevytvářejte. Zakoupené množství toto množství ' .
        'násobí. 5) Aktivaci doplňku nastavte na automatickou po zaplacení, aby se zaplacený nákup aktivoval ' .
        'okamžitě a nikdy nečekal na ruční schválení. 6) Uložte. Opakujte pro každý balíček provozu, který prodáváte ' .
        '(například doplňky 500 GB a 2 TB — pro 2 TB zadejte 2000, množství se vždy zadává v GB; zobrazené hodnoty ' .
        'se automaticky škálují, takže 3000 GB se zobrazí jako 3 TB), každý s vlastním množstvím na vlastní kartě ' .
        'Nastavení modulu. Doplněk provozu lze koupit pouze pro aktivní službu; pokladna, aktivace i fronta to ' .
        'všechny vynucují. 7) Každý nákup provozu má stabilní klíč idempotence navázaný na svou objednávku doplňku ' .
        've WHMCS a stejný klíč se odesílá při každém pokusu o doručení: pokud požadavek vyprší poté, co FlowDS ' .
        'provoz již aplikoval, opakování je rozpoznáno jako stejný nákup a provoz se nikdy nepřidá dvakrát.',
    'help_cron_title' => 'Krok 8 — Cron WHMCS (každých 5 minut) a fronta nákupů',
    'help_cron_body' => '1) Ujistěte se, že systémový cron WHMCS běží každých 5 minut (Konfigurace, Systémová ' .
        'nastavení, Nastavení automatizace zobrazuje příkaz cron; naplánujte ho na serveru, pokud ještě neběží). 2) ' .
        'Zaplacené nákupy provozu se při objednávce neodesílají do FlowDS: vstupují do fronty a cron je doručuje ' .
        'jeden po druhém, aby API FlowDS nikdy nebylo zahlceno. 3) Na kartě Nastavení pole Fronta zpracování ' .
        'zobrazuje počty čekajících, zpracovávaných, hotových a selhaných položek a čas posledního zpracování. 4) ' .
        'Chcete-li čekající nákupy doručit okamžitě, klikněte v tomto poli na Zpracovat frontu. 5) Karta Nákupy ' .
        'vypisuje každý nákup provozu a to, zda byl aplikován.',
    'help_lifecycle_title' => 'Krok 9 — Životní cyklus služby: Čeká na vyřízení, Vytvořit, obnovení, pozastavení, ' .
        'ukončení',
    'help_lifecycle_body' => '1) Když si zákazník objedná dedikovaný server, služba zůstane ve stavu Čeká na ' .
        'vyřízení (krok 6). 2) Otevřete službu v administraci WHMCS a vyplňte všech devět polí: Název serveru, Typ ' .
        'rozhraní, Název rozhraní, Šířka pásma Mbps, Měsíční provoz GB, Výpočet provozu, Zařízení, Monitor a IP ' .
        'adresy. 3) Klikněte na Vytvořit. Zákazník se nejprve zkontroluje ve FlowDS a pokud chybí, vytvoří se ' .
        'automaticky (telefonní číslo pochází z pole zvoleného v kroku 3); poté se vytvoří služba. Kód zákazníka je ' .
        'ID uživatele WHMCS a kód služby je ID služby WHMCS — žádné předpony. 4) Obnovení se řídí datem registrace a ' .
        'datem další splatnosti ve WHMCS; režim resetování provozu se volí pro každý produkt v jeho Nastavení modulu ' .
        '(fakturační, měsíční podle džalálského kalendáře, nebo žádný). 5) Pozastavení službu ve FlowDS zablokuje, ' .
        'Zrušení pozastavení ji odblokuje a Ukončení ji ve FlowDS ukončí.',
    'help_client_title' => 'Krok 10 — Klientská sekce a každodenní používání',
    'help_client_body' => 'V klientské sekci zákazník vidí zakoupený, využitý a zbývající provoz své služby, graf ' .
        'využití a své nákupy provozu a může si pro tutéž službu koupit doplněk provozu (pouze aktivní služby). V ' .
        'administračním modulu Přehled zobrazuje celkové statistiky a graf provozu, karta Zákazníci vypisuje pouze ' .
        'zákazníky přítomné ve WHMCS i ve FlowDS, karta Služby stejně tak vypisuje pouze služby přítomné ve WHMCS i ' .
        've FlowDS a zobrazuje využití a zbývající provoz každé služby a Nákupy sledují každý nákup provozu a stav ' .
        'jeho aplikace. Administrační karty se automaticky obnovují v intervalu nastaveném v kroku 2. Když ' .
        'administrátor ve WHMCS upraví datum další splatnosti služby (nextduedate), datum konce období (ends_at) ve ' .
        'FlowDS se opraví ve stejném okamžiku, aby obě strany vždy souhlasily; synchronizace je automatická a ' .
        'selhání FlowDS se zapíše pouze do protokolu aktivit WHMCS a nikdy nenaruší uložení služby.',
    'help_calc_title' => 'Jak se provoz počítá',
    'help_calc_body' => 'Počítání je založeno na nezpracovaných bajtech a nikdy se nezaokrouhluje: každý bajt, který ' .
        'zařízení nahlásí, se přičte přesně tak, jak je. Jednotky jsou desítkové a zobrazují se s číslem před ' .
        'jednotkou, například 100 GB a 3 TB, kde 1000 GB se rovná 1 TB. Celkový limit služby je její měsíční kvóta ' .
        'plus případné množství zakoupeného doplňku provozu. Zbývající provoz je celkový limit minus využitý provoz. ' .
        'Veškeré počítání a výpočty probíhají uvnitř FlowDS; tento modul pouze zobrazuje čísla, která FlowDS hlásí, ' .
        'a nikdy je nepřepočítává ani nezaokrouhluje.',
    'help_troubleshooting_title' => 'Řešení problémů',
    'help_troubleshooting_body' => 'API není připojeno: zkontrolujte základní URL (musí končit na /api/v1/), klíč ' .
        'API a jeho oprávnění a poté znovu zkontrolujte pole stavu na kartě Nastavení. Chybějící pole u produktu: ' .
        'vyberte jeho skupinu produktů na kartě Nastavení a klikněte u daného produktu na Přidat pole (krok 4); ' .
        'pokud je toto tlačítko zakázané, modul FlowDS pro produkt ještě není vybrán — nejprve ho vyberte v ' .
        'Nastavení modulu produktu (krok 6). Prázdný seznam zařízení nebo monitorů: ověřte, že připojení je zelené, ' .
        'poté klikněte na Obnovit zařízení/monitory pro skupinu (krok 5); pokud zůstane prázdný, zařízení nebo ' .
        'monitor ve FlowDS ještě neexistuje. Nákup provozu nebyl aplikován: zkontrolujte nákup na kartě Nákupy a ' .
        'počty ve frontě na kartě Nastavení, ověřte, že cron WHMCS běží každých 5 minut, a klikněte na Zpracovat ' .
        'frontu, abyste ho doručili nyní; také ověřte, že v Nastavení modulu produktu doplňku je vyplněno Množství ' .
        'provozu (GB) (krok 7) — bez něj nelze nákup zařadit do fronty. Nadřazená služba není aktivní: provoz lze ' .
        'koupit pouze pro aktivní službu, takže službu nejprve aktivujte nebo zrušte její pozastavení a poté nechte ' .
        'zákazníka koupit znovu.',
    'msg_error' => 'Došlo k chybě. Zkuste to prosím znovu.',
    'msg_success' => 'Operace byla úspěšně dokončena.',
    'msg_api_error' => 'Odpověď FlowDS je neplatná.',
    'msg_api_unreachable' => 'Nepodařilo se připojit k FlowDS. Zkontrolujte základní URL a klíč API.',
    'msg_no_products' => 'Pro tuto skupinu nebyly nalezeny žádné produkty.',
    'msg_fields_added' => 'Vlastní pole byla úspěšně přidána.',
    'fields_exist' => 'Pole přidána',
    'fields_missing' => 'Zatím žádná pole',
    'msg_fields_exist' => 'Vlastní pole pro tento produkt již existují.',
    'msg_options_refreshed' => 'Možnosti byly úspěšně obnoveny.',
    'msg_options_empty' => 'Varování: API nevrátilo žádná zařízení nebo žádné monitory, takže daná rozbalovací ' .
        'nabídka zůstává prázdná. Zkontrolujte oprávnění klíče API (čtení zařízení/monitorů) a to, že ' .
        'zařízení/monitory ve FlowDS existují.',
    'msg_invalid_token' => 'Neplatný bezpečnostní token. Načtěte stránku modulu znovu a zkuste to znovu.',
    'msg_queue_processed' => 'Fronta byla úspěšně zpracována.',
    'msg_settings_saved' => 'Nastavení bylo úspěšně uloženo.',
    'msg_module_not_selected' => 'Modul FlowDS pro tento produkt ještě není vybrán; administrátor musí nejprve ' .
        'vybrat modul FlowDS v Nastavení modulu produktu.',
    'msg_phone_field_saved' => 'Výběr pole telefonu byl uložen.',
    'msg_invalid_request' => 'Požadavek je neplatný.',
    'msg_permission_denied' => 'Nemáte oprávnění provést tuto akci.',
    'msg_loading_error' => 'Načtení dat selhalo.',
    'btn_save' => 'Uložit',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Načítání…',
    'no_data' => 'Nejsou žádná data k zobrazení.',
    'last_refresh' => 'Poslední obnovení',
    'refresh_every' => 'Automaticky se obnovuje každých',
    'minutes' => 'minut',
    'pager_prev' => 'Předchozí',
    'pager_next' => 'Další',
    'pager_per_page' => 'Řádků na stránku',
    'pager_all' => 'Vše',
    'pager_showing' => 'Zobrazeno {from}–{to} z {total}',
    'total' => 'Celkem',

    'export_excel' => 'Export do Excelu',
    'export_pdf' => 'Export do PDF',
    'filter_date_from' => 'Od data',
    'filter_date_to' => 'Do data',
    'calendar_month' => 'Měsíc',
    'calendar_year' => 'Rok',
    'filter_customer' => 'Zákazník',
    'filter_service' => 'Služba',
    'filter_all_customers' => 'Všichni zákazníci',
    'filter_all_services' => 'Všechny služby',
    'filter_apply' => 'Použít filtr',
    'filter_clear' => 'Vymazat',
    'col_email' => 'E-mail zákazníka',
    'col_price' => 'Částka',
    'col_purchase_datetime' => 'Datum a čas nákupu provozu',
    'col_traffic_amount' => 'Množství zakoupeného provozu',
    'report_title' => 'Zpráva o nákupech provozu',
    'report_generated' => 'Datum vytvoření zprávy',
    'report_period' => 'Období zprávy',
    'report_total_rows' => 'Počet nákupů',
    'report_total_traffic' => 'Celkem zakoupeného provozu',
    'report_total_amount' => 'Celková částka',
    'help_purchases_title' => 'Karta Nákupy: filtry a export do Excelu a PDF',
    'help_purchases_body' => 'Na kartě Nákupy můžete nákupy provozu filtrovat podle počátečního a koncového data ' .
        'džalálíjského kalendáře a podle zákazníka a služby v rozevíracích seznamech. Použijte filtr ke zúžení ' .
        'seznamu, nebo jej vymažte a zobrazí se znovu vše. Exporty do Excelu a PDF obsahují jméno a e-mail ' .
        'zákazníka, službu, datum a čas nákupu provozu, množství zakoupeného provozu a částku. Export se řídí ' .
        'vybranými filtry a aktuálním jazykem modulu. Export v perštině a arabštině je zprava doleva a perzským ' .
        'písmem; všechny ostatní jazyky jsou zleva doprava.',
    'help_language_title' => 'Jazyk a směr zobrazení',
    'help_language_body' => 'Uvnitř modulu není žádné nastavení jazyka. V administrátorské oblasti jazyk pochází z ' .
        'jazyka správce WHMCS a v klientské oblasti z jazyka klienta. Překlady pro všechny jazyky WHMCS jsou ' .
        'dodávány jako soubory ve složce lang/ modulu. Perština, arabština a hebrejština se zobrazují zprava doleva; ' .
        'ostatní jazyky zleva doprava. Exporty do Excelu a PDF se řídí aktuálním jazykem.',
    'page_title' => 'Správa FlowDS',
    'filter_sort' => 'Řazení',
    'col_id' => 'ID',
    'language_name' => 'Čeština',
    'settings_language' => 'Jazyk modulu',
    'btn_view_services' => 'Zobrazit služby',
    'report_customer_services' => 'Aktivní služby zákazníka',
    'filter_all_statuses' => 'Všechny stavy',
    'filter_all_devices' => 'Všechna zařízení',
    'col_service_code' => 'Kód služby',
);
