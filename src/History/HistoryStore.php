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

namespace Vtinnovations\Draggo\History;

use Doctrine\DBAL\Connection;
use Vtinnovations\Draggo\Editor\ContentSynchronizer;
use Vtinnovations\Draggo\Exception\ElementNotFoundException;
use Vtinnovations\Draggo\I18n\Lang;

/**
 * Restore points for a container (article/unit): a JSON snapshot of all its
 * content (+ the container's own layout) the user can roll back to. The safety
 * net — there is no per-action undo, but any saved point can be restored.
 * Keeps the most recent N snapshots per container.
 */
final class HistoryStore
{
    private const KEEP = 25;

    public function __construct(
        private readonly Connection $connection,
        private readonly ContentSynchronizer $synchronizer,
    ) {
    }

    /** Seconds within which a second automatic point for a container is skipped. */
    private const AUTO_WINDOW = 10;

    /**
     * Capture the current state. Returns the snapshot id (0 on failure).
     *
     * $auto = an automatic point (editor opened / before a risky action). Those
     * are skipped when the state equals the newest point of the container, or
     * when an automatic point was taken in the last few seconds (a multi-step
     * action such as deleting a whole row must yield ONE point, not one per
     * element). Manual points are always written.
     */
    public function snapshot(int $pid, string $ptable, string $label, int $tstamp, bool $auto = false, bool $useWindow = true): int
    {
        $items = $this->synchronizer->exportContainer($pid, $ptable);
        $layout = $this->containerLayout($pid, $ptable);

        $payload = (string) json_encode($this->enc(['items' => $items, 'layout' => $layout]), JSON_UNESCAPED_UNICODE);
        $hash = sha1($payload);

        try {
            if ($auto) {
                $latest = $this->connection->fetchAssociative(
                    "SELECT id, hash FROM tl_draggo_history WHERE pid = :pid AND ptable = :pt AND auto IN ('', '1') ORDER BY tstamp DESC, id DESC LIMIT 1",
                    ['pid' => $pid, 'pt' => $ptable],
                );
                if ($latest !== false && $latest['hash'] === $hash) {
                    return (int) $latest['id']; // unchanged since the last point
                }
                $recent = !$useWindow ? false : $this->connection->fetchOne(
                    "SELECT id FROM tl_draggo_history WHERE pid = :pid AND ptable = :pt AND auto = '1' AND tstamp >= :since ORDER BY tstamp DESC, id DESC LIMIT 1",
                    ['pid' => $pid, 'pt' => $ptable, 'since' => $tstamp - self::AUTO_WINDOW],
                );
                if ($recent !== false) {
                    return (int) $recent; // same multi-step action
                }
            }

            $this->connection->insert('tl_draggo_history', [
                'tstamp'   => $tstamp,
                'pid'      => $pid,
                'ptable'   => $ptable,
                'label'    => mb_substr(trim($label) ?: Lang::t('history_restore_point'), 0, 128),
                'snapshot' => $payload,
                'auto'     => $auto ? '1' : '',
                'hash'     => $hash,
            ]);
        } catch (\Throwable) {
            return 0; // table not migrated yet → silently skip
        }
        $id = (int) $this->connection->lastInsertId();
        $this->prune($pid, $ptable, $auto ? '1' : '');

        return $id;
    }

    // ── Undo / Redo (editor session) ─────────────────────────────────
    // Hidden snapshots (auto = 'u'), never listed as restore points. The
    // editor captures one before a change; undo/redo swap the container with
    // such a snapshot, capturing the current state first so it can go back.

    /** Undo snapshots kept per container. */
    private const KEEP_UNDO = 100;

    /** Capture the container's current state for undo. Returns the id (0 on failure). */
    public function captureUndo(int $pid, string $ptable, int $tstamp): int
    {
        if ($pid <= 0 || !\in_array($ptable, ['tl_article', 'tl_draggo_unit'], true)) {
            return 0;
        }
        $payload = (string) json_encode($this->enc([
            'items'  => $this->synchronizer->exportContainer($pid, $ptable),
            'layout' => $this->containerLayout($pid, $ptable),
        ]), JSON_UNESCAPED_UNICODE);
        try {
            $this->connection->insert('tl_draggo_history', [
                'tstamp' => $tstamp, 'pid' => $pid, 'ptable' => $ptable, 'label' => 'undo',
                'snapshot' => $payload, 'auto' => 'u', 'hash' => sha1($payload),
            ]);
        } catch (\Throwable) {
            return 0;
        }
        $id = (int) $this->connection->lastInsertId();
        $this->prune($pid, $ptable, 'u');

        return $id;
    }

