<?php

declare(strict_types=1);

// Licence section (Contao → Settings)
$GLOBALS['TL_LANG']['DRAGGO']['licence_admin_only']        = 'Only administrators can manage the licence.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_active']            = 'Pro licence active. All features unlocked.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_none']       = 'Not licensed. Draggo is locked; Contao keeps working as before.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_expired']    = 'Licence expired. Please renew it and then choose "Refresh licence".';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_domain']     = 'The licence is not valid for any of the domains configured here.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_package']    = 'The stored package does not include Draggo.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_pending']    = 'The licence is not valid yet.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_revoked']    = 'The licence has been withdrawn for this domain — it is now assigned to another domain.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_rollback']   = 'The stored licence is older than the last confirmed state and is no longer accepted.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_refresh']    = 'The licence could not be confirmed for too long. Please choose "Refresh licence" — the server must be reachable.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_crypto']     = 'Signature verification is not available on this server (PHP sodium is missing).';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_malformed']  = 'The stored licence does not belong to this product.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_reason_unverified'] = 'The stored licence could not be verified.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_domains']           = 'Domains of this installation';
$GLOBALS['TL_LANG']['DRAGGO']['licence_detail']            = 'Key: %s · Package: %s · Valid from: %s · Valid until: %s · Last checked: %s';
$GLOBALS['TL_LANG']['DRAGGO']['licence_unlimited']         = 'unlimited';
$GLOBALS['TL_LANG']['DRAGGO']['licence_package_free']      = 'Free';
$GLOBALS['TL_LANG']['DRAGGO']['licence_package_pro']       = 'Pro';
$GLOBALS['TL_LANG']['DRAGGO']['licence_package_demo']      = 'Demo';
$GLOBALS['TL_LANG']['DRAGGO']['licence_date_format']       = 'Y-m-d H:i';
$GLOBALS['TL_LANG']['DRAGGO']['licence_key_label']         = 'Licence key';
$GLOBALS['TL_LANG']['DRAGGO']['licence_btn_activate']      = 'Verify and activate';
$GLOBALS['TL_LANG']['DRAGGO']['licence_btn_refresh']       = 'Refresh licence';
$GLOBALS['TL_LANG']['DRAGGO']['licence_btn_remove']        = 'Remove licence';
$GLOBALS['TL_LANG']['DRAGGO']['licence_remove_confirm']    = 'Really remove the licence? This will lock Draggo.';

// Licence actions (ActivationApiController)
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_key_missing']   = 'Please enter a licence key.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_removed']           = 'Licence removed. Draggo is locked; your content remains unchanged.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_remove']        = 'The licence could not be removed.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_activated']         = 'Licence active. Draggo is unlocked.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_denied']        = 'The licence key was not accepted. Please check the key and domain (v-t.one).';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_unavailable']   = 'The licence server is currently unreachable. The existing licence remains unchanged.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_stale']         = 'The response was older than the local state and has been discarded.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_no_domain']     = 'No domain is configured for this installation. Please enter a domain in the website root page.';
$GLOBALS['TL_LANG']['DRAGGO']['licence_err_unknown']       = 'The licence could not be verified.';

// Editor lock screen (EditorController)
$GLOBALS['TL_LANG']['DRAGGO']['lock_html_lang']     = 'en';
$GLOBALS['TL_LANG']['DRAGGO']['lock_page_title']    = 'Draggo — licence required';
$GLOBALS['TL_LANG']['DRAGGO']['lock_expired_title'] = 'Draggo licence expired';
$GLOBALS['TL_LANG']['DRAGGO']['lock_expired_text']  = 'Your content remains unchanged — the editor is locked. Renew the licence and choose "Refresh licence" under <strong>Settings → Draggo Licence management</strong>.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_revoked_title'] = 'Draggo licence is no longer valid for this domain';
$GLOBALS['TL_LANG']['DRAGGO']['lock_revoked_text']  = 'Your content remains unchanged — the editor is locked. The licence is now assigned to another domain. Details under <strong>Settings → Draggo Licence management</strong>.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_refresh_title'] = 'Draggo licence needs to be confirmed';
$GLOBALS['TL_LANG']['DRAGGO']['lock_refresh_text']  = 'Your content remains unchanged — the editor is locked until the licence can be confirmed again. Choose "Refresh licence" under <strong>Settings → Draggo Licence management</strong>; the licence server must be reachable.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_none_title']    = 'Draggo is not licensed';
$GLOBALS['TL_LANG']['DRAGGO']['lock_none_text']     = 'The visual editor is locked. Enter a valid licence key under <strong>Settings → Draggo Licence management</strong>.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_footer']        = 'Keys and renewals at %s.';
$GLOBALS['TL_LANG']['DRAGGO']['editor_noscript']    = 'Draggo requires JavaScript.';

