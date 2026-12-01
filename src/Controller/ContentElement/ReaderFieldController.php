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
use Contao\CoreBundle\Exception\PageNotFoundException;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Routing\ResponseContext\HtmlHeadBag\HtmlHeadBag;
use Contao\CoreBundle\Routing\ResponseContext\ResponseContextAccessor;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\FilesModel;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Vtinnovations\Draggo\Reader\ReaderContext;
use Vtinnovations\Draggo\I18n\Lang;

/**
 * Reader Field (Tier 4, Single/Theme-Builder): outputs ONE field of the current
 * news/event reader item (title / teaser / image / date / author). Lets users
 * design news + event detail layouts visually. Shows a placeholder in the editor.
 */
#[AsContentElement(category: 'draggo', type: 'draggo_readerfield')]
class ReaderFieldController extends AbstractDraggoElementController
{
    use ScopedElementTrait;

    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly ReaderContext $reader,
        private readonly ?ResponseContextAccessor $responseContext = null,
    ) {
    }

    /** The title field also sets the page <title> and meta description. */
    private function setHead(object $obj, string $type): void
    {
        $head = $this->responseContext?->getResponseContext();
        if ($head === null || !$head->has(HtmlHeadBag::class)) {
            return;
        }
        $bag = $head->get(HtmlHeadBag::class);
        $title = $type === 'news' ? (string) ($obj->pageTitle ?: $obj->headline) : (string) ($obj->pageTitle ?: $obj->title);
        if ($title !== '') {
            $bag->setTitle($title);
        }
        $desc = trim((string) ($obj->description ?? '')) ?: trim(preg_replace('/\s+/', ' ', strip_tags((string) ($obj->teaser ?? ''))));
        if ($desc !== '') {
            $bag->setMetaDescription($desc);
        }
    }

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $field = \in_array($model->draggo_rf_field ?? '', ['title', 'subheadline', 'teaser', 'image', 'date', 'author', 'content'], true) ? $model->draggo_rf_field : 'title';
        $source = \in_array($model->draggo_rf_source ?? '', ['auto', 'news', 'event'], true) ? $model->draggo_rf_source : 'auto';
        $tag = \in_array($model->draggo_rf_tag ?? '', ['h1', 'h2', 'h3', 'div'], true) ? $model->draggo_rf_tag : 'h1';

        [$idAttr, $cls] = $this->draggoScope($model);
        $wrapOpen = '<div class="' . trim('draggo-rf draggo-rf--' . $field . ' ' . $cls) . '"' . $idAttr . '>';
        $e = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $item = $this->reader->current($source);
        if ($item === null && $this->reader->requestedAlias() !== '') {
            // A post URL that is unknown, unpublished or expired → real 404.
            throw new PageNotFoundException('Reader item not found: ' . $this->reader->requestedAlias());
        }
        if ($item === null) {
            // Editor / non-reader page: show a labelled placeholder.
            $labels = ['title' => Lang::t('fe_rf_title'), 'subheadline' => Lang::t('fe_rf_subheadline'), 'teaser' => Lang::t('fe_rf_teaser'), 'image' => Lang::t('fe_rf_image'), 'date' => Lang::t('fe_rf_date'), 'author' => Lang::t('fe_rf_author'), 'content' => Lang::t('fe_rf_content')];
            return new Response($wrapOpen . '<span class="draggo-rf-ph">[' . ($labels[$field] ?? $field) . ']</span></div>');
        }

        [$type, $obj] = $item;
        $html = $this->field($field, $type, $obj, $tag, $e);
        if ($html === '') {
            return new Response('');
        }

        return new Response($wrapOpen . $html . '</div>');
    }

    /** @param callable(string):string $e */
    private function field(string $field, string $type, object $obj, string $tag, callable $e): string
    {
        switch ($field) {
            case 'title':
                $t = $type === 'news' ? (string) ($obj->headline ?? '') : (string) ($obj->title ?? '');
                $this->setHead($obj, $type);
                return $t !== '' ? '<' . $tag . ' class="draggo-rf-title">' . $e($t) . '</' . $tag . '>' : '';

            case 'subheadline':
                $sub = $type === 'news' ? trim((string) ($obj->subheadline ?? '')) : '';
                return $sub !== '' ? '<span class="draggo-rf-subheadline">' . $e($sub) . '</span>' : '';

            case 'content':
                // The item's own content elements (news/event body), rendered
                // through Contao so every element type keeps its template.
                $this->framework->initialize();
                $table = $type === 'news' ? 'tl_news' : 'tl_calendar_events';
                $els = $this->framework->getAdapter(\Contao\ContentModel::class)->findPublishedByPidAndTable((int) $obj->id, $table);
                if ($els === null) {
                    return '';
                }
                $controller = $this->framework->getAdapter(\Contao\Controller::class);
                $out = '';
                foreach ($els as $el) {
                    $out .= $controller->getContentElement($el);
                }

                return $out !== '' ? '<div class="draggo-rf-content">' . $out . '</div>' : '';

            case 'teaser':
                $teaser = (string) ($obj->teaser ?? '');
                return $teaser !== '' ? '<div class="draggo-rf-teaser">' . $teaser . '</div>' : '';

            case 'image':
                if (empty($obj->addImage) || empty($obj->singleSRC)) {
                    return '';
                }
                $this->framework->initialize();
                /** @var FilesModel $files */
                $files = $this->framework->getAdapter(FilesModel::class);
                $f = $files->findByUuid($obj->singleSRC);
                // Use the item's headline/title as alt (a11y) instead of empty.
                $imgAlt = $e(trim((string) ($obj->alt ?? $obj->headline ?? $obj->title ?? '')));
                return $f !== null ? '<img class="draggo-rf-img" src="/' . $e((string) $f->path) . '" alt="' . $imgAlt . '">' : '';

            case 'date':
                $ts = $type === 'news' ? (int) ($obj->date ?? 0) : (int) ($obj->startDate ?? $obj->startTime ?? 0);
                if ($ts <= 0) {
                    return '';
                }
                // Site date format (root page / settings), localised month names.
                $fmt = (string) ($GLOBALS['objPage']->dateFormat ?? '') ?: (string) ($GLOBALS['TL_CONFIG']['dateFormat'] ?? 'd.m.Y');
                $label = $this->framework->getAdapter(\Contao\Date::class)->parse($fmt, $ts);

                return '<time class="draggo-rf-date" datetime="' . $e(date('Y-m-d', $ts)) . '">' . $e((string) $label) . '</time>';

            case 'author':
                $name = $this->reader->authorName($obj->author ?? 0);
                return $name !== '' ? '<span class="draggo-rf-author">' . $e($name) . '</span>' : '';
        }

        return '';
    }
}
