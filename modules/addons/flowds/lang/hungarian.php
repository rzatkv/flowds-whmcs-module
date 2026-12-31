<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Dedikált szerverek forgalomáramlásának kezelése',
    'tab_dashboard' => 'Irányítópult',
    'tab_customers' => 'Ügyfelek',
    'tab_services' => 'Szolgáltatások',
    'tab_settings' => 'Beállítások',
    'tab_purchases' => 'Vásárlások',
    'tab_about' => 'Rólunk',
    'about_title' => 'A FlowDS-ről',
    'about_tagline' => 'Dedikált szerverek forgalomkezelése, WHMCS-hez kapcsolva',
    'about_card1_title' => 'Élő forgalomfigyelés',
    'about_card1_body' => 'A dedikált szerverek forgalmát pontosan, bájtról bájtra, kerekítés nélkül mérjük, és ' .
        'élőben jelenítjük meg a WHMCS-ben.',
    'about_card2_title' => 'Megszakítás nélküli számlálás',
    'about_card2_body' => 'A felhasználás biztonságosan összeadódik az adatbázisban, így egy kiesés vagy egy törölt ' .
        'nyers fájl soha nem okozza az ügyfél számlálójának elvesztését.',
    'about_card3_title' => 'Teljes WHMCS integráció',
    'about_card3_body' => 'Irányítópult, ügyfelek, szolgáltatások, forgalomvásárlások, riasztások és ' .
        'termékbeállítás, perzsa és angol nyelven.',
    'about_foot' => 'Pontos forgalomelszámolásra készült: minden bájt számít, minden ügyfélszámláló biztonságban van.',
    'about_credit' => 'Tervezte és fejlesztette ❤️ Reza Karimi',
    'tab_help' => 'Súgó',
    'card_active_services' => 'Aktív szolgáltatások',
    'card_purchased' => 'Megvásárolt forgalom',
    'card_used' => 'Felhasznált forgalom',
    'card_total_customers' => 'Ügyfelek összesen',
    'card_total_services' => 'Szolgáltatások összesen',
    'card_pending_queue' => 'Sorban várakozik',
    'chart_title' => 'Megvásárolt és felhasznált forgalom diagramja',
    'col_customer' => 'Ügyfél',
    'col_name' => 'Név',
    'col_services' => 'Szolgáltatások',
    'col_actions' => 'Műveletek',
    'col_service' => 'Szolgáltatás',
    'col_server' => 'Szerver',
    'col_status' => 'Állapot',
    'col_used' => 'Felhasználva',
    'col_remaining' => 'Hátralévő',
    'col_percent' => 'Felhasználási százalék',
    'col_date' => 'Dátum',
    'col_amount' => 'Mennyiség',
    'col_state' => 'Alkalmazási állapot',
    'col_product' => 'Termék',
    'btn_view' => 'Megtekintés',
    'btn_client_profile' => 'Ügyfélprofil',
    'btn_view_service' => 'Szolgáltatás megtekintése',
    'btn_add_fields' => 'Egyéni mezők hozzáadása',
    'btn_refresh_options' => 'Lehetőségek frissítése',
    'btn_process_queue' => 'Sor feldolgozása',
    'btn_save' => 'Mentés',
    'btn_cancel' => 'Mégse',
    'btn_close' => 'Bezárás',
    'btn_search' => 'Keresés',
    'btn_filter' => 'Szűrés',
    'btn_reset' => 'Visszaállítás',
    'btn_retry' => 'Újrapróbálkozás',
    'settings_api_status' => 'API kapcsolat állapota',
    'settings_connected' => 'Csatlakozva',
    'settings_not_connected' => 'Nincs csatlakozva',
    'settings_base_url' => 'API alap URL',
    'settings_refresh' => 'Frissítés',
    'settings_group' => 'Termékcsoport',
    'settings_products' => 'Termékek',
    'settings_queue' => 'Feldolgozási sor',
    'settings_api_key' => 'API kulcs',
    'settings_select_group' => 'Válasszon termékcsoportot',
    'settings_select_products' => 'Válasszon termékeket',
    'settings_refresh_interval' => 'Automatikus frissítési időköz',
    'settings_queue_status' => 'Sor állapota',
    'settings_phone_field' => 'Mobiltelefonszám mező',
    'settings_phone_field_note' => 'Az ügyfél telefonszámát ebből a mezőből olvassuk ki, amikor az ügyfelet ' .
        'létrehozzuk a FlowDS-ben: az alapértelmezett mezőből vagy az ügyfél egyéni mezőinek egyikéből.',
    'phone_field_default' => 'Alapértelmezett mobiltelefonszám mező',
    'filter_applied' => 'Alkalmazva',
    'filter_not_applied' => 'Nincs alkalmazva',
    'filter_oldest' => 'Legrégebbi elöl',
    'filter_newest' => 'Legújabb elöl',
    'filter_all' => 'Mind',
    'filter_search_placeholder' => 'Keresés…',
    'state_applied' => 'Alkalmazva',
    'state_pending' => 'Várakozik',
    'state_processing' => 'Feldolgozás alatt',
    'state_done' => 'Kész',
    'state_failed' => 'Sikertelen',
    'status_active' => 'Aktív',
    'status_suspended' => 'Felfüggesztve',
    'status_terminated' => 'Megszüntetve',
    'status_pending' => 'Függőben',
    'status_cancelled' => 'Törölve',
    'help_title' => 'Beállítási és használati útmutató',
    'help_install_title' => '1. lépés — A fájlok telepítése',
    'help_install_body' => '1) Csomagolja ki a kiadási zip fájlt a WHMCS gyökérkönyvtárába, a mappaszerkezetet ' .
        'pontosan megtartva. 2) Ezzel települ a három modul a modules/ mappába (a FlowDS kiegészítő modul, valamint ' .
        'a FlowDS és a FlowDS Traffic Addon szervermodulok), továbbá az includes/hooks/flowds.php hook fájl. A ' .
        'hookok azért vannak ott, mert egyes WHMCS telepítések figyelmen kívül hagyják a modulmappán belül ' .
        'elhelyezett hookokat — ne helyezze át és ne nevezze át ezt a fájlt. 3) Régebbi példányról történő ' .
        'frissítéskor: ha a modules/addons/flowds/hooks.php még létezik, törölje, hogy a hookok ne regisztrálódjanak ' .
        'kétszer.',
    'help_activation_title' => '2. lépés — A kiegészítő modul aktiválása és csatlakozás a FlowDS-hez',
    'help_activation_body' => '1) A WHMCS adminisztrációban lépjen a Konfiguráció, Rendszerbeállítások, Kiegészítő ' .
        'modulok menübe. 2) Aktiválja a FlowDS-t, majd kattintson a Konfigurálás gombra. 3) Adja meg az API alap ' .
        'URL-t (például https://panel.example.com/api/v1/), a FlowDS paneljéről származó API kulcsot, az ' .
        'adminisztrációs frissítési időközt percben (alapértelmezett 2), valamint a modul nyelvét (perzsa vagy ' .
        'angol). 4) Rendelje hozzá azokat az adminisztrátori szerepköröket, amelyek megnyithatják ezt a modult. 5) ' .
        'Mentse. Az API kulcs a kiegészítő modul beállításaiban tárolódik, és soha nem jelenik meg az ' .
        'adminisztrációs panelen, az ügyfélfelületen vagy a naplókban.',
    'help_settings_check_title' => '3. lépés — A kapcsolat és a telefonmező ellenőrzése (Beállítások fül)',
    'help_settings_check_body' => '1) Nyissa meg a Kiegészítők, FlowDS, Beállítások fület. 2) Az API kapcsolat ' .
        'állapota doboznak a Csatlakozva állapotot kell mutatnia, az alap URL-lel, az API kulcs állapotával, a ' .
        'frissítési időközzel és a nyelvvel együtt. Ha azt mutatja, hogy Nincs csatlakozva, először a 2. lépésben ' .
        'javítsa az alap URL-t vagy az API kulcsot — amíg ez nem zöld, semmi más nem működik. 3) A Mobiltelefonszám ' .
        'mező dobozban válassza ki, honnan olvassuk ki az ügyfél telefonszámát, amikor az ügyfelet létrehozzuk a ' .
        'FlowDS-ben: az alapértelmezett mobiltelefonszám mezőből vagy az ügyfél egyéni mezőinek egyikéből. A ' .
        'választás azonnal mentődik.',
    'help_fields_title' => '4. lépés — Termékcsoport és a kilenc szolgáltatásmező',
    'help_fields_body' => '1) Továbbra is a Beállítások fülön, a Termékek dobozban válassza ki a dedikált szerverek ' .
        'termékcsoportját. A termékei az egyéni mezőik állapotával együtt jelennek meg. 2) Minden terméknél ' .
        'kattintson a Mezők hozzáadása gombra. Ezzel létrejön az a kilenc, csak adminisztrátorok számára látható ' .
        'mező, amelyre egy szolgáltatásnak szüksége van: Szervernév, Interfész típusa, Interfész neve, Sávszélesség ' .
        'Mbps, Havi forgalom GB, Forgalomszámítás, Eszköz, Monitor és IP címek. 3) Ismételje meg a csoport minden ' .
        'termékére, és újra minden alkalommal, amikor új dedikált szerver terméket hoz létre. Az egyes termékek ' .
        'melletti jelvény mutatja, hogy léteznek-e a mezői. A Mezők hozzáadása és az Eszközök/monitorok frissítése ' .
        'gombok csak azoknál a termékeknél engedélyezettek, amelyek modulja a Modulbeállításokban már FlowDS (6. ' .
        'lépés); minden más terméknél letiltva maradnak egy értesítéssel, mert egy adminisztrátornak először ki kell ' .
        'választania a FlowDS modult az adott termék Modulbeállításaiban.',
    'help_refresh_title' => '5. lépés — Eszköz- és monitorlehetőségek frissítése',
    'help_refresh_body' => 'Az egyes szolgáltatások Eszköz és Monitor legördülő listái a FlowDS API-ból töltődnek ' .
        'fel. Valahányszor eszközt vagy monitort adnak hozzá vagy neveznek át a FlowDS-ben: 1) Nyissa meg a ' .
        'Kiegészítők, FlowDS, Beállítások menüt, és válassza ki a termékcsoportot. 2) Kattintson az ' .
        'Eszközök/monitorok frissítése gombra az egész csoportra, hogy egyszerre frissítse az összes terméket, vagy ' .
        'használja az Eszközök/monitorok frissítése gombot egyetlen terméksoron. 3) Az új lehetőségek ezután ' .
        'megjelennek az adott termék szolgáltatásainak Eszköz és Monitor mezőiben. A lehetőségek csak ezzel a ' .
        'gombbal frissülnek, nem élőben.',
    'help_product_module_title' => '6. lépés — Termék modulbeállításai (kézi beállítás)',
    'help_product_module_body' => 'Minden dedikált szerver terméknél: 1) Szerkessze a terméket, és nyissa meg a ' .
        'Modulbeállítások fülét. 2) Állítsa a modult FlowDS-re. 3) Az automatikus beállítást állítsa erre: Ne ' .
        'állítsa be automatikusan ezt a terméket. Ez kötelező: minden új szolgáltatásnak Függőben állapotban kell ' .
        'maradnia, amíg egy adminisztrátor ki nem tölti a kilenc mezőjét, és rá nem kattint a Létrehozás gombra (9. ' .
        'lépés), hogy egyetlen szolgáltatás se jöjjön létre a FlowDS-ben üres vagy hibás értékekkel. 4) Mentse a ' .
        'terméket.',
    'help_traffic_addon_title' => '7. lépés — A forgalmi kiegészítő létrehozása és mennyiségének beállítása',
    'help_traffic_addon_body' => '1) Lépjen a Konfiguráció, Termékkiegészítők menübe, és hozzon létre egy új ' .
        'kiegészítőt. 2) Állítsa a típusát Független termékre, az ár-/fizetéstípusát pedig Egyszerire. Az egyszeri ' .
        'kiegészítő nem újítható meg, és nincs következő esedékességi dátuma. 3) Az Alkalmazható termékeket csak a ' .
        'dedikált szerver termékeire állítsa. 4) Nyissa meg a kiegészítő termék Modulbeállítások fülét, állítsa a ' .
        'modult FlowDS Traffic Addonra, és a Forgalom mennyisége (GB) mezőbe írja be, mennyi forgalmat ad hozzá ' .
        'ennek a kiegészítőnek egy vásárlása, gigabájtban, pozitív számként (tizedesjegyek megengedettek, például ' .
        '500 vagy 1,5). Ez a mező az egyetlen hely, ahol a mennyiség beállítható — a kiegészítőnek nincs egyéni ' .
        'mezője, ezért ne hozzon létre egyet sem. A megvásárolt mennyiség megszorozza ezt a mennyiséget. 5) A ' .
        'kiegészítő aktiválását állítsa fizetés után automatikusra, hogy a kifizetett vásárlás azonnal aktiválódjon, ' .
        'és soha ne várjon kézi jóváhagyásra. 6) Mentse. Ismételje meg minden értékesített forgalmi csomagra ' .
        '(például 500 GB-os és 2 TB-os kiegészítők — a 2 TB-oshoz 2000-et írjon be, a mennyiségeket mindig GB-ban ' .
        'kell megadni; a megjelenített értékek automatikusan skálázódnak, így a 3000 GB 3 TB-ként jelenik meg), ' .
        'mindegyiket a saját mennyiségével, a saját Modulbeállítások fülén. Forgalmi kiegészítőt csak aktív ' .
        'szolgáltatáshoz lehet vásárolni; ezt a pénztár, az aktiválás és a sor is érvényesíti. 7) Minden ' .
        'forgalomvásárláshoz tartozik egy stabil idempotencia kulcs, amely a WHMCS kiegészítő rendeléséhez ' .
        'kapcsolódik, és minden kézbesítési kísérletnél ugyanaz a kulcs kerül elküldésre: ha egy kérés ' .
        'időtúllépéssel jár azután, hogy a FlowDS már alkalmazta a forgalmat, az újrapróbálkozást ugyanazon ' .
        'vásárlásként ismeri fel, és a forgalom soha nem adódik hozzá kétszer.',
    'help_cron_title' => '8. lépés — WHMCS cron (5 percenként) és a vásárlási sor',
    'help_cron_body' => '1) Győződjön meg arról, hogy a WHMCS rendszer cron 5 percenként fut (a Konfiguráció, ' .
        'Rendszerbeállítások, Automatizálási beállítások mutatja a cron parancsot; ütemezze a szerveren, ha még nem ' .
        'fut). 2) A kifizetett forgalomvásárlások nem kerülnek elküldésre a FlowDS-be a pénztárnál: sorba kerülnek, ' .
        'és a cron egyenként kézbesíti őket, hogy a FlowDS API-t soha ne árasszák el. 3) A Beállítások fülön a ' .
        'Feldolgozási sor doboz mutatja a várakozó, feldolgozás alatt álló, kész és sikertelen elemek számát, ' .
        'valamint az utolsó feldolgozás idejét. 4) A várakozó vásárlások azonnali kézbesítéséhez kattintson abban a ' .
        'dobozban a Sor feldolgozása gombra. 5) A Vásárlások fül felsorol minden forgalomvásárlást, és azt, hogy ' .
        'alkalmazták-e.',
    'help_lifecycle_title' => '9. lépés — Szolgáltatás életciklusa: Függőben, Létrehozás, megújítás, felfüggesztés, ' .
        'megszüntetés',
    'help_lifecycle_body' => '1) Amikor egy ügyfél dedikált szervert rendel, a szolgáltatás Függőben állapotban ' .
        'marad (6. lépés). 2) Nyissa meg a szolgáltatást a WHMCS adminisztrációban, és töltse ki mind a kilenc ' .
        'mezőt: Szervernév, Interfész típusa, Interfész neve, Sávszélesség Mbps, Havi forgalom GB, Forgalomszámítás, ' .
        'Eszköz, Monitor és IP címek. 3) Kattintson a Létrehozás gombra. Az ügyfelet először ellenőrizzük a ' .
        'FlowDS-ben, és hiány esetén automatikusan létrehozzuk (a telefonszám a 3. lépésben kiválasztott mezőből ' .
        'származik); ezután létrejön a szolgáltatás. Az ügyfélkód a WHMCS felhasználóazonosító, a szolgáltatáskód ' .
        'pedig a WHMCS szolgáltatásazonosító — előtagok nélkül. 4) A megújítás a WHMCS regisztrációs és következő ' .
        'esedékességi dátumait követi; a forgalom visszaállítási módját termékenként választjuk ki a ' .
        'Modulbeállításokban (számlázási, perzsa naptár szerinti havi, vagy nincs). 5) A Felfüggesztés blokkolja a ' .
        'szolgáltatást a FlowDS-ben, a Felfüggesztés feloldása feloldja, a Megszüntetés pedig lezárja a FlowDS-ben.',
    'help_client_title' => '10. lépés — Ügyfélfelület és mindennapi használat',
    'help_client_body' => 'Az ügyfélfelületen az ügyfél látja szolgáltatása megvásárolt, felhasznált és hátralévő ' .
        'forgalmát, egy felhasználási diagramot és a forgalomvásárlásait, és ugyanahhoz a szolgáltatáshoz forgalmi ' .
        'kiegészítőt vásárolhat (csak aktív szolgáltatásokhoz). Az adminisztrációs modulban az Irányítópult ' .
        'összesített statisztikákat és a forgalmi diagramot mutatja, az Ügyfelek fül csak azokat az ügyfeleket ' .
        'sorolja fel, akik a WHMCS-ben és a FlowDS-ben is jelen vannak, a Szolgáltatások fül ugyanígy csak azokat a ' .
        'szolgáltatásokat sorolja fel, amelyek a WHMCS-ben és a FlowDS-ben is jelen vannak, és szolgáltatásonként ' .
        'mutatja a felhasználást és a hátralévő forgalmat, a Vásárlások pedig minden forgalomvásárlást és annak ' .
        'alkalmazási állapotát követi. Az adminisztrációs fülek a 2. lépésben beállított időközönként automatikusan ' .
        'frissülnek. Amikor egy adminisztrátor szerkeszti egy szolgáltatás következő esedékességi dátumát ' .
        '(nextduedate) a WHMCS-ben, az időszak záró dátuma (ends_at) a FlowDS-ben ugyanabban a pillanatban javításra ' .
        'kerül, hogy a két oldal mindig egyezzen; a szinkronizálás automatikus, és egy FlowDS hiba csak a WHMCS ' .
        'tevékenységi naplójába kerül, soha nem szakítja meg a szolgáltatás mentését.',
    'help_calc_title' => 'Hogyan számítjuk a forgalmat',
    'help_calc_body' => 'A számlálás nyers bájtokon alapul, és soha nem kerekítünk: minden bájtot, amelyet az eszköz ' .
        'jelent, pontosan úgy adunk hozzá, ahogy van. A mértékegységek decimálisak, és a szám a mértékegység előtt ' .
        'jelenik meg, például 100 GB és 3 TB, ahol 1000 GB egyenlő 1 TB-val. Egy szolgáltatás teljes kerete a havi ' .
        'kvótája, plusz a megvásárolt forgalmi kiegészítő mennyisége, ha van. A hátralévő forgalom a teljes keret ' .
        'mínusz a felhasznált forgalom. Minden számlálás és számítás a FlowDS-en belül történik; ez a modul csak a ' .
        'FlowDS által jelentett számokat jeleníti meg, és soha nem számolja újra vagy kerekíti őket.',
    'help_troubleshooting_title' => 'Hibaelhárítás',
    'help_troubleshooting_body' => 'Az API nincs csatlakozva: ellenőrizze az alap URL-t (/api/v1/ végződésűnek kell ' .
        'lennie), az API kulcsot és annak jogosultságait, majd ellenőrizze újra a Beállítások fül állapotdobozát. ' .
        'Hiányzó mezők egy terméknél: válassza ki a termékcsoportját a Beállítások fülön, és kattintson az adott ' .
        'terméknél a Mezők hozzáadása gombra (4. lépés); ha ez a gomb le van tiltva, a FlowDS modul még nincs ' .
        'kiválasztva a termékhez — először válassza ki a termék Modulbeállításaiban (6. lépés). Üres eszköz- vagy ' .
        'monitorlista: győződjön meg arról, hogy a kapcsolat zöld, majd kattintson az Eszközök/monitorok frissítése ' .
        'gombra a csoportra (5. lépés); ha üres marad, az eszköz vagy monitor még nem létezik a FlowDS-ben. A ' .
        'forgalomvásárlás nincs alkalmazva: ellenőrizze a vásárlást a Vásárlások fülön és a sor számait a ' .
        'Beállítások fülön, győződjön meg arról, hogy a WHMCS cron 5 percenként fut, és kattintson a Sor ' .
        'feldolgozása gombra az azonnali kézbesítéshez; azt is ellenőrizze, hogy a kiegészítő termék ' .
        'Modulbeállításaiban ki van töltve a Forgalom mennyisége (GB) (7. lépés) — enélkül a vásárlás nem kerülhet ' .
        'sorba. A szülőszolgáltatás nem aktív: forgalmat csak aktív szolgáltatáshoz lehet vásárolni, ezért először ' .
        'aktiválja a szolgáltatást vagy oldja fel a felfüggesztését, majd engedje, hogy az ügyfél újra vásároljon.',
    'msg_error' => 'Hiba történt. Kérjük, próbálja újra.',
    'msg_success' => 'A művelet sikeresen befejeződött.',
    'msg_api_error' => 'A FlowDS válasza érvénytelen.',
    'msg_api_unreachable' => 'Nem sikerült csatlakozni a FlowDS-hez. Ellenőrizze az alap URL-t és az API kulcsot.',
    'msg_no_products' => 'Ehhez a csoporthoz nem találhatók termékek.',
    'msg_fields_added' => 'Az egyéni mezők sikeresen hozzá lettek adva.',
    'fields_exist' => 'Mezők hozzáadva',
    'fields_missing' => 'Még nincsenek mezők',
    'msg_fields_exist' => 'Ehhez a termékhez már léteznek egyéni mezők.',
    'msg_options_refreshed' => 'A lehetőségek sikeresen frissültek.',
    'msg_options_empty' => 'Figyelmeztetés: az API nem adott vissza eszközöket vagy monitorokat, így az a legördülő ' .
        'lista üres marad. Ellenőrizze az API kulcs jogosultságait (eszközök/monitorok olvasása), és hogy léteznek-e ' .
        'eszközök/monitorok a FlowDS-ben.',
    'msg_invalid_token' => 'Érvénytelen biztonsági token. Töltse újra a modul oldalát, és próbálja újra.',
    'msg_queue_processed' => 'A sor feldolgozása sikeresen megtörtént.',
    'msg_settings_saved' => 'A beállítások sikeresen mentve.',
    'msg_module_not_selected' => 'A FlowDS modul még nincs kiválasztva ehhez a termékhez; egy adminisztrátornak ' .
        'először ki kell választania a FlowDS modult a termék Modulbeállításaiban.',
    'msg_phone_field_saved' => 'A telefonmező kiválasztása mentve.',
    'msg_invalid_request' => 'A kérés érvénytelen.',
    'msg_permission_denied' => 'Nincs jogosultsága ennek a műveletnek a végrehajtásához.',
    'msg_loading_error' => 'Az adatok betöltése sikertelen.',
    'btn_save' => 'Mentés',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Betöltés…',
    'no_data' => 'Nincs megjeleníthető adat.',
    'last_refresh' => 'Utolsó frissítés',
    'refresh_every' => 'Automatikusan frissül minden',
    'minutes' => 'percben',
    'pager_prev' => 'Előző',
    'pager_next' => 'Következő',
    'pager_per_page' => 'Sorok oldalanként',
    'pager_all' => 'Mind',
    'pager_showing' => '{from}–{to} / {total} megjelenítve',
    'total' => 'Összesen',

    'export_excel' => 'Exportálás Excelbe',
    'export_pdf' => 'Exportálás PDF-be',
    'filter_date_from' => 'Dátumtól',
    'filter_date_to' => 'Dátumig',
    'calendar_month' => 'Hónap',
    'calendar_year' => 'Év',
    'filter_customer' => 'Ügyfél',
    'filter_service' => 'Szolgáltatás',
    'filter_all_customers' => 'Minden ügyfél',
    'filter_all_services' => 'Minden szolgáltatás',
    'filter_apply' => 'Szűrő alkalmazása',
    'filter_clear' => 'Törlés',
    'col_email' => 'Ügyfél e-mail címe',
    'col_price' => 'Összeg',
    'col_purchase_datetime' => 'Forgalomvásárlás dátuma és ideje',
    'col_traffic_amount' => 'Megvásárolt forgalom mennyisége',
    'report_title' => 'Forgalomvásárlási jelentés',
    'report_generated' => 'Jelentés készítésének dátuma',
    'report_period' => 'Jelentési időszak',
    'report_total_rows' => 'Vásárlások száma',
    'report_total_traffic' => 'Megvásárolt forgalom összesen',
    'report_total_amount' => 'Teljes összeg',
    'help_purchases_title' => 'Vásárlások lap: szűrők és Excel-/PDF-exportálás',
    'help_purchases_body' => 'A Vásárlások lapon a forgalomvásárlásokat a dzsaláli naptár szerinti kezdő és záró ' .
        'dátum, valamint a legördülő listákban ügyfél és szolgáltatás szerint szűrheti. Alkalmazza a szűrőt a lista ' .
        'szűkítéséhez, vagy törölje, hogy újra mindent megjelenítsen. Az Excel- és PDF-export az ügyfél nevét és ' .
        'e-mail címét, a szolgáltatást, a forgalomvásárlás dátumát és idejét, a megvásárolt forgalom mennyiségét és ' .
        'az összeget tartalmazza. Az export a kiválasztott szűrőket és a modul aktuális nyelvét követi. A perzsa és ' .
        'arab export jobbról balra halad, perzsa betűtípussal; minden más nyelv balról jobbra halad.',
    'help_language_title' => 'Nyelv és megjelenítési irány',
    'help_language_body' => 'A modulon belül nincs nyelvi beállítás. Az adminisztrációs területen a nyelv a ' .
        'WHMCS-adminisztrátor nyelvéből, az ügyfélterületen az ügyfél nyelvéből származik. Minden WHMCS-nyelv ' .
        'fordítása fájlként szerepel a modul lang/ mappájában. A perzsa, az arab és a héber jobbról balra jelenik ' .
        'meg; a többi nyelv balról jobbra. Az Excel- és PDF-export az aktuális nyelvet követi.',
    'page_title' => 'FlowDS kezelése',
    'filter_sort' => 'Rendezés',
    'col_id' => 'ID',
    'language_name' => 'Magyar',
    'settings_language' => 'Modul nyelve',
    'btn_view_services' => 'Szolgáltatások megtekintése',
    'report_customer_services' => 'Az ügyfél aktív szolgáltatásai',
    'filter_all_statuses' => 'Minden állapot',
    'filter_all_devices' => 'Minden eszköz',
    'col_service_code' => 'Szolgáltatáskód',
);
