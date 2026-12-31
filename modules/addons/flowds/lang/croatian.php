<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Upravljanje protokom prometa namjenskih poslužitelja',
    'tab_dashboard' => 'Nadzorna ploča',
    'tab_customers' => 'Kupci',
    'tab_services' => 'Usluge',
    'tab_settings' => 'Postavke',
    'tab_purchases' => 'Kupnje',
    'tab_about' => 'O nama',
    'about_title' => 'O FlowDS-u',
    'about_tagline' => 'Upravljanje prometom namjenskih poslužitelja povezano s WHMCS-om',
    'about_card1_title' => 'Nadzor prometa uživo',
    'about_card1_body' => 'Promet namjenskih poslužitelja mjeri se točno, bajt po bajt, bez zaokruživanja, i ' .
        'prikazuje se uživo u WHMCS-u.',
    'about_card2_title' => 'Brojanje bez prekida',
    'about_card2_body' => 'Potrošnja se sigurno zbraja u bazi podataka, pa prekid ili izbrisana sirova datoteka ' .
        'nikada ne uzrokuje gubitak kupčeva brojača.',
    'about_card3_title' => 'Potpuna integracija s WHMCS-om',
    'about_card3_body' => 'Nadzorna ploča, kupci, usluge, kupnje prometa, upozorenja i postavljanje proizvoda, na ' .
        'perzijskom i engleskom.',
    'about_foot' => 'Izrađeno za točno obračunavanje prometa: svaki bajt se broji, svaki kupčev brojač je siguran.',
    'about_credit' => 'Dizajnirao i razvio s ❤️ Reza Karimi',
    'tab_help' => 'Pomoć',
    'card_active_services' => 'Aktivne usluge',
    'card_purchased' => 'Kupljeni promet',
    'card_used' => 'Iskorišteni promet',
    'card_total_customers' => 'Ukupno kupaca',
    'card_total_services' => 'Ukupno usluga',
    'card_pending_queue' => 'Na čekanju u redu',
    'chart_title' => 'Graf kupljenog i iskorištenog prometa',
    'col_customer' => 'Kupac',
    'col_name' => 'Ime',
    'col_services' => 'Usluge',
    'col_actions' => 'Radnje',
    'col_service' => 'Usluga',
    'col_server' => 'Poslužitelj',
    'col_status' => 'Status',
    'col_used' => 'Iskorišteno',
    'col_remaining' => 'Preostalo',
    'col_percent' => 'Postotak iskorištenosti',
    'col_date' => 'Datum',
    'col_amount' => 'Količina',
    'col_state' => 'Status primjene',
    'col_product' => 'Proizvod',
    'btn_view' => 'Prikaži',
    'btn_client_profile' => 'Profil klijenta',
    'btn_view_service' => 'Prikaži uslugu',
    'btn_add_fields' => 'Dodaj prilagođena polja',
    'btn_refresh_options' => 'Osvježi opcije',
    'btn_process_queue' => 'Obradi red',
    'btn_save' => 'Spremi',
    'btn_cancel' => 'Otkaži',
    'btn_close' => 'Zatvori',
    'btn_search' => 'Traži',
    'btn_filter' => 'Filtriraj',
    'btn_reset' => 'Resetiraj',
    'btn_retry' => 'Pokušaj ponovno',
    'settings_api_status' => 'Status veze s API-jem',
    'settings_connected' => 'Povezano',
    'settings_not_connected' => 'Nije povezano',
    'settings_base_url' => 'Osnovni URL API-ja',
    'settings_refresh' => 'Osvježi',
    'settings_group' => 'Grupa proizvoda',
    'settings_products' => 'Proizvodi',
    'settings_queue' => 'Red obrade',
    'settings_api_key' => 'API ključ',
    'settings_select_group' => 'Odaberite grupu proizvoda',
    'settings_select_products' => 'Odaberite proizvode',
    'settings_refresh_interval' => 'Interval automatskog osvježavanja',
    'settings_queue_status' => 'Status reda',
    'settings_phone_field' => 'Polje broja mobilnog telefona',
    'settings_phone_field_note' => 'Broj telefona kupca čita se iz ovog polja kada se kupac stvara u FlowDS-u: iz ' .
        'zadanog polja ili jednog od prilagođenih polja klijenta.',
    'phone_field_default' => 'Zadano polje broja mobilnog telefona',
    'filter_applied' => 'Primijenjeno',
    'filter_not_applied' => 'Nije primijenjeno',
    'filter_oldest' => 'Najstarije prvo',
    'filter_newest' => 'Najnovije prvo',
    'filter_all' => 'Sve',
    'filter_search_placeholder' => 'Traži…',
    'state_applied' => 'Primijenjeno',
    'state_pending' => 'Na čekanju',
    'state_processing' => 'Obrađuje se',
    'state_done' => 'Gotovo',
    'state_failed' => 'Neuspjelo',
    'status_active' => 'Aktivno',
    'status_suspended' => 'Suspendirano',
    'status_terminated' => 'Ukinuto',
    'status_pending' => 'Na čekanju',
    'status_cancelled' => 'Otkazano',
    'help_title' => 'Vodič za postavljanje i korištenje',
    'help_install_title' => 'Korak 1 — Instalirajte datoteke',
    'help_install_body' => '1) Raspakirajte zip izdanja u korijenski direktorij WHMCS-a, zadržavajući strukturu mapa ' .
        'točno kakva jest. 2) Time se instaliraju tri modula u mapi modules/ (dodatni modul FlowDS te poslužiteljski ' .
        'moduli FlowDS i FlowDS Traffic Addon) i datoteka s kukama includes/hooks/flowds.php. Kuke se nalaze ondje ' .
        'jer neke instalacije WHMCS-a zanemaruju kuke smještene unutar mape modula — nemojte premještati ni ' .
        'preimenovati tu datoteku. 3) Nadogradnja sa starije kopije: ako datoteka modules/addons/flowds/hooks.php ' .
        'još postoji, izbrišite je kako se kuke ne bi registrirale dvaput.',
    'help_activation_title' => 'Korak 2 — Aktivirajte dodatni modul i povežite se s FlowDS-om',
    'help_activation_body' => '1) U administraciji WHMCS-a idite na Konfiguracija, Postavke sustava, Dodatni moduli. ' .
        '2) Aktivirajte FlowDS, zatim kliknite Konfiguriraj. 3) Unesite osnovni URL API-ja (na primjer ' .
        'https://panel.example.com/api/v1/), API ključ iz svog panela FlowDS, interval osvježavanja administracije u ' .
        'minutama (zadano 2) i jezik modula (perzijski ili engleski). 4) Dodijelite administratorske uloge koje ' .
        'smiju otvoriti ovaj modul. 5) Spremite. API ključ pohranjen je u postavkama dodatnog modula i nikada se ne ' .
        'prikazuje u administratorskom panelu, klijentskom području ni u zapisnicima.',
    'help_settings_check_title' => 'Korak 3 — Provjerite vezu i polje telefona (kartica Postavke)',
    'help_settings_check_body' => '1) Otvorite Dodaci, FlowDS, karticu Postavke. 2) Okvir Status veze s API-jem mora ' .
        'prikazivati Povezano, s vašim osnovnim URL-om, statusom API ključa, intervalom osvježavanja i jezikom. Ako ' .
        'prikazuje Nije povezano, prvo u koraku 2 ispravite osnovni URL ili API ključ — ništa drugo ne radi dok ovo ' .
        'nije zeleno. 3) U okviru Polje broja mobilnog telefona odaberite odakle se čita broj telefona kupca kada se ' .
        'kupac stvara u FlowDS-u: iz zadanog polja broja mobilnog telefona ili jednog od prilagođenih polja ' .
        'klijenta. Odabir se sprema odmah.',
    'help_fields_title' => 'Korak 4 — Grupa proizvoda i devet polja usluge',
    'help_fields_body' => '1) I dalje na kartici Postavke, u okviru Proizvodi odaberite grupu proizvoda namjenskih ' .
        'poslužitelja. Njezini proizvodi navedeni su sa statusom svojih prilagođenih polja. 2) Za svaki proizvod ' .
        'kliknite Dodaj polja. Time se stvara devet polja samo za administratore koja su usluzi potrebna: Naziv ' .
        'poslužitelja, Vrsta sučelja, Naziv sučelja, Širina pojasa Mbps, Mjesečni promet GB, Izračun prometa, ' .
        'Uređaj, Monitor i IP adrese. 3) Ponovite za svaki proizvod u grupi i ponovno svaki put kada stvorite novi ' .
        'proizvod namjenskog poslužitelja. Oznaka pokraj svakog proizvoda pokazuje postoje li njegova polja. Gumbi ' .
        'Dodaj polja i Osvježi uređaje/monitore omogućeni su samo za proizvode čiji je modul u Postavkama modula već ' .
        'FlowDS (korak 6); za svaki drugi proizvod ostaju onemogućeni uz obavijest, jer administrator prvo mora ' .
        'odabrati modul FlowDS u Postavkama modula tog proizvoda.',
    'help_refresh_title' => 'Korak 5 — Osvježite opcije uređaja i monitora',
    'help_refresh_body' => 'Padajući izbornici Uređaj i Monitor na svakoj usluzi popunjavaju se iz API-ja FlowDS. ' .
        'Kad god se uređaj ili monitor doda ili preimenuje u FlowDS-u: 1) Otvorite Dodaci, FlowDS, Postavke i ' .
        'odaberite grupu proizvoda. 2) Kliknite Osvježi uređaje/monitore za cijelu grupu kako biste ažurirali sve ' .
        'proizvode odjednom, ili upotrijebite gumb Osvježi uređaje/monitore na retku pojedinog proizvoda. 3) Nove ' .
        'opcije tada se pojavljuju u poljima Uređaj i Monitor usluga tog proizvoda. Opcije se osvježavaju samo ovim ' .
        'gumbom, ne uživo.',
    'help_product_module_title' => 'Korak 6 — Postavke modula proizvoda (ručno postavljanje)',
    'help_product_module_body' => 'Za svaki proizvod namjenskog poslužitelja: 1) Uredite proizvod i otvorite njegovu ' .
        'karticu Postavke modula. 2) Postavite modul na FlowDS. 3) Automatsko postavljanje postavite na Nemoj ' .
        'automatski postaviti ovaj proizvod. To je obvezno: svaka nova usluga mora ostati Na čekanju dok ' .
        'administrator ne ispuni njezinih devet polja i ne klikne Stvori (korak 9), kako se nijedna usluga ne bi ' .
        'stvorila u FlowDS-u s praznim ili pogrešnim vrijednostima. 4) Spremite proizvod.',
    'help_traffic_addon_title' => 'Korak 7 — Stvorite dodatak za promet i postavite njegovu količinu',
    'help_traffic_addon_body' => '1) Idite na Konfiguracija, Dodaci proizvoda i stvorite novi dodatak. 2) Postavite ' .
        'njegovu vrstu na Neovisni proizvod, a vrstu cijene/plaćanja na Jednokratno. Jednokratni dodatak ne može se ' .
        'obnoviti i nema datum sljedećeg dospijeća. 3) Primjenjive proizvode postavite samo na svoje proizvode ' .
        'namjenskih poslužitelja. 4) Otvorite karticu Postavke modula proizvoda dodatka, postavite modul na FlowDS ' .
        'Traffic Addon i u polje Količina prometa (GB) unesite koliko prometa jedna kupnja ovog dodatka dodaje, u ' .
        'gigabajtima, kao pozitivan broj (decimale su dopuštene, na primjer 500 ili 1,5). Ovo polje jedino je mjesto ' .
        'na kojem se količina postavlja — dodatak nema prilagođeno polje, pa ga nemojte stvarati. Kupljena količina ' .
        'množi ovu količinu. 5) Aktivaciju dodatka postavite na automatsku nakon plaćanja, kako bi se plaćena kupnja ' .
        'aktivirala odmah i nikada ne bi čekala ručno odobrenje. 6) Spremite. Ponovite za svaki paket prometa koji ' .
        'prodajete (na primjer dodaci od 500 GB i 2 TB — za onaj od 2 TB unesite 2000, količine se uvijek unose u ' .
        'GB; prikazane vrijednosti automatski se skaliraju, pa se 3000 GB prikazuje kao 3 TB), svaki s vlastitom ' .
        'količinom na vlastitoj kartici Postavke modula. Dodatak za promet može se kupiti samo za aktivnu uslugu; ' .
        'blagajna, aktivacija i red to sve provode. 7) Svaka kupnja prometa ima stabilan ključ idempotentnosti vezan ' .
        'uz njezinu narudžbu dodatka u WHMCS-u i isti se ključ šalje pri svakom pokušaju isporuke: ako zahtjev ' .
        'istekne nakon što je FlowDS već primijenio promet, ponavljanje se prepoznaje kao ista kupnja i promet se ' .
        'nikada ne dodaje dvaput.',
    'help_cron_title' => 'Korak 8 — Cron WHMCS-a (svakih 5 minuta) i red kupnji',
    'help_cron_body' => '1) Provjerite radi li sistemski cron WHMCS-a svakih 5 minuta (Konfiguracija, Postavke ' .
        'sustava, Postavke automatizacije prikazuju naredbu cron; zakažite je na poslužitelju ako još ne radi). 2) ' .
        'Plaćene kupnje prometa ne šalju se u FlowDS pri naplati: ulaze u red i cron ih isporučuje jednu po jednu, ' .
        'kako API FlowDS nikada ne bi bio preplavljen. 3) Na kartici Postavke okvir Red obrade prikazuje brojeve na ' .
        'čekanju, u obradi, gotovih i neuspjelih te vrijeme posljednje obrade. 4) Kako biste kupnje na čekanju ' .
        'isporučili odmah, kliknite Obradi red u tom okviru. 5) Kartica Kupnje navodi svaku kupnju prometa i je li ' .
        'primijenjena.',
    'help_lifecycle_title' => 'Korak 9 — Životni ciklus usluge: Na čekanju, Stvori, obnova, suspenzija, ukidanje',
    'help_lifecycle_body' => '1) Kada kupac naruči namjenski poslužitelj, usluga ostaje Na čekanju (korak 6). 2) ' .
        'Otvorite uslugu u administraciji WHMCS-a i ispunite svih devet polja: Naziv poslužitelja, Vrsta sučelja, ' .
        'Naziv sučelja, Širina pojasa Mbps, Mjesečni promet GB, Izračun prometa, Uređaj, Monitor i IP adrese. 3) ' .
        'Kliknite Stvori. Kupac se prvo provjerava u FlowDS-u i automatski stvara ako nedostaje (broj telefona ' .
        'dolazi iz polja odabranog u koraku 3); zatim se stvara usluga. Šifra kupca je ID korisnika WHMCS-a, a šifra ' .
        'usluge ID usluge WHMCS-a — bez prefiksa. 4) Obnova slijedi datume registracije i sljedećeg dospijeća u ' .
        'WHMCS-u; način resetiranja prometa odabire se po proizvodu u njegovim Postavkama modula (naplata, mjesečno ' .
        'po perzijskom kalendaru ili bez resetiranja). 5) Suspenzija blokira uslugu u FlowDS-u, Ukidanje suspenzije ' .
        'je odblokira, a Ukidanje je završava u FlowDS-u.',
    'help_client_title' => 'Korak 10 — Klijentsko područje i svakodnevna uporaba',
    'help_client_body' => 'U klijentskom području kupac vidi kupljeni, iskorišteni i preostali promet svoje usluge, ' .
        'graf iskorištenosti i svoje kupnje prometa te može kupiti dodatak za promet za istu uslugu (samo aktivne ' .
        'usluge). U administratorskom modulu Nadzorna ploča prikazuje ukupnu statistiku i graf prometa, kartica ' .
        'Kupci navodi samo kupce prisutne i u WHMCS-u i u FlowDS-u, kartica Usluge isto tako navodi samo usluge ' .
        'prisutne i u WHMCS-u i u FlowDS-u te prikazuje iskorištenost i preostali promet po usluzi, a Kupnje prate ' .
        'svaku kupnju prometa i status njezine primjene. Administratorske kartice automatski se osvježavaju u ' .
        'intervalu postavljenom u koraku 2. Kada administrator uredi datum sljedećeg dospijeća usluge (nextduedate) ' .
        'u WHMCS-u, datum završetka razdoblja (ends_at) u FlowDS-u ispravlja se u istom trenutku kako bi se obje ' .
        'strane uvijek slagale; sinkronizacija je automatska, a neuspjeh FlowDS-a zapisuje se samo u zapisnik ' .
        'aktivnosti WHMCS-a i nikada ne prekida spremanje usluge.',
    'help_calc_title' => 'Kako se promet izračunava',
    'help_calc_body' => 'Brojanje se temelji na sirovim bajtovima i nikada se ne zaokružuje: svaki bajt koji uređaj ' .
        'prijavi dodaje se točno kakav jest. Jedinice su decimalne i prikazuju se s brojem prije jedinice, na ' .
        'primjer 100 GB i 3 TB, gdje je 1000 GB jednako 1 TB. Ukupni limit usluge je njezina mjesečna kvota plus ' .
        'količina kupljenog dodatka za promet, ako postoji. Preostali promet je ukupni limit minus iskorišteni ' .
        'promet. Svo brojanje i izračun odvija se unutar FlowDS-a; ovaj modul samo prikazuje brojeve koje FlowDS ' .
        'prijavljuje i nikada ih ponovno ne izračunava niti zaokružuje.',
    'help_troubleshooting_title' => 'Rješavanje problema',
    'help_troubleshooting_body' => 'API nije povezan: provjerite osnovni URL (mora završavati s /api/v1/), API ključ ' .
        'i njegova dopuštenja, zatim ponovno provjerite okvir statusa na kartici Postavke. Polja nedostaju na ' .
        'proizvodu: odaberite njegovu grupu proizvoda na kartici Postavke i kliknite Dodaj polja za taj proizvod ' .
        '(korak 4); ako je taj gumb onemogućen, modul FlowDS još nije odabran za proizvod — prvo ga odaberite u ' .
        'Postavkama modula proizvoda (korak 6). Popis uređaja ili monitora je prazan: potvrdite da je veza zelena, ' .
        'zatim kliknite Osvježi uređaje/monitore za grupu (korak 5); ako ostane prazan, uređaj ili monitor još ne ' .
        'postoji u FlowDS-u. Kupnja prometa nije primijenjena: provjerite kupnju na kartici Kupnje i brojeve reda na ' .
        'kartici Postavke, potvrdite da cron WHMCS-a radi svakih 5 minuta i kliknite Obradi red kako biste je ' .
        'isporučili sada; također potvrdite da je u Postavkama modula proizvoda dodatka ispunjena Količina prometa ' .
        '(GB) (korak 7) — bez nje kupnja ne može ući u red. Nadređena usluga nije aktivna: promet se može kupiti ' .
        'samo za aktivnu uslugu, pa prvo aktivirajte uslugu ili ukinite njezinu suspenziju, zatim dopustite kupcu da ' .
        'kupi ponovno.',
    'msg_error' => 'Došlo je do pogreške. Pokušajte ponovno.',
    'msg_success' => 'Radnja je uspješno dovršena.',
    'msg_api_error' => 'Odgovor FlowDS-a nije valjan.',
    'msg_api_unreachable' => 'Nije moguće povezati se s FlowDS-om. Provjerite osnovni URL i API ključ.',
    'msg_no_products' => 'Za ovu grupu nisu pronađeni proizvodi.',
    'msg_fields_added' => 'Prilagođena polja uspješno su dodana.',
    'fields_exist' => 'Polja dodana',
    'fields_missing' => 'Još nema polja',
    'msg_fields_exist' => 'Prilagođena polja za ovaj proizvod već postoje.',
    'msg_options_refreshed' => 'Opcije su uspješno osvježene.',
    'msg_options_empty' => 'Upozorenje: API nije vratio nijedan uređaj ili nijedan monitor, pa taj padajući izbornik ' .
        'ostaje prazan. Provjerite dopuštenja API ključa (čitanje uređaja/monitora) i postoje li uređaji/monitori u ' .
        'FlowDS-u.',
    'msg_invalid_token' => 'Nevažeći sigurnosni token. Ponovno učitajte stranicu modula i pokušajte ponovno.',
    'msg_queue_processed' => 'Red je uspješno obrađen.',
    'msg_settings_saved' => 'Postavke su uspješno spremljene.',
    'msg_module_not_selected' => 'Modul FlowDS još nije odabran za ovaj proizvod; administrator prvo mora odabrati ' .
        'modul FlowDS u Postavkama modula proizvoda.',
    'msg_phone_field_saved' => 'Odabir polja telefona je spremljen.',
    'msg_invalid_request' => 'Zahtjev nije valjan.',
    'msg_permission_denied' => 'Nemate dopuštenje za izvršavanje ove radnje.',
    'msg_loading_error' => 'Učitavanje podataka nije uspjelo.',
    'btn_save' => 'Spremi',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Učitavanje…',
    'no_data' => 'Nema podataka za prikaz.',
    'last_refresh' => 'Posljednje osvježavanje',
    'refresh_every' => 'Automatski se osvježava svakih',
    'minutes' => 'minuta',
    'pager_prev' => 'Prethodna',
    'pager_next' => 'Sljedeća',
    'pager_per_page' => 'Redova po stranici',
    'pager_all' => 'Sve',
    'pager_showing' => 'Prikazano {from}–{to} od {total}',
    'total' => 'Ukupno',

    'export_excel' => 'Izvoz u Excel',
    'export_pdf' => 'Izvoz u PDF',
    'filter_date_from' => 'Od datuma',
    'filter_date_to' => 'Do datuma',
    'calendar_month' => 'Mjesec',
    'calendar_year' => 'Godina',
    'filter_customer' => 'Kupac',
    'filter_service' => 'Usluga',
    'filter_all_customers' => 'Svi kupci',
    'filter_all_services' => 'Sve usluge',
    'filter_apply' => 'Primijeni filtar',
    'filter_clear' => 'Očisti',
    'col_email' => 'E-pošta kupca',
    'col_price' => 'Iznos',
    'col_purchase_datetime' => 'Datum i vrijeme kupnje prometa',
    'col_traffic_amount' => 'Količina kupljenog prometa',
    'report_title' => 'Izvješće o kupnjama prometa',
    'report_generated' => 'Datum izrade izvješća',
    'report_period' => 'Razdoblje izvješća',
    'report_total_rows' => 'Broj kupnji',
    'report_total_traffic' => 'Ukupno kupljenog prometa',
    'report_total_amount' => 'Ukupan iznos',
    'help_purchases_title' => 'Kartica Kupnje: filtri i izvoz u Excel i PDF',
    'help_purchases_body' => 'Na kartici Kupnje kupnje prometa možete filtrirati prema početnom i završnom datumu u ' .
        'džalalijskom kalendaru te prema kupcu i usluzi s padajućih popisa. Primijenite filtar da suzite popis ili ' .
        'ga očistite da ponovno prikažete sve. Izvozi u Excel i PDF sadrže ime i e-poštu kupca, uslugu, datum i ' .
        'vrijeme kupnje prometa, količinu kupljenog prometa i iznos. Izvoz slijedi odabrane filtre i trenutni jezik ' .
        'modula. Izvozi na perzijskom i arapskom su zdesna nalijevo i s perzijskim fontom; svi ostali jezici su ' .
        'slijeva nadesno.',
    'help_language_title' => 'Jezik i smjer prikaza',
    'help_language_body' => 'Unutar modula nema postavke jezika. U administratorskom području jezik dolazi iz jezika ' .
        'WHMCS administratora, a u području klijenta iz jezika klijenta. Prijevodi za sve WHMCS jezike isporučuju se ' .
        'kao datoteke u mapi lang/ modula. Perzijski, arapski i hebrejski prikazuju se zdesna nalijevo; ostali ' .
        'jezici slijeva nadesno. Izvozi u Excel i PDF slijede trenutni jezik.',
    'page_title' => 'Upravljanje FlowDS-om',
    'filter_sort' => 'Sortiranje',
    'col_id' => 'ID',
    'language_name' => 'Hrvatski',
    'settings_language' => 'Jezik modula',
    'btn_view_services' => 'Prikaži usluge',
    'report_customer_services' => 'Aktivne usluge klijenta',
    'filter_all_statuses' => 'Svi statusi',
    'filter_all_devices' => 'Svi uređaji',
    'col_service_code' => 'Šifra usluge',
);
