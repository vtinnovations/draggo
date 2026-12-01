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
use Contao\FormText;
use Contao\Widget;

/**
 * Contao renders text fields with the "time" check as type="text" (it only
 * maps date → type="date"). Give them the native time picker: the browser
 * submits "HH:MM", which Contao's time validation (H:i) accepts unchanged.
 */
#[AsHook('parseWidget')]
final class FormTimeInputListener
{
    public function __invoke(string $buffer, Widget $widget): string
    {
        if (!$widget instanceof FormText || (string) $widget->rgxp !== 'time') {
            return $buffer;
        }

        return preg_replace('/(<input\b[^>]*\btype=")text(")/', '$1time$2', $buffer, 1) ?? $buffer;
    }
}