    /**
     * Apply an undo snapshot: capture the current state (→ returned as the id
     * to go back to), then replace the container with the snapshot.
     *
     * @return array{back:int,pid:int,ptable:string}
     */
    public function applyUndo(int $snapshotId, int $tstamp): array
    {
        $row = $this->connection->fetchAssociative(
            "SELECT pid, ptable, snapshot FROM tl_draggo_history WHERE id = :id AND auto = 'u'",
            ['id' => $snapshotId],
        );
        if ($row === false) {
            throw new ElementNotFoundException($snapshotId);
        }
        $pid = (int) $row['pid'];
        $ptable = (string) $row['ptable'];
        $back = $this->captureUndo($pid, $ptable, $tstamp);
        $this->applyPayload($pid, $ptable, (string) $row['snapshot'], $tstamp);

        return ['back' => $back, 'pid' => $pid, 'ptable' => $ptable];
    }

    /** Replace a container's content + own layout with a stored snapshot payload. */
    private function applyPayload(int $pid, string $ptable, string $snapshot, int $tstamp): void
    {
        $data = $this->dec(json_decode($snapshot, true) ?: []);
        $items = \is_array($data['items'] ?? null) ? $data['items'] : [];
        $this->synchronizer->replaceContainer($pid, $ptable, $items, $tstamp);
        $decoded = !empty($data['layout']) ? json_decode((string) $data['layout'], true) : null;
        if ($ptable === 'tl_article') {
            $this->synchronizer->updateArticleLayout($pid, \is_array($decoded) ? $decoded : [], $tstamp);
        } elseif ($ptable === 'tl_draggo_unit') {
            $this->synchronizer->updateUnitLayout($pid, \is_array($decoded) ? $decoded : [], $tstamp);
        }
    }

    /**
     * Automatic point before a risky action on a container. Never throws — a
     * failed snapshot must not block the user's action.
     */
    public function autoBefore(int $pid, string $ptable, string $label, int $tstamp): void
    {
        if ($pid <= 0 || !\in_array($ptable, ['tl_article', 'tl_draggo_unit'], true)) {
            return;
        }
        try {
            $this->snapshot($pid, $ptable, $label, $tstamp, true);
        } catch (\Throwable) {
        }
    }

    /** Automatic point for the container an element (tl_content id) lives in. */
    public function autoBeforeElement(int $elementId, string $label, int $tstamp): void
    {
        try {
            $row = $this->connection->fetchAssociative('SELECT pid, ptable FROM tl_content WHERE id = :id', ['id' => $elementId]);
        } catch (\Throwable) {
            return;
        }
        if ($row !== false) {
            $this->autoBefore((int) $row['pid'], (string) $row['ptable'], $label, $tstamp);
        }
    }

    /** The container's own layout JSON (article or unit), '' when none. */
    private function containerLayout(int $pid, string $ptable): string
    {
        $table = match ($ptable) {
            'tl_article' => 'tl_article',
            'tl_draggo_unit' => 'tl_draggo_unit',
            default => null,
        };
        if ($table === null) {
            return '';
        }

        return (string) ($this->connection->fetchOne('SELECT draggo_layout FROM ' . $table . ' WHERE id = :id', ['id' => $pid]) ?: '');
    }

    /**
     * The container (pid + ptable) a snapshot belongs to, or null if unknown.
     * Lets callers authorize a restore against the target page before rolling back.
     *
     * @return array{pid:int,ptable:string}|null
     */
    public function targetOf(int $snapshotId): ?array
    {
        $row = $this->connection->fetchAssociative(
            'SELECT pid, ptable FROM tl_draggo_history WHERE id = :id',
            ['id' => $snapshotId],
        );

        return $row === false ? null : ['pid' => (int) $row['pid'], 'ptable' => (string) $row['ptable']];
    }

    /** @return list<array{id:int,tstamp:int,label:string,auto:bool}> */
    /**
     * Element rows of a container's most recent snapshots (newest first,
     * restore + undo points). Lets the header-layout picker recover a part
     * (e.g. the button) that a previous layout switch removed. Never throws.
     *
     * @return list<list<array<string,mixed>>>
     */
    public function recentItems(int $pid, string $ptable, int $limit = 40): array
    {
        try {
            $rows = $this->connection->fetchFirstColumn(
                'SELECT snapshot FROM tl_draggo_history WHERE pid = :pid AND ptable = :pt ORDER BY tstamp DESC, id DESC LIMIT ' . max(1, min(100, $limit)),
                ['pid' => $pid, 'pt' => $ptable],
            );
        } catch (\Throwable) {
            return [];
        }
        $out = [];
        foreach ($rows as $raw) {
            $data = $this->dec(json_decode((string) $raw, true) ?: []);
            if (\is_array($data['items'] ?? null)) {
                $out[] = array_values(array_filter($data['items'], 'is_array'));
            }
        }

        return $out;
    }

