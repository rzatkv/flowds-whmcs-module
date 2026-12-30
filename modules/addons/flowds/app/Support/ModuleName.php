<?php
/**
 * FlowDS WHMCS module — module name in every WHMCS language.
 * The Addons menu, sidebar, module list and page title all show
 * the name in the viewing admin's selected WHMCS language.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class ModuleName
{
    private const NAMES = [
        'arabic' => 'إدارة تدفق حركة مرور الخوادم المخصصة',
        'azerbaijani' => 'Xüsusi Server Trafik Axınının İdarə Edilməsi',
        'catalan' => 'Gestió del flux de trànsit de servidors dedicats',
        'chinese' => '专用服务器流量管理',
        'croatian' => 'Upravljanje protokom prometa namjenskih poslužitelja',
        'czech' => 'Správa toku provozu dedikovaných serverů',
        'danish' => 'Styring af trafikflow til dedikerede servere',
        'dutch' => 'Beheer van verkeersstroom voor dedicated servers',
        'english' => 'Dedicated Server Traffic Flow Management',
        'estonian' => 'Pühendatud serverite liiklusvoo haldus',
        'farsi' => 'مدیریت جریان ترافیک سرورهای اختصاصی',
        'french' => 'Gestion du flux de trafic des serveurs dédiés',
        'german' => 'Verwaltung des Datenverkehrs dedizierter Server',
        'hebrew' => 'ניהול זرימת התנועה של שרתים ייעודיים',
        'hungarian' => 'Dedikált szerverek forgalomáramlásának kezelése',
        'italian' => 'Gestione del flusso di traffico dei server dedicati',
        'macedonian' => 'Управување со протокот на сообраќај на наменски сервери',
        'norwegian' => 'Administrasjon av trafikkflyt for dedikerte servere',
        'persian' => 'مدیریت جریان ترافیک سرورهای اختصاصی',
        'portugues' => 'Gestão do fluxo de tráfego de servidores dedicados',
        'portugues-br' => 'Gerenciamento do fluxo de tráfego de servidores dedicados',
        'portuguese-br' => 'Gerenciamento do fluxo de tráfego de servidores dedicados',
        'portuguese-pt' => 'Gestão do fluxo de tráfego de servidores dedicados',
        'romanian' => 'Gestionarea fluxului de trafic al serverelor dedicate',
        'russian' => 'Управление потоком трафика выделенных серверов',
        'spanish' => 'Gestión del flujo de tráfico de servidores dedicados',
        'swedish' => 'Hantering av trafikflöde för dedikerade servrar',
        'turkish' => 'Özel Sunucu Trafik Akışı Yönetimi',
        'ukranian' => 'Управління потоком трафіку виділених серверів',
    ];

    public static function forLanguage(string $language): string
    {
        $language = strtolower(trim($language));
        if ($language === 'fa') {
            $language = 'farsi';
        }
        return self::NAMES[$language]
            ?? self::NAMES['english'];
    }
}
