<?php

declare(strict_types=1);

// Licence section (Contao → Settings)
$GLOBALS['TL_LANG']['DRAGGO']['licence_admin_only']        = 'Nur Administratoren können die Lizenz verwalten.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_active']            = 'Pro-Lizenz aktiv. Alle Funktionen freigeschaltet.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_none']       = 'Nicht lizenziert. Draggo ist gesperrt, Contao arbeitet unverändert weiter.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_expired']    = 'Lizenz abgelaufen. Bitte verlängern und anschließend „Lizenz aktualisieren" wählen.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_domain']     = 'Die Lizenz gilt nicht für eine der hier eingerichteten Domains.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_package']    = 'Das hinterlegte Paket berechtigt nicht zur Nutzung von Draggo.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_pending']    = 'Die Lizenz ist noch nicht gültig.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_revoked']    = 'Die Lizenz wurde für diese Domain zurückgezogen — sie ist inzwischen einer anderen Domain zugeordnet.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_rollback']   = 'Die gespeicherte Lizenz ist älter als der zuletzt bestätigte Stand und wird nicht mehr akzeptiert.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_refresh']    = 'Die Lizenz konnte zu lange nicht bestätigt werden. Bitte „Lizenz aktualisieren" wählen — der Server muss erreichbar sein.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_crypto']     = 'Die Signaturprüfung ist auf diesem Server nicht verfügbar (PHP-Sodium fehlt).';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_malformed']  = 'Die gespeicherte Lizenz gehört nicht zu diesem Produkt.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_unverified'] = 'Die gespeicherte Lizenz konnte nicht verifiziert werden.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_domains']           = 'Domains dieser Installation';
$GLOBALS['TL_LANG']['DRAGGO']['licence_detail']            = 'Schlüssel: %s · Paket: %s · Gültig ab: %s · Gültig bis: %s · Zuletzt geprüft: %s';
$GLOBALS['TL_LANG']['DRAGGO']['licence_unlimited']         = 'unbegrenzt';
$GLOBALS['TL_LANG']['DRAGGO']['licence_package_free']      = 'Free';
$GLOBALS['TL_LANG']['DRAGGO']['licence_package_pro']       = 'Pro';
$GLOBALS['TL_LANG']['DRAGGO']['licence_package_demo']      = 'Demo';
$GLOBALS['TL_LANG']['DRAGGO']['licence_date_format']       = 'd.m.Y H:i';
$GLOBALS['TL_LANG']['DRAGGO']['licence_key_label']         = 'Lizenzschlüssel';
$GLOBALS['TL_LANG']['DRAGGO']['licence_btn_activate']      = 'Prüfen und aktivieren';
$GLOBALS['TL_LANG']['DRAGGO']['licence_btn_refresh']       = 'Lizenz aktualisieren';
$GLOBALS['TL_LANG']['DRAGGO']['licence_btn_remove']        = 'Lizenz entfernen';
$GLOBALS['TL_LANG']['DRAGGO']['licence_remove_confirm']    = 'Lizenz wirklich entfernen? Draggo wird dadurch gesperrt.';

// Licence actions (ActivationApiController)
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_key_missing']   = 'Bitte einen Lizenzschlüssel eingeben.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_removed']           = 'Lizenz entfernt. Draggo ist gesperrt, Ihre Inhalte bleiben unverändert.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_remove']        = 'Lizenz konnte nicht entfernt werden.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_activated']         = 'Lizenz aktiv. Draggo ist freigeschaltet.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_denied']        = 'Der Lizenzschlüssel wurde nicht akzeptiert. Bitte Schlüssel und Domain prüfen (v-t.one).';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_unavailable']   = 'Lizenzserver derzeit nicht erreichbar. Die bestehende Lizenz bleibt unverändert.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_stale']         = 'Die Antwort war älter als der lokale Stand und wurde verworfen.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_no_domain']     = 'Für diese Installation ist keine Domain hinterlegt. Bitte im Startpunkt der Website eine Domain eintragen.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_unknown']       = 'Die Lizenz konnte nicht überprüft werden.';

