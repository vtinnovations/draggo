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

namespace Vtinnovations\Draggo\EventListener\DataContainer;

use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\CoreBundle\Exception\ResponseException;
use Contao\DataContainer;
use Contao\Input;
use Doctrine\DBAL\Connection;
use Vtinnovations\Draggo\Settings\EditionProfile;
use Vtinnovations\Draggo\Settings\EditionResolver;

/**
 * Keeps Draggo's content elements read-only in the standard Contao backend
 * while the licence is inactive.
 *
 * The frontend is NOT affected: existing Draggo content keeps rendering exactly
 * as built (see AbstractDraggoElementController / ElementStyleListener). Only
 * editing stops:
 *  - opening, copying or pasting an existing draggo_* element is refused with
 *    the same "Draggo is not licensed" page the Draggo backend modules show,
 *  - a bulk action ("Edit multiple", "Override all", …) on an article that
 *    holds Draggo content is refused too,
 *  - turning any element into a draggo_* type (i.e. adding new Draggo content)
 *    is refused when the form is submitted.
 * Deleting stays possible, so an operator can still clean up content.
 *
 * The bulk check is deliberately coarse: Contao addresses those actions with
 * the parent id, and which elements the user ticked is not known at onload, so
 * the whole article is gated when it contains any Draggo element. That blocks
 * bulk-editing its non-Draggo elements as well — acceptable on an install whose
 * licence has lapsed, and the alternative is no lock at all.
 *
 * The visual editor and its JSON API are gated separately in RequestGuard.
 */
final class ContentEditionLockListener
{
    /** Backend actions that change or duplicate ONE addressed element. */
    private const EDIT_ACTIONS = ['edit', 'copy', 'cut', 'paste'];

    /**
     * Bulk actions. Contao addresses these with the PARENT id (the article),
     * not an element id, so looking up tl_content by it read an unrelated row
     * — or none — and the gate never fired. "Edit multiple" was a way straight
     * past the licence lock.
     */
    private const BULK_ACTIONS = ['editAll', 'overrideAll', 'copyAll', 'cutAll'];

    public function __construct(
        private readonly EditionResolver $edition,
        private readonly Connection $connection,
        private readonly EditionLockListener $lock,
    ) {
    }

    #[AsCallback(table: 'tl_content', target: 'config.onload')]
    public function onLoad(?DataContainer $dc = null): void
    {
        if ($this->edition->profile()->allows(EditionProfile::CAP_EDITOR)) {
            return;
        }

        $act = (string) Input::get('act');
        $bulk = \in_array($act, self::BULK_ACTIONS, true);
        if (!$bulk && !\in_array($act, self::EDIT_ACTIONS, true)) {
            return;
        }

        $id = (int) ($dc?->id ?? Input::get('id'));
        if ($id < 1) {
            return;
        }

        try {
            // Bulk: $id is the parent — gate if it holds ANY Draggo element.
            // Single: $id is the element itself.
            $hit = $bulk
                ? (bool) $this->connection->fetchOne(
                    "SELECT 1 FROM tl_content WHERE pid = :id AND ptable = 'tl_article' AND type LIKE 'draggo\_%' LIMIT 1",
                    ['id' => $id],
                )
                : str_starts_with(
                    (string) $this->connection->fetchOne('SELECT type FROM tl_content WHERE id = :id', ['id' => $id]),
                    'draggo_',
                );
        } catch (\Throwable) {
            return;
        }

        if ($hit) {
            throw new ResponseException($this->lock->gate());
        }
    }

    /**
     * @param array<string,mixed> $values
     *
     * @return array<string,mixed>
     */
    #[AsCallback(table: 'tl_content', target: 'config.onbeforesubmit')]
    public function onBeforeSubmit(array $values, DataContainer $dc): array
    {
        if ($this->edition->profile()->allows(EditionProfile::CAP_EDITOR)) {
            return $values;
        }

        $type = (string) ($values['type'] ?? '');
        if (str_starts_with($type, 'draggo_')) {
            throw new ResponseException($this->lock->gate());
        }

        return $values;
    }
}
