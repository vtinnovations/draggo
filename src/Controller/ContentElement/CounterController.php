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

namespace Vtinnovations\Draggo\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Animated number counter (Tier 2). Counts from start→end when scrolled into
 * view (draggo-frontend.js). prefix/suffix for units like "+" or "%".
 */
#[AsContentElement(category: 'draggo', type: 'draggo_counter')]
class CounterController extends AbstractDraggoElementController
{
    use ScopedElementTrait;

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        // Decimal-capable (e.g. 99.4); legacy int columns still read fine.
        $num = static function (mixed $v): string {
            $v = str_replace(',', '.', trim((string) $v));

            return preg_match('/^-?\d{1,12}(\.\d{1,6})?$/', $v) === 1 ? $v : '0';
        };
        $endRaw = $num($model->draggo_counter_end ?? 0);
        $startRaw = $num($model->draggo_counter_start ?? 0);
        $dec = max(
            str_contains($endRaw, '.') ? \strlen(substr($endRaw, (int) strpos($endRaw, '.') + 1)) : 0,
            str_contains($startRaw, '.') ? \strlen(substr($startRaw, (int) strpos($startRaw, '.') + 1)) : 0,
        );
        $start = (float) $startRaw;
        $startTxt = number_format($start, $dec, '.', '');
        $label = trim((string) ($model->draggo_counter_label ?? ''));
        $dur = (int) ($model->draggo_counter_duration ?? 2000);
        $dur = ($dur >= 100 && $dur <= 10000) ? $dur : 2000;
        $e = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $prefix = $e(trim((string) ($model->draggo_counter_prefix ?? '')));
        $suffix = $e(trim((string) ($model->draggo_counter_suffix ?? '')));

        [$idAttr, $cls] = $this->draggoScope($model);

        return new Response(
            '<div class="' . trim('draggo-counter ' . $cls) . '"' . $idAttr . ' data-start="' . $e($startRaw) . '" data-end="' . $e($endRaw) . '" data-dec="' . $dec . '" data-dur="' . $dur . '">'
            . ($prefix !== '' ? '<span class="draggo-counter-prefix">' . $prefix . '</span>' : '')
            . '<span class="draggo-counter-num">' . $startTxt . '</span>'
            . ($suffix !== '' ? '<span class="draggo-counter-suffix">' . $suffix . '</span>' : '')
            . ($label !== '' ? '<span class="draggo-counter-label">' . $e($label) . '</span>' : '')
            . '</div>',
        );
    }
}
