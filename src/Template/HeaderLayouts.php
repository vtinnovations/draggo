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

namespace Vtinnovations\Draggo\Template;

/**
 * Ready-made header layouts for a header unit ("Header layout" picker).
 *
 * A layout is only an ARRANGEMENT: rows → columns → parts (logo, nav, button,
 * social, search, top-bar text, hamburger). build() fills it with the unit's
 * EXISTING parts (logo image, menu source, button text/link + their styles),
 * so switching layouts keeps the branding; only missing parts get defaults.
 * The result is ordinary Draggo rows/columns/elements — fully editable after.
 *
 * Single source of truth: the same definition drives the generated content
 * AND the SVG thumbnail (no parallel JS list to keep in sync).
 */
final class HeaderLayouts
{
    /**
     * key => [group, de, en, rows]. Row: grid preset, mobile preset, optional
     * 'bar' (slim top bar with divider), cols. Col: x = start|center|end,
     * parts, optional 'hideMobile'.
     */
    private const DEFS = [
        'classic' => ['classic', 'Klassisch', 'Classic', [
            ['grid' => '4-8', 'mobile' => '4-8', 'cols' => [['x' => 'start', 'parts' => ['logo']], ['x' => 'end', 'parts' => ['nav', 'button']]]],
        ]],
        'classic-center-nav' => ['classic', 'Menü mittig', 'Centred menu', [
            ['grid' => '3-6-3', 'mobile' => '6-6', 'cols' => [['x' => 'start', 'parts' => ['logo']], ['x' => 'center', 'parts' => ['nav']], ['x' => 'end', 'parts' => ['button'], 'hideMobile' => true]]],
        ]],
        'classic-logo-right' => ['classic', 'Logo rechts', 'Logo right', [
            ['grid' => '8-4', 'mobile' => '8-4', 'cols' => [['x' => 'start', 'parts' => ['nav', 'button']], ['x' => 'end', 'parts' => ['logo']]]],
        ]],
        'classic-search' => ['classic', 'Mit Suche', 'With search', [
            ['grid' => '3-6-3', 'mobile' => '6-6', 'cols' => [['x' => 'start', 'parts' => ['logo']], ['x' => 'center', 'parts' => ['nav']], ['x' => 'end', 'parts' => ['search', 'button'], 'hideMobile' => true]]],
        ]],
        'centered-stacked' => ['centered', 'Logo oben, Menü darunter', 'Logo above, menu below', [
            ['grid' => '1', 'mobile' => '', 'cols' => [['x' => 'center', 'parts' => ['logo']]]],
            ['grid' => '1', 'mobile' => '', 'cols' => [['x' => 'center', 'parts' => ['nav']]]],
        ]],
        'centered-split' => ['centered', 'Logo mittig', 'Centred logo', [
            ['grid' => '4-4-4', 'mobile' => '6-6', 'cols' => [['x' => 'start', 'parts' => ['nav']], ['x' => 'center', 'parts' => ['logo']], ['x' => 'end', 'parts' => ['button'], 'hideMobile' => true]]],
        ]],
        'centered-social' => ['centered', 'Logo mittig + Social', 'Centred logo + social', [
            ['grid' => '4-4-4', 'mobile' => '6-6', 'cols' => [['x' => 'start', 'parts' => ['social'], 'hideMobile' => true], ['x' => 'center', 'parts' => ['logo']], ['x' => 'end', 'parts' => ['button']]]],
            ['grid' => '1', 'mobile' => '', 'cols' => [['x' => 'center', 'parts' => ['nav']]]],
        ]],
        'topbar' => ['topbar', 'Top-Bar + Klassisch', 'Top bar + classic', [
            ['bar' => true, 'grid' => '6-6', 'mobile' => '1', 'cols' => [['x' => 'start', 'parts' => ['text']], ['x' => 'end', 'parts' => ['social'], 'hideMobile' => true]]],
            ['grid' => '4-8', 'mobile' => '4-8', 'cols' => [['x' => 'start', 'parts' => ['logo']], ['x' => 'end', 'parts' => ['nav', 'button']]]],
        ]],
        'topbar-centered' => ['topbar', 'Top-Bar + Menü mittig', 'Top bar + centred menu', [
            ['bar' => true, 'grid' => '1', 'mobile' => '', 'cols' => [['x' => 'center', 'parts' => ['text']]]],
            ['grid' => '3-6-3', 'mobile' => '6-6', 'cols' => [['x' => 'start', 'parts' => ['logo']], ['x' => 'center', 'parts' => ['nav']], ['x' => 'end', 'parts' => ['button'], 'hideMobile' => true]]],
        ]],
        'pill' => ['modern', 'Pill-Menü', 'Pill menu', [
            ['grid' => '3-6-3', 'mobile' => '6-6', 'pill' => true, 'cols' => [['x' => 'start', 'parts' => ['logo']], ['x' => 'center', 'parts' => ['nav']], ['x' => 'end', 'parts' => ['button'], 'hideMobile' => true]]],
        ]],
        'minimal' => ['modern', 'Minimal (Hamburger)', 'Minimal (hamburger)', [
            ['grid' => '6-6', 'mobile' => '4-8', 'cols' => [['x' => 'start', 'parts' => ['logo']], ['x' => 'end', 'parts' => ['button', 'burger']]]],
        ]],
        'minimal-centered' => ['modern', 'Minimal, Logo mittig', 'Minimal, centred logo', [
            ['grid' => '4-4-4', 'mobile' => '4-4-4', 'cols' => [['x' => 'start', 'parts' => ['burger']], ['x' => 'center', 'parts' => ['logo']], ['x' => 'end', 'parts' => ['button'], 'hideMobile' => true]]],
        ]],
    ];

