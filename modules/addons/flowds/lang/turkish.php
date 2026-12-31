<?php

if (!defined("WHMCS")) {
    die("Bu dosyaya doğrudan erişilemez");
}

$_ADDONLANG = array(
    'module_title' => 'Özel Sunucu Trafik Akışı Yönetimi',
    'tab_dashboard' => 'Kontrol Paneli',
    'tab_customers' => 'Müşteriler',
    'tab_services' => 'Hizmetler',
    'tab_settings' => 'Ayarlar',
    'tab_purchases' => 'Satın Almalar',
    'tab_about' => 'Hakkımızda',
    'about_title' => 'FlowDS Hakkında',
    'about_tagline' => 'Kiralık sunucu trafik yönetimi, WHMCS’ye bağlı',
    'about_card1_title' => 'Canlı Trafik İzleme',
    'about_card1_body' => 'Kiralık sunucu trafiği, hiçbir yuvarlama yapılmadan bayt bayt tam olarak ' .
        'ölçülür ve WHMCS’de canlı gösterilir.',
    'about_card2_title' => 'Asla Durmayan Sayım',
    'about_card2_body' => 'Kullanım veritabanında güvenle birikmeye devam eder; böylece bir boşluk ' .
        'veya silinen bir ham dosya, bir müşterinin sayacını asla kaybettirmez.',
    'about_card3_title' => 'Tam WHMCS Entegrasyonu',
    'about_card3_body' => 'Kontrol paneli, müşteriler, hizmetler, trafik satın almaları, uyarılar ' .
        've ürün kurulumu, Farsça ve İngilizce olarak.',
    'about_foot' => 'Tam trafik hesabı için yapıldı: her bayt sayılır, her müşteri sayacı güvende.',
    'about_credit' => '❤️ ile Reza Karimi tarafından tasarlandı ve geliştirildi',
    'tab_help' => 'Yardım',
    'card_active_services' => 'Aktif Hizmetler',
    'card_purchased' => 'Satın Alınan Trafik',
    'card_used' => 'Kullanılan Trafik',
    'card_total_customers' => 'Toplam Müşteri',
    'card_total_services' => 'Toplam Hizmet',
    'card_pending_queue' => 'Kuyrukta Bekleyen',
    'chart_title' => 'Satın Alınan ve Kullanılan Trafik Grafiği',
    'col_customer' => 'Müşteri',
    'col_name' => 'Ad',
    'col_services' => 'Hizmetler',
    'col_actions' => 'İşlemler',
    'col_service' => 'Hizmet',
    'col_server' => 'Sunucu',
    'col_status' => 'Durum',
    'col_used' => 'Kullanılan',
    'col_remaining' => 'Kalan',
    'col_percent' => 'Kullanım Yüzdesi',
    'col_date' => 'Tarih',
    'col_amount' => 'Miktar',
    'col_state' => 'Uygulama Durumu',
    'col_product' => 'Ürün',
    'btn_view' => 'Görüntüle',
    'btn_client_profile' => 'Müşteri Profili',
    'btn_view_service' => 'Hizmeti Görüntüle',
    'btn_add_fields' => 'Özel Alanları Ekle',
    'btn_refresh_options' => 'Seçenekleri Yenile',
    'btn_process_queue' => 'Kuyruğu İşle',
    'btn_save' => 'Kaydet',
    'btn_cancel' => 'İptal',
    'btn_close' => 'Kapat',
    'btn_search' => 'Ara',
    'btn_filter' => 'Filtrele',
    'btn_reset' => 'Sıfırla',
    'btn_retry' => 'Yeniden Dene',
    'settings_api_status' => 'API Bağlantı Durumu',
    'settings_connected' => 'Bağlı',
    'settings_not_connected' => 'Bağlı Değil',
    'settings_base_url' => 'API Temel URL’si',
    'settings_refresh' => 'Yenile',
    'settings_group' => 'Ürün Grubu',
    'settings_products' => 'Ürünler',
    'settings_queue' => 'İşleme Kuyruğu',
    'settings_api_key' => 'API Anahtarı',
    'settings_select_group' => 'Bir ürün grubu seçin',
    'settings_select_products' => 'Ürünleri seçin',
    'settings_refresh_interval' => 'Otomatik Yenileme Aralığı',
    'settings_queue_status' => 'Kuyruk Durumu',
    'settings_phone_field' => 'Cep Telefonu Alanı',
    'settings_phone_field_note' => 'Müşteri FlowDS’de oluşturulurken müşteri telefon numarası bu alandan ' .
        'okunur: varsayılan alan veya müşteri özel alanlarından biri.',
    'phone_field_default' => 'Varsayılan Cep Telefonu Alanı',
    'filter_applied' => 'Uygulandı',
    'filter_not_applied' => 'Uygulanmadı',
    'filter_oldest' => 'Önce En Eski',
    'filter_newest' => 'Önce En Yeni',
    'filter_all' => 'Tümü',
    'filter_search_placeholder' => 'Ara…',
    'state_applied' => 'Uygulandı',
    'state_pending' => 'Bekliyor',
    'state_processing' => 'İşleniyor',
    'state_done' => 'Tamamlandı',
    'state_failed' => 'Başarısız',
    'status_active' => 'Aktif',
    'status_suspended' => 'Askıya Alındı',
    'status_terminated' => 'Sonlandırıldı',
    'status_pending' => 'Bekliyor',
    'status_cancelled' => 'İptal Edildi',
    'help_title' => 'Kurulum ve Kullanım Kılavuzu',
    'help_install_title' => 'Adım 1 — Dosyaları kurun',
    'help_install_body' => '1) Sürüm zip dosyasını, klasör yapısını aynen koruyarak WHMCS kök ' .
        'dizininize çıkarın. 2) Bu, modules/ altındaki üç modülü (FlowDS eklenti ' .
        'modülü ile FlowDS ve FlowDS Traffic Addon sunucu modülleri) ve ' .
        'includes/hooks/flowds.php hooks dosyasını kurar. Hook’lar orada bulunur ' .
        'çünkü bazı WHMCS kurulumları bir modül klasörünün içine yerleştirilen ' .
        'hook’ları yok sayar — bu dosyayı taşımayın veya yeniden adlandırmayın. ' .
        '3) Eski bir kopyadan yükseltiyorsanız: modules/addons/flowds/hooks.php ' .
        'hâlâ varsa, hook’ların iki kez kaydedilmemesi için onu silin.',
    'help_activation_title' => 'Adım 2 — Eklenti modülünü etkinleştirin ve FlowDS’ye bağlanın',
    'help_activation_body' => '1) WHMCS yönetiminde Yapılandırma, Sistem Ayarları, Eklenti Modülleri ' .
        'bölümüne gidin. 2) FlowDS’yi etkinleştirin, ardından Yapılandır’a ' .
        'tıklayın. 3) API temel URL’sini (örneğin ' .
        'https://panel.example.com/api/v1/), FlowDS panelinizdeki API anahtarını, ' .
        'dakika cinsinden yönetici yenileme aralığını (varsayılan 2) ve modül ' .
        'dilini (Farsça veya İngilizce) girin. 4) Bu modülü açabilecek yönetici ' .
        'rollerini atayın. 5) Kaydedin. API anahtarı eklenti modülü ayarlarında ' .
        'saklanır ve yönetim panelinde, müşteri alanında veya günlüklerde asla ' .
        'gösterilmez.',
    'help_settings_check_title' => 'Adım 3 — Bağlantıyı ve telefon alanını kontrol edin (Ayarlar sekmesi)',
    'help_settings_check_body' => '1) Eklentiler, FlowDS, Ayarlar sekmesini açın. 2) API Bağlantı Durumu ' .
        'kutusu, temel URL’niz, API anahtarı durumu, yenileme aralığı ve dil ile ' .
        'birlikte Bağlı göstermelidir. Bağlı Değil gösteriyorsa önce Adım 2’deki ' .
        'temel URL’yi veya API anahtarını düzeltin — bu yeşil olana kadar başka ' .
        'hiçbir şey çalışmaz. 3) Cep Telefonu Alanı kutusunda, FlowDS’de bir ' .
        'müşteri oluşturulurken müşteri telefon numarasının nereden okunacağını ' .
        'seçin: varsayılan cep telefonu alanı veya müşteri özel alanlarından ' .
        'biri. Seçim hemen kaydedilir.',
    'help_fields_title' => 'Adım 4 — Ürün grubu ve dokuz hizmet alanı',
    'help_fields_body' => '1) Yine Ayarlar sekmesinde, Ürünler kutusunda kiralık sunucu ürün ' .
        'grubunuzu seçin. Ürünleri, özel alan durumlarıyla birlikte listelenir. ' .
        '2) Her ürün için Alanları ekle’ye tıklayın. Bu, bir hizmetin ihtiyaç ' .
        'duyduğu yalnızca yöneticiye açık dokuz alanı oluşturur: Sunucu Adı, ' .
        'Arayüz Türü, Arayüz Adı, Bant Genişliği Mbps, Aylık Trafik GB, Trafik ' .
        'Hesabı, Cihaz, İzleyici ve IP Adresleri. 3) Bunu gruptaki her ürün için ' .
        've yeni bir kiralık sunucu ürünü oluşturduğunuzda tekrarlayın. Her ' .
        'ürünün yanındaki rozet, alanlarının var olup olmadığını gösterir. ' .
        'Alanları ekle ve Cihazları/izleyicileri yenile düğmeleri yalnızca Modül ' .
        'Ayarları modülü zaten FlowDS olan ürünler için etkinleştirilir (Adım 6); ' .
        'diğer tüm ürünlerde bir bildirimle devre dışı kalırlar, çünkü bir ' .
        'yöneticinin önce o ürünün Modül Ayarları’nda FlowDS modülünü seçmesi ' .
        'gerekir.',
    'help_refresh_title' => 'Adım 5 — Cihaz ve izleyici seçeneklerini yenileyin',
    'help_refresh_body' => 'Her hizmetteki Cihaz ve İzleyici açılır listeleri FlowDS API’sinden ' .
        'doldurulur. FlowDS’de bir cihaz veya izleyici eklendiğinde veya yeniden ' .
        'adlandırıldığında: 1) Eklentiler, FlowDS, Ayarlar’ı açın, ürün grubunu ' .
        'seçin. 2) Tüm ürünleri bir kerede güncellemek için grubun tamamı için ' .
        'Cihazları/izleyicileri yenile’ye tıklayın veya tek bir ürün satırındaki ' .
        'Cihazları/izleyicileri yenile düğmesini kullanın. 3) Yeni seçenekler ' .
        'daha sonra o ürünün hizmetlerinin Cihaz ve İzleyici alanlarında görünür. ' .
        'Seçenekler yalnızca bu düğmeyle yenilenir, canlı olarak değil.',
    'help_product_module_title' => 'Adım 6 — Ürün modülü ayarları (manuel kurulum)',
    'help_product_module_body' => 'Her kiralık sunucu ürünü için: 1) Ürünü düzenleyin ve Modül Ayarları ' .
        'sekmesini açın. 2) Modülü FlowDS olarak ayarlayın. 3) Otomatik kurulumu ' .
        'Bu ürünü otomatik olarak kurma olarak ayarlayın. Bu gereklidir: her yeni ' .
        'hizmet, bir yönetici dokuz alanını doldurup Oluştur’a tıklayana kadar ' .
        'Bekliyor durumunda kalmalıdır (Adım 9), böylece FlowDS’de boş veya ' .
        'yanlış değerlerle hiçbir hizmet oluşturulmaz. 4) Ürünü kaydedin.',
    'help_traffic_addon_title' => 'Adım 7 — Trafik eklentisini oluşturun ve miktarını ayarlayın',
    'help_traffic_addon_body' => '1) Yapılandırma, Ürün Eklentileri’ne gidin ve yeni bir eklenti ' .
        'oluşturun. 2) Türünü Bağımsız Ürün ve fiyatlandırma/ödeme türünü Tek ' .
        'Seferlik olarak ayarlayın. Tek seferlik bir eklenti yenilenemez ve ' .
        'sonraki vade tarihi yoktur. 3) Uygulanabilir Ürünler’i yalnızca kiralık ' .
        'sunucu ürünlerinize ayarlayın. 4) Eklenti ürününün Modül Ayarları ' .
        'sekmesini açın, modülü FlowDS Traffic Addon olarak ayarlayın ve Trafik ' .
        'Miktarı (GB) alanına bu eklentinin bir satın alımının gigabayt cinsinden ' .
        'ne kadar trafik eklediğini pozitif bir sayı olarak girin (ondalıklara ' .
        'izin verilir, örneğin 500 veya 1.5). Bu alan, miktarın ayarlandığı tek ' .
        'yerdir — eklentinin özel alanı yoktur, bu yüzden bir tane oluşturmayın. ' .
        'Satın alınan miktar bu miktarı çarpar. 5) Eklenti etkinleştirmesini ' .
        'ödemeden sonra otomatik olarak ayarlayın; böylece ödenen bir satın alma ' .
        'hemen etkinleştirilir ve asla manuel onay beklemez. 6) Kaydedin. ' .
        'Sattığınız her trafik paketi için bunu tekrarlayın (örneğin 500 GB ve 2 ' .
        'TB eklentileri — 2 TB olan için 2000 girin, miktarlar her zaman GB ' .
        'cinsinden girilir; görüntülenen değerler otomatik ölçeklenir, böylece ' .
        '3000 GB, 3 TB olarak gösterilir), her biri kendi Modül Ayarları ' .
        'sekmesinde kendi miktarıyla. Bir trafik eklentisi yalnızca Aktif bir ' .
        'hizmet için satın alınabilir; ödeme, etkinleştirme ve kuyruğun tümü bunu ' .
        'uygular. 7) Her trafik satın alımı, WHMCS eklenti siparişine bağlı sabit ' .
        'bir idempotency anahtarı taşır ve her teslimat denemesinde aynı anahtar ' .
        'gönderilir: FlowDS trafiği zaten uyguladıktan sonra bir istek zaman ' .
        'aşımına uğrarsa, yeniden deneme aynı satın alma olarak tanınır ve trafik ' .
        'asla iki kez eklenmez.',
    'help_cron_title' => 'Adım 8 — WHMCS cron (her 5 dakika) ve satın alma kuyruğu',
    'help_cron_body' => '1) WHMCS sistem cron’unun her 5 dakikada bir çalıştığından emin olun ' .
        '(Yapılandırma, Sistem Ayarları, Otomasyon Ayarları cron komutunu ' .
        'gösterir; henüz çalışmıyorsa sunucuda zamanlayın). 2) Ödenen trafik ' .
        'satın almaları ödeme sırasında FlowDS’ye gönderilmez: bir kuyruğa ' .
        'girerler ve cron bunları tek tek teslim eder, böylece FlowDS API’si asla ' .
        'aşırı yüklenmez. 3) Ayarlar sekmesinde İşleme Kuyruğu kutusu bekleyen, ' .
        'işlenen, tamamlanan ve başarısız sayılarını ve son işlenme zamanını ' .
        'gösterir. 4) Bekleyen satın almaları hemen teslim etmek için o kutudaki ' .
        'Kuyruğu İşle’ye tıklayın. 5) Satın Almalar sekmesi her trafik satın ' .
        'alımını ve uygulanıp uygulanmadığını listeler.',
    'help_lifecycle_title' => 'Adım 9 — Hizmet yaşam döngüsü: Bekliyor, Oluştur, yenile, askıya al, ' .
        'sonlandır',
    'help_lifecycle_body' => '1) Bir müşteri kiralık sunucu sipariş ettiğinde hizmet Bekliyor ' .
        'durumunda kalır (Adım 6). 2) Hizmeti WHMCS yönetiminde açın ve dokuz ' .
        'alanın tümünü doldurun: Sunucu Adı, Arayüz Türü, Arayüz Adı, Bant ' .
        'Genişliği Mbps, Aylık Trafik GB, Trafik Hesabı, Cihaz, İzleyici ve IP ' .
        'Adresleri. 3) Oluştur’a tıklayın. Müşteri önce FlowDS’de kontrol edilir ' .
        've eksik olduğunda otomatik olarak oluşturulur (telefon numarası Adım ' .
        '3’te seçilen alandan gelir); ardından hizmet oluşturulur. Müşteri kodu ' .
        'WHMCS kullanıcı kimliğidir ve hizmet kodu WHMCS hizmet kimliğidir — önek ' .
        'yok. 4) Yenileme, WHMCS kayıt ve sonraki vade tarihlerini izler; trafik ' .
        'sıfırlama modu her ürün için Modül Ayarları’nda seçilir (faturalandırma, ' .
        'Celali aylık veya yok). 5) Askıya Al hizmeti FlowDS’de engeller, Askıyı ' .
        'Kaldır engeli kaldırır ve Sonlandır hizmeti FlowDS’de bitirir.',
    'help_client_title' => 'Adım 10 — Müşteri alanı ve günlük kullanım',
    'help_client_body' => 'Müşteri alanında müşteri, hizmetinin satın alınan, kullanılan ve kalan ' .
        'trafiğini, bir kullanım grafiğini ve trafik satın almalarını görür ve ' .
        'aynı hizmet için bir trafik eklentisi satın alabilir (yalnızca Aktif ' .
        'hizmetler). Yönetici modülünde Kontrol Paneli genel istatistikleri ve ' .
        'trafik grafiğini gösterir, Müşteriler sekmesi yalnızca hem WHMCS’de hem ' .
        'de FlowDS’de bulunan müşterileri listeler, Hizmetler sekmesi benzer ' .
        'şekilde yalnızca hem WHMCS’de hem de FlowDS’de bulunan hizmetleri ' .
        'listeler ve hizmet başına kullanım ile kalan trafiği gösterir, Satın ' .
        'Almalar ise her trafik satın alımını ve uygulama durumunu izler. ' .
        'Yönetici sekmeleri Adım 2’de ayarlanan aralıkta otomatik olarak ' .
        'yenilenir. Bir yönetici WHMCS’de bir hizmetin sonraki vade tarihini ' .
        '(nextduedate) düzenlediğinde, FlowDS’deki dönem bitiş tarihi (ends_at) ' .
        'aynı anda düzeltilir, böylece iki taraf her zaman uyuşur; senkronizasyon ' .
        'otomatiktir ve bir FlowDS hatası yalnızca WHMCS etkinlik günlüğüne ' .
        'yazılır, hizmet kaydını asla bozmaz.',
    'help_calc_title' => 'Trafik nasıl hesaplanır',
    'help_calc_body' => 'Sayım ham baytlara dayanır ve asla yuvarlanmaz: cihazın bildirdiği her ' .
        'bayt tam olarak olduğu gibi eklenir. Birimler ondalıktır ve sayı ' .
        'birimden önce gösterilir, örneğin 100 GB ve 3 TB; burada 1000 GB, 1 ' .
        'TB’ye eşittir. Bir hizmetin toplam hakkı, aylık kotası artı satın alınan ' .
        'herhangi bir trafik eklentisi miktarıdır. Kalan trafik, toplam hak eksi ' .
        'kullanılan trafiktir. Tüm sayım ve hesaplama FlowDS içinde gerçekleşir; ' .
        'bu modül yalnızca FlowDS’nin bildirdiği sayıları gösterir ve bunları ' .
        'asla yeniden hesaplamaz veya yuvarlamaz.',
    'help_troubleshooting_title' => 'Sorun giderme',
    'help_troubleshooting_body' => 'API bağlı değil: temel URL’yi (/api/v1/ ile bitmelidir), API anahtarını ' .
        've izinlerini kontrol edin, ardından Ayarlar sekmesi durum kutusunu ' .
        'yeniden kontrol edin. Bir üründe alanlar eksik: Ayarlar sekmesinde ürün ' .
        'grubunu seçin ve o ürün için Alanları ekle’ye tıklayın (Adım 4); o düğme ' .
        'devre dışıysa FlowDS modülü ürün için henüz seçilmemiştir — önce ürün ' .
        'Modül Ayarları’nda seçin (Adım 6). Cihaz veya İzleyici listesi boş: ' .
        'bağlantının yeşil olduğunu doğrulayın, ardından grup için ' .
        'Cihazları/izleyicileri yenile’ye tıklayın (Adım 5); boş kalırsa cihaz ' .
        'veya izleyici henüz FlowDS’de yoktur. Trafik satın alımı uygulanmadı: ' .
        'satın alımı Satın Almalar sekmesinde ve kuyruk sayılarını Ayarlar ' .
        'sekmesinde kontrol edin, WHMCS cron’unun her 5 dakikada bir çalıştığını ' .
        'doğrulayın ve şimdi teslim etmek için Kuyruğu İşle’ye tıklayın; ayrıca ' .
        'eklenti ürününün Modül Ayarları Trafik Miktarı (GB) alanının ' .
        'doldurulduğunu doğrulayın (Adım 7) — bu olmadan satın alma kuyruğa ' .
        'alınamaz. Ana hizmet aktif değil: trafik yalnızca Aktif bir hizmet için ' .
        'satın alınabilir, bu yüzden önce hizmeti etkinleştirin veya askısını ' .
        'kaldırın, ardından müşterinin yeniden satın almasına izin verin.',
    'msg_error' => 'Bir hata oluştu. Lütfen tekrar deneyin.',
    'msg_success' => 'İşlem başarıyla tamamlandı.',
    'msg_api_error' => 'FlowDS yanıtı geçersiz.',
    'msg_api_unreachable' => 'FlowDS’ye bağlanılamadı. Temel URL’yi ve API anahtarını kontrol edin.',
    'msg_no_products' => 'Bu grup için ürün bulunamadı.',
    'msg_fields_added' => 'Özel alanlar başarıyla eklendi.',
    'fields_exist' => 'Alanlar eklendi',
    'fields_missing' => 'Henüz alan yok',
    'msg_fields_exist' => 'Bu ürün için özel alanlar zaten var.',
    'msg_options_refreshed' => 'Seçenekler başarıyla yenilendi.',
    'msg_options_empty' => 'Uyarı: API hiçbir cihaz veya izleyici döndürmedi, bu yüzden o açılır ' .
        'liste boş kalıyor. API anahtarı izinlerini (cihaz/izleyici okuma) ve ' .
        'cihazların/izleyicilerin FlowDS’de var olduğunu kontrol edin.',
    'msg_invalid_token' => 'Geçersiz güvenlik anahtarı. Modül sayfasını yeniden yükleyin ve tekrar deneyin.',
    'msg_queue_processed' => 'Kuyruk başarıyla işlendi.',
    'msg_settings_saved' => 'Ayarlar başarıyla kaydedildi.',
    'msg_module_not_selected' => 'FlowDS modülü bu ürün için henüz seçilmedi; bir yöneticinin önce ürün ' .
        'Modül Ayarları’nda FlowDS modülünü seçmesi gerekir.',
    'msg_phone_field_saved' => 'Telefon alanı seçimi kaydedildi.',
    'msg_invalid_request' => 'İstek geçersiz.',
    'msg_permission_denied' => 'Bu işlemi gerçekleştirme izniniz yok.',
    'msg_loading_error' => 'Veriler yüklenemedi.',
    'btn_save' => 'Kaydet',
    'unit_b' => 'bayt',
    'unit_kb' => 'kilobayt',
    'unit_mb' => 'megabayt',
    'unit_gb' => 'gigabayt',
    'unit_tb' => 'terabayt',
    'unit_pb' => 'petabayt',
    'loading' => 'Yükleniyor…',
    'no_data' => 'Görüntülenecek veri yok.',
    'last_refresh' => 'Son Yenileme',
    'refresh_every' => 'Otomatik olarak her',
    'minutes' => 'dakikada bir yenilenir',
    'pager_prev' => 'Önceki',
    'pager_next' => 'Sonraki',
    'pager_per_page' => 'Sayfa başına satır',
    'pager_all' => 'Tümü',
    'pager_showing' => '{total} kayıttan {from}–{to} arası gösteriliyor',
    'total' => 'Toplam',

    'export_excel' => 'Excel\'e Aktar',
    'export_pdf' => 'PDF\'e Aktar',
    'filter_date_from' => 'Başlangıç tarihi',
    'filter_date_to' => 'Bitiş tarihi',
    'calendar_month' => 'Ay',
    'calendar_year' => 'Yıl',
    'filter_customer' => 'Müşteri',
    'filter_service' => 'Hizmet',
    'filter_all_customers' => 'Tüm müşteriler',
    'filter_all_services' => 'Tüm hizmetler',
    'filter_apply' => 'Filtreyi uygula',
    'filter_clear' => 'Temizle',
    'col_email' => 'Müşteri e-postası',
    'col_price' => 'Tutar',
    'col_purchase_datetime' => 'Trafik satın alma tarih ve saati',
    'col_traffic_amount' => 'Satın alınan trafik miktarı',
    'report_title' => 'Trafik Satın Alma Raporu',
    'report_generated' => 'Raporun hazırlanma tarihi',
    'report_period' => 'Rapor dönemi',
    'report_total_rows' => 'Satın alma sayısı',
    'report_total_traffic' => 'Toplam satın alınan trafik',
    'report_total_amount' => 'Toplam tutar',
    'help_purchases_title' => 'Satın Almalar sekmesi: filtreler ve Excel/PDF dışa aktarma',
    'help_purchases_body' => 'Satın Almalar sekmesinde trafik satın almalarını Celali takviminde başlangıç ve bitiş ' .
        'tarihine göre, ayrıca açılır listelerden müşteri ve hizmete göre filtreleyebilirsiniz. Listeyi daraltmak ' .
        'için filtreyi uygulayın, her şeyi yeniden göstermek için temizleyin. Excel ve PDF dışa aktarımları ' .
        'müşterinin adını ve e-postasını, hizmeti, trafik satın alma tarih ve saatini, satın alınan trafik miktarını ' .
        've tutarı içerir. Dışa aktarım, seçtiğiniz filtreleri ve modülün geçerli dilini izler. Farsça ve Arapça ' .
        'dışa aktarım sağdan sola ve Farsça yazı tipiyle yapılır; diğer tüm diller soldan sağadır.',
    'help_language_title' => 'Dil ve görüntüleme yönü',
    'help_language_body' => 'Modülün içinde dil ayarı yoktur. Yönetim alanında dil WHMCS yöneticisinin dilinden, ' .
        'müşteri alanında ise müşterinin dilinden alınır. Tüm WHMCS dillerinin çevirileri, modülün lang/ klasöründe ' .
        'dosyalar hâlinde birlikte verilir. Farsça, Arapça ve İbranice sağdan sola; diğer diller soldan sağa ' .
        'görüntülenir. Excel ve PDF dışa aktarımları geçerli dili izler.',
    'page_title' => 'FlowDS Yönetimi',
    'filter_sort' => 'Sıralama',
    'col_id' => 'ID',
    'language_name' => 'Türkçe',
    'settings_language' => 'Modül dili',
    'btn_view_services' => 'Hizmetleri Görüntüle',
    'report_customer_services' => 'Müşterinin Aktif Hizmetleri',
    'filter_all_statuses' => 'Tüm Durumlar',
    'filter_all_devices' => 'Tüm Cihazlar',
    'col_service_code' => 'Hizmet Kodu',
);
