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
use Contao\StringUtil;

/**
 * Drops a core "headline" content element that has no text. Contao renders it
 * as an empty <h2 class="content-headline"></h2>, which only adds stray
 * spacing — e.g. after one is added by accident in the editor and never
 * filled. The element itself is untouched (still editable / deletable); only
 * its empty output is suppressed.
 */
#[AsHook('getContentElement')]
final class EmptyHeadlineListener
{
    public function __invoke(ContentModel $model, string $buffer, mixed $element): string
    {
        if ($model->type !== 'headline') {
            return $buffer;
        }
        $headline = StringUtil::deserialize($model->headline, true);
        $text = trim(strip_tags((string) ($headline['value'] ?? '')));

        return $text === '' ? '' : $buffer;
    }
}
