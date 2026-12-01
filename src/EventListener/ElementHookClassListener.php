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
 * Scoped element CSS targets .draggo-el-{id}, and that hook class is stored in
 * the element's cssID. Copying an element (container duplicate, paste, Contao
 * backend copy) copies the cssID too, so the copy still says draggo-el-{oldId}
 * and none of its own styles match. Rewrite a foreign hook class on the
 * element's outer tag to its own id at render time — independent of how it
 * was copied. Only the first tag is touched: nested markup (e.g. an included
 * global unit) keeps its own classes.
 */
#[AsHook('getContentElement')]
final class ElementHookClassListener
{
    public function __invoke(ContentModel $model, string $buffer, mixed $element): string
    {
        $id = (int) $model->id;
        if ($id <= 0 || !str_contains($buffer, 'draggo-el-')) {
            return $buffer;
        }

        return preg_replace_callback(
            '/^(\s*(?:<style\b[^>]*>.*?<\/style>\s*)*<[a-z][a-z0-9-]*\b[^>]*?\bclass=")([^"]*)(")/is',
            static function (array $m) use ($id): string {
                $classes = preg_replace('/(?<![\w-])draggo-el-\d+(?![\w-])/', 'draggo-el-' . $id, $m[2]) ?? $m[2];
                // Collapse a duplicate if the element already had its own class.
                $classes = implode(' ', array_unique(preg_split('/\s+/', trim($classes)) ?: []));

                return $m[1] . $classes . $m[3];
            },
            $buffer,
            1,
        ) ?? $buffer;
    }
}
