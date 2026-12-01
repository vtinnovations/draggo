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
use Contao\Dbafs;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Vtinnovations\Draggo\Exception\AccessDeniedException;
use Vtinnovations\Draggo\Security\RequestGuard;
use Vtinnovations\Draggo\I18n\Lang;

/**
 * Lists files under the Contao "files/" upload root so the editor can offer a
 * real picker (images, video, audio, documents) instead of a free-text path.
 * Each entry carries a "kind" so the picker can filter per field type.
 */
final class FilesApiController
{
    /** Extension → kind. Anything unlisted is reported as "other". */
    private const KINDS = [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'avif', 'bmp', 'ico'],
        'video' => ['mp4', 'webm', 'ogv', 'mov', 'm4v', 'avi'],
        'audio' => ['mp3', 'm4a', 'ogg', 'oga', 'wav', 'flac', 'aac'],
        'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'zip', 'rtf', 'odt'],
    ];
    private const LIMIT = 2000;

    public function __construct(
        private readonly RequestGuard $guard,
        private readonly ContaoFramework $framework,
        private readonly string $projectDir,
    ) {
    }

    public function list(): JsonResponse
    {
        try {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
        } catch (AccessDeniedException $e) {
            return new JsonResponse(['error' => ['code' => 'forbidden', 'message' => $e->getMessage()]], Response::HTTP_FORBIDDEN);
        }

        // Flatten the kind map to ext => kind for O(1) lookup.
        $extKind = [];
        foreach (self::KINDS as $kind => $exts) {
            foreach ($exts as $ext) {
                $extKind[$ext] = $kind;
            }
        }

        $root = $this->projectDir . '/files';
        $files = [];
        $dirs = [];

        if (is_dir($root)) {
            $finder = (new Finder())
                ->files()
                ->in($root)
                ->name('/\.(' . implode('|', array_keys($extKind)) . ')$/i')
                ->sortByName();

            foreach ($finder as $file) {
                $path = 'files/' . str_replace('\\', '/', $file->getRelativePathname());
                $ext = strtolower($file->getExtension());
                $files[] = ['path' => $path, 'kind' => $extKind[$ext] ?? 'other'];
                if (\count($files) >= self::LIMIT) {
                    break;
                }
            }

            $publicDirs = [];
            foreach ((new Finder())->directories()->in($root)->sortByName() as $dir) {
                $rel = 'files/' . str_replace('\\', '/', $dir->getRelativePathname());
                $dirs[] = $rel;
                // file_exists() rather than is_link(): a subfolder of a public
                // folder is reachable THROUGH its parent's symlink and is not a
                // link itself, so is_link() alone flagged working folders as
                // private and showed a lock icon on them.
                if (is_file($dir->getRealPath() . '/.public') || file_exists($this->projectDir . '/public/' . $rel)) {
                    $publicDirs[] = $rel;
                }
            }
        }

        return new JsonResponse(['files' => $files, 'dirs' => $dirs, 'publicDirs' => $publicDirs]);
    }

    /**
     * Mark an upload folder publicly accessible so its files resolve under
     * /files/…. Mirrors what Contao's `contao:symlinks` does at deploy time:
     *  - drop a `.public` marker (Contao's public-folder convention),
     *  - best-effort create the public/ symlink so the file is reachable NOW
     *    without a deploy step (silently ignored where symlinks aren't allowed —
     *    `contao:symlinks` then handles it on the next deploy).
     */
    private function ensurePublic(string $absDir, string $rel): void
    {
        if (!is_dir($absDir)) {
            return;
        }
        // The upload ROOT is not publishable: Contao's contao:symlinks ignores
        // a .public marker at depth 0, so the marker would be inert while
        // claiming the whole upload folder is web-readable. Bail BEFORE writing
        // it — the marker used to be dropped first, which left a stray
        // files/.public on every install that uploaded to the root.
        if ($rel === '' || !str_starts_with($rel, 'files/')) {
            return;
        }
        $marker = $absDir . '/.public';
        if (!is_file($marker)) {
            @touch($marker);
        }

        $link = $this->projectDir . '/public/' . $rel;
        if (file_exists($link) || is_link($link)) {
            return;
        }
        $parent = \dirname($link);
        if (!is_dir($parent)) {
            @mkdir($parent, 0775, true);
        }
        // Absolute target → correct at any folder depth (a relative prefix would
        // break for nested folders). If a public ancestor is already symlinked,
        // the file_exists() check above already returned (resolves through it).
        @symlink($absDir, $link);
    }

    /**
     * Resolve a client-supplied folder (relative, under files/) to an absolute
     * path, or null if it escapes the upload root / does not exist.
     *
     * Returns the relative path alongside it. Callers must use THAT for any
     * stored path rather than slicing the absolute one: realpath() resolves a
     * symlinked files/ to its target outside the project dir, and the slice
     * then produces a corrupt path.
     *
     * @return array{0:string,1:string}|null [absolute, relative under files/]
     */
    private function safeFolder(?string $raw): ?array
    {
        $rel = trim((string) $raw);
        $rel = str_replace('\\', '/', $rel);
        $rel = trim($rel, '/');
        if ($rel === '' || $rel === 'files') {
            return [$this->projectDir . '/files', 'files'];
        }
        if (!str_starts_with($rel, 'files/') || str_contains($rel, '..')) {
            return null;
        }

        $abs = $this->projectDir . '/' . $rel;
        $real = realpath($abs);
        $rootReal = realpath($this->projectDir . '/files');
        if ($real === false || $rootReal === false || !is_dir($real) || !str_starts_with($real, $rootReal)) {
            return null;
        }

        return [$real, $rel];
    }

    /**
     * Upload one file into files/draggo/ and register it with the DBAFS so it
     * immediately has a UUID (required for storage). Extension is whitelisted
     * against the same kind map the picker uses.
     */
    public function upload(Request $request): JsonResponse
    {
        try {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            // Writing into files/ is the file manager's job, so it takes the
            // file manager's right. Listing stays open: the picker needs it.
            $this->guard->assertCanManageFiles();
            $this->guard->assertCsrf($request);
        } catch (AccessDeniedException $e) {
            return new JsonResponse(['error' => ['code' => 'forbidden', 'message' => $e->getMessage()]], Response::HTTP_FORBIDDEN);
        }

        $upload = $request->files->get('file');
        if ($upload === null) {
            // Empty $_FILES usually means the upload exceeded PHP's
            // upload_max_filesize / post_max_size (PHP drops the file silently).
            $hint = Lang::t(
                'err_upload_no_file',
                (string) (ini_get('upload_max_filesize') ?: '?'),
                (string) (ini_get('post_max_size') ?: '?'),
            );

            return new JsonResponse(['error' => ['code' => 'no_file', 'message' => $hint]], Response::HTTP_BAD_REQUEST);
        }
        if (!$upload->isValid()) {
            return new JsonResponse(['error' => ['code' => 'upload_error', 'message' => Lang::t('err_upload', $upload->getErrorMessage())]], Response::HTTP_BAD_REQUEST);
        }

        // Resolve extension → kind (whitelist).
        $extKind = [];
        foreach (self::KINDS as $kind => $exts) {
            foreach ($exts as $ext) {
                $extKind[$ext] = $kind;
            }
        }
        $ext = strtolower($upload->getClientOriginalExtension());
        if (!isset($extKind[$ext])) {
            return new JsonResponse(['error' => ['code' => 'bad_type', 'message' => Lang::t('err_file_type')]], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Sanitise the base name; keep only safe characters.
        $base = pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME);
        $base = preg_replace('/[^A-Za-z0-9_-]+/', '-', $base) ?? '';
        $base = trim($base, '-');
        if ($base === '') {
            $base = 'datei';
        }
        $base = substr($base, 0, 120);

        // Target folder. Two cases fall back to files/draggo, Draggo's own
        // folder: an invalid one, and the upload ROOT — which the picker opens
        // at by default and which cannot be made public (see ensurePublic), so
        // a file dropped there would 404 in the editor and on the page.
        [$absDir, $relDir] = $this->safeFolder($request->request->get('folder')) ?? [null, null];
        if ($absDir === null || $relDir === 'files') {
            $relDir = 'files/draggo';
            $absDir = $this->projectDir . '/' . $relDir;
            if (!is_dir($absDir) && !@mkdir($absDir, 0775, true) && !is_dir($absDir)) {
                return new JsonResponse(['error' => ['code' => 'mkdir', 'message' => Lang::t('err_target_not_writable')]], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            $this->ensurePublic($absDir, $relDir);
        }

        // Avoid clobbering an existing file.
        $name = $base . '.' . $ext;
        $i = 1;
        while (file_exists($absDir . '/' . $name)) {
            $name = $base . '-' . $i++ . '.' . $ext;
        }

        try {
            $upload->move($absDir, $name);
        } catch (\Throwable $e) {
            return new JsonResponse(['error' => ['code' => 'move', 'message' => Lang::t('err_upload_failed')]], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // NOTE: the chosen folder is deliberately NOT published here. Marking
        // it public used to be a side effect of uploading, so one image dropped
        // into a folder the operator kept out of the web root exposed every
        // file in it. A folder created through the picker is published when it
        // is created; anything else keeps the visibility it already had, and
        // the editor's "image not reachable" warning explains a 404.
        $path = $relDir . '/' . $name;

        // Register in the DBAFS so a UUID exists for path↔uuid conversion.
        /** @var Dbafs $dbafs */
        $dbafs = $this->framework->getAdapter(Dbafs::class);
        $dbafs->addResource($path);

        return new JsonResponse(['path' => $path, 'kind' => $extKind[$ext]]);
    }

    /**
     * Move a file or folder to a different parent folder.
     */
    public function move(Request $request): JsonResponse
    {
        try {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            // Writing into files/ is the file manager's job, so it takes the
            // file manager's right. Listing stays open: the picker needs it.
            $this->guard->assertCanManageFiles();
            $this->guard->assertCsrf($request);
        } catch (AccessDeniedException $e) {
            return new JsonResponse(['error' => ['code' => 'forbidden', 'message' => $e->getMessage()]], Response::HTTP_FORBIDDEN);
        }

        $data = json_decode((string) $request->getContent(), true);
        if (!\is_array($data)) {
            $data = [];
        }

        $srcRel = trim((string) ($data['src'] ?? ''));
        [$dstFolder, $dstRel] = $this->safeFolder($data['dest'] ?? null) ?? [null, null];
        if ($dstFolder === null) {
            return new JsonResponse(['error' => ['code' => 'bad_dest', 'message' => Lang::t('err_invalid_folder')]], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Validate source path (must be under files/).
        if (!str_starts_with($srcRel, 'files/') || str_contains($srcRel, '..')) {
            return new JsonResponse(['error' => ['code' => 'bad_src', 'message' => Lang::t('err_invalid_folder')]], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $absSrc = $this->projectDir . '/' . $srcRel;
        if (!file_exists($absSrc)) {
            return new JsonResponse(['error' => ['code' => 'not_found', 'message' => 'Source not found.']], Response::HTTP_NOT_FOUND);
        }
        $rootReal = realpath($this->projectDir . '/files');
        $srcReal = realpath($absSrc);
        if ($srcReal === false || $rootReal === false || !str_starts_with($srcReal, $rootReal)) {
            return new JsonResponse(['error' => ['code' => 'bad_src', 'message' => Lang::t('err_invalid_folder')]], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Prevent moving a folder into itself.
        if (is_dir($absSrc) && str_starts_with(realpath($dstFolder) . '/', $srcReal . '/')) {
            return new JsonResponse(['error' => ['code' => 'recursive', 'message' => 'Cannot move a folder into itself.']], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $name = basename($srcRel);
        $absDst = $dstFolder . '/' . $name;
        if (file_exists($absDst)) {
            return new JsonResponse(['error' => ['code' => 'exists', 'message' => 'An item with that name already exists in the target folder.']], Response::HTTP_CONFLICT);
        }

        if (!@rename($absSrc, $absDst)) {
            return new JsonResponse(['error' => ['code' => 'move_failed', 'message' => 'Move failed.']], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $newRel = $dstRel . '/' . $name;

        /** @var Dbafs $dbafs */
        $dbafs = $this->framework->getAdapter(Dbafs::class);
        try {
            $dbafs->moveResource($srcRel, $newRel);
        } catch (\Throwable $e) {
            // The file is already moved on disk, so the move itself stands —
            // but a silent catch here hid a corrupt $newRel for a whole
            // release. Say so instead of reporting plain success.
            return new JsonResponse([
                'oldPath' => $srcRel,
                'newPath' => $newRel,
                'warning' => 'Moved on disk, but the file database could not be updated: ' . $e->getMessage(),
            ]);
        }

        return new JsonResponse(['oldPath' => $srcRel, 'newPath' => $newRel]);
    }

    /**
     * Create a subfolder under a (validated) parent folder.
     */
    public function folder(Request $request): JsonResponse
    {
        try {
            $this->framework->initialize();
            $this->guard->assertCanEditContent();
            // Writing into files/ is the file manager's job, so it takes the
            // file manager's right. Listing stays open: the picker needs it.
            $this->guard->assertCanManageFiles();
            $this->guard->assertCsrf($request);
        } catch (AccessDeniedException $e) {
            return new JsonResponse(['error' => ['code' => 'forbidden', 'message' => $e->getMessage()]], Response::HTTP_FORBIDDEN);
        }

        // The editor sends a JSON body.
        $data = json_decode((string) $request->getContent(), true);
        if (!\is_array($data)) {
            $data = [];
        }

        [$parent, $parentRel] = $this->safeFolder($data['parent'] ?? null) ?? [null, null];
        if ($parent === null) {
            return new JsonResponse(['error' => ['code' => 'bad_parent', 'message' => Lang::t('err_invalid_folder')]], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $name = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) ($data['name'] ?? '')) ?? '';
        $name = trim($name, '-');
        if ($name === '') {
            return new JsonResponse(['error' => ['code' => 'bad_name', 'message' => Lang::t('err_invalid_name')]], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $name = substr($name, 0, 120);

        $abs = $parent . '/' . $name;
        $path = $parentRel . '/' . $name;
        if (!is_dir($abs) && !@mkdir($abs, 0775, true) && !is_dir($abs)) {
            return new JsonResponse(['error' => ['code' => 'mkdir', 'message' => Lang::t('err_folder_create')]], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        // A folder made here is meant to hold Draggo media, so publish it —
        // there is no prior visibility choice to override.
        $this->ensurePublic($abs, $path);

        /** @var Dbafs $dbafs */
        $dbafs = $this->framework->getAdapter(Dbafs::class);
        $dbafs->addResource($path);

        return new JsonResponse(['path' => $path]);
    }
}