// Editor lock screen (EditorController)
$GLOBALS['TL_LANG']['DRAGGO']['lock_html_lang']     = 'de';
$GLOBALS['TL_LANG']['DRAGGO']['lock_page_title']    = 'Draggo — Lizenz erforderlich';
$GLOBALS['TL_LANG']['DRAGGO']['lock_expired_title'] = 'Draggo-Lizenz abgelaufen';
$GLOBALS['TL_LANG']['DRAGGO']['lock_expired_text']  = 'Deine Inhalte bleiben unverändert — der Editor ist gesperrt. Verlängere die Lizenz und wähle unter <strong>Einstellungen → Draggo Licence management</strong> „Lizenz aktualisieren".';
$GLOBALS['TL_LANG']['DRAGGO']['lock_revoked_title'] = 'Draggo-Lizenz gilt nicht mehr für diese Domain';
$GLOBALS['TL_LANG']['DRAGGO']['lock_revoked_text']  = 'Deine Inhalte bleiben unverändert — der Editor ist gesperrt. Die Lizenz ist inzwischen einer anderen Domain zugeordnet. Details unter <strong>Einstellungen → Draggo Licence management</strong>.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_refresh_title'] = 'Draggo-Lizenz muss bestätigt werden';
$GLOBALS['TL_LANG']['DRAGGO']['lock_refresh_text']  = 'Deine Inhalte bleiben unverändert — der Editor ist gesperrt, bis die Lizenz wieder bestätigt werden konnte. Wähle unter <strong>Einstellungen → Draggo Licence management</strong> „Lizenz aktualisieren"; der Lizenzserver muss dafür erreichbar sein.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_none_title']    = 'Draggo ist nicht lizenziert';
$GLOBALS['TL_LANG']['DRAGGO']['lock_none_text']     = 'Der visuelle Editor ist gesperrt. Trage einen gültigen Lizenzschlüssel unter <strong>Einstellungen → Draggo Licence management</strong> ein.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_footer']        = 'Schlüssel und Verlängerung unter %s.';
$GLOBALS['TL_LANG']['DRAGGO']['editor_noscript']    = 'Draggo benötigt JavaScript.';

// API licence gate (RequestGuard)
$GLOBALS['TL_LANG']['DRAGGO']['guard_unlicensed_hint'] = 'Draggo ist nicht lizenziert. Lizenzschlüssel unter Einstellungen → Draggo Licence management eintragen (v-t.one).';
$GLOBALS['TL_LANG']['DRAGGO']['guard_unlicensed']      = 'Draggo ist nicht lizenziert.';
$GLOBALS['TL_LANG']['DRAGGO']['guard_element_licence'] = 'Das Element „%s" erfordert eine gültige Draggo-Lizenz.';

// API-Berechtigungsprüfung (RequestGuard)
$GLOBALS['TL_LANG']['DRAGGO']['guard_globals_permission'] = 'Du darfst keine seitenweiten Draggo-Einstellungen ändern. Ein Administrator vergibt das Recht unter Benutzergruppen → Draggo.';
$GLOBALS['TL_LANG']['DRAGGO']['guard_files_permission']   = 'Du darfst keine Dateien ändern. Dafür wird Zugriff auf das Contao-Modul „Dateien" benötigt.';

$GLOBALS['TL_LANG']['DRAGGO']['err_token_duplicate'] = 'Der Name wird bereits verwendet: Er ergibt denselben Token „%s" wie „%s". Bitte einen anderen Namen wählen.';

$GLOBALS['TL_LANG']['DRAGGO']['err_server_generic'] = 'Die Aktion konnte nicht abgeschlossen werden. Details stehen im System-Log.';

