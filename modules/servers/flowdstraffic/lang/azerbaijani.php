<?php
/**
 * FlowDS Traffic Addon — Azerbaijani language strings.
 */

if (!defined('WHMCS')) {
    die('Bu fayla birbaşa giriş mümkün deyil');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Trafik Əlavəsi',
    'description' => 'Aktiv FlowDS xidməti üçün birdəfəlik trafik alışı. Alınmış trafik ' .
        'növbəyə qoyulur və FlowDS cron növbəsi tərəfindən tətbiq edilir; ödəniş ' .
        'zamanı heç vaxt birbaşa tətbiq edilmir.',
    'config_traffic_amount' => 'Trafik Miqdarı (GB)',
    'config_traffic_amount_description' => 'Müsbət ədəd daxil edin (onluqlara icazə verilir, məsələn 500 və ya 1.5). ' .
        'Bu əlavənin bir alışının giqabaytla nə qədər trafik əlavə etdiyi; ' .
        'alınmış kəmiyyət onu vurur. Bu əlavənin qiymət növünü Birdəfəlik və ' .
        'aktivləşdirilməsini ödənişdən sonra avtomatik olaraq təyin edin: ' .
        'birdəfəlik əlavə yenilənə bilməz, növbəti ödəmə tarixi yoxdur və bu ' .
        'modul onu heç vaxt yeniləmir. Trafik yalnız Aktiv xidmət üçün alına ' .
        'bilər.',
    'error_addon_not_found' => 'FlowDS trafik əlavəsi nüsxəsi tapılmadı.',
    'error_parent_not_found' => 'Bu trafik əlavəsinin ana xidməti tapılmadı.',
    'error_parent_not_active' => 'Trafik yalnız aktiv xidmət üçün alına bilər. Ana xidmət aktiv deyil.',
    'error_user_not_found' => 'Bu trafik əlavəsinin sahibini müəyyən etmək mümkün olmadı.',
    'error_invalid_traffic_amount' => 'Bu əlavə üçün trafik miqdarı təyin edilməyib. Əlavə məhsulunu açın, ' .
        'Modul Parametrləri tabına keçin, Trafik Miqdarı (GB) dəyərini daxil ' .
        'edin, yadda saxlayın və yenidən cəhd edin.',
    'error_invalid_quantity' => 'Bu trafik əlavəsinin kəmiyyəti müsbət ədəd deyil.',
    'error_enqueue_failed' => 'Trafik alışını növbəyə qoymaq mümkün olmadı. Zəhmət olmasa FlowDS əlavə ' .
        'modulu parametrlərini yoxlayın və yenidən cəhd edin.',
    'error_generic' => 'Trafik alışını emal etmək mümkün olmadı.',
    'client_title' => 'Alınmış trafik',
    'client_amount' => 'Trafik miqdarı',
    'client_gigabytes' => 'giqabayt',
    'unit_b' => 'bayt',
    'unit_kb' => 'kilobayt',
    'unit_mb' => 'meqabayt',
    'unit_gb' => 'giqabayt',
    'unit_tb' => 'terabayt',
    'unit_pb' => 'petabayt',
    'client_status' => 'Status',
    'client_status_queued' => 'Növbədədir — tezliklə tətbiq ediləcək',
    'client_status_processing' => 'Tətbiq olunur',
    'client_status_applied' => 'Xidmətinizə tətbiq edildi',
    'client_status_failed' => 'Tətbiq uğursuz oldu — zəhmət olmasa dəstəklə əlaqə saxlayın',
    'client_status_cancelled' => 'Ləğv edilib',
    'client_status_unknown' => 'Təsdiq gözləyir',
    'client_no_record' => 'Bu alış üçün hələ trafik tətbiqi qeydi tapılmadı.',
    'client_note' => 'Bu birdəfəlik trafik alışıdır. Avtomatik yenilənmir; daha çox trafikə ' .
        'ehtiyacınız olduqda yeni trafik əlavəsi alın.',
    'cart_error_parent_not_active' => 'Trafik əlavələri yalnız aktiv xidmət üçün alına bilər.',
    'terminate_cancelled_note' => 'Trafik tətbiq edilməzdən əvvəl trafik əlavəsinin bitirilməsi ilə ləğv ' .
        'edildi.',
];
