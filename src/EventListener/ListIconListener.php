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

namespace Vtinnovations\Draggo\EventListener;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Vtinnovations\Draggo\Icon\IconLibrary;

/**
 * Icon bullets for the core "list" element (Style → List → "Icon instead of
 * bullets"). Prepends the chosen icon to every <li> and wraps the entry text,
 * so the item can be laid out as icon + text column (CSS from
 * LayoutStyleCompiler::scoped()).
 */
#[AsHook('getContentElement')]
final class ListIconListener
{
    public function __invoke(ContentModel $model, string $buffer, mixed $element): string
    {
        if ($model->type !== 'list' || empty($model->draggo_layout)) {
            return $buffer;
        }
        $layout = json_decode((string) $model->draggo_layout, true);
        $key = \is_array($layout) ? (string) ($layout['listIcon'] ?? '') : '';
        $img = \is_array($layout) ? (string) ($layout['listImage'] ?? '') : '';
        // An image bullet wins over the icon (path whitelisted by InputSanitizer).
        if ($img !== '' && str_starts_with($img, 'files/') && !str_contains($img, '..')) {
            $src = '/' . implode('/', array_map('rawurlencode', explode('/', $img)));
            $prefix = '<span class="draggo-li-icon" aria-hidden="true"><img class="draggo-li-img" src="' . htmlspecialchars($src, ENT_QUOTES) . '" alt="" loading="lazy" decoding="async"></span>';
        } else {
            if ($key === '') {
                return $buffer;
            }
            $icon = IconLibrary::render($key);
            if ($icon === '') {
                return $buffer;
            }
            $prefix = '<span class="draggo-li-icon" aria-hidden="true"><span class="draggo-li-ico">' . $icon . '</span></span>';
        }

        return preg_replace_callback(
            '#<li(\s[^>]*)?>(.*?)</li>#s',
            static function (array $m) use ($prefix): string {
                $attrs = $m[1] ?? '';
                if (preg_match('/\sclass="([^"]*)"/', $attrs)) {
                    $attrs = preg_replace('/\sclass="([^"]*)"/', ' class="$1 draggo-li"', $attrs, 1) ?? $attrs;
                } else {
                    $attrs .= ' class="draggo-li"';
                }

                return '<li' . $attrs . '>' . $prefix . '<span class="draggo-li-text">' . trim($m[2]) . '</span></li>';
            },
            $buffer,
        ) ?? $buffer;
    }
}