    /** Element types a layout can place (reused from the current header). */
    private const PART_TYPES = ['draggo_logo', 'draggo_nav', 'draggo_button', 'draggo_social', 'draggo_search', 'text'];

    private const GROUPS = [
        'classic'  => ['Klassisch', 'Classic'],
        'centered' => ['Zentriert', 'Centred'],
        'topbar'   => ['Mit Top-Bar', 'With top bar'],
        'modern'   => ['Modern', 'Modern'],
    ];

    public static function exists(string $key): bool
    {
        return isset(self::DEFS[$key]);
    }

    /**
     * Picker catalogue: [{key, label, group, svg}] in display order.
     *
     * @return list<array{key:string,label:string,group:string,svg:string}>
     */
    public static function catalog(): array
    {
        $out = [];
        foreach (self::DEFS as $key => [$group, $de, $en, $rows]) {
            $out[] = [
                'key'   => $key,
                'label' => self::t($de, $en),
                'group' => self::t(self::GROUPS[$group][0], self::GROUPS[$group][1]),
                'svg'   => self::thumb($rows),
            ];
        }

        return $out;
    }

    /**
     * Element tree for $key, filled with the unit's current parts.
     *
     * @param list<array<string,mixed>> $current exported rows of the unit (portable field sets)
     * @param list<list<array<string,mixed>>> $earlier rows of earlier states, newest first — fallback
     *        for parts the current header lacks (dropped by a previous layout switch)
     * @return list<array<string,mixed>>
     */
    public static function build(string $key, array $current, array $earlier = []): array
    {
        $rows = self::DEFS[$key][3] ?? [];
        // First existing element of each kind (keeps fields + style layout).
        $found = [];
        $container = 'container';
        foreach ($current as $row) {
            $type = (string) ($row['type'] ?? '');
            if ($type === 'draggo_row_start' && !isset($found['_container']) && \in_array($row['draggo_container'] ?? '', ['container', 'container-fluid'], true)) {
                $found['_container'] = true;
                $container = (string) $row['draggo_container'];
            }
            if (\in_array($type, self::PART_TYPES, true) && !isset($found[$type])) {
                $found[$type] = $row;
            }
        }
        // Missing parts: take them from the newest earlier state that had one.
        foreach ($earlier as $state) {
            foreach ($state as $row) {
                $type = (string) ($row['type'] ?? '');
                if (\in_array($type, self::PART_TYPES, true) && !isset($found[$type])) {
                    $found[$type] = $row;
                }
            }
        }

        $items = [];
        foreach ($rows as $r) {
            $first = true;
            foreach ($r['cols'] as $i => $col) {
                $colLayout = ['alignX' => $col['x'], 'alignY' => 'center'];
                if (!empty($col['hideMobile'])) {
                    $colLayout['hideMobile'] = 1;
                }
                if (!empty($r['bar'])) {
                    $colLayout['minHeight'] = 40; // breathing room above the divider
                }
                if ($first) {
                    $rowLayout = [];
                    if (!empty($r['bar'])) {
                        // Slim top bar: hairline divider; works on light and dark headers.
                        // Only top/bottom spacing ('margin' scale) — a padding/margin
                        // shorthand would zero the .container's side gutter + auto centring.
                        $rowLayout = [
                            'borderStyle' => 'solid',
                            'borderColor' => '#8080804d',
                            'borderWidthBox' => ['unit' => 'px', 'top' => '', 'right' => '', 'bottom' => 1, 'left' => ''],
                            'margin' => 'xs',
                        ];
                    }
                    $start = [
                        'type' => 'draggo_row_start',
                        'draggo_grid_preset' => $r['grid'],
                        'draggo_container' => $container,
                        'draggo_layout' => json_encode(['row' => $rowLayout, 'col' => $colLayout]),
                    ];
                    if (($r['mobile'] ?? '') !== '') {
                        $start['draggo_grid_mobile'] = $r['mobile'];
                    }
                    $items[] = $start;
                    $first = false;
                } else {
                    $items[] = ['type' => 'draggo_col', 'draggo_layout' => json_encode($colLayout)];
                }

                $parts = array_map(static fn (string $p): array => self::part($p, $found, $col['x'], !empty($r['pill'])), $col['parts']);
                if (\count($parts) > 1) {
                    // Several parts side by side → a flex wrapper aligned like the column.
                    $justify = ['start' => 'flex-start', 'center' => 'center', 'end' => 'flex-end'][$col['x']];
                    $items[] = [
                        'type' => 'draggo_row_start',
                        'draggo_grid_preset' => 'wrapper',
                        'draggo_container' => '',
                        'draggo_layout' => json_encode(['col' => ['display' => 'flex', 'flexDirection' => 'row', 'flexAlign' => 'center', 'flexJustify' => $justify, 'flexWrap' => 'nowrap', 'gap' => 'm']]),
                    ];
                    array_push($items, ...$parts);
                    $items[] = ['type' => 'draggo_row_stop'];
                } else {
                    array_push($items, ...$parts);
                }
            }
            $items[] = ['type' => 'draggo_row_stop'];
        }

        return $items;
    }

