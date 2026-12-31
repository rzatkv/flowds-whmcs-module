<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Pühendatud serverite liiklusvoo haldus',

    'tab_dashboard' => 'Töölaud',
    'tab_customers' => 'Kliendid',
    'tab_services' => 'Teenused',
    'tab_settings' => 'Seaded',
    'tab_purchases' => 'Ostude ajalugu',
    'tab_about' => 'Meist',
    'about_title' => 'FlowDS kohta',
    'about_tagline' => 'Dedikeeritud serverite andmeliikluse haldus, ühendatud WHMCS-iga',
    'about_card1_title' => 'Andmeliikluse reaalajas jälgimine',
    'about_card1_body' => 'Dedikeeritud serveri andmeliiklust mõõdetakse täpselt, bait baidi järel, ' .
        'ilma ümardamiseta, ja kuvatakse WHMCS-is reaalajas.',
    'about_card2_title' => 'Loendamine ei peatu kunagi',
    'about_card2_body' => 'Kasutus koguneb turvaliselt andmebaasi, nii et katkestus või ' .
        'kustutatud toorandmete fail ei kaota kunagi kliendi loendurit.',
    'about_card3_title' => 'Täielik WHMCS integratsioon',
    'about_card3_body' => 'Töölaud, kliendid, teenused, andmemahu ostud, hoiatused ja ' .
        'toodete seadistamine, pärsia ja inglise keeles.',
    'about_foot' => 'Loodud täpseks andmeliikluse arvestuseks: iga bait loendatud, iga ' .
        'kliendi loendur turvaline.',
    'about_credit' => 'Kujundanud ja arendanud ❤️ Reza Karimi',
    'tab_help' => 'Abi',

    'card_active_services' => 'Aktiivsed teenused',
    'card_purchased' => 'Ostetud andmemaht',
    'card_used' => 'Kasutatud andmemaht',
    'card_total_customers' => 'Kliente kokku',
    'card_total_services' => 'Teenuseid kokku',
    'card_pending_queue' => 'Järjekorras ootel',

    'chart_title' => 'Ostetud ja kasutatud andmemahu graafik',

    'col_customer' => 'Klient',
    'col_name' => 'Nimi',
    'col_services' => 'Teenused',
    'col_actions' => 'Toimingud',
    'col_service' => 'Teenus',
    'col_server' => 'Server',
    'col_status' => 'Olek',
    'col_used' => 'Kasutatud',
    'col_remaining' => 'Järele jäänud',
    'col_percent' => 'Kasutusprotsent',
    'col_date' => 'Kuupäev',
    'col_amount' => 'Kogus',
    'col_state' => 'Rakendamise olek',
    'col_product' => 'Toode',

    'btn_view' => 'Vaata',
    'btn_client_profile' => 'Kliendi profiil',
    'btn_view_service' => 'Vaata teenust',
    'btn_add_fields' => 'Lisa kohandatud väljad',
    'btn_refresh_options' => 'Värskenda valikuid',
    'btn_process_queue' => 'Töötle järjekorda',
    'btn_save' => 'Salvesta',
    'btn_cancel' => 'Tühista',
    'btn_close' => 'Sulge',
    'btn_search' => 'Otsi',
    'btn_filter' => 'Filtreeri',
    'btn_reset' => 'Lähtesta',
    'btn_retry' => 'Proovi uuesti',

    'settings_api_status' => 'API-ühenduse olek',
    'settings_connected' => 'Ühendatud',
    'settings_not_connected' => 'Ühendamata',
    'settings_base_url' => 'API baas-URL',
    'settings_refresh' => 'Värskenda',
    'settings_group' => 'Tooterühm',
    'settings_products' => 'Tooted',
    'settings_queue' => 'Töötlusjärjekord',
    'settings_api_key' => 'API-võti',
    'settings_select_group' => 'Valige tooterühm',
    'settings_select_products' => 'Valige tooted',
    'settings_refresh_interval' => 'Automaatse värskendamise intervall',
    'settings_queue_status' => 'Järjekorra olek',
    'settings_phone_field' => 'Mobiiltelefoni väli',
    'settings_phone_field_note' => 'Kliendi telefoninumber loetakse sellest väljast kliendi loomisel' .
        ' FlowDS-is: vaikimisi väli või üks kliendi kohandatud väljadest.',
    'phone_field_default' => 'Vaikimisi mobiiltelefoni väli',

    'filter_applied' => 'Rakendatud',
    'filter_not_applied' => 'Rakendamata',
    'filter_oldest' => 'Vanemad eespool',
    'filter_newest' => 'Uuemad eespool',
    'filter_all' => 'Kõik',
    'filter_search_placeholder' => 'Otsi…',

    'state_applied' => 'Rakendatud',
    'state_pending' => 'Ootel',
    'state_processing' => 'Töötlemisel',
    'state_done' => 'Valmis',
    'state_failed' => 'Ebaõnnestus',

    'status_active' => 'Aktiivne',
    'status_suspended' => 'Peatatud',
    'status_terminated' => 'Lõpetatud',
    'status_pending' => 'Ootel',
    'status_cancelled' => 'Tühistatud',

    'help_title' => 'Seadistamise ja kasutamise juhend',
    'help_install_title' => '1. samm — Failide installimine',
    'help_install_body' => '1) Pakkige väljalaske zip-fail WHMCS-i juurkataloogis lahti, säilitades ' .
        'kaustastruktuuri täpselt sellisena, nagu see on. 2) See installib kolm moodulit kausta modules/ ' .
        '(FlowDS lisamooduli ning FlowDS ja FlowDS Traffic Addon serverimoodulid) koos haakfailiga ' .
        'includes/hooks/flowds.php. Haagid asuvad seal, sest mõned WHMCS installid eiravad mooduli kausta ' .
        'sisse paigutatud haake — ärge seda faili teisaldage ega ümber nimetage. 3) Vanemalt koopialt ' .
        'uuendamisel: kui modules/addons/flowds/hooks.php on endiselt olemas, kustutage see, et haake ei ' .
        'registreeritaks kaks korda.',
    'help_activation_title' => '2. samm — Lisamooduli aktiveerimine ja FlowDS-iga ühendamine',
    'help_activation_body' => '1) Minge WHMCS-i halduses jaotisse „Konfiguratsioon“, „Süsteemi seaded“, ' .
        '„Lisamoodulid“. 2) Aktiveerige FlowDS ja klõpsake seejärel „Seadista“. 3) Sisestage API baas-URL ' .
        '(näiteks https://panel.example.com/api/v1/), API-võti oma FlowDS paneelist, haldusliidese ' .
        'värskendusintervall minutites (vaikimisi 2) ja mooduli keel (pärsia või inglise). 4) Määrake ' .
        'haldurirollid, kes võivad selle mooduli avada. 5) Salvestage. API-võti salvestatakse lisamooduli ' .
        'seadetesse ja seda ei kuvata kunagi halduspaneelis, kliendialas ega logides.',
    'help_settings_check_title' => '3. samm — Ühenduse ja telefonivälja kontrollimine (vahekaart „Seaded“)',
    'help_settings_check_body' => '1) Avage „Lisad“, FlowDS, vahekaart „Seaded“. 2) Kast „API-ühenduse ' .
        'olek“ peab näitama „Ühendatud“ koos teie baas-URL-i, API-võtme oleku, värskendusintervalli ja ' .
        'keelega. Kui seal on „Ühendamata“, parandage kõigepealt 2. sammus baas-URL või API-võti — miski ' .
        'muu ei tööta enne, kui see on roheline. 3) Kastis „Mobiiltelefoni väli“ valige, kust loetakse ' .
        'kliendi telefoninumber kliendi loomisel FlowDS-is: vaikimisi mobiiltelefoni väli või üks kliendi ' .
        'kohandatud väljadest. Valik salvestatakse kohe.',
    'help_fields_title' => '4. samm — Tooterühm ja teenuse üheksa välja',
    'help_fields_body' => '1) Ikka vahekaardil „Seaded“, kastis „Tooted“, valige oma dedikeeritud serverite ' .
        'tooterühm. Selle tooted on loetletud koos nende kohandatud väljade olekuga. 2) Klõpsake iga toote ' .
        'juures „Lisa väljad“. See loob üheksa ainult haldurile nähtavat välja, mida teenus vajab: Server ' .
        'Name, Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, ' .
        'Monitor ja IP Addresses. 3) Korrake seda iga rühma toote puhul ja uuesti iga kord, kui loote uue ' .
        'dedikeeritud serveri toote. Iga toote kõrval olev märk näitab, kas selle väljad on olemas. Nupud ' .
        '„Lisa väljad“ ja „Värskenda seadmeid/monitore“ on lubatud ainult toodete puhul, mille mooduli ' .
        'seadete moodul on juba FlowDS (6. samm); iga muu toote puhul jäävad need teatega keelatuks, sest ' .
        'haldur peab kõigepealt valima FlowDS mooduli selle toote mooduli seadetes.',
    'help_refresh_title' => '5. samm — Seadmete ja monitoride valikute värskendamine',
    'help_refresh_body' => 'Iga teenuse Device ja Monitor rippmenüüd täidetakse FlowDS API-st. Iga kord, ' .
        'kui seade või monitor lisatakse või nimetatakse FlowDS-is ümber: 1) Avage „Lisad“, FlowDS, ' .
        '„Seaded“, valige tooterühm. 2) Klõpsake kogu rühma puhul „Värskenda seadmeid/monitore“, et ' .
        'uuendada kõiki tooteid korraga, või kasutage ühe toote real olevat nuppu „Värskenda ' .
        'seadmeid/monitore“. 3) Uued valikud ilmuvad seejärel selle toote teenuste Device ja Monitor ' .
        'väljadele. Valikuid värskendatakse ainult selle nupuga, mitte reaalajas.',
    'help_product_module_title' => '6. samm — Toote mooduli seaded (käsitsi seadistamine)',
    'help_product_module_body' => 'Iga dedikeeritud serveri toote puhul: 1) Muutke toodet ja avage selle ' .
        'vahekaart „Mooduli seaded“. 2) Määrake mooduliks FlowDS. 3) Määrake automaatne seadistamine ' .
        'valikule „Ära seadista seda toodet automaatselt“. See on nõutav: iga uus teenus peab jääma olekusse ' .
        '„Ootel“, kuni haldur täidab selle üheksa välja ja klõpsab „Loo“ (9. samm), nii et ühtegi teenust ei ' .
        'looda FlowDS-is tühjade või valede väärtustega. 4) Salvestage toode.',
    'help_traffic_addon_title' => '7. samm — Andmemahu lisateenuse loomine ja selle koguse määramine',
    'help_traffic_addon_body' => '1) Minge jaotisse „Konfiguratsioon“, „Toote lisateenused“ ja looge uus ' .
        'lisateenus. 2) Määrake selle tüübiks „Sõltumatu toode“ ning hinnastamise/maksetüübiks „Ühekordne“. ' .
        'Ühekordset lisateenust ei saa pikendada ja sellel ei ole järgmise makse kuupäeva. 3) Määrake ' .
        '„Kohaldatavad tooted“ ainult oma dedikeeritud serverite toodetele. 4) Avage lisateenuse toote ' .
        'vahekaart „Mooduli seaded“, määrake mooduliks FlowDS Traffic Addon ja sisestage väljale „Andmemaht ' .
        '(GB)“, kui palju andmemahtu üks selle lisateenuse ost lisab, gigabaitides, positiivse arvuna ' .
        '(kümnendkohad on lubatud, näiteks 500 või 1.5). See väli on ainus koht, kus kogus määratakse — ' .
        'lisateenusel ei ole kohandatud välja, nii et ärge seda looge. Ostetud kogus korrutab seda kogust. ' .
        '5) Määrake lisateenuse aktiveerimine automaatseks pärast makset, nii et tasutud ost aktiveeritakse ' .
        'kohe ega oota kunagi käsitsi kinnitamist. 6) Salvestage. Korrake seda iga müüdava andmemahupaketi ' .
        'puhul (näiteks 500 GB ja 2 TB lisateenused — sisestage 2 TB puhul 2000; kogused sisestatakse alati ' .
        'GB-des; kuvatavad väärtused skaleeruvad automaatselt, nii et 3000 GB kuvatakse kui 3 TB), igaühel ' .
        'oma kogus oma vahekaardil „Mooduli seaded“. Andmemahu lisateenust saab osta ainult aktiivsele ' .
        'teenusele; tellimuse vormistamine, aktiveerimine ja järjekord jõustavad seda kõik. 7) Iga ' .
        'andmemahu ost kannab stabiilset idempotentsusvõtit, mis on seotud selle WHMCS lisateenuse ' .
        'tellimusega, ja sama võti saadetakse iga kohaletoimetamiskatse puhul: kui päring aegub pärast ' .
        'seda, kui FlowDS on andmemahu juba rakendanud, tuvastatakse kordus sama ostuna ja andmemahtu ei ' .
        'lisata kunagi kaks korda.',
    'help_cron_title' => '8. samm — WHMCS cron (iga 5 minuti järel) ja ostude järjekord',
    'help_cron_body' => '1) Veenduge, et WHMCS süsteemi cron töötab iga 5 minuti järel („Konfiguratsioon“, ' .
        '„Süsteemi seaded“, „Automatiseerimise seaded“ näitab cron-käsku; ajastage see serveris, kui see ' .
        'veel ei tööta). 2) Tasutud andmemahu oste ei saadeta tellimuse vormistamisel FlowDS-i: need ' .
        'sisenevad järjekorda ja cron toimetab need ükshaaval kohale, nii et FlowDS API-d ei ujutata kunagi ' .
        'üle. 3) Vahekaardil „Seaded“ näitab kast „Töötlusjärjekord“ ootel, töötlemisel, valmis ja ' .
        'ebaõnnestunud arvusid ning viimase töötlemise aega. 4) Ootel ostude kohe kohaletoimetamiseks ' .
        'klõpsake selles kastis „Töötle järjekorda“. 5) Vahekaart „Ostude ajalugu“ loetleb iga andmemahu ostu ' .
        'ja selle, kas see on rakendatud.',
    'help_lifecycle_title' => '9. samm — Teenuse elutsükkel: ootel, loomine, pikendamine, peatamine, lõpetamine',
    'help_lifecycle_body' => '1) Kui klient tellib dedikeeritud serveri, jääb teenus olekusse „Ootel“ ' .
        '(6. samm). 2) Avage teenus WHMCS-i halduses ja täitke kõik üheksa välja: Server Name, Interface ' .
        'Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor ja IP ' .
        'Addresses. 3) Klõpsake „Loo“. Klienti kontrollitakse kõigepealt FlowDS-is ja luuakse puudumisel ' .
        'automaatselt (telefoninumber tuleb 3. sammus valitud väljast); seejärel luuakse teenus. Kliendi ' .
        'kood on WHMCS-i kasutaja ID ja teenuse kood on WHMCS-i teenuse ID — ilma eesliideteta. ' .
        '4) Pikendamine järgib WHMCS-i registreerimise ja järgmise makse kuupäevi; andmemahu lähtestamise ' .
        'režiim valitakse iga toote puhul selle mooduli seadetes (arveldus, Jalali kalendri järgi kuine või ' .
        'puudub). 5) Peatamine blokeerib teenuse FlowDS-is, peatamise tühistamine vabastab selle ja ' .
        'lõpetamine lõpetab selle FlowDS-is.',
    'help_client_title' => '10. samm — Kliendiala ja igapäevane kasutamine',
    'help_client_body' => 'Kliendialas näeb klient oma teenuse ostetud, kasutatud ja järele jäänud ' .
        'andmemahtu, kasutuse graafikut ja oma andmemahu oste ning saab osta andmemahu lisateenuse samale ' .
        'teenusele (ainult aktiivsed teenused). Haldusmoodulis näitab töölaud üldstatistikat ja andmemahu ' .
        'graafikut, vahekaart „Kliendid“ loetleb ainult kliente, kes on olemas nii WHMCS-is kui ka FlowDS-is, ' .
        'vahekaart „Teenused“ loetleb samamoodi ainult teenuseid, mis on olemas nii WHMCS-is kui ka ' .
        'FlowDS-is, ja näitab iga teenuse kasutust ja järele jäänud andmemahtu, ning „Ostude ajalugu“ ' .
        'jälgib iga andmemahu ostu ja selle rakendamise olekut. Halduse vahekaardid värskenduvad ' .
        'automaatselt 2. sammus määratud intervalliga. Kui haldur muudab WHMCS-is teenuse järgmise makse ' .
        'kuupäeva (nextduedate), parandatakse FlowDS-is perioodi lõppkuupäev (ends_at) samal hetkel, nii et ' .
        'mõlemad pooled on alati kooskõlas; sünkroonimine on automaatne ja FlowDS-i tõrge kirjutatakse ainult ' .
        'WHMCS-i tegevuslogisse, rikkumata kunagi teenuse salvestamist.',
    'help_calc_title' => 'Kuidas andmemahtu arvutatakse',
    'help_calc_body' => 'Loendamine põhineb toorbaitidel ja seda ei ümardata kunagi: iga bait, millest '
        . 'seade teatab, lisatakse täpselt sellisena, nagu see on. Ühikud on kümnendsüsteemis ja kuvatakse '
        . 'arvuga ühiku ees, näiteks 100 GB ja 3 TB, kus 1000 GB võrdub 1 TB-ga. Teenuse kogu maht on selle '
        . 'kuukvoot pluss mis tahes ostetud andmemahu lisateenuse kogus. Järele jäänud andmemaht on kogu '
        . 'maht miinus kasutatud andmemaht. Kogu loendamine ja arvutamine toimub FlowDS-i sees; see moodul '
        . 'kuvab ainult arve, millest FlowDS teatab, ega arvuta neid kunagi ümber ega ümarda.',
    'help_troubleshooting_title' => 'Tõrkeotsing',
    'help_troubleshooting_body' => 'API ühendamata: kontrollige baas-URL-i (see peab lõppema ' .
        '/api/v1/-ga), API-võtit ja selle õigusi, seejärel kontrollige uuesti vahekaardi „Seaded“ olekukasti. ' .
        'Tootel puuduvad väljad: valige vahekaardil „Seaded“ selle tooterühm ja klõpsake selle toote puhul ' .
        '„Lisa väljad“ (4. samm); kui see nupp on keelatud, ei ole FlowDS moodul toote puhul veel valitud — ' .
        'valige see kõigepealt toote mooduli seadetes (6. samm). Seadmete või monitoride loend on tühi: ' .
        'kinnitage, et ühendus on roheline, seejärel klõpsake rühma puhul „Värskenda seadmeid/monitore“ ' .
        '(5. samm); kui see jääb tühjaks, ei ole seadet või monitori FlowDS-is veel olemas. Andmemahu ost ' .
        'rakendamata: kontrollige ostu vahekaardil „Ostude ajalugu“ ja järjekorra arve vahekaardil ' .
        '„Seaded“, kinnitage, et WHMCS cron töötab iga 5 minuti järel, ja klõpsake selle kohe ' .
        'kohaletoimetamiseks „Töötle järjekorda“; kinnitage ka, et lisateenuse toote mooduli seadetes on ' .
        'andmemaht (GB) täidetud (7. samm) — ilma selleta ei saa ostu järjekorda panna. Põhiteenus ei ole ' .
        'aktiivne: andmemahtu saab osta ainult aktiivsele teenusele, nii et aktiveerige teenus kõigepealt ' .
        'või tühistage selle peatamine ja laske seejärel kliendil uuesti osta.',

    'msg_error' => 'Ilmnes tõrge. Proovige uuesti.',
    'msg_success' => 'Toiming lõpetati edukalt.',
    'msg_api_error' => 'FlowDS-i vastus on kehtetu.',
    'msg_api_unreachable' => 'FlowDS-iga ei õnnestunud ühendust luua. Kontrollige baas-URL-i ja API-võtit.',
    'msg_no_products' => 'Selle rühma jaoks tooteid ei leitud.',
    'msg_fields_added' => 'Kohandatud väljad lisati edukalt.',
    'fields_exist' => 'Väljad lisatud',
    'fields_missing' => 'Välju veel ei ole',
    'msg_fields_exist' => 'Selle toote kohandatud väljad on juba olemas.',
    'msg_options_refreshed' => 'Valikud värskendati edukalt.',
    'msg_options_empty' => 'Hoiatus: API ei tagastanud seadmeid ega monitore, nii et see rippmenüü jääb ' .
        'tühjaks. Kontrollige API-võtme õigusi (seadmete/monitoride lugemine) ja seda, et seadmed/monitorid ' .
        'on FlowDS-is olemas.',
    'msg_invalid_token' => 'Kehtetu turvatunnus. Laadige mooduli leht uuesti ja proovige uuesti.',
    'msg_queue_processed' => 'Järjekord töödeldi edukalt.',
    'msg_settings_saved' => 'Seaded salvestati edukalt.',
    'msg_module_not_selected' => 'FlowDS moodul ei ole selle toote puhul veel valitud; haldur peab kõigepealt ' .
        'valima FlowDS mooduli toote mooduli seadetes.',
    'msg_phone_field_saved' => 'Telefonivälja valik salvestati.',
    'msg_invalid_request' => 'Päring on kehtetu.',
    'msg_permission_denied' => 'Teil ei ole selle toimingu tegemiseks õigust.',
    'msg_loading_error' => 'Andmete laadimine ebaõnnestus.',

    'btn_save' => 'Salvesta',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Laadimine…',
    'no_data' => 'Kuvamiseks andmeid ei ole.',
    'last_refresh' => 'Viimane värskendus',
    'refresh_every' => 'Värskendab automaatselt iga',
    'minutes' => 'minuti järel',
    'pager_prev' => 'Eelmine',
    'pager_next' => 'Järgmine',
    'pager_per_page' => 'Ridu lehel',
    'pager_all' => 'Kõik',
    'pager_showing' => 'Kuvatakse {from}–{to} / {total}',
    'total' => 'Kokku',

    'export_excel' => 'Ekspordi Excelisse',
    'export_pdf' => 'Ekspordi PDF-i',
    'filter_date_from' => 'Kuupäevast',
    'filter_date_to' => 'Kuupäevani',
    'calendar_month' => 'Kuu',
    'calendar_year' => 'Aasta',
    'filter_customer' => 'Klient',
    'filter_service' => 'Teenus',
    'filter_all_customers' => 'Kõik kliendid',
    'filter_all_services' => 'Kõik teenused',
    'filter_apply' => 'Rakenda filter',
    'filter_clear' => 'Tühjenda',
    'col_email' => 'Kliendi e-post',
    'col_price' => 'Summa',
    'col_purchase_datetime' => 'Andmemahu ostu kuupäev ja kellaaeg',
    'col_traffic_amount' => 'Ostetud andmemaht',
    'report_title' => 'Andmemahu ostude aruanne',
    'report_generated' => 'Aruande koostamise kuupäev',
    'report_period' => 'Aruande periood',
    'report_total_rows' => 'Ostude arv',
    'report_total_traffic' => 'Ostetud andmemahu kokku',
    'report_total_amount' => 'Kogusumma',
    'help_purchases_title' => 'Ostude vahekaart: filtrid ning Exceli ja PDF-i eksport',
    'help_purchases_body' => 'Ostude vahekaardil saate andmemahu oste filtreerida Jalali kalendri algus- ja ' .
        'lõppkuupäeva ning rippmenüüdes kliendi ja teenuse järgi. Loendi kitsendamiseks rakendage filter või kõigi ' .
        'uuesti kuvamiseks tühjendage see. Exceli ja PDF-i ekspordid sisaldavad kliendi nime ja e-posti, teenust, ' .
        'andmemahu ostu kuupäeva ja kellaaega, ostetud andmemahtu ja summat. Eksport järgib teie valitud filtreid ja ' .
        'mooduli praegust keelt. Pärsia- ja araabiakeelne eksport on paremalt vasakule ja pärsia fondiga; kõik ' .
        'teised keeled on vasakult paremale.',
    'help_language_title' => 'Keel ja kuvamissuund',
    'help_language_body' => 'Mooduli sees keelesätet ei ole. Haldusalas tuleb keel WHMCS-i administraatori keelest ' .
        'ja kliendialas kliendi keelest. Kõigi WHMCS-i keelte tõlked on mooduliga kaasas failidena mooduli kaustas ' .
        'lang/. Pärsia, araabia ja heebrea keelt kuvatakse paremalt vasakule; teisi keeli vasakult paremale. Exceli ' .
        'ja PDF-i eksport järgib praegust keelt.',
    'page_title' => 'FlowDS-i haldus',
    'filter_sort' => 'Sorteerimine',
    'col_id' => 'ID',
    'language_name' => 'Eesti',
    'settings_language' => 'Mooduli keel',
    'btn_view_services' => 'Vaata teenuseid',
    'report_customer_services' => 'Kliendi aktiivsed teenused',
    'filter_all_statuses' => 'Kõik olekud',
    'filter_all_devices' => 'Kõik seadmed',
    'col_service_code' => 'Teenuse kood',
);
