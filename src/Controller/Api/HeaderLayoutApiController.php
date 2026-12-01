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

namespace Vtinnovations\Draggo\Controller\Api;

use Contao\CoreBundle\Framework\ContaoFramework;
use Doctrine\DBAL\Connection;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Vtinnovations\Draggo\Editor\ContentSynchronizer;
use Vtinnovations\Draggo\Exception\AccessDeniedException;
use Vtinnovations\Draggo\Exception\InvalidInputException;
use Vtinnovations\Draggo\History\HistoryStore;
use Vtinnovations\Draggo\I18n\Lang;
use Vtinnovations\Draggo\Security\RequestGuard;
use Vtinnovations\Draggo\Template\HeaderLayouts;

/**
 * "Header layout" picker for header units: list the ready-made layouts and
 * re-arrange a header into one. The unit's existing logo/menu/button (and
 * their styles) are reused; a restore point is taken first, so applying a
 * layout is always reversible from the History panel.
 */
final class HeaderLayoutApiController
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly RequestGuard $guard,
        private readonly HistoryStore $history,
        private readonly ContentSynchronizer $synchronizer,
        private readonly Connection $connection,
    ) {
    }

    /** {type, layouts:[{key,label,group,svg}]} — layouts only for header units. */
    public function list(int $id): JsonResponse
    {
        return $this->safe(function () use ($id): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $type = $this->unitType($id);

            return new JsonResponse(['type' => $type, 'layouts' => $type === 'header' ? HeaderLayouts::catalog() : []]);
        });
    }

    /** Body: {layout}. Replaces the header's rows with the chosen arrangement. */
    public function apply(int $id, Request $request): JsonResponse
    {
        return $this->safe(function () use ($id, $request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            // Replaces the header shown on every page of the site.
            $this->guard->assertCanEditGlobals();
            $this->guard->assertCsrf($request);
            if ($this->unitType($id) !== 'header') {
                throw new InvalidInputException(Lang::t('err_header_layout_unit'));
            }
            $data = json_decode((string) $request->getContent(), true);
            $key = \is_array($data) ? (string) ($data['layout'] ?? '') : '';
            if (!HeaderLayouts::exists($key)) {
                throw new InvalidInputException(Lang::t('err_unknown_template'));
            }

            $now = time();
            // Unconditional point (no dedupe window): the user must always be
            // able to get the previous header back.
            $this->history->snapshot($id, 'tl_draggo_unit', Lang::t('history_auto_header_layout'), $now, true, false);
            $current = $this->synchronizer->exportContainer($id, 'tl_draggo_unit');
            // Earlier states: a part an earlier switch dropped (e.g. the button
            // in "logo above, menu below") comes back instead of a default.
            $earlier = $this->history->recentItems($id, 'tl_draggo_unit');
            $this->synchronizer->replaceContainer($id, 'tl_draggo_unit', HeaderLayouts::build($key, $current, $earlier), $now);

            return new JsonResponse(['ok' => true]);
        });
    }

    private function unitType(int $id): string
    {
        $type = $this->connection->fetchOne('SELECT type FROM tl_draggo_unit WHERE id = :id', ['id' => $id]);
        if ($type === false) {
            throw new \Vtinnovations\Draggo\Exception\ElementNotFoundException($id);
        }

        return (string) $type;
    }

    private function safe(callable $fn): JsonResponse
    {
        try {
            return $fn();
        } catch (AccessDeniedException $e) {
            return new JsonResponse(['error' => ['message' => $e->getMessage()]], Response::HTTP_FORBIDDEN);
        } catch (InvalidInputException $e) {
            return new JsonResponse(['error' => ['message' => $e->getMessage()]], Response::HTTP_BAD_REQUEST);
        } catch (\Throwable $e) {
            return new JsonResponse(['error' => ['message' => $e->getMessage()]], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