    /**
     * One part, reusing the unit's existing element of that kind.
     *
     * @param array<string,array<string,mixed>|bool> $found
     * @return array<string,mixed>
     */
    private static function part(string $kind, array $found, string $x, bool $pill): array
    {
        $align = ['start' => 'flex-start', 'center' => 'center', 'end' => 'flex-end'][$x];
        // New (default) parts take the header's own text colour (menu colour,
        // else logo colour), so they are readable on light and dark headers.
        $accent = null;
        foreach ([['draggo_nav', 'navColor'], ['draggo_logo', 'color'], ['draggo_button', 'color']] as [$t, $k]) {
            if ($accent === null && \is_array($found[$t] ?? null)) {
                $c = self::layout($found[$t])[$k] ?? null;
                $accent = \is_string($c) && $c !== '' ? $c : null;
            }
        }
        $tint = static fn (array $l, string $key): array => $accent !== null ? $l + [$key => $accent] : $l;

        switch ($kind) {
            case 'logo':
                return \is_array($found['draggo_logo'] ?? null) ? $found['draggo_logo'] : self::withProps(['type' => 'draggo_logo'], ['draggo_logo_link' => 'home']);
            case 'nav':
            case 'burger':
                $nav = \is_array($found['draggo_nav'] ?? null) ? $found['draggo_nav'] : self::withProps(['type' => 'draggo_nav'], ['draggo_nav_levels' => 1]);
                $l = self::layout($nav);
                $l['navAlign'] = $align;
                if ($kind === 'burger') {
                    // Always a hamburger: the preset toggles the drawer at every width.
                    $nav = self::withProps($nav, ['draggo_nav_preset' => 'hamburger']);
                } else {
                    $nav = self::withProps($nav, ['draggo_nav_preset' => 'horizontal']);
                    $l['navMobileMode'] = ($l['navMobileMode'] ?? '') !== '' ? $l['navMobileMode'] : 'drawer';
                }
                if ($pill) {
                    $l += ['navBg' => '#8080801f', 'navRadius' => 999, 'navPadV' => 8, 'navPadH' => 16, 'navIndicator' => 'box'];
                }
                $nav['draggo_layout'] = json_encode($l);

                return $nav;
            case 'button':
                return \is_array($found['draggo_button'] ?? null) ? $found['draggo_button']
                    : self::withProps(['type' => 'draggo_button'], ['draggo_btn_text' => self::t('Kontakt', 'Contact'), 'draggo_btn_url' => '#']);
            case 'social':
                if (\is_array($found['draggo_social'] ?? null)) {
                    return $found['draggo_social'];
                }
                $row = self::withProps(['type' => 'draggo_social'], ['draggo_social_items' => [
                    ['key' => 'facebook', 'value' => 'https://facebook.com/'],
                    ['key' => 'instagram', 'value' => 'https://instagram.com/'],
                    ['key' => 'linkedin', 'value' => 'https://linkedin.com/'],
                ]]);
                $l = $tint([], 'socialColor');
                if ($l !== []) {
                    $row['draggo_layout'] = json_encode($l);
                }

                return $row;
            case 'search':
                return \is_array($found['draggo_search'] ?? null) ? $found['draggo_search']
                    : self::withProps(['type' => 'draggo_search'], ['draggo_se_ph' => self::t('Suchen …', 'Search …')]);
            case 'text':
                return \is_array($found['text'] ?? null) ? $found['text'] : [
                    'type' => 'text',
                    'text' => '<p>' . self::t('Rufen Sie uns an: +49 000 000000', 'Call us: +1 000 000 0000') . '</p>',
                    'draggo_layout' => json_encode($tint(['fontSize' => 14], 'color')),
                ];
        }

        return ['type' => 'text', 'text' => ''];
    }

