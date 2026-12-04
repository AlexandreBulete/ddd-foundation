<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

/**
 * The translation checks of a content, from its family (the original first,
 * then its translations). On the original: a version in every language,
 * online when the original is. On a translation: translated (another title
 * than the original's), and online when the original is. None on a site in
 * one language.
 */
final class TranslationChecks
{
    /**
     * @param list<TranslatedVersion> $family  the original first
     * @param list<string>            $locales the enabled languages
     *
     * @return list<ContentCheck>
     */
    public static function of(string $id, array $family, array $locales): array
    {
        $original = $family[0] ?? null;
        if ($original === null || count($locales) < 2) {
            return [];
        }

        return $original->id === $id
            ? self::ofOriginal($original, $family, $locales)
            : self::ofTranslation($id, $original, $family);
    }

    /**
     * @param list<TranslatedVersion> $family
     * @param list<string>            $locales
     *
     * @return list<ContentCheck>
     */
    private static function ofOriginal(TranslatedVersion $original, array $family, array $locales): array
    {
        $byLocale = [];
        foreach ($family as $version) {
            $byLocale[$version->locale] = $version;
        }
        $missing = $offline = $untranslated = [];
        foreach ($locales as $locale) {
            $version = $byLocale[$locale] ?? null;
            if ($locale === $original->locale) {
                continue;
            }
            if ($version === null) {
                $missing[] = self::code($locale);
            } elseif ($version->title === $original->title) {
                $untranslated[] = self::code($locale);
            } elseif ($original->online && !$version->online) {
                $offline[] = self::code($locale);
            }
        }

        $checks = [$missing === []
            ? new ContentCheck('translation.versions', CheckStatus::Ok, 'ddd.checks.translation.versions_ok')
            : new ContentCheck('translation.versions', CheckStatus::Missing, 'ddd.checks.translation.versions_missing', ['%languages%' => implode(', ', $missing)])];
        if ($untranslated !== []) {
            $checks[] = new ContentCheck('translation.translated', CheckStatus::Review, 'ddd.checks.translation.untranslated', ['%languages%' => implode(', ', $untranslated)]);
        }
        if ($offline !== []) {
            $checks[] = new ContentCheck('translation.online', CheckStatus::Review, 'ddd.checks.translation.offline', ['%languages%' => implode(', ', $offline)]);
        }

        return $checks;
    }

    /**
     * @param list<TranslatedVersion> $family
     *
     * @return list<ContentCheck>
     */
    private static function ofTranslation(string $id, TranslatedVersion $original, array $family): array
    {
        $own = null;
        foreach ($family as $version) {
            if ($version->id === $id) {
                $own = $version;
            }
        }
        if ($own === null) {
            return [];
        }

        $checks = [$own->title === $original->title
            ? new ContentCheck('translation.translated', CheckStatus::Review, 'ddd.checks.translation.same_title')
            : new ContentCheck('translation.translated', CheckStatus::Ok, 'ddd.checks.translation.translated')];
        if ($original->online && !$own->online) {
            $checks[] = new ContentCheck('translation.online', CheckStatus::Review, 'ddd.checks.translation.original_online');
        }

        return $checks;
    }

    private static function code(string $locale): string
    {
        return strtoupper(str_replace('_', '-', $locale));
    }
}
