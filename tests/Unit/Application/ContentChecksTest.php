<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Tests\Unit\Application;

use AlexandreBulete\DddFoundation\Application\Check\CheckStatus;
use AlexandreBulete\DddFoundation\Application\Check\ContentCheck;
use AlexandreBulete\DddFoundation\Application\Check\ContentCheckerInterface;
use AlexandreBulete\DddFoundation\Application\Check\FindContentChecksHandler;
use AlexandreBulete\DddFoundation\Application\Check\FindContentChecksQuery;
use AlexandreBulete\DddFoundation\Application\Check\MarkdownChecks;
use AlexandreBulete\DddFoundation\Application\Check\TranslatedVersion;
use AlexandreBulete\DddFoundation\Application\Check\TranslationChecks;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ContentChecksTest extends TestCase
{
    #[Test]
    public function words_are_those_a_reader_sees(): void
    {
        self::assertSame(5, MarkdownChecks::words("## A title\n\nRead [this one](/blog/x) ![cover](/m.jpg)"));
        self::assertSame(3, MarkdownChecks::words("L'été - aujourd’hui **là**"));
        self::assertSame(0, MarkdownChecks::words("  \n## \n"));
    }

    #[Test]
    public function a_text_is_checked_for_its_length_its_pictures_and_its_links(): void
    {
        $checks = self::byId(MarkdownChecks::of("Short text. ![](/a.jpg) ![A cover](/b.jpg) [elsewhere](https://example.org)", 300));

        self::assertSame(CheckStatus::Review, $checks['text.words']->status);
        self::assertSame(['%count%' => 3, '%min%' => 300], $checks['text.words']->parameters);
        self::assertSame(CheckStatus::Review, $checks['text.alt']->status);
        self::assertSame(['%count%' => 1], $checks['text.alt']->parameters);
        self::assertSame(CheckStatus::Review, $checks['text.internal_link']->status);

        $checks = self::byId(MarkdownChecks::of('Enough. See [the blog](/blog).', 2));
        self::assertTrue($checks['text.words']->isOk());
        self::assertTrue($checks['text.internal_link']->isOk());
        // No picture, nothing to check about them.
        self::assertArrayNotHasKey('text.alt', $checks);
        self::assertArrayNotHasKey('text.internal_link', self::byId(MarkdownChecks::of('A legal notice.', 0, internalLink: false)));
    }

    #[Test]
    public function an_empty_text_is_missing_and_nothing_else_is_checked(): void
    {
        $checks = MarkdownChecks::of('', 0);

        self::assertCount(1, $checks);
        self::assertSame(CheckStatus::Missing, $checks[0]->status);
    }

    #[Test]
    public function an_original_lacks_its_versions_until_each_language_has_one_online_and_translated(): void
    {
        $original = new TranslatedVersion('1', 'fr', 'Lire', true);
        $locales = ['fr', 'en', 'es'];

        $checks = self::byId(TranslationChecks::of('1', [$original, new TranslatedVersion('2', 'en', 'Lire', true)], $locales));
        self::assertSame(CheckStatus::Missing, $checks['translation.versions']->status);
        self::assertSame(['%languages%' => 'ES'], $checks['translation.versions']->parameters);
        self::assertSame(['%languages%' => 'EN'], $checks['translation.translated']->parameters);

        $checks = self::byId(TranslationChecks::of('1', [$original, new TranslatedVersion('2', 'en', 'Read', false), new TranslatedVersion('3', 'es', 'Leer', true)], $locales));
        self::assertTrue($checks['translation.versions']->isOk());
        self::assertSame(['%languages%' => 'EN'], $checks['translation.online']->parameters);
        self::assertArrayNotHasKey('translation.translated', $checks);
    }

    #[Test]
    public function a_translation_is_checked_against_its_original(): void
    {
        $family = [new TranslatedVersion('1', 'fr', 'Lire', true), new TranslatedVersion('2', 'en', 'Lire', false)];

        $checks = self::byId(TranslationChecks::of('2', $family, ['fr', 'en']));

        self::assertSame(CheckStatus::Review, $checks['translation.translated']->status);
        self::assertSame(CheckStatus::Review, $checks['translation.online']->status);
        // A site in one language has nothing to translate.
        self::assertSame([], TranslationChecks::of('1', $family, ['fr']));
    }

    #[Test]
    public function every_checker_of_the_kind_adds_its_checks(): void
    {
        $text = self::checker('post', static fn (string $id): ContentCheck => new ContentCheck('text', CheckStatus::Ok, 'm'));
        $seo = self::checker('post', static fn (string $id): ContentCheck => new ContentCheck('seo', CheckStatus::Missing, 'm'));
        $page = self::checker('page', static fn (string $id): ContentCheck => new ContentCheck('page', CheckStatus::Ok, 'm'));

        $checks = (new FindContentChecksHandler([$text, $seo, $page]))(new FindContentChecksQuery('post', ['a', 'b']));

        self::assertSame(['a', 'b'], array_keys($checks));
        self::assertSame('1/2', $checks['a']->passed() . '/' . $checks['a']->total());
        self::assertSame(CheckStatus::Missing, $checks['a']->status());
        self::assertSame('seo', $checks['a']->toReview()[0]->id);
    }

    /**
     * @param \Closure(string): ContentCheck $check
     */
    private static function checker(string $kind, \Closure $check): ContentCheckerInterface
    {
        return new class($kind, $check) implements ContentCheckerInterface {
            /**
             * @param \Closure(string): ContentCheck $check
             */
            public function __construct(private string $kind, private \Closure $check) {}

            public function supports(string $kind): bool
            {
                return $kind === $this->kind;
            }

            public function check(string $kind, array $ids): array
            {
                $checks = [];
                foreach ($ids as $id) {
                    $checks[$id] = [($this->check)($id)];
                }

                return $checks;
            }
        };
    }

    /**
     * @param list<ContentCheck> $checks
     *
     * @return array<string, ContentCheck>
     */
    private static function byId(array $checks): array
    {
        $byId = [];
        foreach ($checks as $check) {
            $byId[$check->id] = $check;
        }

        return $byId;
    }
}
