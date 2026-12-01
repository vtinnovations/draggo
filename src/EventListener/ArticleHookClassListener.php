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
use Contao\FrontendTemplate;
use Contao\Module;

/**
 * Container CSS targets .draggo-art-{id}, stored in tl_article.cssID. A copied
 * container keeps the original's draggo-art-{oldId}, so its own layout
 * (padding, background, width …) never matches. Rewrite the hook class to the
 * article's own id at render time (counterpart of ElementHookClassListener).
 */
#[AsHook('compileArticle')]
final class ArticleHookClassListener
{
    /**
     * @param array<string,mixed> $data
     */
    public function __invoke(FrontendTemplate $template, array $data, Module $module): void
    {
        $id = (int) ($data['id'] ?? 0);
        // Module::generate() builds the template class from $module->cssID
        // AFTER compile() (where this hook runs), so fix the cssID itself.
        $cssID = $module->cssID;
        $cssID = \is_array($cssID) ? $cssID : [];
        $class = (string) ($cssID[1] ?? '');
        if ($id <= 0 || !str_contains($class, 'draggo-art-')) {
            return;
        }
        $class = preg_replace('/(?<![\w-])draggo-art-\d+(?![\w-])/', 'draggo-art-' . $id, $class) ?? $class;
        $module->cssID = [(string) ($cssID[0] ?? ''), implode(' ', array_unique(preg_split('/\s+/', trim($class)) ?: []))];
    }
}
