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

/**
 * Accent words in headings without HTML: "Let's make the problem *Solvable.*"
 * → the starred words get <em class="draggo-accent"> (colour: Style →
 * Typography → "Accent colour"). Applies to headline + text element headings.
 */
#[AsHook('getContentElement')]
final class HeadingAccentListener
{
    public function __invoke(ContentModel $model, string $buffer, mixed $element): string
    {
        if (!\in_array($model->type, ['headline', 'text'], true) || !str_contains($buffer, '*')) {
            return $buffer;
        }

        $accent = static fn (array $m): string => $m[1] . (preg_replace('/\*([^*<>\n]+)\*/', '<em class="draggo-accent">$1</em>', $m[3]) ?? $m[3]) . $m[4];

        // Real heading tags (headline element / text element title) …
        $buffer = preg_replace_callback('#(<(h[1-6])\b[^>]*>)(.*?)(</\2>)#s', $accent, $buffer) ?? $buffer;

        // … and a headline element rendered as <div class="… content-headline">
        // (its text never contains nested divs). The text body stays untouched.
        return preg_replace_callback('#(<(div)\b[^>]*\bcontent-headline\b[^>]*>)([^<]*(?:<(?!/?div)[^<]*)*)(</div>)#s', $accent, $buffer) ?? $buffer;
    }
}
