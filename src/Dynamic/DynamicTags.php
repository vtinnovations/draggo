<?php

declare(strict_types=1);

/*
 * Draggo
 *
 * Package: vtinnovations/draggo
 * Copyright: V&T Innovations Team
 * Licence: LGPL-3.0-or-later
 * Website: https://v-t.one
 */

namespace Vtinnovations\Draggo\Dynamic;

use Vtinnovations\Draggo\I18n\Lang;

/**
 * Curated catalogue of "Dynamic Tags" (Tier 3, the Contao-native equivalent of
 * Elementor's dynamic tags / WordPress shortcodes). Each entry maps a friendly
 * label to a real Contao insert tag. The editor offers these in a picker that
 * drops the raw insert tag into any text field; resolution happens server-side
 * via Controller::replaceInsertTags — no custom rendering, no new attack surface.
 *
 * @phpstan-type Tag array{label:string, insert:string, hint?:string}
 * @phpstan-type Group array{label:string, tags:list<Tag>}
 */
final class DynamicTags
{
    /**
     * @return list<Group>
     */
    public static function catalog(): array
    {
        return [
            [
                'label' => Lang::t('dyn_group_page'),
                'tags'  => [
                    ['label' => Lang::t('dyn_page_title'), 'insert' => '{{page::title}}'],
                    ['label' => Lang::t('dyn_page_headline'), 'insert' => '{{page::pageTitle}}', 'hint' => Lang::t('dyn_page_headline_hint')],
                    ['label' => Lang::t('dyn_page_description'), 'insert' => '{{page::description}}'],
                    ['label' => Lang::t('dyn_page_alias'), 'insert' => '{{page::alias}}'],
                    ['label' => Lang::t('dyn_page_id'), 'insert' => '{{page::id}}'],
                    ['label' => Lang::t('dyn_root_title'), 'insert' => '{{page::rootTitle}}', 'hint' => Lang::t('dyn_root_title_hint')],
                ],
            ],
            [
                'label' => Lang::t('dyn_group_member'),
                'tags'  => [
                    ['label' => Lang::t('dyn_firstname'), 'insert' => '{{user::firstname}}'],
                    ['label' => Lang::t('dyn_lastname'), 'insert' => '{{user::lastname}}'],
                    ['label' => Lang::t('dyn_username'), 'insert' => '{{user::username}}'],
                    ['label' => Lang::t('dyn_email'), 'insert' => '{{user::email}}'],
                ],
            ],
            [
                'label' => Lang::t('dyn_group_datetime'),
                'tags'  => [
                    ['label' => Lang::t('dyn_date_today'), 'insert' => '{{date::d.m.Y}}'],
                    ['label' => Lang::t('dyn_time'), 'insert' => '{{date::H:i}}'],
                    ['label' => Lang::t('dyn_year'), 'insert' => '{{date::Y}}'],
                    ['label' => Lang::t('dyn_datetime'), 'insert' => '{{date::d.m.Y H:i}}'],
                ],
            ],
            [
                'label' => Lang::t('dyn_group_link'),
                'tags'  => [
                    ['label' => Lang::t('dyn_link_page'), 'insert' => '{{link_url::ID}}',  'hint' => Lang::t('dyn_link_page_hint')],
                    ['label' => Lang::t('dyn_link_news'), 'insert' => '{{news_url::ID}}',  'hint' => Lang::t('dyn_link_news_hint')],
                    ['label' => Lang::t('dyn_link_email'), 'insert' => '{{email_url::mail@example.com}}'],
                ],
            ],
            [
                'label' => 'System',
                'tags'  => [
                    ['label' => Lang::t('dyn_env_url'), 'insert' => '{{env::url}}'],
                    ['label' => 'Host',             'insert' => '{{env::host}}'],
                    ['label' => 'Request-URI',      'insert' => '{{env::request}}'],
                ],
            ],
        ];
    }
}
