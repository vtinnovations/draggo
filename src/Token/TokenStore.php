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

namespace Vtinnovations\Draggo\Token;

use Doctrine\DBAL\Connection;
use Vtinnovations\Draggo\I18n\Lang;

/**
 * Design-token store (Roadmap Phase E). Tokens are named design values
 * (colour/spacing/font/radius/shadow) exposed to the page as CSS custom
 * properties `--bld-{type}-{token}` and referenced by elements via var().
 * One central definition → change once, every reference updates.
 */
final class TokenStore
{
    public const TYPES = ['color', 'space', 'font', 'radius', 'shadow', 'container'];

    /** One container width: number + unit (desktop required, tablet/mobile optional). */
    private const WIDTH_RE = '/^\d+(\.\d+)?(px|%|rem|em|vw)$/';

    public function __construct(private readonly Connection $connection)
    {
    }

    /**
     * @return list<array{id:int,type:string,token:string,label:string,value:string,darkValue:string}>
     */
    public function all(): array
    {
        try {
            $rows = $this->connection->fetchAllAssociative(
                'SELECT id, type, token, label, value, darkValue FROM tl_draggo_token ORDER BY type, sorting, id',
            );
        } catch (\Throwable) {
            // darkValue column not migrated yet → retry without it.
            try {
                $rows = $this->connection->fetchAllAssociative('SELECT id, type, token, label, value FROM tl_draggo_token ORDER BY type, sorting, id');
            } catch (\Throwable) {
                return []; // table not migrated yet
            }
        }

        return array_map(static fn (array $r): array => [
            'id'        => (int) $r['id'],
            'type'      => (string) $r['type'],
            'token'     => (string) $r['token'],
            'label'     => (string) $r['label'],
            'value'     => (string) $r['value'],
            'darkValue' => (string) ($r['darkValue'] ?? ''),
        ], $rows);
    }

    /**
     * Create or update a token. Returns its id.
     *
     * @param array<string,mixed> $data
     */
    public function save(array $data, int $tstamp): int
    {
        $type = \in_array($data['type'] ?? '', self::TYPES, true) ? (string) $data['type'] : 'color';
        $token = self::slug((string) ($data['token'] ?? ''));
        if ($token === '') {
            throw new \InvalidArgumentException('Token name required.');
        }
        $label = trim((string) ($data['label'] ?? ''));
        $value = $type === 'container'
            ? $this->containerValue((string) ($data['value'] ?? ''))
            : $this->cleanValue((string) ($data['value'] ?? ''));
        // Dark value only meaningful for colour tokens; cleaned the same way.
        $darkValue = $type === 'color' ? $this->cleanValue((string) ($data['darkValue'] ?? '')) : '';

        // The slug becomes a CSS custom property name, so two tokens of one type
        // cannot share it: cssVars() would emit both and the later declaration
        // would silently win, leaving the first token dead. Refuse instead of
        // auto-suffixing — the operator chose the name and should see the clash.
        $id = (int) ($data['id'] ?? 0);
        $clash = $this->connection->fetchOne(
            'SELECT label FROM tl_draggo_token WHERE type = :type AND token = :token AND id != :id LIMIT 1',
            ['type' => $type, 'token' => $token, 'id' => $id],
        );
        if ($clash !== false) {
            throw new \InvalidArgumentException(Lang::t('err_token_duplicate', $token, (string) $clash));
        }

        $row = ['type' => $type, 'token' => $token, 'label' => $label, 'value' => $value, 'darkValue' => $darkValue, 'tstamp' => $tstamp];

        if ($id > 0) {
            $this->connection->update('tl_draggo_token', $row, ['id' => $id]);

            return $id;
        }
        $this->connection->insert('tl_draggo_token', $row);

        return (int) $this->connection->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->connection->delete('tl_draggo_token', ['id' => $id]);
    }

    /**
     * Build the `:root{…}` CSS custom-property block (empty string if none).
     * Colour tokens with a dark value also emit a dark override that follows the
     * OS preference AND a manual [data-draggo-theme] choice on <html>.
     */
    public function cssVars(): string
    {
        $rows = $this->all();
        if ($rows === []) {
            return '';
        }
        $decls = '';
        $dark = '';
        $tablet = '';
        $mobile = '';
        foreach ($rows as $r) {
            // Container width: "desktop|tablet|mobile" → one variable that
            // changes per breakpoint (same breakpoints as the editor/grid).
            if ($r['type'] === 'container') {
                [$d, $t, $m] = array_pad(explode('|', $r['value']), 3, '');
                $var = '--bld-container-' . $r['token'];
                $decls .= $d !== '' ? $var . ':' . $d . ';' : '';
                $tablet .= $t !== '' ? $var . ':' . $t . ';' : '';
                $mobile .= $m !== '' ? $var . ':' . $m . ';' : '';
                continue;
            }
            $decls .= '--bld-' . $r['type'] . '-' . $r['token'] . ':' . $r['value'] . ';';
            if ($r['type'] === 'color' && ($r['darkValue'] ?? '') !== '') {
                $dark .= '--bld-color-' . $r['token'] . ':' . $r['darkValue'] . ';';
            }
        }
        $css = ':root{' . $decls . '}';
        if ($tablet !== '') {
            $css .= '@media (max-width:991px){:root{' . $tablet . '}}';
        }
        if ($mobile !== '') {
            $css .= '@media (max-width:767px){:root{' . $mobile . '}}';
        }
        if ($dark !== '') {
            // OS dark (only when the visitor hasn't manually chosen) + explicit dark.
            $css .= '@media (prefers-color-scheme:dark){:root:not([data-draggo-theme]){' . $dark . '}}';
            $css .= ':root[data-draggo-theme="dark"]{' . $dark . '}';
        }

        return $css;
    }

    /** "1140px|960px|100%" — invalid parts dropped; desktop is required. */
    private function containerValue(string $v): string
    {
        $parts = array_map('trim', array_pad(explode('|', $v), 3, ''));
        $parts = array_map(static fn (string $p): string => preg_match(self::WIDTH_RE, $p) ? $p : '', \array_slice($parts, 0, 3));
        if ($parts[0] === '') {
            throw new \InvalidArgumentException('Container width: desktop width required (e.g. 1140px).');
        }

        return implode('|', $parts);
    }

    /** Strip anything that could break out of a declaration. */
    /**
     * Token name → CSS custom-property slug.
     *
     * Transliterate before stripping: a plain strip turns "Ünï" into "n" and
     * collapses different umlaut names onto the same slug. In a German-first
     * product those names are the normal case, not an edge case.
     */
    public static function slug(string $name): string
    {
        $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name);
        if ($ascii === false) {
            $ascii = $name;
        }
        // //TRANSLIT can emit quoting artefacts such as "u for ü on some libc
        // builds — drop anything that is not a word character or a dash.
        $slug = strtolower((string) preg_replace('/[^A-Za-z0-9-]/', '', $ascii));

        return trim($slug, '-');
    }

    private function cleanValue(string $v): string
    {
        $v = trim($v);
        $v = str_replace(['{', '}', '<', '>', ';', '/*', '*/'], '', $v);

        return substr($v, 0, 512);
    }
}