// Editor API errors
$GLOBALS['TL_LANG']['DRAGGO']['err_no_brief']            = 'Kein Brief angegeben.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_content']          = 'Keine Inhalte angegeben.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_message']          = 'Keine Nachricht.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_source_container'] = 'Kein Quell-Container angegeben.';
$GLOBALS['TL_LANG']['DRAGGO']['err_unknown_template']    = 'Unbekannte Vorlage.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_source_element']   = 'Kein Quell-Element angegeben.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_component']        = 'Keine Komponente angegeben.';
$GLOBALS['TL_LANG']['DRAGGO']['err_upload_no_file']      = 'Keine Datei empfangen. Wahrscheinlich überschreitet die Datei das PHP-Limit (upload_max_filesize=%s, post_max_size=%s).';
$GLOBALS['TL_LANG']['DRAGGO']['err_upload']              = 'Upload-Fehler: %s';
$GLOBALS['TL_LANG']['DRAGGO']['err_file_type']           = 'Dateityp nicht erlaubt.';
$GLOBALS['TL_LANG']['DRAGGO']['err_target_not_writable'] = 'Zielordner nicht beschreibbar.';
$GLOBALS['TL_LANG']['DRAGGO']['err_invalid_folder']      = 'Ungültiger Ordner.';
$GLOBALS['TL_LANG']['DRAGGO']['err_invalid_name']        = 'Ungültiger Name.';
$GLOBALS['TL_LANG']['DRAGGO']['err_folder_create']       = 'Ordner nicht erstellbar.';
$GLOBALS['TL_LANG']['DRAGGO']['err_form_not_found']      = 'Formular nicht gefunden.';
$GLOBALS['TL_LANG']['DRAGGO']['err_component_corrupt']   = 'Komponente ist beschädigt.';
$GLOBALS['TL_LANG']['DRAGGO']['err_blocktype_key']       = 'Ungültiger Typ-Schlüssel (a–z, 0–9, _, 2–41 Zeichen, nicht reserviert).';
$GLOBALS['TL_LANG']['DRAGGO']['err_field_name']          = 'Ungültiger Feldname "%s".';
$GLOBALS['TL_LANG']['DRAGGO']['docs_ai_not_configured']  = 'Die KI ist nicht konfiguriert. Hinterlege einen API-Schlüssel unter Backend → Draggo → Einstellungen. Die Doku links kannst du auch ohne KI durchsuchen.';
$GLOBALS['TL_LANG']['DRAGGO']['docs_no_question']        = 'Keine Frage.';
$GLOBALS['TL_LANG']['DRAGGO']['docs_ai_error']           = 'Fehler bei der KI-Anfrage: %s';

// Editor: content synchroniser errors
$GLOBALS['TL_LANG']['DRAGGO']['err_no_row_start']         = 'Kein Reihen-Anfang.';
$GLOBALS['TL_LANG']['DRAGGO']['err_row_corrupt']          = 'Reihe ist beschädigt (kein Ende).';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_theme_row']         = 'Keine erkannte Theme-Grid-Reihe.';
$GLOBALS['TL_LANG']['DRAGGO']['err_theme_row_incomplete'] = 'Theme-Reihe unvollständig (kein Ende).';
$GLOBALS['TL_LANG']['DRAGGO']['err_grid_struct_single']   = 'Grid-Struktur-Elemente können nicht einzeln verwendet werden.';
$GLOBALS['TL_LANG']['DRAGGO']['err_empty_component']      = 'Leere Komponente.';
$GLOBALS['TL_LANG']['DRAGGO']['err_type_missing']         = 'Element-Typ fehlt.';

// Editor: grid presets
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_1']       = '1 Spalte';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_6_6']     = '2 Spalten (50 / 50)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_4_8']     = 'Sidebar links (33 / 66)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_8_4']     = 'Sidebar rechts (66 / 33)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_4_4_4']   = '3 Spalten (Drittel)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_3_6_3']   = '3 Spalten (schmal/breit/schmal)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_3_3_3_3'] = '4 Spalten (Viertel)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_2_8_2']   = 'Zentriert (schmaler Inhalt)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_custom']  = 'Benutzerdefiniert';

