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
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Vtinnovations\Draggo\Exception\AccessDeniedException;
use Vtinnovations\Draggo\History\HistoryStore;
use Vtinnovations\Draggo\I18n\Lang;
use Vtinnovations\Draggo\Security\RequestGuard;

/**
 * Restore points for a container. Snapshot the current state, list points,
 * roll back. Backend-firewalled; CSRF + content access enforced.
 */
final class HistoryApiController
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly RequestGuard $guard,
        private readonly HistoryStore $history,
        private readonly \Doctrine\DBAL\Connection $connection,
    ) {
    }

    /**
     * All restore points of a page: its containers (articles) plus the
     * published header/footer units shown around it. For the History panel.
     */
    public function listPage(int $id): JsonResponse
    {
        return $this->safe(function () use ($id): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCanEditPage($id);

            $containers = [];
            foreach ($this->connection->fetchAllAssociative('SELECT id, title FROM tl_article WHERE pid = :pid ORDER BY sorting', ['pid' => $id]) as $a) {
                $containers[] = ['id' => (int) $a['id'], 'ptable' => 'tl_article', 'title' => (string) $a['title'], 'points' => $this->history->list((int) $a['id'], 'tl_article')];
            }

            return new JsonResponse(['containers' => $containers, 'units' => $this->unitsWithPoints("published = '1' AND type IN ('header','footer')")]);
        });
    }

    /** Automatic "editor opened" point for every container of a page (skipped when unchanged). */
    public function autoPage(int $id, Request $request): JsonResponse
    {
        return $this->safe(function () use ($id, $request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCsrf($request);
            $this->guard->assertCanEditPage($id);

            $now = time();
            foreach ($this->connection->fetchFirstColumn('SELECT id FROM tl_article WHERE pid = :pid', ['pid' => $id]) as $aid) {
                $this->history->autoBefore((int) $aid, 'tl_article', Lang::t('history_auto_open'), $now);
            }

            return new JsonResponse(['ok' => true]);
        });
    }

    /** Restore points of a global unit (header/footer/section). */
    public function listUnit(int $id): JsonResponse
    {
        return $this->safe(function () use ($id): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();

            return new JsonResponse(['units' => $this->unitsWithPoints('id = ' . (int) $id)]);
        });
    }

    /** Save a manual restore point of a unit. Body: {label?}. */
    public function snapshotUnit(int $id, Request $request): JsonResponse
    {
        return $this->safe(function () use ($id, $request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCsrf($request);
            $this->assertUnitExists($id);
            $label = (string) ($this->json($request)['label'] ?? '');

            return new JsonResponse(['id' => $this->history->snapshot($id, 'tl_draggo_unit', $label, time())], Response::HTTP_CREATED);
        });
    }

    /** Automatic "editor opened" point of a unit. */
    public function autoUnit(int $id, Request $request): JsonResponse
    {
        return $this->safe(function () use ($id, $request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCsrf($request);
            $this->assertUnitExists($id);
            $this->history->autoBefore($id, 'tl_draggo_unit', Lang::t('history_auto_open'), time());

            return new JsonResponse(['ok' => true]);
        });
    }

    /** Undo: capture a container's state before a change. Body: {pid, ptable}. */
    public function undoCapture(Request $request): JsonResponse
    {
        return $this->safe(function () use ($request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCsrf($request);
            $payload = $this->json($request);
            $pid = (int) ($payload['pid'] ?? 0);
            $ptable = (string) ($payload['ptable'] ?? '');
            $this->authorizeContainer($pid, $ptable);

            return new JsonResponse(['id' => $this->history->captureUndo($pid, $ptable, time())]);
        });
    }

    /** Undo/Redo: swap a container with an undo snapshot; returns the id to go back to. */
    public function undoApply(int $id, Request $request): JsonResponse
    {
        return $this->safe(function () use ($id, $request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCsrf($request);
            $target = $this->history->targetOf($id);
            if ($target === null) {
                throw new \Vtinnovations\Draggo\Exception\ElementNotFoundException($id);
            }
            $this->authorizeContainer($target['pid'], $target['ptable']);
            $r = $this->history->applyUndo($id, time());

            return new JsonResponse(['back' => $r['back'], 'pid' => $r['pid'], 'ptable' => $r['ptable']]);
        });
    }

    private function authorizeContainer(int $pid, string $ptable): void
    {
        if ($ptable === 'tl_article') {
            $this->guard->assertCanEditArticle($pid);
        } elseif ($ptable === 'tl_draggo_unit') {
            $this->assertUnitExists($pid);
        } else {
            throw new AccessDeniedException('Unsupported container.');
        }
    }

    /** @return list<array{id:int,ptable:string,title:string,type:string,points:list<array<string,mixed>>}> */
    private function unitsWithPoints(string $where): array
    {
        $out = [];
        try {
            $rows = $this->connection->fetchAllAssociative('SELECT id, title, type FROM tl_draggo_unit WHERE ' . $where . ' ORDER BY type, title');
        } catch (\Throwable) {
            return [];
        }
        foreach ($rows as $u) {
            $out[] = ['id' => (int) $u['id'], 'ptable' => 'tl_draggo_unit', 'title' => (string) $u['title'], 'type' => (string) $u['type'], 'points' => $this->history->list((int) $u['id'], 'tl_draggo_unit')];
        }

        return $out;
    }

    private function assertUnitExists(int $id): void
    {
        if ($this->connection->fetchOne('SELECT id FROM tl_draggo_unit WHERE id = :id', ['id' => $id]) === false) {
            throw new \Vtinnovations\Draggo\Exception\ElementNotFoundException($id);
        }
    }

    /** List restore points of an article. */
    public function listArticle(int $id): JsonResponse
    {
        return $this->safe(function () use ($id): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCanEditArticle($id);

            return new JsonResponse(['points' => $this->history->list($id, 'tl_article')]);
        });
    }

    /** Save a restore point. Body: {label?}. */
    public function snapshotArticle(int $id, Request $request): JsonResponse
    {
        return $this->safe(function () use ($id, $request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCsrf($request);
            $this->guard->assertCanEditArticle($id);

            $label = (string) ($this->json($request)['label'] ?? '');
            $newId = $this->history->snapshot($id, 'tl_article', $label, time());

            return new JsonResponse(['id' => $newId], Response::HTTP_CREATED);
        });
    }

    /** Roll back to a restore point. */
    public function restore(int $id, Request $request): JsonResponse
    {
        return $this->safe(function () use ($id, $request): JsonResponse {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            $this->guard->assertCsrf($request);
            // $id is a SNAPSHOT id → authorize against the page it would restore to.
            $target = $this->history->targetOf($id);
            if ($target !== null && $target['ptable'] === 'tl_article') {
                $this->guard->assertCanEditArticle($target['pid']);
            }

            $where = $this->history->restore($id, time());

            return new JsonResponse(['ok' => true, 'pid' => $where['pid'], 'ptable' => $where['ptable']]);
        });
    }

    /** @param callable():JsonResponse $fn */
    private function safe(callable $fn): JsonResponse
    {
        try {
            return $fn();
        } catch (AccessDeniedException $e) {
            return new JsonResponse(['error' => ['message' => $e->getMessage()]], Response::HTTP_FORBIDDEN);
        } catch (\Throwable $e) {
            return new JsonResponse(['error' => ['message' => $e->getMessage()]], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /** @return array<string,mixed> */
    private function json(Request $request): array
    {
        $data = json_decode((string) $request->getContent(), true);

        return \is_array($data) ? $data : [];
    }
}