// API licence gate (RequestGuard)
$GLOBALS['TL_LANG']['DRAGGO']['guard_unlicensed_hint'] = 'Draggo is not licensed. Enter a licence key under Settings → Draggo Licence management (v-t.one).';
$GLOBALS['TL_LANG']['DRAGGO']['guard_unlicensed']      = 'Draggo is not licensed.';
$GLOBALS['TL_LANG']['DRAGGO']['guard_element_licence'] = 'The element "%s" requires a valid Draggo licence.';

// API permission gate (RequestGuard)
$GLOBALS['TL_LANG']['DRAGGO']['guard_globals_permission'] = 'You may not change site-wide Draggo settings. An administrator grants this under User groups → Draggo.';
$GLOBALS['TL_LANG']['DRAGGO']['guard_files_permission']   = 'You may not change files. This needs access to the Contao "Files" module.';

$GLOBALS['TL_LANG']['DRAGGO']['err_token_duplicate'] = 'The name is already in use: it gives the same token "%s" as "%s". Pick a different name.';

$GLOBALS['TL_LANG']['DRAGGO']['err_server_generic'] = 'The action could not be completed. The details are in the system log.';

// Editor API errors
$GLOBALS['TL_LANG']['DRAGGO']['err_no_brief']            = 'No brief given.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_content']          = 'No content given.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_message']          = 'No message.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_source_container'] = 'No source container given.';
$GLOBALS['TL_LANG']['DRAGGO']['err_unknown_template']    = 'Unknown template.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_source_element']   = 'No source element given.';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_component']        = 'No component given.';
$GLOBALS['TL_LANG']['DRAGGO']['err_upload_no_file']      = 'No file received. The file probably exceeds the PHP limit (upload_max_filesize=%s, post_max_size=%s).';
$GLOBALS['TL_LANG']['DRAGGO']['err_upload']              = 'Upload error: %s';
$GLOBALS['TL_LANG']['DRAGGO']['err_file_type']           = 'File type not allowed.';
$GLOBALS['TL_LANG']['DRAGGO']['err_target_not_writable'] = 'Target folder is not writable.';
$GLOBALS['TL_LANG']['DRAGGO']['err_invalid_folder']      = 'Invalid folder.';
$GLOBALS['TL_LANG']['DRAGGO']['err_invalid_name']        = 'Invalid name.';
$GLOBALS['TL_LANG']['DRAGGO']['err_folder_create']       = 'Folder could not be created.';
$GLOBALS['TL_LANG']['DRAGGO']['err_form_not_found']      = 'Form not found.';
$GLOBALS['TL_LANG']['DRAGGO']['err_component_corrupt']   = 'Component is corrupt.';
$GLOBALS['TL_LANG']['DRAGGO']['err_blocktype_key']       = 'Invalid type key (a–z, 0–9, _, 2–41 characters, not reserved).';
$GLOBALS['TL_LANG']['DRAGGO']['err_field_name']          = 'Invalid field name "%s".';
$GLOBALS['TL_LANG']['DRAGGO']['docs_ai_not_configured']  = 'The AI is not configured. Add an API key under Backend → Draggo → Settings. You can still search the docs on the left without AI.';
$GLOBALS['TL_LANG']['DRAGGO']['docs_no_question']        = 'No question.';
$GLOBALS['TL_LANG']['DRAGGO']['docs_ai_error']           = 'AI request failed: %s';

