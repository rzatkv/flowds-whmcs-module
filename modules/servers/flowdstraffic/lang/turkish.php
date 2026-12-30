<?php
/**
 * FlowDS Traffic Addon — Turkish language strings.
 */

if (!defined('WHMCS')) {
    die('Bu dosyaya doğrudan erişilemez');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Trafik Eklentisi',
    'description' => 'Aktif bir FlowDS hizmeti için tek seferlik trafik satın alımı. Satın ' .
        'alınan trafik kuyruğa alınır ve FlowDS cron kuyruğu tarafından ' .
        'uygulanır; ödeme sırasında asla doğrudan uygulanmaz.',
    'config_traffic_amount' => 'Trafik Miktarı (GB)',
    'config_traffic_amount_description' => 'Pozitif bir sayı girin (ondalıklara izin verilir, örneğin 500 veya 1.5). ' .
        'Bu eklentinin bir satın alımının gigabayt cinsinden ne kadar trafik ' .
        'eklediği; satın alınan miktar bunu çarpar. Bu eklentinin fiyatlandırma ' .
        'türünü Tek Seferlik ve etkinleştirmesini ödemeden sonra otomatik olarak ' .
        'ayarlayın: tek seferlik bir eklenti yenilenemez, sonraki vade tarihi ' .
        'yoktur ve bu modül onu asla yenilemez. Trafik yalnızca Aktif bir hizmet ' .
        'için satın alınabilir.',
    'error_addon_not_found' => 'FlowDS trafik eklentisi örneği bulunamadı.',
    'error_parent_not_found' => 'Bu trafik eklentisinin ana hizmeti bulunamadı.',
    'error_parent_not_active' => 'Trafik yalnızca aktif bir hizmet için satın alınabilir. Ana hizmet aktif ' .
        'değil.',
    'error_user_not_found' => 'Bu trafik eklentisinin sahibi belirlenemedi.',
    'error_invalid_traffic_amount' => 'Bu eklenti için trafik miktarı ayarlanmadı. Eklenti ürününü açın, Modül ' .
        'Ayarları sekmesine gidin, Trafik Miktarı (GB) değerini girin, kaydedin ' .
        've tekrar deneyin.',
    'error_invalid_quantity' => 'Bu trafik eklentisinin miktarı pozitif bir sayı değil.',
    'error_enqueue_failed' => 'Trafik satın alımı kuyruğa alınamadı. Lütfen FlowDS eklenti modülü ' .
        'ayarlarını kontrol edin ve tekrar deneyin.',
    'error_generic' => 'Trafik satın alımı işlenemedi.',
    'client_title' => 'Satın alınan trafik',
    'client_amount' => 'Trafik miktarı',
    'client_gigabytes' => 'gigabayt',
    'unit_b' => 'bayt',
    'unit_kb' => 'kilobayt',
    'unit_mb' => 'megabayt',
    'unit_gb' => 'gigabayt',
    'unit_tb' => 'terabayt',
    'unit_pb' => 'petabayt',
    'client_status' => 'Durum',
    'client_status_queued' => 'Kuyrukta — yakında uygulanacak',
    'client_status_processing' => 'Uygulanıyor',
    'client_status_applied' => 'Hizmetinize uygulandı',
    'client_status_failed' => 'Uygulama başarısız — lütfen destekle iletişime geçin',
    'client_status_cancelled' => 'İptal Edildi',
    'client_status_unknown' => 'Onay bekliyor',
    'client_no_record' => 'Bu satın alma için henüz trafik uygulama kaydı bulunamadı.',
    'client_note' => 'Bu tek seferlik bir trafik satın alımıdır. Otomatik olarak yenilenmez; ' .
        'daha fazla trafiğe ihtiyacınız olduğunda yeni bir trafik eklentisi satın ' .
        'alın.',
    'cart_error_parent_not_active' => 'Trafik eklentileri yalnızca aktif bir hizmet için satın alınabilir.',
    'terminate_cancelled_note' => 'Trafik uygulanmadan önce trafik eklentisi sonlandırmasıyla iptal edildi.',
];