// Editor: style controls
$GLOBALS['TL_LANG']['DRAGGO']['style_ph_link_before'] = 'z. B. → oder 🔗';
$GLOBALS['TL_LANG']['DRAGGO']['style_ph_link_after']  = 'z. B. ↗';
$GLOBALS['TL_LANG']['DRAGGO']['style_icon_width']     = 'Icon-Breite (px)';
$GLOBALS['TL_LANG']['DRAGGO']['style_image_width']    = 'Bild-Breite (px)';
$GLOBALS['TL_LANG']['DRAGGO']['style_ph_custom_css']  = 'selector { color: red } — oder nur Deklarationen';

// Editor: built-in icon names
$GLOBALS['TL_LANG']['DRAGGO']['icon_check']         = 'Häkchen';
$GLOBALS['TL_LANG']['DRAGGO']['icon_check_circle']  = 'Häkchen (Kreis)';
$GLOBALS['TL_LANG']['DRAGGO']['icon_x']             = 'Schließen';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_right']   = 'Pfeil rechts';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_left']    = 'Pfeil links';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_up']      = 'Pfeil hoch';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_down']    = 'Pfeil runter';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_right'] = 'Chevron rechts';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_left']  = 'Chevron links';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_down']  = 'Chevron runter';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_up']    = 'Chevron hoch';
$GLOBALS['TL_LANG']['DRAGGO']['icon_star']          = 'Stern';
$GLOBALS['TL_LANG']['DRAGGO']['icon_heart']         = 'Herz';
$GLOBALS['TL_LANG']['DRAGGO']['icon_home']          = 'Haus';
$GLOBALS['TL_LANG']['DRAGGO']['icon_user']          = 'Benutzer';
$GLOBALS['TL_LANG']['DRAGGO']['icon_phone']         = 'Telefon';
$GLOBALS['TL_LANG']['DRAGGO']['icon_search']        = 'Suche';
$GLOBALS['TL_LANG']['DRAGGO']['icon_menu']          = 'Menü';
$GLOBALS['TL_LANG']['DRAGGO']['icon_clock']         = 'Uhr';
$GLOBALS['TL_LANG']['DRAGGO']['icon_calendar']      = 'Kalender';
$GLOBALS['TL_LANG']['DRAGGO']['icon_map_pin']       = 'Standort';
$GLOBALS['TL_LANG']['DRAGGO']['icon_external_link'] = 'Externer Link';
$GLOBALS['TL_LANG']['DRAGGO']['icon_settings']      = 'Einstellungen';

// Editor: Font Awesome picker groups
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_general']       = 'Allgemein';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_arrows']        = 'Pfeile';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_contact']       = 'Kontakt & Ort';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_media']         = 'Medien';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_commerce']      = 'Commerce & Zeit';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_files']         = 'Dateien & Web';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_business']      = 'Business & Symbole';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_brands_social'] = 'Marken (Social)';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_brands']        = 'Marken';

// Editor: dynamic tags (insert tag picker)
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_page']         = 'Seite';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_title']         = 'Seitentitel';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_headline']      = 'Seiten-Headline';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_headline_hint'] = 'Navigations-/SEO-Titel.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_description']   = 'Seitenbeschreibung';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_alias']         = 'Seiten-Alias';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_id']            = 'Seiten-ID';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_root_title']         = 'Root-Seitentitel';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_root_title_hint']    = 'Titel der Startseite.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_member']       = 'Mitglied';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_firstname']          = 'Vorname';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_lastname']           = 'Nachname';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_username']           = 'Benutzername';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_email']              = 'E-Mail';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_datetime']     = 'Datum & Zeit';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_date_today']         = 'Datum (heute)';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_time']               = 'Uhrzeit';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_year']               = 'Jahr';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_datetime']           = 'Datum & Zeit';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_link']         = 'Link / Verweis';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_page']          = 'Link zu Seite …';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_page_hint']     = 'ID durch Seiten-ID ersetzen.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_news']          = 'News-Link …';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_news_hint']     = 'ID durch News-ID ersetzen.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_email']         = 'E-Mail-Link …';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_env_url']            = 'Umgebungs-URL';