// Editor: content synchroniser errors
$GLOBALS['TL_LANG']['DRAGGO']['err_no_row_start']         = 'No row start.';
$GLOBALS['TL_LANG']['DRAGGO']['err_row_corrupt']          = 'Row is corrupt (no end).';
$GLOBALS['TL_LANG']['DRAGGO']['err_no_theme_row']         = 'No recognised theme grid row.';
$GLOBALS['TL_LANG']['DRAGGO']['err_theme_row_incomplete'] = 'Theme row incomplete (no end).';
$GLOBALS['TL_LANG']['DRAGGO']['err_grid_struct_single']   = 'Grid structure elements cannot be used on their own.';
$GLOBALS['TL_LANG']['DRAGGO']['err_empty_component']      = 'Empty component.';
$GLOBALS['TL_LANG']['DRAGGO']['err_type_missing']         = 'Element type is missing.';

// Editor: grid presets
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_1']       = '1 column';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_6_6']     = '2 columns (50 / 50)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_4_8']     = 'Sidebar left (33 / 66)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_8_4']     = 'Sidebar right (66 / 33)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_4_4_4']   = '3 columns (thirds)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_3_6_3']   = '3 columns (narrow/wide/narrow)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_3_3_3_3'] = '4 columns (quarters)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_2_8_2']   = 'Centred (narrow content)';
$GLOBALS['TL_LANG']['DRAGGO']['grid_preset_custom']  = 'Custom';

// Editor: style controls
$GLOBALS['TL_LANG']['DRAGGO']['style_ph_link_before'] = 'e.g. → or 🔗';
$GLOBALS['TL_LANG']['DRAGGO']['style_ph_link_after']  = 'e.g. ↗';
$GLOBALS['TL_LANG']['DRAGGO']['style_icon_width']     = 'Icon width (px)';
$GLOBALS['TL_LANG']['DRAGGO']['style_image_width']    = 'Image width (px)';
$GLOBALS['TL_LANG']['DRAGGO']['style_ph_custom_css']  = 'selector { color: red } — or just declarations';

// Editor: built-in icon names
$GLOBALS['TL_LANG']['DRAGGO']['icon_check']         = 'Check';
$GLOBALS['TL_LANG']['DRAGGO']['icon_check_circle']  = 'Check (circle)';
$GLOBALS['TL_LANG']['DRAGGO']['icon_x']             = 'Close';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_right']   = 'Arrow right';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_left']    = 'Arrow left';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_up']      = 'Arrow up';
$GLOBALS['TL_LANG']['DRAGGO']['icon_arrow_down']    = 'Arrow down';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_right'] = 'Chevron right';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_left']  = 'Chevron left';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_down']  = 'Chevron down';
$GLOBALS['TL_LANG']['DRAGGO']['icon_chevron_up']    = 'Chevron up';
$GLOBALS['TL_LANG']['DRAGGO']['icon_star']          = 'Star';
$GLOBALS['TL_LANG']['DRAGGO']['icon_heart']         = 'Heart';
$GLOBALS['TL_LANG']['DRAGGO']['icon_home']          = 'Home';
$GLOBALS['TL_LANG']['DRAGGO']['icon_user']          = 'User';
$GLOBALS['TL_LANG']['DRAGGO']['icon_phone']         = 'Phone';
$GLOBALS['TL_LANG']['DRAGGO']['icon_search']        = 'Search';
$GLOBALS['TL_LANG']['DRAGGO']['icon_menu']          = 'Menu';
$GLOBALS['TL_LANG']['DRAGGO']['icon_clock']         = 'Clock';
$GLOBALS['TL_LANG']['DRAGGO']['icon_calendar']      = 'Calendar';
$GLOBALS['TL_LANG']['DRAGGO']['icon_map_pin']       = 'Location';
$GLOBALS['TL_LANG']['DRAGGO']['icon_external_link'] = 'External link';
$GLOBALS['TL_LANG']['DRAGGO']['icon_settings']      = 'Settings';

// Editor: Font Awesome picker groups
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_general']       = 'General';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_arrows']        = 'Arrows';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_contact']       = 'Contact & location';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_media']         = 'Media';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_commerce']      = 'Commerce & time';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_files']         = 'Files & web';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_business']      = 'Business & symbols';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_brands_social'] = 'Brands (social)';
$GLOBALS['TL_LANG']['DRAGGO']['fa_group_brands']        = 'Brands';

