<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

/**
 * The checks of a Markdown text: enough words, a text alternative on every
 * picture, a link to the rest of the site. Shared by every module whose
 * contents are written in Markdown.
 */
final class MarkdownChecks
{
    /**
     * @param int  $minWords     below it, the text is to review; 0 checks only that there is one
     * @param bool $internalLink whether a link to the rest of the site is expected
     *
     * @return list<ContentCheck>
     */
    public static function of(string $markdown, int $minWords, bool $internalLink = true): array
    {
        $words = self::words($markdown);
        $checks = [match (true) {
            $words === 0 => new ContentCheck('text.words', CheckStatus::Missing, 'ddd.checks.text.empty'),
            $words < $minWords => new ContentCheck('text.words', CheckStatus::Review, 'ddd.checks.text.short', ['%count%' => $words, '%min%' => $minWords]),
            default => new ContentCheck('text.words', CheckStatus::Ok, 'ddd.checks.text.words', ['%count%' => $words]),
        }];

        $pictures = self::pictures($markdown);
        if ($pictures !== []) {
            $bare = count(array_filter($pictures, static fn (string $alt): bool => trim($alt) === ''));
            $checks[] = $bare === 0
                ? new ContentCheck('text.alt', CheckStatus::Ok, 'ddd.checks.text.alt_ok', ['%count%' => count($pictures)])
                : new ContentCheck('text.alt', CheckStatus::Review, 'ddd.checks.text.alt_missing', ['%count%' => $bare]);
        }

        if ($internalLink && $words > 0) {
            $checks[] = self::internalLinks($markdown) > 0
                ? new ContentCheck('text.internal_link', CheckStatus::Ok, 'ddd.checks.text.internal_link_ok')
                : new ContentCheck('text.internal_link', CheckStatus::Review, 'ddd.checks.text.internal_link_missing');
        }

        return $checks;
    }

    /**
     * The words a reader sees: without the Markdown marks, link targets and
     * pictures (their text alternative is not read on screen).
     */
    public static function words(string $markdown): int
    {
        $text = (string) preg_replace('/!\[[^\]]*\]\([^)]*\)/u', ' ', $markdown);
        $text = (string) preg_replace('/\[([^\]]*)\]\([^)]*\)/u', '$1', $text);
        $text = (string) preg_replace('/<[^>]+>/u', ' ', $text);
        $text = (string) preg_replace('/[#>*_`~|\-=]+/u', ' ', $text);

        return (int) preg_match_all('/[\p{L}\p{N}][\p{L}\p{N}\'’]*/u', $text);
    }

    /**
     * @return list<string> the text alternative of each picture, as written
     */
    private static function pictures(string $markdown): array
    {
        preg_match_all('/!\[([^\]]*)\]\([^)]*\)/u', $markdown, $matches);

        return $matches[1];
    }

    /**
     * Links to an address of the site: a path (`/blog/…`), not another
     * site, a mail or an anchor.
     */
    private static function internalLinks(string $markdown): int
    {
        return (int) preg_match_all('/(?<!!)\[[^\]]*\]\(\s*\/(?!\/)[^)]*\)/u', $markdown);
    }
}