    /**
     * Element fields live in the draggo_props JSON column (not real columns);
     * merge $props into it.
     *
     * @param array<string,mixed> $row
     * @param array<string,mixed> $props
     * @return array<string,mixed>
     */
    private static function withProps(array $row, array $props): array
    {
        $cur = !empty($row['draggo_props']) ? json_decode((string) $row['draggo_props'], true) : [];
        $row['draggo_props'] = json_encode(array_merge(\is_array($cur) ? $cur : [], $props), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return $row;
    }

    /** @param array<string,mixed> $row @return array<string,mixed> */
    private static function layout(array $row): array
    {
        $l = !empty($row['draggo_layout']) ? json_decode((string) $row['draggo_layout'], true) : [];

        return \is_array($l) ? $l : [];
    }

    /**
     * Neutral wireframe thumbnail drawn from the row definition.
     *
     * @param list<array<string,mixed>> $rows
     */
    private static function thumb(array $rows): string
    {
        $W = 160;
        $pad = 8;
        $y = 6;
        $body = '';
        foreach ($rows as $r) {
            $bar = !empty($r['bar']);
            $h = $bar ? 12 : 22;
            $widths = $r['grid'] === '1' ? [12] : array_map('intval', explode('-', (string) $r['grid']));
            $x0 = $pad;
            $inner = $W - 2 * $pad;
            foreach ($r['cols'] as $i => $col) {
                $cw = $inner * ($widths[$i] ?? 12) / 12;
                $shapes = array_map(static fn (string $p): array => self::shape($p, $bar, !empty($r['pill'])), $col['parts']);
                $total = array_sum(array_column($shapes, 0)) + 4 * (\count($shapes) - 1);
                $cx = match ($col['x']) { 'center' => $x0 + ($cw - $total) / 2, 'end' => $x0 + $cw - $total, default => $x0 };
                foreach ($shapes as [$sw, $svg]) {
                    $body .= str_replace(['{x}', '{y}'], [(string) round($cx, 1), (string) round($y + $h / 2, 1)], $svg);
                    $cx += $sw + 4;
                }
                $x0 += $cw;
            }
            if ($bar) {
                $body .= '<line x1="' . $pad . '" y1="' . ($y + $h) . '" x2="' . ($W - $pad) . '" y2="' . ($y + $h) . '" stroke="#d9dee6" stroke-width="1"/>';
            }
            $y += $h + 2;
        }
        $H = $y + 4;

        return '<svg viewBox="0 0 ' . $W . ' ' . $H . '" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
            . '<rect x="1" y="1" width="' . ($W - 2) . '" height="' . ($H - 2) . '" rx="5" fill="#ffffff" stroke="#d5dae2"/>'
            . $body . '</svg>';
    }

    /**
     * [width, svg-with-{x}{y}] for one part ({y} = vertical centre).
     *
     * @return array{0:float,1:string}
     */
    private static function shape(string $kind, bool $small, bool $pill): array
    {
        $s = $small ? 0.7 : 1.0;
        $line = static fn (float $w, float $dy = 0): string => '<rect x="{x}" y="{y}" width="' . $w . '" height="2.4" rx="1.2" fill="#b9c1cd" transform="translate(0 ' . (-1.2 + $dy) . ')"/>';

        return match ($kind) {
            'logo' => [26, '<g transform="translate(0 -5.5)"><rect x="{x}" y="{y}" width="26" height="11" rx="2" fill="#3a4250"/></g>'],
            'nav' => [$pill ? 46 : 40, ($pill ? '<rect x="{x}" y="{y}" width="46" height="10" rx="5" fill="#eef0f4" transform="translate(0 -5)"/>' : '')
                . '<g transform="translate(' . ($pill ? 4 : 0) . ' 0)">' . $line(8) . '</g><g transform="translate(' . ($pill ? 16 : 12) . ' 0)">' . $line(8) . '</g><g transform="translate(' . ($pill ? 28 : 24) . ' 0)">' . $line(8) . '</g>'],
            'button' => [18, '<rect x="{x}" y="{y}" width="18" height="8" rx="4" fill="#7c3aed" transform="translate(0 -4)"/>'],
            'social' => [20 * $s, '<g fill="#9aa3af"><circle cx="{x}" cy="{y}" r="' . (2.4 * $s) . '" transform="translate(' . (2.4 * $s) . ' 0)"/><circle cx="{x}" cy="{y}" r="' . (2.4 * $s) . '" transform="translate(' . (10 * $s) . ' 0)"/><circle cx="{x}" cy="{y}" r="' . (2.4 * $s) . '" transform="translate(' . (17.6 * $s) . ' 0)"/></g>'],
            'search' => [14, '<rect x="{x}" y="{y}" width="14" height="7" rx="3.5" fill="none" stroke="#9aa3af" transform="translate(0 -3.5)"/>'],
            'text' => [44 * $s, $line(44 * $s)],
            'burger' => [10, '<g>' . $line(10, -3) . $line(10) . $line(10, 3) . '</g>'],
            default => [0, ''],
        };
    }

    private static function t(string $de, string $en): string
    {
        return str_starts_with((string) ($GLOBALS['TL_LANGUAGE'] ?? 'en'), 'de') ? $de : $en;
    }
}