// Editor: dynamic tags (insert tag picker)
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_page']         = 'Page';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_title']         = 'Page title';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_headline']      = 'Page headline';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_headline_hint'] = 'Navigation/SEO title.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_description']   = 'Page description';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_alias']         = 'Page alias';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_page_id']            = 'Page ID';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_root_title']         = 'Root page title';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_root_title_hint']    = 'Title of the website root.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_member']       = 'Member';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_firstname']          = 'First name';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_lastname']           = 'Last name';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_username']           = 'Username';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_email']              = 'Email';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_datetime']     = 'Date & time';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_date_today']         = 'Date (today)';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_time']               = 'Time';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_year']               = 'Year';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_datetime']           = 'Date & time';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_group_link']         = 'Link / reference';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_page']          = 'Link to page …';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_page_hint']     = 'Replace ID with the page ID.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_news']          = 'News link …';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_news_hint']     = 'Replace ID with the news ID.';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_link_email']         = 'Email link …';
$GLOBALS['TL_LANG']['DRAGGO']['dyn_env_url']            = 'Environment URL';

// Frontend output (follows the page language)
$GLOBALS['TL_LANG']['DRAGGO']['fe_close']              = 'Close';
$GLOBALS['TL_LANG']['DRAGGO']['fe_prev']               = 'Previous';
$GLOBALS['TL_LANG']['DRAGGO']['fe_next']               = 'Next';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ba_before']          = 'Before';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ba_after']           = 'After';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ba_compare']         = 'Before/after comparison';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_expired']         = 'Expired';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_days']            = 'Days';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_hours']           = 'Hrs';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_minutes']         = 'Min';
$GLOBALS['TL_LANG']['DRAGGO']['fe_cd_seconds']         = 'Sec';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_none']          = 'No form selected yet — create or link one in the editor.';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_no_fields']     = 'Form has no fields — add fields in the editor.';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_hidden']        = 'Hidden field';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_captcha']       = 'Security question';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_spam']          = 'Spam protection';
$GLOBALS['TL_LANG']['DRAGGO']['fe_form_submit']        = 'Submit';
$GLOBALS['TL_LANG']['DRAGGO']['fe_global_none']        = 'Global block — no unit selected';
$GLOBALS['TL_LANG']['DRAGGO']['fe_global_self']        = 'Global block #%s — self-reference';
$GLOBALS['TL_LANG']['DRAGGO']['fe_global_empty']       = 'Global block #%s — empty or unpublished';
$GLOBALS['TL_LANG']['DRAGGO']['fe_loop_more']          = 'More →';
$GLOBALS['TL_LANG']['DRAGGO']['fe_map_consent']        = 'To protect your data, the map is only loaded from Google after your consent.';
$GLOBALS['TL_LANG']['DRAGGO']['fe_map_load']           = 'Load map';
$GLOBALS['TL_LANG']['DRAGGO']['on_empty']              = 'Opening hours — please enter times (✎ edit)';
$GLOBALS['TL_LANG']['DRAGGO']['on_open']               = 'Open now';
$GLOBALS['TL_LANG']['DRAGGO']['on_closed']             = 'Closed';
$GLOBALS['TL_LANG']['DRAGGO']['on_closes']             = 'closes';
$GLOBALS['TL_LANG']['DRAGGO']['on_opens']              = 'opens';
$GLOBALS['TL_LANG']['DRAGGO']['on_days']               = 'Mon,Tue,Wed,Thu,Fri,Sat,Sun';
$GLOBALS['TL_LANG']['DRAGGO']['fe_ph_page_title']      = 'Page title';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_title']           = 'Title';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_teaser']          = 'Teaser';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_image']           = 'Lead image';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_date']            = 'Date';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_author']          = 'Author';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_subheadline']     = 'Subheadline';
$GLOBALS['TL_LANG']['DRAGGO']['fe_rf_content']         = 'Post content';
$GLOBALS['TL_LANG']['DRAGGO']['fe_search_placeholder'] = 'Search …';
$GLOBALS['TL_LANG']['DRAGGO']['fe_search_button']      = 'Search';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_facebook']     = 'Share on Facebook';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_linkedin']     = 'Share on LinkedIn';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_email']        = 'Share by email';
$GLOBALS['TL_LANG']['DRAGGO']['fe_share_copy']         = 'Copy link';
$GLOBALS['TL_LANG']['DRAGGO']['fe_theme_toggle']       = 'Toggle light/dark mode';
$GLOBALS['TL_LANG']['DRAGGO']['fe_theme_toggle_title'] = 'Light / dark';
$GLOBALS['TL_LANG']['DRAGGO']['fe_toc_title']          = 'Contents';
$GLOBALS['TL_LANG']['DRAGGO']['fe_toc_label']          = 'Table of contents';
$GLOBALS['TL_LANG']['DRAGGO']['fe_video_play']         = 'Play video';
$GLOBALS['TL_LANG']['DRAGGO']['fe_nav_empty']          = 'No navigation items found (check the start page).';
$GLOBALS['TL_LANG']['DRAGGO']['fe_nav_menu']           = 'Menu';
$GLOBALS['TL_LANG']['DRAGGO']['fe_toolbar_edit']       = 'Edit with Draggo';

