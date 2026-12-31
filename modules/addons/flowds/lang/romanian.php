<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Gestionarea fluxului de trafic al serverelor dedicate',
    'tab_dashboard' => 'Panou de control',
    'tab_customers' => 'Clienți',
    'tab_services' => 'Servicii',
    'tab_settings' => 'Setări',
    'tab_purchases' => 'Achiziții',
    'tab_about' => 'Despre noi',
    'about_title' => 'Despre FlowDS',
    'about_tagline' => 'Gestionarea traficului serverelor dedicate, conectată la WHMCS',
    'about_card1_title' => 'Monitorizarea traficului în timp real',
    'about_card1_body' => 'Traficul serverelor dedicate este măsurat exact, octet cu octet, fără rotunjire, și ' .
        'afișat în timp real în WHMCS.',
    'about_card2_title' => 'Contorizare neîntreruptă',
    'about_card2_body' => 'Consumul se acumulează în siguranță în baza de date, astfel încât o întrerupere sau un ' .
        'fișier brut șters nu pierde niciodată contorul unui client.',
    'about_card3_title' => 'Integrare completă cu WHMCS',
    'about_card3_body' => 'Panou de control, clienți, servicii, achiziții de trafic, alerte și configurarea ' .
        'produselor, în persană și engleză.',
    'about_foot' => 'Creat pentru contabilizarea exactă a traficului: fiecare octet contează, contorul fiecărui ' .
        'client este în siguranță.',
    'about_credit' => 'Proiectat și dezvoltat cu ❤️ de Reza Karimi',
    'tab_help' => 'Ajutor',
    'card_active_services' => 'Servicii active',
    'card_purchased' => 'Trafic achiziționat',
    'card_used' => 'Trafic utilizat',
    'card_total_customers' => 'Total clienți',
    'card_total_services' => 'Total servicii',
    'card_pending_queue' => 'În așteptare în coadă',
    'chart_title' => 'Graficul traficului achiziționat vs. utilizat',
    'col_customer' => 'Client',
    'col_name' => 'Nume',
    'col_services' => 'Servicii',
    'col_actions' => 'Acțiuni',
    'col_service' => 'Serviciu',
    'col_server' => 'Server',
    'col_status' => 'Stare',
    'col_used' => 'Utilizat',
    'col_remaining' => 'Rămas',
    'col_percent' => 'Procent de utilizare',
    'col_date' => 'Data',
    'col_amount' => 'Cantitate',
    'col_state' => 'Stare de aplicare',
    'col_product' => 'Produs',
    'btn_view' => 'Vizualizare',
    'btn_client_profile' => 'Profilul clientului',
    'btn_view_service' => 'Vizualizare serviciu',
    'btn_add_fields' => 'Adăugare câmpuri personalizate',
    'btn_refresh_options' => 'Reîmprospătare opțiuni',
    'btn_process_queue' => 'Procesare coadă',
    'btn_save' => 'Salvare',
    'btn_cancel' => 'Anulare',
    'btn_close' => 'Închidere',
    'btn_search' => 'Căutare',
    'btn_filter' => 'Filtrare',
    'btn_reset' => 'Resetare',
    'btn_retry' => 'Reîncercare',
    'settings_api_status' => 'Starea conexiunii API',
    'settings_connected' => 'Conectat',
    'settings_not_connected' => 'Neconectat',
    'settings_base_url' => 'URL de bază API',
    'settings_refresh' => 'Reîmprospătare',
    'settings_group' => 'Grup de produse',
    'settings_products' => 'Produse',
    'settings_queue' => 'Coadă de procesare',
    'settings_api_key' => 'Cheie API',
    'settings_select_group' => 'Selectați un grup de produse',
    'settings_select_products' => 'Selectați produse',
    'settings_refresh_interval' => 'Interval de reîmprospătare automată',
    'settings_queue_status' => 'Starea cozii',
    'settings_phone_field' => 'Câmpul numărului de telefon mobil',
    'settings_phone_field_note' => 'Numărul de telefon al clientului este citit din acest câmp atunci când clientul ' .
        'este creat în FlowDS: câmpul implicit sau unul dintre câmpurile personalizate ale clientului.',
    'phone_field_default' => 'Câmpul implicit al numărului de telefon mobil',
    'filter_applied' => 'Aplicat',
    'filter_not_applied' => 'Neaplicat',
    'filter_oldest' => 'Cele mai vechi primele',
    'filter_newest' => 'Cele mai noi primele',
    'filter_all' => 'Toate',
    'filter_search_placeholder' => 'Căutare…',
    'state_applied' => 'Aplicat',
    'state_pending' => 'În așteptare',
    'state_processing' => 'În procesare',
    'state_done' => 'Finalizat',
    'state_failed' => 'Eșuat',
    'status_active' => 'Activ',
    'status_suspended' => 'Suspendat',
    'status_terminated' => 'Încheiat',
    'status_pending' => 'În așteptare',
    'status_cancelled' => 'Anulat',
    'help_title' => 'Ghid de configurare și utilizare',
    'help_install_title' => 'Pasul 1 — Instalați fișierele',
    'help_install_body' => '1) Extrageți arhiva zip a versiunii în rădăcina WHMCS, păstrând structura folderelor ' .
        'exact așa cum este. 2) Astfel se instalează cele trei module în folderul modules/ (modulul suplimentar ' .
        'FlowDS și modulele de server FlowDS și FlowDS Traffic Addon), plus fișierul de hook-uri ' .
        'includes/hooks/flowds.php. Hook-urile se află acolo deoarece unele instalări WHMCS ignoră hook-urile ' .
        'plasate în folderul unui modul — nu mutați și nu redenumiți acel fișier. 3) La actualizarea de la o copie ' .
        'mai veche: dacă fișierul modules/addons/flowds/hooks.php încă există, ștergeți-l, astfel încât hook-urile ' .
        'să nu fie înregistrate de două ori.',
    'help_activation_title' => 'Pasul 2 — Activați modulul suplimentar și conectați-vă la FlowDS',
    'help_activation_body' => '1) În administrarea WHMCS, accesați Configurare, Setări de sistem, Module ' .
        'suplimentare. 2) Activați FlowDS, apoi faceți clic pe Configurare. 3) Introduceți URL-ul de bază API (de ' .
        'exemplu https://panel.example.com/api/v1/), cheia API din panoul dumneavoastră FlowDS, intervalul de ' .
        'reîmprospătare a administrării în minute (implicit 2) și limba modulului (persană sau engleză). 4) ' .
        'Atribuiți rolurile de administrator care pot deschide acest modul. 5) Salvați. Cheia API este stocată în ' .
        'setările modulului suplimentar și nu este afișată niciodată în panoul de administrare, în zona clientului ' .
        'sau în jurnale.',
    'help_settings_check_title' => 'Pasul 3 — Verificați conexiunea și câmpul telefonului (fila Setări)',
    'help_settings_check_body' => '1) Deschideți Suplimente, FlowDS, fila Setări. 2) Caseta Starea conexiunii API ' .
        'trebuie să afișeze Conectat, împreună cu URL-ul de bază, starea cheii API, intervalul de reîmprospătare și ' .
        'limba. Dacă afișează Neconectat, remediați mai întâi URL-ul de bază sau cheia API la Pasul 2 — nimic ' .
        'altceva nu funcționează până când aceasta nu este verde. 3) În caseta Câmpul numărului de telefon mobil, ' .
        'alegeți de unde este citit numărul de telefon al clientului atunci când un client este creat în FlowDS: ' .
        'câmpul implicit al numărului de telefon mobil sau unul dintre câmpurile personalizate ale clientului. ' .
        'Alegerea se salvează imediat.',
    'help_fields_title' => 'Pasul 4 — Grupul de produse și cele nouă câmpuri ale serviciului',
    'help_fields_body' => '1) Tot în fila Setări, în caseta Produse selectați grupul de produse pentru servere ' .
        'dedicate. Produsele acestuia sunt listate împreună cu starea câmpurilor lor personalizate. 2) Pentru ' .
        'fiecare produs, faceți clic pe Adăugare câmpuri. Astfel se creează cele nouă câmpuri doar pentru ' .
        'administratori de care are nevoie un serviciu: Numele serverului, Tipul interfeței, Numele interfeței, ' .
        'Lățime de bandă Mbps, Trafic lunar GB, Calculul traficului, Dispozitiv, Monitor și Adrese IP. 3) Repetați ' .
        'pentru fiecare produs din grup și din nou ori de câte ori creați un produs nou pentru server dedicat. ' .
        'Insigna de lângă fiecare produs arată dacă câmpurile sale există. Butoanele Adăugare câmpuri și ' .
        'Reîmprospătare dispozitive/monitoare sunt activate doar pentru produsele al căror modul din Setările ' .
        'modulului este deja FlowDS (Pasul 6); pentru orice alt produs rămân dezactivate, cu o notificare, deoarece ' .
        'un administrator trebuie să selecteze mai întâi modulul FlowDS în Setările modulului acelui produs.',
    'help_refresh_title' => 'Pasul 5 — Reîmprospătați opțiunile dispozitivelor și monitoarelor',
    'help_refresh_body' => 'Listele derulante Dispozitiv și Monitor ale fiecărui serviciu sunt completate din API-ul ' .
        'FlowDS. Ori de câte ori un dispozitiv sau un monitor este adăugat sau redenumit în FlowDS: 1) Deschideți ' .
        'Suplimente, FlowDS, Setări și selectați grupul de produse. 2) Faceți clic pe Reîmprospătare ' .
        'dispozitive/monitoare pentru întregul grup, pentru a actualiza toate produsele deodată, sau folosiți ' .
        'butonul Reîmprospătare dispozitive/monitoare de pe rândul unui singur produs. 3) Noile opțiuni apar apoi în ' .
        'câmpurile Dispozitiv și Monitor ale serviciilor acelui produs. Opțiunile sunt reîmprospătate doar prin ' .
        'acest buton, nu în timp real.',
    'help_product_module_title' => 'Pasul 6 — Setările modulului produsului (configurare manuală)',
    'help_product_module_body' => 'Pentru fiecare produs pentru server dedicat: 1) Editați produsul și deschideți ' .
        'fila sa Setările modulului. 2) Setați modulul la FlowDS. 3) Setați configurarea automată la Nu configura ' .
        'automat acest produs. Acest lucru este obligatoriu: fiecare serviciu nou trebuie să rămână În așteptare ' .
        'până când un administrator completează cele nouă câmpuri ale sale și face clic pe Creare (Pasul 9), astfel ' .
        'încât niciun serviciu să nu fie creat în FlowDS cu valori goale sau greșite. 4) Salvați produsul.',
    'help_traffic_addon_title' => 'Pasul 7 — Creați suplimentul de trafic și setați cantitatea acestuia',
    'help_traffic_addon_body' => '1) Accesați Configurare, Suplimente pentru produse și creați un supliment nou. 2) ' .
        'Setați tipul acestuia la Produs independent, iar tipul de preț/plată la O singură dată. Un supliment unic ' .
        'nu poate fi reînnoit și nu are dată a următoarei scadențe. 3) Setați Produsele aplicabile doar la produsele ' .
        'dumneavoastră pentru servere dedicate. 4) Deschideți fila Setările modulului a produsului suplimentar, ' .
        'setați modulul la FlowDS Traffic Addon și, în câmpul Cantitate de trafic (GB), introduceți cât trafic ' .
        'adaugă o achiziție a acestui supliment, în gigaocteți, ca număr pozitiv (zecimalele sunt permise, de ' .
        'exemplu 500 sau 1,5). Acest câmp este singurul loc în care se setează cantitatea — suplimentul nu are ' .
        'niciun câmp personalizat, așa că nu creați unul. Cantitatea achiziționată înmulțește această cantitate. 5) ' .
        'Setați activarea suplimentului la automată după plată, astfel încât o achiziție plătită să fie activată ' .
        'imediat și să nu aștepte niciodată aprobarea manuală. 6) Salvați. Repetați pentru fiecare pachet de trafic ' .
        'pe care îl vindeți (de exemplu suplimente de 500 GB și 2 TB — introduceți 2000 pentru cel de 2 TB, ' .
        'cantitățile se introduc întotdeauna în GB; valorile afișate se scalează automat, astfel încât 3000 GB se ' .
        'afișează ca 3 TB), fiecare cu propria cantitate în propria filă Setările modulului. Un supliment de trafic ' .
        'poate fi achiziționat doar pentru un serviciu activ; finalizarea comenzii, activarea și coada impun toate ' .
        'acest lucru. 7) Fiecare achiziție de trafic are o cheie de idempotență stabilă, legată de comanda sa de ' .
        'supliment WHMCS, iar aceeași cheie este trimisă la fiecare încercare de livrare: dacă o cerere expiră după ' .
        'ce FlowDS a aplicat deja traficul, reîncercarea este recunoscută ca aceeași achiziție, iar traficul nu este ' .
        'adăugat niciodată de două ori.',
    'help_cron_title' => 'Pasul 8 — Cron WHMCS (la fiecare 5 minute) și coada de achiziții',
    'help_cron_body' => '1) Asigurați-vă că cronul de sistem WHMCS rulează la fiecare 5 minute (Configurare, Setări ' .
        'de sistem, Setări de automatizare afișează comanda cron; programați-o pe server dacă nu rulează încă). 2) ' .
        'Achizițiile de trafic plătite nu sunt trimise la FlowDS la finalizarea comenzii: intră într-o coadă, iar ' .
        'cronul le livrează una câte una, astfel încât API-ul FlowDS să nu fie niciodată suprasolicitat. 3) În fila ' .
        'Setări, caseta Coadă de procesare afișează numărul elementelor în așteptare, în procesare, finalizate și ' .
        'eșuate, precum și ora ultimei procesări. 4) Pentru a livra imediat achizițiile în așteptare, faceți clic pe ' .
        'Procesare coadă în acea casetă. 5) Fila Achiziții listează fiecare achiziție de trafic și dacă a fost ' .
        'aplicată.',
    'help_lifecycle_title' => 'Pasul 9 — Ciclul de viață al serviciului: În așteptare, Creare, reînnoire, ' .
        'suspendare, încheiere',
    'help_lifecycle_body' => '1) Când un client comandă un server dedicat, serviciul rămâne În așteptare (Pasul 6). ' .
        '2) Deschideți serviciul în administrarea WHMCS și completați toate cele nouă câmpuri: Numele serverului, ' .
        'Tipul interfeței, Numele interfeței, Lățime de bandă Mbps, Trafic lunar GB, Calculul traficului, ' .
        'Dispozitiv, Monitor și Adrese IP. 3) Faceți clic pe Creare. Clientul este verificat mai întâi în FlowDS și ' .
        'creat automat dacă lipsește (numărul de telefon provine din câmpul ales la Pasul 3); apoi este creat ' .
        'serviciul. Codul clientului este ID-ul utilizatorului WHMCS, iar codul serviciului este ID-ul serviciului ' .
        'WHMCS — fără prefixe. 4) Reînnoirea urmează datele de înregistrare și ale următoarei scadențe din WHMCS; ' .
        'modul de resetare a traficului este ales pentru fiecare produs în Setările modulului acestuia (facturare, ' .
        'lunar după calendarul persan sau niciunul). 5) Suspendarea blochează serviciul în FlowDS, Anularea ' .
        'suspendării îl deblochează, iar Încheierea îl termină în FlowDS.',
    'help_client_title' => 'Pasul 10 — Zona clientului și utilizarea zilnică',
    'help_client_body' => 'În zona clientului, clientul vede traficul achiziționat, utilizat și rămas al serviciului ' .
        'său, un grafic de utilizare și achizițiile sale de trafic și poate achiziționa un supliment de trafic ' .
        'pentru același serviciu (doar servicii active). În modulul de administrare, Panoul de control afișează ' .
        'statistici generale și graficul traficului, fila Clienți listează doar clienții prezenți atât în WHMCS, cât ' .
        'și în FlowDS, fila Servicii listează la fel doar serviciile prezente atât în WHMCS, cât și în FlowDS și ' .
        'afișează utilizarea și traficul rămas pentru fiecare serviciu, iar Achiziții urmărește fiecare achiziție de ' .
        'trafic și starea aplicării sale. Filele de administrare se reîmprospătează automat la intervalul setat la ' .
        'Pasul 2. Când un administrator editează data următoarei scadențe a unui serviciu (nextduedate) în WHMCS, ' .
        'data de încheiere a perioadei (ends_at) în FlowDS este corectată în același moment, astfel încât ambele ' .
        'părți să fie întotdeauna de acord; sincronizarea este automată, iar un eșec FlowDS este scris doar în ' .
        'jurnalul de activitate WHMCS, fără a întrerupe vreodată salvarea serviciului.',
    'help_calc_title' => 'Cum se calculează traficul',
    'help_calc_body' => 'Contorizarea se bazează pe octeți bruți și nu este rotunjită niciodată: fiecare octet ' .
        'raportat de dispozitiv este adăugat exact așa cum este. Unitățile sunt zecimale și afișate cu numărul ' .
        'înaintea unității, de exemplu 100 GB și 3 TB, unde 1000 GB este egal cu 1 TB. Limita totală a unui serviciu ' .
        'este cota sa lunară plus cantitatea oricărui supliment de trafic achiziționat. Traficul rămas este limita ' .
        'totală minus traficul utilizat. Toată contorizarea și calculul au loc în interiorul FlowDS; acest modul ' .
        'afișează doar numerele raportate de FlowDS și nu le recalculează și nu le rotunjește niciodată.',
    'help_troubleshooting_title' => 'Depanare',
    'help_troubleshooting_body' => 'API neconectat: verificați URL-ul de bază (trebuie să se termine cu /api/v1/), ' .
        'cheia API și permisiunile acesteia, apoi verificați din nou caseta de stare din fila Setări. Câmpuri lipsă ' .
        'la un produs: selectați grupul său de produse în fila Setări și faceți clic pe Adăugare câmpuri pentru acel ' .
        'produs (Pasul 4); dacă acel buton este dezactivat, modulul FlowDS nu este încă selectat pentru produs — ' .
        'selectați-l mai întâi în Setările modulului produsului (Pasul 6). Lista dispozitivelor sau monitoarelor ' .
        'este goală: confirmați că conexiunea este verde, apoi faceți clic pe Reîmprospătare dispozitive/monitoare ' .
        'pentru grup (Pasul 5); dacă rămâne goală, dispozitivul sau monitorul nu există încă în FlowDS. Achiziția de ' .
        'trafic nu a fost aplicată: verificați achiziția în fila Achiziții și numerele cozii în fila Setări, ' .
        'confirmați că cronul WHMCS rulează la fiecare 5 minute și faceți clic pe Procesare coadă pentru a o livra ' .
        'acum; confirmați, de asemenea, că în Setările modulului produsului suplimentar este completată Cantitatea ' .
        'de trafic (GB) (Pasul 7) — fără aceasta, achiziția nu poate fi pusă în coadă. Serviciul părinte nu este ' .
        'activ: traficul poate fi achiziționat doar pentru un serviciu activ, așa că activați mai întâi serviciul ' .
        'sau anulați suspendarea acestuia, apoi lăsați clientul să achiziționeze din nou.',
    'msg_error' => 'A apărut o eroare. Vă rugăm să încercați din nou.',
    'msg_success' => 'Operațiunea s-a încheiat cu succes.',
    'msg_api_error' => 'Răspunsul FlowDS este nevalid.',
    'msg_api_unreachable' => 'Nu s-a putut realiza conectarea la FlowDS. Verificați URL-ul de bază și cheia API.',
    'msg_no_products' => 'Nu au fost găsite produse pentru acest grup.',
    'msg_fields_added' => 'Câmpurile personalizate au fost adăugate cu succes.',
    'fields_exist' => 'Câmpuri adăugate',
    'fields_missing' => 'Încă nu există câmpuri',
    'msg_fields_exist' => 'Câmpurile personalizate pentru acest produs există deja.',
    'msg_options_refreshed' => 'Opțiunile au fost reîmprospătate cu succes.',
    'msg_options_empty' => 'Avertisment: API-ul nu a returnat niciun dispozitiv sau niciun monitor, astfel încât ' .
        'acea listă derulantă rămâne goală. Verificați permisiunile cheii API (citirea dispozitivelor/monitoarelor) ' .
        'și dacă dispozitivele/monitoarele există în FlowDS.',
    'msg_invalid_token' => 'Token de securitate nevalid. Reîncărcați pagina modulului și încercați din nou.',
    'msg_queue_processed' => 'Coada a fost procesată cu succes.',
    'msg_settings_saved' => 'Setările au fost salvate cu succes.',
    'msg_module_not_selected' => 'Modulul FlowDS nu este încă selectat pentru acest produs; un administrator trebuie ' .
        'să selecteze mai întâi modulul FlowDS în Setările modulului produsului.',
    'msg_phone_field_saved' => 'Selecția câmpului telefonului a fost salvată.',
    'msg_invalid_request' => 'Cererea este nevalidă.',
    'msg_permission_denied' => 'Nu aveți permisiunea de a efectua această acțiune.',
    'msg_loading_error' => 'Încărcarea datelor a eșuat.',
    'btn_save' => 'Salvare',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Se încarcă…',
    'no_data' => 'Nu există date de afișat.',
    'last_refresh' => 'Ultima reîmprospătare',
    'refresh_every' => 'Se reîmprospătează automat la fiecare',
    'minutes' => 'minute',
    'pager_prev' => 'Anterior',
    'pager_next' => 'Următor',
    'pager_per_page' => 'Rânduri pe pagină',
    'pager_all' => 'Toate',
    'pager_showing' => 'Se afișează {from}–{to} din {total}',
    'total' => 'Total',

    'export_excel' => 'Exportă în Excel',
    'export_pdf' => 'Exportă în PDF',
    'filter_date_from' => 'De la data',
    'filter_date_to' => 'Până la data',
    'calendar_month' => 'Lună',
    'calendar_year' => 'An',
    'filter_customer' => 'Client',
    'filter_service' => 'Serviciu',
    'filter_all_customers' => 'Toți clienții',
    'filter_all_services' => 'Toate serviciile',
    'filter_apply' => 'Aplică filtrul',
    'filter_clear' => 'Șterge',
    'col_email' => 'E-mailul clientului',
    'col_price' => 'Sumă',
    'col_purchase_datetime' => 'Data și ora achiziției de trafic',
    'col_traffic_amount' => 'Cantitatea de trafic achiziționată',
    'report_title' => 'Raport privind achizițiile de trafic',
    'report_generated' => 'Data întocmirii raportului',
    'report_period' => 'Perioada raportului',
    'report_total_rows' => 'Numărul achizițiilor',
    'report_total_traffic' => 'Total trafic achiziționat',
    'report_total_amount' => 'Sumă totală',
    'help_purchases_title' => 'Fila Achiziții: filtre și export în Excel și PDF',
    'help_purchases_body' => 'În fila Achiziții puteți filtra achizițiile de trafic după data de început și de ' .
        'sfârșit din calendarul jalali și după client și serviciu din listele derulante. Aplicați filtrul pentru a ' .
        'restrânge lista sau ștergeți-l pentru a afișa din nou totul. Exporturile în Excel și PDF conțin numele și ' .
        'e-mailul clientului, serviciul, data și ora achiziției de trafic, cantitatea de trafic achiziționată și ' .
        'suma. Exportul urmează filtrele selectate și limba curentă a modulului. Exporturile în persană și arabă ' .
        'sunt de la dreapta la stânga, cu un font persan; toate celelalte limbi sunt de la stânga la dreapta.',
    'help_language_title' => 'Limba și direcția de afișare',
    'help_language_body' => 'Nu există nicio setare de limbă în interiorul modulului. În zona de administrare, limba ' .
        'provine din limba administratorului WHMCS, iar în zona clientului, din limba clientului. Traducerile pentru ' .
        'toate limbile WHMCS sunt furnizate ca fișiere în folderul lang/ al modulului. Persana, araba și ebraica ' .
        'sunt afișate de la dreapta la stânga; celelalte limbi, de la stânga la dreapta. Exporturile în Excel și PDF ' .
        'urmează limba curentă.',
    'page_title' => 'Gestionare FlowDS',
    'filter_sort' => 'Sortare',
    'col_id' => 'ID',
    'language_name' => 'Română',
    'settings_language' => 'Limba modulului',
    'btn_view_services' => 'Vizualizare servicii',
    'report_customer_services' => 'Serviciile active ale clientului',
    'filter_all_statuses' => 'Toate stările',
    'filter_all_devices' => 'Toate dispozitivele',
    'col_service_code' => 'Cod serviciu',
);
