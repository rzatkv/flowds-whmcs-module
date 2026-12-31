<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Verwaltung des Datenverkehrs dedizierter Server',

    'tab_dashboard' => 'Dashboard',
    'tab_customers' => 'Kunden',
    'tab_services' => 'Dienste',
    'tab_settings' => 'Einstellungen',
    'tab_purchases' => 'Käufe',
    'tab_about' => 'Über uns',
    'about_title' => 'Über FlowDS',
    'about_tagline' => 'Traffic-Verwaltung für dedizierte Server, mit WHMCS verbunden',
    'about_card1_title' => 'Live-Traffic-Überwachung',
    'about_card1_body' => 'Der Traffic dedizierter Server wird exakt gemessen, Byte für Byte, ' .
        'ohne Rundung, und live in WHMCS angezeigt.',
    'about_card2_title' => 'Immer am Zählen',
    'about_card2_body' => 'Der Verbrauch sammelt sich weiterhin sicher in der Datenbank, sodass eine Lücke ' .
        'oder eine gelöschte Rohdatei niemals einen Kundenzähler verloren gehen lässt.',
    'about_card3_title' => 'Vollständige WHMCS-Integration',
    'about_card3_body' => 'Dashboard, Kunden, Dienste, Traffic-Käufe, Warnungen und ' .
        'Produkteinrichtung, auf Persisch und Englisch.',
    'about_foot' => 'Gebaut für exakte Traffic-Abrechnung: jedes Byte gezählt, jeder ' .
        'Kundenzähler sicher.',
    'about_credit' => 'Entworfen und entwickelt mit ❤️ von Reza Karimi',
    'tab_help' => 'Hilfe',

    'card_active_services' => 'Aktive Dienste',
    'card_purchased' => 'Gekaufter Traffic',
    'card_used' => 'Verbrauchter Traffic',
    'card_total_customers' => 'Kunden gesamt',
    'card_total_services' => 'Dienste gesamt',
    'card_pending_queue' => 'Ausstehend in der Warteschlange',

    'chart_title' => 'Diagramm: gekaufter und verbrauchter Traffic',

    'col_customer' => 'Kunde',
    'col_name' => 'Name',
    'col_services' => 'Dienste',
    'col_actions' => 'Aktionen',
    'col_service' => 'Dienst',
    'col_server' => 'Server',
    'col_status' => 'Status',
    'col_used' => 'Verbraucht',
    'col_remaining' => 'Verbleibend',
    'col_percent' => 'Verbrauchsprozent',
    'col_date' => 'Datum',
    'col_amount' => 'Menge',
    'col_state' => 'Anwendungsstatus',
    'col_product' => 'Produkt',

    'btn_view' => 'Ansehen',
    'btn_client_profile' => 'Kundenprofil',
    'btn_view_service' => 'Dienst ansehen',
    'btn_add_fields' => 'Benutzerdefinierte Felder hinzufügen',
    'btn_refresh_options' => 'Optionen aktualisieren',
    'btn_process_queue' => 'Warteschlange verarbeiten',
    'btn_save' => 'Speichern',
    'btn_cancel' => 'Abbrechen',
    'btn_close' => 'Schließen',
    'btn_search' => 'Suchen',
    'btn_filter' => 'Filtern',
    'btn_reset' => 'Zurücksetzen',
    'btn_retry' => 'Erneut versuchen',

    'settings_api_status' => 'Status der API-Verbindung',
    'settings_connected' => 'Verbunden',
    'settings_not_connected' => 'Nicht verbunden',
    'settings_base_url' => 'API-Basis-URL',
    'settings_refresh' => 'Aktualisieren',
    'settings_group' => 'Produktgruppe',
    'settings_products' => 'Produkte',
    'settings_queue' => 'Verarbeitungswarteschlange',
    'settings_api_key' => 'API-Schlüssel',
    'settings_select_group' => 'Produktgruppe auswählen',
    'settings_select_products' => 'Produkte auswählen',
    'settings_refresh_interval' => 'Intervall der automatischen Aktualisierung',
    'settings_queue_status' => 'Status der Warteschlange',
    'settings_phone_field' => 'Feld für die Mobiltelefonnummer',
    'settings_phone_field_note' => 'Die Telefonnummer des Kunden wird aus diesem Feld gelesen, wenn der Kunde ' .
        'in FlowDS erstellt wird: das Standardfeld oder eines der benutzerdefinierten Kundenfelder.',
    'phone_field_default' => 'Standardfeld für die Mobiltelefonnummer',

    'filter_applied' => 'Angewendet',
    'filter_not_applied' => 'Nicht angewendet',
    'filter_oldest' => 'Älteste zuerst',
    'filter_newest' => 'Neueste zuerst',
    'filter_all' => 'Alle',
    'filter_search_placeholder' => 'Suchen…',

    'state_applied' => 'Angewendet',
    'state_pending' => 'Ausstehend',
    'state_processing' => 'Wird verarbeitet',
    'state_done' => 'Fertig',
    'state_failed' => 'Fehlgeschlagen',

    'status_active' => 'Aktiv',
    'status_suspended' => 'Ausgesetzt',
    'status_terminated' => 'Gekündigt',
    'status_pending' => 'Ausstehend',
    'status_cancelled' => 'Storniert',

    'help_title' => 'Anleitung zur Einrichtung und Nutzung',
    'help_install_title' => 'Schritt 1 — Dateien installieren',
    'help_install_body' => '1) Entpacken Sie die Release-Zip-Datei im Stammverzeichnis Ihres WHMCS und ' .
        'behalten Sie die Ordnerstruktur genau bei. 2) Dadurch werden die drei Module unter modules/ ' .
        'installiert (das FlowDS-Addon-Modul sowie die Servermodule FlowDS und FlowDS Traffic-Addon) plus die ' .
        'Hooks-Datei includes/hooks/flowds.php. Die Hooks liegen dort, weil manche WHMCS-Installationen Hooks ' .
        'in einem Modulordner ignorieren — verschieben oder benennen Sie diese Datei nicht um. 3) Beim ' .
        'Upgrade von einer älteren Kopie: Wenn modules/addons/flowds/hooks.php noch existiert, löschen Sie ' .
        'die Datei, damit die Hooks nicht doppelt registriert werden.',
    'help_activation_title' => 'Schritt 2 — Addon-Modul aktivieren und mit FlowDS verbinden',
    'help_activation_body' => '1) Gehen Sie in der WHMCS-Administration zu Konfiguration, Systemeinstellungen, ' .
        'Addon-Module. 2) Aktivieren Sie FlowDS und klicken Sie dann auf Konfigurieren. 3) Geben Sie die ' .
        'API-Basis-URL ein (zum Beispiel https://panel.example.com/api/v1/), den API-Schlüssel aus Ihrem ' .
        'FlowDS-Panel, das Aktualisierungsintervall der Administration in Minuten (Standard 2) und die ' .
        'Modulsprache (Persisch oder Englisch). 4) Weisen Sie die Administratorrollen zu, die dieses Modul ' .
        'öffnen dürfen. 5) Speichern Sie. Der API-Schlüssel wird in den Einstellungen des Addon-Moduls ' .
        'gespeichert und niemals in der Administration, im Kundenbereich oder in Protokollen angezeigt.',
    'help_settings_check_title' => 'Schritt 3 — Verbindung und Telefonfeld prüfen (Tab Einstellungen)',
    'help_settings_check_body' => '1) Öffnen Sie Addons, FlowDS, Tab Einstellungen. 2) Das Feld Status der ' .
        'API-Verbindung muss Verbunden anzeigen, mit Ihrer Basis-URL, dem Status des API-Schlüssels, dem ' .
        'Aktualisierungsintervall und der Sprache. Wenn Nicht verbunden angezeigt wird, korrigieren Sie ' .
        'zuerst die Basis-URL oder den API-Schlüssel in Schritt 2 — nichts anderes funktioniert, bis dies ' .
        'grün ist. 3) Wählen Sie im Feld Feld für die Mobiltelefonnummer, woher die Telefonnummer des Kunden ' .
        'gelesen wird, wenn ein Kunde in FlowDS erstellt wird: das Standardfeld für die Mobiltelefonnummer ' .
        'oder eines der benutzerdefinierten Kundenfelder. Die Auswahl wird sofort gespeichert.',
    'help_fields_title' => 'Schritt 4 — Produktgruppe und die neun Dienstfelder',
    'help_fields_body' => '1) Wählen Sie weiterhin im Tab Einstellungen im Feld Produkte Ihre Produktgruppe ' .
        'für dedizierte Server aus. Deren Produkte werden mit dem Status ihrer benutzerdefinierten Felder ' .
        'aufgelistet. 2) Klicken Sie bei jedem Produkt auf Felder hinzufügen. Dadurch werden die neun nur ' .
        'für Administratoren sichtbaren Felder erstellt, die ein Dienst braucht: Servername, ' .
        'Schnittstellentyp, Schnittstellenname, Bandbreite Mbps, Monatlicher Traffic GB, Traffic-Berechnung, ' .
        'Gerät, Monitor und IP-Adressen. 3) Wiederholen Sie dies für jedes Produkt der Gruppe und erneut, ' .
        'wenn Sie ein neues Produkt für dedizierte Server erstellen. Das Abzeichen neben jedem Produkt zeigt, ' .
        'ob seine Felder existieren. Die Schaltflächen Felder hinzufügen und Geräte/Monitore aktualisieren ' .
        'sind nur für Produkte aktiviert, deren Modul in den Moduleinstellungen bereits FlowDS ist (Schritt ' .
        '6); bei jedem anderen Produkt bleiben sie mit einem Hinweis deaktiviert, weil ein Administrator ' .
        'zuerst das FlowDS-Modul in den Moduleinstellungen dieses Produkts auswählen muss.',
    'help_refresh_title' => 'Schritt 5 — Geräte- und Monitoroptionen aktualisieren',
    'help_refresh_body' => 'Die Dropdowns Gerät und Monitor bei jedem Dienst werden aus der FlowDS-API ' .
        'gefüllt. Immer wenn ein Gerät oder Monitor in FlowDS hinzugefügt oder umbenannt wird: 1) Öffnen Sie ' .
        'Addons, FlowDS, Einstellungen und wählen Sie die Produktgruppe aus. 2) Klicken Sie auf ' .
        'Geräte/Monitore aktualisieren für die ganze Gruppe, um alle Produkte auf einmal zu aktualisieren, ' .
        'oder verwenden Sie die Schaltfläche Geräte/Monitore aktualisieren in einer einzelnen Produktzeile. ' .
        '3) Die neuen Optionen erscheinen dann in den Feldern Gerät und Monitor der Dienste dieses Produkts. ' .
        'Optionen werden nur durch diese Schaltfläche aktualisiert, nicht live.',
    'help_product_module_title' => 'Schritt 6 — Moduleinstellungen des Produkts (manuelle Einrichtung)',
    'help_product_module_body' => 'Für jedes Produkt für dedizierte Server: 1) Bearbeiten Sie das Produkt und ' .
        'öffnen Sie dessen Tab Moduleinstellungen. 2) Stellen Sie das Modul auf FlowDS. 3) Stellen Sie die ' .
        'automatische Einrichtung auf Dieses Produkt nicht automatisch einrichten. Das ist erforderlich: ' .
        'Jeder neue Dienst muss Ausstehend bleiben, bis ein Administrator seine neun Felder ausfüllt und auf ' .
        'Erstellen klickt (Schritt 9), damit kein Dienst in FlowDS mit leeren oder falschen Werten erstellt ' .
        'wird. 4) Speichern Sie das Produkt.',
    'help_traffic_addon_title' => 'Schritt 7 — Traffic-Addon erstellen und seine Menge festlegen',
    'help_traffic_addon_body' => '1) Gehen Sie zu Konfiguration, Produkt-Addons und erstellen Sie ein neues ' .
        'Addon. 2) Stellen Sie seinen Typ auf Eigenständiges Produkt und seinen Preis-/Zahlungstyp auf ' .
        'Einmalig. Ein einmaliges Addon kann nicht verlängert werden und hat kein nächstes Fälligkeitsdatum. ' .
        '3) Stellen Sie Anwendbare Produkte nur auf Ihre Produkte für dedizierte Server. 4) Öffnen Sie den ' .
        'Tab Moduleinstellungen des Addon-Produkts, stellen Sie das Modul auf FlowDS Traffic-Addon und geben ' .
        'Sie im Feld Traffic-Menge (GB) ein, wie viel Traffic ein Kauf dieses Addons in Gigabyte hinzufügt, ' .
        'als positive Zahl (Dezimalwerte erlaubt, zum Beispiel 500 oder 1.5). Dieses Feld ist der einzige ' .
        'Ort, an dem die Menge festgelegt wird — das Addon hat kein benutzerdefiniertes Feld, erstellen Sie ' .
        'also keines. Die gekaufte Menge multipliziert diese Menge. 5) Stellen Sie die Aktivierung des ' .
        'Addons auf automatisch nach Zahlung, damit ein bezahlter Kauf sofort aktiviert wird und niemals auf ' .
        'eine manuelle Genehmigung wartet. 6) Speichern Sie. Wiederholen Sie dies für jedes Traffic-Paket, ' .
        'das Sie verkaufen (zum Beispiel Addons mit 500 GB und 2 TB — geben Sie 2000 für das mit 2 TB ein, ' .
        'Mengen werden immer in GB eingegeben; angezeigte Werte skalieren automatisch, sodass 3000 GB als ' .
        '3 TB angezeigt wird), jedes mit seiner eigenen Menge in seinem eigenen Tab Moduleinstellungen. Ein ' .
        'Traffic-Addon kann nur für einen Aktiven Dienst gekauft werden; Checkout, Aktivierung und ' .
        'Warteschlange setzen dies alle durch. 7) Jeder Traffic-Kauf trägt einen stabilen ' .
        'Idempotenzschlüssel, der an seine WHMCS-Addon-Bestellung gebunden ist, und derselbe Schlüssel wird ' .
        'bei jedem Zustellversuch gesendet: Wenn eine Anfrage ein Timeout hat, nachdem FlowDS den Traffic ' .
        'bereits angewendet hat, wird der erneute Versuch als derselbe Kauf erkannt und der Traffic niemals ' .
        'doppelt hinzugefügt.',
    'help_cron_title' => 'Schritt 8 — WHMCS-Cron (alle 5 Minuten) und Kaufwarteschlange',
    'help_cron_body' => '1) Stellen Sie sicher, dass der WHMCS-System-Cron alle 5 Minuten läuft ' .
        '(Konfiguration, Systemeinstellungen, Automatisierungseinstellungen zeigt den Cron-Befehl; planen Sie ' .
        'ihn auf dem Server, wenn er noch nicht läuft). 2) Bezahlte Traffic-Käufe werden beim Checkout nicht ' .
        'an FlowDS gesendet: Sie gelangen in eine Warteschlange und der Cron liefert sie einzeln aus, damit ' .
        'die FlowDS-API niemals überflutet wird. 3) Im Tab Einstellungen zeigt das Feld ' .
        'Verarbeitungswarteschlange die Anzahlen ausstehend, wird verarbeitet, fertig und fehlgeschlagen ' .
        'sowie den Zeitpunkt der letzten Verarbeitung. 4) Um wartende Käufe sofort auszuliefern, klicken Sie ' .
        'in diesem Feld auf Warteschlange verarbeiten. 5) Der Tab Käufe listet jeden Traffic-Kauf auf und ob ' .
        'er angewendet wurde.',
    'help_lifecycle_title' => 'Schritt 9 — Dienstlebenszyklus: Ausstehend, Erstellen, verlängern, aussetzen, kündigen',
    'help_lifecycle_body' => '1) Wenn ein Kunde einen dedizierten Server bestellt, bleibt der Dienst ' .
        'Ausstehend (Schritt 6). 2) Öffnen Sie den Dienst in der WHMCS-Administration und füllen Sie alle neun ' .
        'Felder aus: Servername, Schnittstellentyp, Schnittstellenname, Bandbreite Mbps, Monatlicher Traffic ' .
        'GB, Traffic-Berechnung, Gerät, Monitor und IP-Adressen. 3) Klicken Sie auf Erstellen. Der Kunde wird ' .
        'zuerst in FlowDS geprüft und automatisch erstellt, wenn er fehlt (die Telefonnummer stammt aus dem ' .
        'in Schritt 3 gewählten Feld); dann wird der Dienst erstellt. Der Kundencode ist die WHMCS-' .
        'Benutzer-ID und der Dienstcode die WHMCS-Dienst-ID — ohne Präfixe. 4) Die Verlängerung folgt den ' .
        'WHMCS-Daten für Registrierung und nächste Fälligkeit; der Modus für die Traffic-Zurücksetzung wird ' .
        'pro Produkt in dessen Moduleinstellungen gewählt (Abrechnung, monatlich nach dem Dschalali-Kalender ' .
        'oder keiner). 5) Aussetzen sperrt den Dienst in FlowDS, Aussetzung aufheben entsperrt ihn und ' .
        'Kündigen beendet ihn in FlowDS.',
    'help_client_title' => 'Schritt 10 — Kundenbereich und tägliche Nutzung',
    'help_client_body' => 'Im Kundenbereich sieht der Kunde den gekauften, verbrauchten und verbleibenden ' .
        'Traffic seines Dienstes, ein Verbrauchsdiagramm und seine Traffic-Käufe und kann ein Traffic-Addon ' .
        'für denselben Dienst kaufen (nur Aktive Dienste). Im Administrationsmodul zeigt das Dashboard ' .
        'Gesamtstatistiken und das Traffic-Diagramm, der Tab Kunden listet nur Kunden auf, die sowohl in ' .
        'WHMCS als auch in FlowDS vorhanden sind, der Tab Dienste listet ebenso nur Dienste auf, die sowohl ' .
        'in WHMCS als auch in FlowDS vorhanden sind, und zeigt Verbrauch und verbleibenden Traffic pro ' .
        'Dienst, und Käufe verfolgt jeden Traffic-Kauf und seinen Anwendungsstatus. Die Administrationstabs ' .
        'aktualisieren sich automatisch in dem in Schritt 2 festgelegten Intervall. Wenn ein Administrator ' .
        'das nächste Fälligkeitsdatum eines Dienstes (nextduedate) in WHMCS bearbeitet, wird das ' .
        'Periodenenddatum (ends_at) in FlowDS im selben Moment korrigiert, damit beide Seiten immer ' .
        'übereinstimmen; die Synchronisierung ist automatisch und ein FlowDS-Fehler wird nur in das WHMCS-' .
        'Aktivitätsprotokoll geschrieben und unterbricht niemals das Speichern des Dienstes.',
    'help_calc_title' => 'So wird der Traffic berechnet',
    'help_calc_body' => 'Die Zählung basiert auf Rohbytes und wird niemals gerundet: Jedes Byte, das das ' .
        'Gerät meldet, wird genau so hinzugefügt. Einheiten sind dezimal und werden mit der Zahl vor der ' .
        'Einheit angezeigt, zum Beispiel 100 GB und 3 TB, wobei 1000 GB 1 TB entspricht. Das ' .
        'Gesamtkontingent eines Dienstes ist sein Monatskontingent plus jede gekaufte Traffic-Addon-Menge. ' .
        'Verbleibender Traffic ist das Gesamtkontingent minus dem verbrauchten Traffic. Die gesamte Zählung ' .
        'und Berechnung erfolgt innerhalb von FlowDS; dieses Modul zeigt nur die Zahlen an, die FlowDS ' .
        'meldet, und berechnet oder rundet sie niemals neu.',
    'help_troubleshooting_title' => 'Fehlerbehebung',
    'help_troubleshooting_body' => 'API nicht verbunden: Prüfen Sie die Basis-URL (sie muss mit /api/v1/ ' .
        'enden), den API-Schlüssel und seine Berechtigungen und prüfen Sie dann erneut das Statusfeld im Tab ' .
        'Einstellungen. Fehlende Felder bei einem Produkt: Wählen Sie dessen Produktgruppe im Tab ' .
        'Einstellungen aus und klicken Sie für dieses Produkt auf Felder hinzufügen (Schritt 4); wenn diese ' .
        'Schaltfläche deaktiviert ist, ist das FlowDS-Modul für das Produkt noch nicht ausgewählt — wählen ' .
        'Sie es zuerst in den Moduleinstellungen des Produkts aus (Schritt 6). Liste Gerät oder Monitor ' .
        'leer: Bestätigen Sie, dass die Verbindung grün ist, und klicken Sie dann auf Geräte/Monitore ' .
        'aktualisieren für die Gruppe (Schritt 5); bleibt sie leer, existiert das Gerät oder der Monitor in ' .
        'FlowDS noch nicht. Traffic-Kauf nicht angewendet: Prüfen Sie den Kauf im Tab Käufe und die ' .
        'Warteschlangenanzahlen im Tab Einstellungen, bestätigen Sie, dass der WHMCS-Cron alle 5 Minuten ' .
        'läuft, und klicken Sie auf Warteschlange verarbeiten, um ihn jetzt auszuliefern; bestätigen Sie ' .
        'außerdem, dass die Traffic-Menge (GB) in den Moduleinstellungen des Addon-Produkts ausgefüllt ist ' .
        '(Schritt 7) — ohne sie kann der Kauf nicht in die Warteschlange eingereiht werden. Übergeordneter ' .
        'Dienst nicht aktiv: Traffic kann nur für einen Aktiven Dienst gekauft werden, aktivieren Sie den ' .
        'Dienst also zuerst oder heben Sie seine Aussetzung auf und lassen Sie den Kunden dann erneut kaufen.',

    'msg_error' => 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.',
    'msg_success' => 'Der Vorgang wurde erfolgreich abgeschlossen.',
    'msg_api_error' => 'Die Antwort von FlowDS ist ungültig.',
    'msg_api_unreachable' => 'Verbindung zu FlowDS nicht möglich. Prüfen Sie Basis-URL und API-Schlüssel.',
    'msg_no_products' => 'Für diese Gruppe wurden keine Produkte gefunden.',
    'msg_fields_added' => 'Die benutzerdefinierten Felder wurden erfolgreich hinzugefügt.',
    'fields_exist' => 'Felder hinzugefügt',
    'fields_missing' => 'Noch keine Felder',
    'msg_fields_exist' => 'Die benutzerdefinierten Felder für dieses Produkt existieren bereits.',
    'msg_options_refreshed' => 'Die Optionen wurden erfolgreich aktualisiert.',
    'msg_options_empty' => 'Warnung: Die API hat keine Geräte oder keine Monitore zurückgegeben, sodass ' .
        'dieses Dropdown leer bleibt. Prüfen Sie die Berechtigungen des API-Schlüssels (Geräte/Monitore ' .
        'lesen) und ob Geräte/Monitore in FlowDS existieren.',
    'msg_invalid_token' => 'Ungültiges Sicherheitstoken. Laden Sie die Modulseite neu und versuchen Sie es erneut.',
    'msg_queue_processed' => 'Die Warteschlange wurde erfolgreich verarbeitet.',
    'msg_settings_saved' => 'Die Einstellungen wurden erfolgreich gespeichert.',
    'msg_module_not_selected' => 'Das FlowDS-Modul ist für dieses Produkt noch nicht ausgewählt; ein ' .
        'Administrator muss zuerst das FlowDS-Modul in den Moduleinstellungen des Produkts auswählen.',
    'msg_phone_field_saved' => 'Die Auswahl des Telefonfelds wurde gespeichert.',
    'msg_invalid_request' => 'Die Anfrage ist ungültig.',
    'msg_permission_denied' => 'Sie haben keine Berechtigung, diese Aktion auszuführen.',
    'msg_loading_error' => 'Das Laden der Daten ist fehlgeschlagen.',

    'btn_save' => 'Speichern',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Wird geladen…',
    'no_data' => 'Es gibt keine Daten zum Anzeigen.',
    'last_refresh' => 'Letzte Aktualisierung',
    'refresh_every' => 'Aktualisiert sich automatisch alle',
    'minutes' => 'Minuten',
    'pager_prev' => 'Zurück',
    'pager_next' => 'Weiter',
    'pager_per_page' => 'Zeilen pro Seite',
    'pager_all' => 'Alle',
    'pager_showing' => '{from}–{to} von {total} werden angezeigt',
    'total' => 'Gesamt',

    'export_excel' => 'Nach Excel exportieren',
    'export_pdf' => 'Nach PDF exportieren',
    'filter_date_from' => 'Von Datum',
    'filter_date_to' => 'Bis Datum',
    'calendar_month' => 'Monat',
    'calendar_year' => 'Jahr',
    'filter_customer' => 'Kunde',
    'filter_service' => 'Dienst',
    'filter_all_customers' => 'Alle Kunden',
    'filter_all_services' => 'Alle Dienste',
    'filter_apply' => 'Filter anwenden',
    'filter_clear' => 'Löschen',
    'col_email' => 'E-Mail des Kunden',
    'col_price' => 'Betrag',
    'col_purchase_datetime' => 'Datum und Uhrzeit des Traffic-Kaufs',
    'col_traffic_amount' => 'Gekaufte Traffic-Menge',
    'report_title' => 'Bericht über Traffic-Käufe',
    'report_generated' => 'Erstellungsdatum des Berichts',
    'report_period' => 'Berichtszeitraum',
    'report_total_rows' => 'Anzahl der Käufe',
    'report_total_traffic' => 'Gesamter gekaufter Traffic',
    'report_total_amount' => 'Gesamtbetrag',
    'help_purchases_title' => 'Registerkarte Käufe: Filter und Excel-/PDF-Export',
    'help_purchases_body' => 'Auf der Registerkarte Käufe können Sie Traffic-Käufe nach einem Start- und Enddatum im ' .
        'Dschalali-Kalender sowie über die Dropdown-Listen nach Kunde und Dienst filtern. Wenden Sie den Filter an, ' .
        'um die Liste einzugrenzen, oder löschen Sie ihn, um wieder alles anzuzeigen. Die Excel- und PDF-Exporte ' .
        'enthalten Name und E-Mail des Kunden, den Dienst, Datum und Uhrzeit des Traffic-Kaufs, die gekaufte ' .
        'Traffic-Menge und den Betrag. Der Export folgt den von Ihnen gewählten Filtern und der aktuellen Sprache ' .
        'des Moduls. Exporte auf Persisch und Arabisch sind von rechts nach links und mit persischer Schrift; alle ' .
        'anderen Sprachen sind von links nach rechts.',
    'help_language_title' => 'Sprache und Anzeigerichtung',
    'help_language_body' => 'Es gibt keine Spracheinstellung innerhalb des Moduls. Im Admin-Bereich kommt die ' .
        'Sprache von der WHMCS-Admin-Sprache, im Kundenbereich von der Sprache des Kunden. Übersetzungen für alle ' .
        'WHMCS-Sprachen werden als Dateien im Ordner lang/ des Moduls mitgeliefert. Persisch, Arabisch und Hebräisch ' .
        'werden von rechts nach links angezeigt; die anderen Sprachen von links nach rechts. Excel- und PDF-Exporte ' .
        'folgen der aktuellen Sprache.',
    'page_title' => 'FlowDS-Verwaltung',
    'filter_sort' => 'Sortierung',
    'col_id' => 'ID',
    'language_name' => 'Deutsch',
    'settings_language' => 'Modulsprache',
    'btn_view_services' => 'Dienste ansehen',
    'report_customer_services' => 'Aktive Dienste des Kunden',
    'filter_all_statuses' => 'Alle Status',
    'filter_all_devices' => 'Alle Geräte',
    'col_service_code' => 'Dienstcode',
);
