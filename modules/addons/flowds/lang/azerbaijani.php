<?php

if (!defined("WHMCS")) {
    die("Bu fayla birbaşa giriş mümkün deyil");
}

$_ADDONLANG = array(
    'module_title' => 'Xüsusi Server Trafik Axınının İdarə Edilməsi',
    'tab_dashboard' => 'İdarə Paneli',
    'tab_customers' => 'Müştərilər',
    'tab_services' => 'Xidmətlər',
    'tab_settings' => 'Parametrlər',
    'tab_purchases' => 'Alışlar',
    'tab_about' => 'Haqqımızda',
    'about_title' => 'FlowDS haqqında',
    'about_tagline' => 'Xüsusi server trafikinin idarə edilməsi, WHMCS-yə qoşulub',
    'about_card1_title' => 'Canlı Trafik İzləməsi',
    'about_card1_body' => 'Xüsusi server trafiki heç bir yuvarlaqlaşdırma olmadan bayt-bayt dəqiq ' .
        'ölçülür və WHMCS-də canlı göstərilir.',
    'about_card2_title' => 'Heç Vaxt Dayanmayan Sayım',
    'about_card2_body' => 'İstifadə verilənlər bazasında təhlükəsiz yığılmağa davam edir; buna görə ' .
        'boşluq və ya silinmiş xam fayl müştəri sayğacını heç vaxt itirmir.',
    'about_card3_title' => 'WHMCS ilə Tam İnteqrasiya',
    'about_card3_body' => 'İdarə paneli, müştərilər, xidmətlər, trafik alışları, xəbərdarlıqlar və ' .
        'məhsul qurulumu, fars və ingilis dillərində.',
    'about_foot' => 'Dəqiq trafik hesabı üçün hazırlanıb: hər bayt sayılır, hər müştəri ' .
        'sayğacı təhlükəsizdir.',
    'about_credit' => '❤️ ilə Reza Karimi tərəfindən dizayn edilib və hazırlanıb',
    'tab_help' => 'Kömək',
    'card_active_services' => 'Aktiv Xidmətlər',
    'card_purchased' => 'Alınmış Trafik',
    'card_used' => 'İstifadə Olunmuş Trafik',
    'card_total_customers' => 'Ümumi Müştərilər',
    'card_total_services' => 'Ümumi Xidmətlər',
    'card_pending_queue' => 'Növbədə Gözləyən',
    'chart_title' => 'Alınmış və İstifadə Olunmuş Trafik Qrafiki',
    'col_customer' => 'Müştəri',
    'col_name' => 'Ad',
    'col_services' => 'Xidmətlər',
    'col_actions' => 'Əməliyyatlar',
    'col_service' => 'Xidmət',
    'col_server' => 'Server',
    'col_status' => 'Status',
    'col_used' => 'İstifadə olunub',
    'col_remaining' => 'Qalan',
    'col_percent' => 'İstifadə Faizi',
    'col_date' => 'Tarix',
    'col_amount' => 'Miqdar',
    'col_state' => 'Tətbiq Vəziyyəti',
    'col_product' => 'Məhsul',
    'btn_view' => 'Bax',
    'btn_client_profile' => 'Müştəri Profili',
    'btn_view_service' => 'Xidmətə Bax',
    'btn_add_fields' => 'Xüsusi Sahələri Əlavə Et',
    'btn_refresh_options' => 'Seçimləri Yenilə',
    'btn_process_queue' => 'Növbəni Emal Et',
    'btn_save' => 'Yadda Saxla',
    'btn_cancel' => 'Ləğv Et',
    'btn_close' => 'Bağla',
    'btn_search' => 'Axtar',
    'btn_filter' => 'Süzgəc',
    'btn_reset' => 'Sıfırla',
    'btn_retry' => 'Yenidən Cəhd Et',
    'settings_api_status' => 'API Bağlantı Statusu',
    'settings_connected' => 'Qoşulub',
    'settings_not_connected' => 'Qoşulmayıb',
    'settings_base_url' => 'API Əsas URL-i',
    'settings_refresh' => 'Yenilə',
    'settings_group' => 'Məhsul Qrupu',
    'settings_products' => 'Məhsullar',
    'settings_queue' => 'Emal Növbəsi',
    'settings_api_key' => 'API Açarı',
    'settings_select_group' => 'Məhsul qrupu seçin',
    'settings_select_products' => 'Məhsulları seçin',
    'settings_refresh_interval' => 'Avtomatik Yeniləmə İntervalı',
    'settings_queue_status' => 'Növbə Statusu',
    'settings_phone_field' => 'Mobil Telefon Sahəsi',
    'settings_phone_field_note' => 'Müştəri FlowDS-də yaradılarkən müştərinin telefon nömrəsi bu sahədən ' .
        'oxunur: standart sahə və ya müştəri xüsusi sahələrindən biri.',
    'phone_field_default' => 'Standart Mobil Telefon Sahəsi',
    'filter_applied' => 'Tətbiq edilib',
    'filter_not_applied' => 'Tətbiq edilməyib',
    'filter_oldest' => 'Əvvəlcə Ən Köhnə',
    'filter_newest' => 'Əvvəlcə Ən Yeni',
    'filter_all' => 'Hamısı',
    'filter_search_placeholder' => 'Axtar…',
    'state_applied' => 'Tətbiq edilib',
    'state_pending' => 'Gözləyir',
    'state_processing' => 'Emal olunur',
    'state_done' => 'Tamamlandı',
    'state_failed' => 'Uğursuz oldu',
    'status_active' => 'Aktiv',
    'status_suspended' => 'Dayandırılıb',
    'status_terminated' => 'Bitirilib',
    'status_pending' => 'Gözləyir',
    'status_cancelled' => 'Ləğv edilib',
    'help_title' => 'Qurulum və İstifadə Bələdçisi',
    'help_install_title' => 'Addım 1 — Faylları quraşdırın',
    'help_install_body' => '1) Buraxılış zip faylını qovluq strukturunu olduğu kimi saxlayaraq WHMCS ' .
        'kök qovluğunuza açın. 2) Bu, modules/ altındakı üç modulu (FlowDS əlavə ' .
        'modulu və FlowDS və FlowDS Traffic Addon server modulları) və ' .
        'includes/hooks/flowds.php hooks faylını quraşdırır. Hook-lar orada ' .
        'yerləşir, çünki bəzi WHMCS quraşdırmaları modul qovluğunun içinə qoyulan ' .
        'hook-ları nəzərə almır — bu faylı köçürməyin və adını dəyişməyin. 3) ' .
        'Köhnə nüsxədən yeniləyirsinizsə: modules/addons/flowds/hooks.php hələ də ' .
        'varsa, hook-ların iki dəfə qeydiyyatdan keçməməsi üçün onu silin.',
    'help_activation_title' => 'Addım 2 — Əlavə modulunu aktivləşdirin və FlowDS-yə qoşulun',
    'help_activation_body' => '1) WHMCS idarəetməsində Konfiqurasiya, Sistem Parametrləri, Əlavə ' .
        'Modulları bölməsinə keçin. 2) FlowDS-ni aktivləşdirin, sonra ' .
        'Konfiqurasiya et düyməsini basın. 3) API əsas URL-ini (məsələn ' .
        'https://panel.example.com/api/v1/), FlowDS panelinizdən API açarını, ' .
        'dəqiqələrlə idarəetmə yeniləmə intervalını (standart 2) və modul dilini ' .
        '(fars və ya ingilis) daxil edin. 4) Bu modulu aça biləcək administrator ' .
        'rollarını təyin edin. 5) Yadda saxlayın. API açarı əlavə modulu ' .
        'parametrlərində saxlanılır və idarə panelində, müştəri sahəsində və ya ' .
        'jurnallarda heç vaxt göstərilmir.',
    'help_settings_check_title' => 'Addım 3 — Bağlantını və telefon sahəsini yoxlayın (Parametrlər tabı)',
    'help_settings_check_body' => '1) Əlavələr, FlowDS, Parametrlər tabını açın. 2) API Bağlantı Statusu ' .
        'qutusu əsas URL-iniz, API açarı statusu, yeniləmə intervalı və dil ilə ' .
        'birlikdə Qoşulub göstərməlidir. Qoşulmayıb göstərirsə, əvvəlcə Addım ' .
        '2-də əsas URL-i və ya API açarını düzəldin — bu yaşıl olmayana qədər ' .
        'başqa heç nə işləməyəcək. 3) Mobil Telefon Sahəsi qutusunda, FlowDS-də ' .
        'müştəri yaradılarkən müştərinin telefon nömrəsinin haradan oxunacağını ' .
        'seçin: standart mobil telefon sahəsi və ya müştəri xüsusi sahələrindən ' .
        'biri. Seçim dərhal yadda saxlanılır.',
    'help_fields_title' => 'Addım 4 — Məhsul qrupu və doqquz xidmət sahəsi',
    'help_fields_body' => '1) Yenə Parametrlər tabında, Məhsullar qutusunda xüsusi server məhsul ' .
        'qrupunuzu seçin. Onun məhsulları xüsusi sahə vəziyyəti ilə birlikdə ' .
        'siyahıya alınır. 2) Hər məhsul üçün Sahələri əlavə et düyməsini basın. ' .
        'Bu, xidmətin ehtiyac duyduğu yalnız administrator üçün doqquz sahəni ' .
        'yaradır: Server Adı, İnterfeys Növü, İnterfeys Adı, Bant Genişliyi Mbps, ' .
        'Aylıq Trafik GB, Trafik Hesabı, Cihaz, Monitor və IP Ünvanları. 3) Bunu ' .
        'qrupdakı hər məhsul üçün və yeni xüsusi server məhsulu yaratdığınız hər ' .
        'dəfə təkrarlayın. Hər məhsulun yanındakı nişan onun sahələrinin mövcud ' .
        'olub olmadığını göstərir. Sahələri əlavə et və Cihazları/monitorları ' .
        'yenilə düymələri yalnız Modul Parametrləri modulu artıq FlowDS olan ' .
        'məhsullar üçün aktivləşdirilir (Addım 6); hər hansı digər məhsul üçün ' .
        'onlar bildirişlə deaktiv qalır, çünki administrator əvvəlcə həmin ' .
        'məhsulun Modul Parametrlərində FlowDS modulunu seçməlidir.',
    'help_refresh_title' => 'Addım 5 — Cihaz və monitor seçimlərini yeniləyin',
    'help_refresh_body' => 'Hər xidmətdəki Cihaz və Monitor açılan siyahıları FlowDS API-sindən ' .
        'doldurulur. FlowDS-də cihaz və ya monitor əlavə edildikdə və ya adı ' .
        'dəyişdirildikdə: 1) Əlavələr, FlowDS, Parametrləri açın, məhsul qrupunu ' .
        'seçin. 2) Bütün məhsulları birdən yeniləmək üçün bütün qrup üçün ' .
        'Cihazları/monitorları yenilə düyməsini basın və ya tək məhsul sətrindəki ' .
        'Cihazları/monitorları yenilə düyməsindən istifadə edin. 3) Yeni seçimlər ' .
        'sonra həmin məhsulun xidmətlərinin Cihaz və Monitor sahələrində görünür. ' .
        'Seçimlər yalnız bu düymə ilə yenilənir, canlı deyil.',
    'help_product_module_title' => 'Addım 6 — Məhsul modulu parametrləri (əl ilə qurulum)',
    'help_product_module_body' => 'Hər xüsusi server məhsulu üçün: 1) Məhsulu redaktə edin və onun Modul ' .
        'Parametrləri tabını açın. 2) Modulu FlowDS olaraq təyin edin. 3) ' .
        'Avtomatik qurulumu Bu məhsulu avtomatik qurma olaraq təyin edin. Bu ' .
        'tələb olunur: hər yeni xidmət, administrator onun doqquz sahəsini ' .
        'doldurub Yarat düyməsini basana qədər Gözləyir vəziyyətində qalmalıdır ' .
        '(Addım 9), beləliklə FlowDS-də boş və ya yanlış dəyərlərlə heç bir ' .
        'xidmət yaradılmır. 4) Məhsulu yadda saxlayın.',
    'help_traffic_addon_title' => 'Addım 7 — Trafik əlavəsini yaradın və miqdarını təyin edin',
    'help_traffic_addon_body' => '1) Konfiqurasiya, Məhsul Əlavələri bölməsinə keçin və yeni əlavə ' .
        'yaradın. 2) Onun növünü Müstəqil Məhsul və qiymət/ödəniş növünü ' .
        'Birdəfəlik olaraq təyin edin. Birdəfəlik əlavə yenilənə bilməz və ' .
        'növbəti ödəmə tarixi yoxdur. 3) Tətbiq Oluna Bilən Məhsulları yalnız ' .
        'xüsusi server məhsullarınıza təyin edin. 4) Əlavə məhsulunun Modul ' .
        'Parametrləri tabını açın, modulu FlowDS Traffic Addon olaraq təyin edin ' .
        'və Trafik Miqdarı (GB) sahəsində bu əlavənin bir alışının giqabaytla nə ' .
        'qədər trafik əlavə etdiyini müsbət ədəd kimi daxil edin (onluqlara icazə ' .
        'verilir, məsələn 500 və ya 1.5). Bu sahə miqdarın təyin edildiyi yeganə ' .
        'yerdir — əlavənin xüsusi sahəsi yoxdur, ona görə birini yaratmayın. ' .
        'Alınmış kəmiyyət bu miqdarı vurur. 5) Əlavənin aktivləşdirilməsini ' .
        'ödənişdən sonra avtomatik olaraq təyin edin ki, ödənilmiş alış dərhal ' .
        'aktivləşdirilsin və heç vaxt əl ilə təsdiq gözləməsin. 6) Yadda ' .
        'saxlayın. Satdığınız hər trafik paketi üçün bunu təkrarlayın (məsələn ' .
        '500 GB və 2 TB əlavələri — 2 TB olan üçün 2000 daxil edin, miqdarlar ' .
        'həmişə GB ilə daxil edilir; göstərilən dəyərlər avtomatik miqyaslanır, ' .
        'beləliklə 3000 GB 3 TB kimi göstərilir), hər biri öz Modul Parametrləri ' .
        'tabında öz miqdarı ilə. Trafik əlavəsi yalnız Aktiv xidmət üçün alına ' .
        'bilər; ödəniş, aktivləşdirmə və növbə hamısı bunu tətbiq edir. 7) Hər ' .
        'trafik alışı onun WHMCS əlavə sifarişinə bağlı sabit idempotency açarı ' .
        'daşıyır və hər çatdırılma cəhdində eyni açar göndərilir: FlowDS trafiki ' .
        'artıq tətbiq etdikdən sonra sorğu vaxt aşımına uğrayarsa, təkrar cəhd ' .
        'eyni alış kimi tanınır və trafik heç vaxt iki dəfə əlavə edilmir.',
    'help_cron_title' => 'Addım 8 — WHMCS cron (hər 5 dəqiqədən bir) və alış növbəsi',
    'help_cron_body' => '1) WHMCS sistem cron-unun hər 5 dəqiqədən bir işlədiyinə əmin olun ' .
        '(Konfiqurasiya, Sistem Parametrləri, Avtomatlaşdırma Parametrləri cron ' .
        'əmrini göstərir; hələ işləmirsə, onu serverdə planlaşdırın). 2) ' .
        'Ödənilmiş trafik alışları ödəniş zamanı FlowDS-yə göndərilmir: onlar ' .
        'növbəyə daxil olur və cron onları bir-bir çatdırır, beləliklə FlowDS ' .
        'API-si heç vaxt yüklənmir. 3) Parametrlər tabında Emal Növbəsi qutusu ' .
        'gözləyən, emal olunan, tamamlanmış və uğursuz saylarını və son emal ' .
        'vaxtını göstərir. 4) Gözləyən alışları dərhal çatdırmaq üçün həmin ' .
        'qutuda Növbəni Emal Et düyməsini basın. 5) Alışlar tabı hər trafik ' .
        'alışını və onun tətbiq edilib-edilmədiyini siyahıya alır.',
    'help_lifecycle_title' => 'Addım 9 — Xidmət həyat dövrü: Gözləyir, Yarat, yenilə, dayandır, bitir',
    'help_lifecycle_body' => '1) Müştəri xüsusi server sifariş etdikdə xidmət Gözləyir vəziyyətində ' .
        'qalır (Addım 6). 2) Xidməti WHMCS idarəetməsində açın və doqquz sahənin ' .
        'hamısını doldurun: Server Adı, İnterfeys Növü, İnterfeys Adı, Bant ' .
        'Genişliyi Mbps, Aylıq Trafik GB, Trafik Hesabı, Cihaz, Monitor və IP ' .
        'Ünvanları. 3) Yarat düyməsini basın. Müştəri əvvəlcə FlowDS-də ' .
        'yoxlanılır və olmadıqda avtomatik yaradılır (telefon nömrəsi Addım 3-də ' .
        'seçilmiş sahədən gəlir); sonra xidmət yaradılır. Müştəri kodu WHMCS ' .
        'istifadəçi id-sidir və xidmət kodu WHMCS xidmət id-sidir — prefiks ' .
        'yoxdur. 4) Yeniləmə WHMCS qeydiyyat və növbəti ödəmə tarixlərini ' .
        'izləyir; trafik sıfırlama rejimi hər məhsul üçün onun Modul ' .
        'Parametrlərində seçilir (hesablama, Cəlali aylıq və ya heç biri). 5) ' .
        'Dayandır xidməti FlowDS-də bloklayır, Dayandırmanı Ləğv Et bloklamanı ' .
        'aradan qaldırır və Bitir onu FlowDS-də bitirir.',
    'help_client_title' => 'Addım 10 — Müştəri sahəsi və gündəlik istifadə',
    'help_client_body' => 'Müştəri sahəsində müştəri xidmətinin alınmış, istifadə olunmuş və qalan ' .
        'trafikini, istifadə qrafikini və trafik alışlarını görür və eyni xidmət ' .
        'üçün trafik əlavəsi ala bilər (yalnız Aktiv xidmətlər). Administrator ' .
        'modulunda İdarə Paneli ümumi statistikaları və trafik qrafikini ' .
        'göstərir, Müştərilər tabı yalnız həm WHMCS-də, həm də FlowDS-də olan ' .
        'müştəriləri siyahıya alır, Xidmətlər tabı eyni şəkildə yalnız həm ' .
        'WHMCS-də, həm də FlowDS-də olan xidmətləri siyahıya alır və hər xidmət ' .
        'üçün istifadə və qalan trafiki göstərir, Alışlar isə hər trafik alışını ' .
        'və onun tətbiq vəziyyətini izləyir. Administrator tabları Addım 2-də ' .
        'təyin edilmiş intervalla avtomatik yenilənir. Administrator WHMCS-də ' .
        'xidmətin növbəti ödəmə tarixini (nextduedate) redaktə etdikdə, FlowDS-də ' .
        'dövrün bitmə tarixi (ends_at) eyni anda düzəldilir ki, hər iki tərəf ' .
        'həmişə razılaşsın; sinxronizasiya avtomatikdir və FlowDS xətası yalnız ' .
        'WHMCS fəaliyyət jurnalına yazılır, xidmətin yadda saxlanılmasını heç ' .
        'vaxt pozmur.',
    'help_calc_title' => 'Trafik necə hesablanır',
    'help_calc_body' => 'Sayım xam baytlara əsaslanır və heç vaxt yuvarlaqlaşdırılmır: cihazın ' .
        'bildirdiyi hər bayt tam olduğu kimi əlavə edilir. Vahidlər onluqdur və ' .
        'rəqəm vahiddən əvvəl göstərilir, məsələn 100 GB və 3 TB, burada 1000 GB ' .
        '1 TB-yə bərabərdir. Xidmətin ümumi payı onun aylıq kvotası üstəgəl ' .
        'alınmış hər hansı trafik əlavəsi miqdarıdır. Qalan trafik ümumi pay ' .
        'çıxılsın istifadə olunmuş trafikdir. Bütün sayım və hesablama FlowDS ' .
        'daxilində baş verir; bu modul yalnız FlowDS-nin bildirdiyi rəqəmləri ' .
        'göstərir və onları heç vaxt yenidən hesablamır və ya yuvarlaqlaşdırmır.',
    'help_troubleshooting_title' => 'Problemlərin həlli',
    'help_troubleshooting_body' => 'API qoşulmayıb: əsas URL-i (/api/v1/ ilə bitməlidir), API açarını və ' .
        'onun icazələrini yoxlayın, sonra Parametrlər tabı status qutusunu ' .
        'yenidən yoxlayın. Məhsulda sahələr yoxdur: Parametrlər tabında onun ' .
        'məhsul qrupunu seçin və həmin məhsul üçün Sahələri əlavə et düyməsini ' .
        'basın (Addım 4); həmin düymə deaktivdirsə, FlowDS modulu məhsul üçün ' .
        'hələ seçilməyib — əvvəlcə onu məhsulun Modul Parametrlərində seçin ' .
        '(Addım 6). Cihaz və ya Monitor siyahısı boşdur: bağlantının yaşıl ' .
        'olduğunu təsdiqləyin, sonra qrup üçün Cihazları/monitorları yenilə ' .
        'düyməsini basın (Addım 5); boş qalarsa, cihaz və ya monitor hələ ' .
        'FlowDS-də yoxdur. Trafik alışı tətbiq edilməyib: alışı Alışlar tabında ' .
        'və növbə saylarını Parametrlər tabında yoxlayın, WHMCS cron-unun hər 5 ' .
        'dəqiqədən bir işlədiyini təsdiqləyin və onu indi çatdırmaq üçün Növbəni ' .
        'Emal Et düyməsini basın; həmçinin əlavə məhsulunun Modul Parametrləri ' .
        'Trafik Miqdarı (GB) sahəsinin doldurulduğunu təsdiqləyin (Addım 7) — ' .
        'onsuz alış növbəyə qoyula bilməz. Ana xidmət aktiv deyil: trafik yalnız ' .
        'Aktiv xidmət üçün alına bilər, ona görə əvvəlcə xidməti aktivləşdirin və ' .
        'ya dayandırılmasını ləğv edin, sonra müştərinin yenidən almasına icazə ' .
        'verin.',
    'msg_error' => 'Xəta baş verdi. Zəhmət olmasa yenidən cəhd edin.',
    'msg_success' => 'Əməliyyat uğurla tamamlandı.',
    'msg_api_error' => 'FlowDS cavabı etibarsızdır.',
    'msg_api_unreachable' => 'FlowDS-yə qoşulmaq mümkün olmadı. Əsas URL-i və API açarını yoxlayın.',
    'msg_no_products' => 'Bu qrup üçün məhsul tapılmadı.',
    'msg_fields_added' => 'Xüsusi sahələr uğurla əlavə edildi.',
    'fields_exist' => 'Sahələr əlavə edilib',
    'fields_missing' => 'Hələ sahə yoxdur',
    'msg_fields_exist' => 'Bu məhsul üçün xüsusi sahələr artıq mövcuddur.',
    'msg_options_refreshed' => 'Seçimlər uğurla yeniləndi.',
    'msg_options_empty' => 'Xəbərdarlıq: API heç bir cihaz və ya monitor qaytarmadı, buna görə həmin ' .
        'açılan siyahı boş qalır. API açarı icazələrini (cihaz/monitor oxuma) və ' .
        'cihazların/monitorların FlowDS-də mövcud olduğunu yoxlayın.',
    'msg_invalid_token' => 'Etibarsız təhlükəsizlik tokeni. Modul səhifəsini yenidən yükləyin və ' .
        'yenidən cəhd edin.',
    'msg_queue_processed' => 'Növbə uğurla emal edildi.',
    'msg_settings_saved' => 'Parametrlər uğurla yadda saxlanıldı.',
    'msg_module_not_selected' => 'FlowDS modulu bu məhsul üçün hələ seçilməyib; administrator əvvəlcə ' .
        'məhsulun Modul Parametrlərində FlowDS modulunu seçməlidir.',
    'msg_phone_field_saved' => 'Telefon sahəsi seçimi yadda saxlanıldı.',
    'msg_invalid_request' => 'Sorğu etibarsızdır.',
    'msg_permission_denied' => 'Bu əməliyyatı yerinə yetirmək icazəniz yoxdur.',
    'msg_loading_error' => 'Məlumatları yükləmək mümkün olmadı.',
    'btn_save' => 'Yadda Saxla',
    'unit_b' => 'bayt',
    'unit_kb' => 'kilobayt',
    'unit_mb' => 'meqabayt',
    'unit_gb' => 'giqabayt',
    'unit_tb' => 'terabayt',
    'unit_pb' => 'petabayt',
    'loading' => 'Yüklənir…',
    'no_data' => 'Göstəriləcək məlumat yoxdur.',
    'last_refresh' => 'Son Yeniləmə',
    'refresh_every' => 'Avtomatik olaraq hər',
    'minutes' => 'dəqiqədən bir yenilənir',
    'pager_prev' => 'Əvvəlki',
    'pager_next' => 'Növbəti',
    'pager_per_page' => 'Səhifə başına sətir',
    'pager_all' => 'Hamısı',
    'pager_showing' => '{total} qeyddən {from}–{to} arası göstərilir',
    'total' => 'Cəmi',

    'export_excel' => 'Excel-ə ixrac',
    'export_pdf' => 'PDF-ə ixrac',
    'filter_date_from' => 'Tarixdən',
    'filter_date_to' => 'Tarixə qədər',
    'calendar_month' => 'Ay',
    'calendar_year' => 'İl',
    'filter_customer' => 'Müştəri',
    'filter_service' => 'Xidmət',
    'filter_all_customers' => 'Bütün müştərilər',
    'filter_all_services' => 'Bütün xidmətlər',
    'filter_apply' => 'Süzgəci tətbiq et',
    'filter_clear' => 'Təmizlə',
    'col_email' => 'Müştəri e-poçtu',
    'col_price' => 'Məbləğ',
    'col_purchase_datetime' => 'Trafik alışının tarixi və vaxtı',
    'col_traffic_amount' => 'Alınmış trafik miqdarı',
    'report_title' => 'Trafik Alışları Hesabatı',
    'report_generated' => 'Hesabatın hazırlanma tarixi',
    'report_period' => 'Hesabat dövrü',
    'report_total_rows' => 'Alışların sayı',
    'report_total_traffic' => 'Alınmış trafikin cəmi',
    'report_total_amount' => 'Ümumi məbləğ',
    'help_purchases_title' => 'Alışlar nişanı: süzgəc və Excel/PDF ixracı',
    'help_purchases_body' => 'Alışlar nişanında trafik alışlarını Cəlali təqvimi ilə başlanğıc və son tarixə, ' .
        'həmçinin açılan siyahılardan müştəriyə və xidmətə görə süzgəcdən keçirə bilərsiniz. Siyahını daraltmaq üçün ' .
        'süzgəci tətbiq edin, hər şeyi yenidən göstərmək üçün təmizləyin. Excel və PDF ixraclarında müştərinin adı ' .
        'və e-poçtu, xidmət, trafik alışının tarixi və vaxtı, alınmış trafik miqdarı və məbləğ olur. İxrac ' .
        'seçdiyiniz süzgəclərə və modulun cari dilinə uyğun hazırlanır. Fars və ərəb dillərində ixrac sağdan sola və ' .
        'fars şrifti ilə, bütün digər dillərdə soldan sağadır.',
    'help_language_title' => 'Dil və göstərmə istiqaməti',
    'help_language_body' => 'Modulun daxilində dil ayarı yoxdur. İdarəetmə bölməsində dil WHMCS administratorunun ' .
        'dilindən, müştəri bölməsində isə müştərinin dilindən götürülür. Bütün WHMCS dillərinin tərcümələri modulun ' .
        'lang/ qovluğunda fayllar kimi verilir. Fars, ərəb və ivrit dilləri sağdan sola, digər dillər soldan sağa ' .
        'göstərilir. Excel və PDF ixracları cari dilə uyğun hazırlanır.',
    'page_title' => 'FlowDS İdarəetməsi',
    'filter_sort' => 'Sıralama',
    'col_id' => 'ID',
    'language_name' => 'Azərbaycanca',
    'settings_language' => 'Modul dili',
    'btn_view_services' => 'Xidmətlərə Bax',
    'report_customer_services' => 'Müştərinin Aktiv Xidmətləri',
    'filter_all_statuses' => 'Bütün Statuslar',
    'filter_all_devices' => 'Bütün Cihazlar',
    'col_service_code' => 'Xidmət Kodu',
);
