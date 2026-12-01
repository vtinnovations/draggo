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

namespace Vtinnovations\Draggo\I18n;

/**
 * Lookup for the user-facing strings Draggo renders from PHP.
 *
 * The strings live in contao/languages/<lang>/draggo.php under
 * $GLOBALS['TL_LANG']['DRAGGO']. Contao loads English first and overlays the
 * current language ($GLOBALS['TL_LANGUAGE']: the backend user's language in
 * backend/API requests, the page language on the frontend), so any language
 * without its own file falls back to English.
 */
final class Lang
{
    /** Language the file was last loaded for; reloads if the request switches it. */
    private static ?string $loaded = null;

    public static function t(string $key, string ...$args): string
    {
        $language = \is_string($GLOBALS['TL_LANGUAGE'] ?? null) ? $GLOBALS['TL_LANGUAGE'] : '';

        if (self::$loaded !== $language) {
            self::$loaded = $language;

            try {
                \Contao\System::loadLanguageFile('draggo');
            } catch (\Throwable) {
                // Framework not booted (CLI, unit tests): fall back to the key.
            }
        }

        $value = $GLOBALS['TL_LANG']['DRAGGO'][$key] ?? null;

        if (!\is_string($value)) {
            return $key;
        }

        return [] !== $args ? sprintf($value, ...$args) : $value;
    }
}