// Backend area lock screen (EditionLockListener)
$GLOBALS['TL_LANG']['DRAGGO']['lock_area_text']   = 'This area is locked until a valid licence is stored. Enter a licence key under <strong>Settings → Draggo Licence management</strong>.';
$GLOBALS['TL_LANG']['DRAGGO']['lock_to_settings'] = 'Go to settings →';
$GLOBALS['TL_LANG']['DRAGGO']['lock_back']        = '← Back to overview';

// AI provider and custom block types
$GLOBALS['TL_LANG']['DRAGGO']['ai_no_key']                  = 'No Claude API key stored (Backend → Draggo → Settings).';
$GLOBALS['TL_LANG']['DRAGGO']['ai_request_failed']          = 'AI request failed: %s';
$GLOBALS['TL_LANG']['DRAGGO']['ai_error_generic']           = 'Error';
$GLOBALS['TL_LANG']['DRAGGO']['ai_error']                   = 'AI error: %s';
$GLOBALS['TL_LANG']['DRAGGO']['ai_key_not_claude']         = 'The stored key was rejected by Anthropic and does not look like a Claude key (Claude keys start with "sk-ant-"). Enter a Claude API key from console.anthropic.com under Backend → Draggo → Settings.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_label_missing']    = 'Label is missing.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_field_count']      = '1 to 20 fields required.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_field_duplicate']  = 'Duplicate field name "%s".';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_field_type']       = 'Unknown field type "%s".';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_select_options']   = 'Select field "%s" needs options.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_template_missing'] = 'Template is missing.';
$GLOBALS['TL_LANG']['DRAGGO']['err_block_part_class'] = 'Part "%s" is not marked in the template — class "%s" is missing.';
$GLOBALS['TL_LANG']['DRAGGO']['err_tpl_forbidden']          = 'Construct not allowed in template: %s';
$GLOBALS['TL_LANG']['DRAGGO']['err_tpl_error']              = 'Template error: %s';

// Misc editor data
$GLOBALS['TL_LANG']['DRAGGO']['err_upload_failed']      = 'Upload failed.';
$GLOBALS['TL_LANG']['DRAGGO']['err_form_field_type']    = 'Unknown field type.';
$GLOBALS['TL_LANG']['DRAGGO']['copy_suffix']            = '(copy)';
$GLOBALS['TL_LANG']['DRAGGO']['history_before_restore'] = 'Before restore';
$GLOBALS['TL_LANG']['DRAGGO']['form_default_title']     = 'Form';
$GLOBALS['TL_LANG']['DRAGGO']['component_default_title'] = 'Component';
$GLOBALS['TL_LANG']['DRAGGO']['history_restore_point']   = 'Restore point';

// "Links" = left (position/alignment). Kept apart from the hyperlink
// meaning, which the editor's exact-match dictionary already uses.
$GLOBALS['TL_LANG']['DRAGGO']['style_left'] = 'Left';

// Automatic restore points (History)
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_open']        = 'Editor opened';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_delete']      = 'Before deleting';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_restructure'] = 'Before changing the structure';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_template']    = 'Before inserting a template';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_header_layout'] = 'Before changing the header layout';
$GLOBALS['TL_LANG']['DRAGGO']['err_header_layout_unit'] = 'Header layouts can only be applied to header units.';
$GLOBALS['TL_LANG']['DRAGGO']['history_auto_convert']     = 'Before converting the grid';