    public function list(int $pid, string $ptable): array
    {
        try {
            $rows = $this->connection->fetchAllAssociative(
                // Undo snapshots (auto = 'u') are internal — not restore points.
                "SELECT id, tstamp, label, auto FROM tl_draggo_history WHERE pid = :pid AND ptable = :pt AND auto IN ('', '1') ORDER BY tstamp DESC, id DESC",
                ['pid' => $pid, 'pt' => $ptable],
            );
        } catch (\Throwable) {
            return [];
        }

        return array_map(static fn (array $r): array => [
            'id'     => (int) $r['id'],
            'tstamp' => (int) $r['tstamp'],
            'label'  => (string) $r['label'],
            'auto'   => ($r['auto'] ?? '') === '1',
        ], $rows);
    }

    /**
     * Restore a snapshot. Auto-saves the current state first (so a restore is
     * itself reversible). Returns the container the snapshot belongs to.
     *
     * @return array{pid:int,ptable:string}
     */
    public function restore(int $snapshotId, int $tstamp): array
    {
        $row = $this->connection->fetchAssociative(
            "SELECT pid, ptable, snapshot FROM tl_draggo_history WHERE id = :id AND auto IN ('', '1')",
            ['id' => $snapshotId],
        );
        if ($row === false) {
            throw new ElementNotFoundException($snapshotId);
        }
        $pid = (int) $row['pid'];
        $ptable = (string) $row['ptable'];
        $data = $this->dec(json_decode((string) $row['snapshot'], true) ?: []);
        $items = \is_array($data['items'] ?? null) ? $data['items'] : [];

        // Safety: snapshot the current state before overwriting it (automatic,
        // but never skipped by the short window — only when identical).
        $this->snapshot($pid, $ptable, Lang::t('history_before_restore'), $tstamp, true, false);

        $this->synchronizer->replaceContainer($pid, $ptable, $items, $tstamp);

        // Restore the container's own layout (article or unit).
        if (!empty($data['layout'])) {
            $decoded = json_decode((string) $data['layout'], true);
            if (\is_array($decoded)) {
                if ($ptable === 'tl_article') {
                    $this->synchronizer->updateArticleLayout($pid, $decoded, $tstamp);
                } elseif ($ptable === 'tl_draggo_unit') {
                    $this->synchronizer->updateUnitLayout($pid, $decoded, $tstamp);
                }
            }
        }

        return ['pid' => $pid, 'ptable' => $ptable];
    }

    /**
     * Keep the newest points per container and kind: '' manual, '1' automatic
     * (KEEP each), 'u' undo snapshots (KEEP_UNDO).
     */
    private function prune(int $pid, string $ptable, string $kind): void
    {
        $ids = $this->connection->fetchFirstColumn(
            'SELECT id FROM tl_draggo_history WHERE pid = :pid AND ptable = :pt AND auto = :a ORDER BY tstamp DESC, id DESC',
            ['pid' => $pid, 'pt' => $ptable, 'a' => $kind],
        );
        $old = \array_slice(array_map('intval', $ids), $kind === 'u' ? self::KEEP_UNDO : self::KEEP);
        foreach ($old as $id) {
            $this->connection->delete('tl_draggo_history', ['id' => $id]);
        }
    }

    /** Wrap non-UTF-8 strings (binary UUID columns) so json_encode never fails. */
    private function enc(mixed $v): mixed
    {
        if (\is_array($v)) {
            $o = [];
            foreach ($v as $k => $x) {
                $o[$k] = $this->enc($x);
            }

            return $o;
        }
        if (\is_string($v) && !mb_check_encoding($v, 'UTF-8')) {
            return ['__b64' => base64_encode($v)];
        }

        return $v;
    }

    private function dec(mixed $v): mixed
    {
        if (\is_array($v)) {
            if (\count($v) === 1 && \array_key_exists('__b64', $v)) {
                return base64_decode((string) $v['__b64'], true);
            }
            $o = [];
            foreach ($v as $k => $x) {
                $o[$k] = $this->dec($x);
            }

            return $o;
        }

        return $v;
    }
}
