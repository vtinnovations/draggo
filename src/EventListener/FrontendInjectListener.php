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

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Vtinnovations\Draggo\Editor\ContentSynchronizer;
use Vtinnovations\Draggo\Unit\UnitContentRenderer;

/**
 * Auto-places global Draggo header/footer units on every frontend page —
 * published "header" units right after <body>, "footer" units before </body> —
 * so the user does not have to wire a frontend module into the page layout.
 * (If a unit is also placed manually via a module, disable it here by
 * unpublishing one of them.)
 */
#[AsHook('outputFrontendTemplate')]
final class FrontendInjectListener
{
    public function __construct(
        private readonly ContentSynchronizer $synchronizer,
        private readonly UnitContentRenderer $renderer,
    ) {
    }

    public function __invoke(string $buffer, string $template): string
    {
        // Licence state is deliberately NOT checked: published header/footer
        // units are part of the live site and keep rendering whatever the
        // licence state. Only editing them is licence-gated.

        // Only touch full HTML page documents.
        if (stripos($buffer, '</body>') === false || stripos($buffer, '<body') === false) {
            return $buffer;
        }

        global $objPage;
        $rootId = (int) ($objPage->rootId ?? 0);

        $header = $this->renderUnits('header', $rootId);
        if ($header !== '') {
            // Sticky must sit on the <header> wrapper (relative to <body>, which
            // is tall) — not on the short inner unit, where it would never stick.
            //
            // position:sticky, NOT fixed: a fixed header leaves the flow and
            // covers the top of the first section, and nothing here can know
            // its height to offset the body by. Sticky keeps its own flow space
            // and needs no offset.
            $sticky = $this->synchronizer->hasStickyUnit('header', $rootId)
                ? ' style="position:sticky;top:0;z-index:99999;"'
                : '';
            $buffer = preg_replace('/(<body\b[^>]*>)/i', '$1' . $this->escapeReplacement('<header class="draggo-auto-header"' . $sticky . '>' . $header . '</header>'), $buffer, 1) ?? $buffer;
        }

        $footer = $this->renderUnits('footer', $rootId);
        if ($footer !== '') {
            $buffer = str_replace('</body>', '<footer class="draggo-auto-footer">' . $footer . '</footer></body>', $buffer);
        }

        return $buffer;
    }

    private function renderUnits(string $type, int $rootId): string
    {
        $html = '';
        foreach ($this->synchronizer->publishedUnitIds($type, $rootId) as $id) {
            $html .= $this->renderer->render($id);
        }

        return $html;
    }

    /** preg_replace treats $ / \ in the replacement specially — neutralise. */
    private function escapeReplacement(string $s): string
    {
        return str_replace(['\\', '$'], ['\\\\', '\\$'], $s);
    }
}