// Frontend output (follows the page language)
$GLOBALS['TL_LANG']['DRAGGO']['fe_close']              = 'Schließen';
$GLOBALS['TL_LANG']['DRAGGO']['fe_prev']               = 'Zurück';
$GLOBALS['TL_LANG']['DRAGGO']['fe_next']               = 'Weiter';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ba_before']          = 'Vorher';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ba_after']           = 'Nachher';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ba_compare']         = 'Vorher/Nachher Vergleich';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_expired']         = 'Abgelaufen';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_days']            = 'Tage';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_hours']           = 'Std';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_minutes']         = 'Min';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_seconds']         = 'Sek';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_none']          = 'Noch kein Formular gewählt — im Editor anlegen oder verknüpfen.';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_no_fields']     = 'Formular ohne Felder — im Editor Felder hinzufügen.';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_hidden']        = 'Verstecktes Feld';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_captcha']       = 'Sicherheitsfrage';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_spam']          = 'Spamschutz';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_submit']        = 'Absenden';
$GLOBALS['TL_LANG']['DRAGGO']['fe_global_none']        = 'Globaler Block — keine Einheit gewählt';
$GLOBALS['TL_LANG']['DRAGGO']['fe_global_self']        = 'Globaler Block #%s — Selbstreferenz';
$GLOBALS['TL_LANG']['DRAGGO']['fe_global_empty']       = 'Globaler Block #%s — leer oder unveröffentlicht';
$GLOBALS['TL_LANG']['DRAGGO']['fe_loop_more']          = 'Mehr →';
$GLOBALS['TL_LANG']['DRAGGO']['fe_map_consent']        = 'Zum Schutz Ihrer Daten wird die Karte erst nach Ihrer Zustimmung von Google geladen.';
$GLOBALS['TL_LANG']['DRAGGO']['fe_map_load']           = 'Karte laden';
$GLOBALS['TL_LANG']['DRAGGO']['on_empty']              = 'Öffnungszeiten — bitte Zeiten eintragen (✎ bearbeiten)';
$GLOBALS['TL_LANG']['DRAGGO']['on_open']               = 'Jetzt geöffnet';
$GLOBALS['TL_LANG']['DRAGGO']['on_closed']             = 'Geschlossen';
$GLOBALS['TL_LANG']['DRAGGO']['on_closes']             = 'schließt';
$GLOBALS['TL_LANG']['DRAGGO']['on_opens']              = 'öffnet';
$GLOBALS['TL_LANG']['DRAGGO']['on_days']               = 'Mo,Di,Mi,Do,Fr,Sa,So';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ph_page_title']      = 'Seitentitel';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_title']           = 'Titel';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_teaser']          = 'Teaser';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_image']           = 'Aufmacherbild';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_date']            = 'Datum';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_author']          = 'Autor';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_subheadline']     = 'Unterüberschrift';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_content']         = 'Beitragsinhalt';
$GLOBALS['TL_LANG']['DRAGGO']['fe_search_placeholder'] = 'Suchen …';
$GLOBALS['TL_LANG']['DRAGGO']['fe_search_button']      = 'Suchen';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_facebook']     = 'Auf Facebook teilen';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_linkedin']     = 'Auf LinkedIn teilen';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_email']        = 'Per E-Mail teilen';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_copy']         = 'Link kopieren';
$GLOBALS['TL_LANG']['DRAGGO']['fe_theme_toggle']       = 'Hell-/Dunkelmodus umschalten';
$GLOBALS['TL_LANG']['DRAGGO']['fe_theme_toggle_title'] = 'Hell / Dunkel';
$GLOBALS['TL_LANG']['DRAGGO']['fe_toc_title']          = 'Inhalt';
$GLOBALS['TL_LANG']['DRAGGO']['fe_toc_label']          = 'Inhaltsverzeichnis';
$GLOBALS['TL_LANG']['DRAGGO']['fe_video_play']         = 'Video abspielen';
$GLOBALS['TL_LANG']['DRAGGO']['fe_nav_empty']          = 'Keine Navigationspunkte gefunden (Start-Seite prüfen).';
$GLOBALS['TL_LANG']['DRAGGO']['fe_nav_menu']           = 'Menü';
$GLOBALS['TL_LANG']['DRAGGO']['fe_toolbar_edit']       = 'Mit Draggo bearbeiten';

