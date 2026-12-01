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

namespace Vtinnovations\Draggo\Unit;

use Contao\ContentModel;
use Contao\Controller;
use Contao\CoreBundle\Framework\ContaoFramework;
use Doctrine\DBAL\Connection;
use Vtinnovations\Draggo\Css\CssGenerator;
use Vtinnovations\Draggo\Layout\LayoutStyleCompiler;

/**
 * Renders the content elements of a global unit (tl_content rows with
 * ptable='tl_draggo_unit'). Reuses Contao's own content-element rendering, so
 * grid wrappers and every core/3rd-party element behave as on a normal article.
 * Output is wrapped so units can be made sticky.
 */
final class UnitContentRenderer
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly Connection $connection,
        private readonly LayoutStyleCompiler $compiler,
        private readonly CssGenerator $cssGenerator,
    ) {
    }

    public function render(int $unitId): string
    {
        if ($unitId <= 0) {
            return '';
        }

        $unit = $this->connection->fetchAssociative(
            'SELECT type, sticky, draggo_layout FROM tl_draggo_unit WHERE id = :id',
            ['id' => $unitId],
        );
        if ($unit === false) {
            return '';
        }

        $this->framework->initialize();

        /** @var ContentModel $contentAdapter */
        $contentAdapter = $this->framework->getAdapter(ContentModel::class);
        $elements = $contentAdapter->findPublishedByPidAndTable($unitId, 'tl_draggo_unit');

        $inner = '';
        if ($elements !== null) {
            /** @var Controller $controller */
            $controller = $this->framework->getAdapter(Controller::class);
            foreach ($elements as $element) {
                $inner .= $controller->getContentElement($element);
            }
        }

        // Per-element styles for the unit's content (the page CSS cache only
        // covers page articles, not units) → emit them here so element/nav
        // styling works inside header/footer.
        try {
            $rows = $this->connection->fetchAllAssociative(
                "SELECT id, draggo_layout FROM tl_content
                 WHERE ptable = 'tl_draggo_unit' AND pid = :pid AND draggo_layout IS NOT NULL AND draggo_layout != ''",
                ['pid' => $unitId],
            );
            $built = $this->cssGenerator->buildFromRows($rows);
            if ($built['css'] !== '') {
                $inner = '<style>' . $built['css'] . '</style>' . $inner;
            }
        } catch (\Throwable) {
            // table column missing etc. → skip styling, still render content
        }

        $type = preg_replace('/[^a-z]/', '', (string) $unit['type']);

        // Container layout for the unit (bg / display / spacing …).
        $layout = [];
        if (\is_string($unit['draggo_layout'] ?? null) && $unit['draggo_layout'] !== '') {
            $decoded = json_decode((string) $unit['draggo_layout'], true);
            $layout = \is_array($decoded) ? $decoded : [];
        }
        $style = $this->compiler->containerStyle($layout);
        if (($unit['sticky'] ?? '') === '1') {
            $style .= 'position:sticky;top:0;z-index:99999;';
        }

        // Boxed: centre the content while the unit stays full-width. The width
        // comes from the chosen container token — hardcoding 1140px here made
        // a header set to "Site container (1440px)" render narrower than the
        // page content below it.
        $boxed = ($layout['width'] ?? 'full') === 'boxed' && empty($layout['display']);
        if ($boxed) {
            $inner = '<div style="width:100%;max-width:' . $this->compiler->boxedMaxWidth($layout) . ';margin:0 auto;">' . $inner . '</div>';
        }

        // Advanced panel (same as article containers): user classes / id, plus
        // custom CSS + per-device visibility scoped to a per-unit hook class.
        $hook = 'draggo-unit-' . $unitId;
        $classes = 'draggo-unit draggo-unit--' . $type . ' ' . $hook;
        $userClass = trim(preg_replace('/[^A-Za-z0-9 _-]/', '', (string) ($layout['cssClass'] ?? '')) ?? '');
        if ($userClass !== '') {
            $classes .= ' ' . $userClass;
        }
        $userId = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($layout['cssId'] ?? '')) ?? '';
        $idAttr = $userId !== '' ? ' id="' . htmlspecialchars($userId, ENT_QUOTES) . '"' : '';

        // Per-device overrides (tablet/mobile padding, background, spacing …).
        // Page containers get these from ContainerLayoutListener; units emitted
        // only their base inline style, so everything set in the mobile and
        // tablet tabs of a header or footer was silently dropped.
        $unitCss = $this->compiler->responsiveBlock('.' . $hook, $layout)
            . $this->compiler->customCssScoped('.' . $hook, $layout['customCss'] ?? '')
            . $this->compiler->visibilityCss('.' . $hook, $layout);
        if ($unitCss !== '') {
            $inner = '<style>' . $unitCss . '</style>' . $inner;
        }

        return '<div class="' . htmlspecialchars($classes, ENT_QUOTES) . '"' . $idAttr . ' style="' . htmlspecialchars($style, ENT_QUOTES) . '">' . $inner . '</div>';
    }
}