// Backend area lock screen (EditionLockListener)
$GLOBALS['TL_LANG']['DRAGGO']['lock_area_text']   = 'Dieser Bereich ist gesperrt, bis eine gültige Lizenz hinterlegt ist. Trage einen Lizenzschlüssel unter <strong>Einstellungen → Draggo Licence management</strong> ein.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_to_settings'] = 'Zu den Einstellungen →';
$GLOBALS['TL_LANG']['DRAGGO']['lock_back']        = '← Zurück zur Übersicht';

// AI provider and custom block types
$GLOBALS['TL_LANG']['DRAGGO']['ai_no_key']                  = 'Kein Claude-API-Key hinterlegt (Backend → Draggo → Einstellungen).';
$GLOBALS['TL_LANG']['DRAGGO']['ai_request_failed']          = 'KI-Anfrage fehlgeschlagen: %s';
$GLOBALS['TL_LANG']['DRAGGO']['ai_error_generic']           = 'Fehler';
$GLOBALS['TL_LANG']['DRAGGO']['ai_error']                   = 'KI-Fehler: %s';
$GLOBALS['TL_LANG']['DRAGGO']['ai_key_not_claude']         = 'Der hinterlegte Schlüssel wurde von Anthropic abgelehnt und ist kein Claude-Schlüssel (Claude-Schlüssel beginnen mit "sk-ant-"). Bitte unter Backend → Draggo → Einstellungen einen Claude-API-Schlüssel von console.anthropic.com eintragen.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_label_missing']    = 'Label fehlt.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_field_count']      = '1 bis 20 Felder erforderlich.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_field_duplicate']  = 'Doppelter Feldname "%s".';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_field_type']       = 'Unbekannter Feldtyp "%s".';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_select_options']   = 'Auswahlfeld "%s" braucht Optionen.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_template_missing'] = 'Template fehlt.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_part_class'] = 'Bereich „%s" ist im Template nicht markiert — Klasse „%s" fehlt.';
$GLOBALS['TL_LANG']['DRAGGO']['err_tpl_forbidden']          = 'Nicht erlaubtes Konstrukt im Template: %s';
$GLOBALS['TL_LANG']['DRAGGO']['err_tpl_error']              = 'Template-Fehler: %s';

// Misc editor data
$GLOBALS['TL_LANG']['DRAGGO']['err_upload_failed']      = 'Upload fehlgeschlagen.';
$GLOBALS['TL_LANG']['DRAGGO']['err_form_field_type']    = 'Unbekannter Feldtyp.';
$GLOBALS['TL_LANG']['DRAGGO']['copy_suffix']            = '(Kopie)';
$GLOBALS['TL_LANG']['DRAGGO']['history_before_restore'] = 'Vor Wiederherstellung';
$GLOBALS['TL_LANG']['DRAGGO']['form_default_title']     = 'Formular';
$GLOBALS['TL_LANG']['DRAGGO']['component_default_title'] = 'Komponente';
$GLOBALS['TL_LANG']['DRAGGO']['history_restore_point']   = 'Wiederherstellungspunkt';

// "Links" = left (position/alignment). Kept apart from the hyperlink
// meaning, which the editor's exact-match dictionary already uses.
$GLOBALS['TL_LANG']['DRAGGO']['style_left'] = 'Links';

// Automatische Wiederherstellungspunkte (Verlauf)
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_open']        = 'Editor geöffnet';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_delete']      = 'Vor dem Löschen';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_restructure'] = 'Vor Struktur-Änderung';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_template']    = 'Vor dem Einfügen einer Vorlage';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_header_layout'] = 'Vor dem Ändern des Header-Layouts';
$GLOBALS['TL_LANG']['DRAGGO']['err_header_layout_unit'] = 'Header-Layouts gibt es nur für Header-Einheiten.';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_convert']     = 'Vor der Grid-Umwandlung';
