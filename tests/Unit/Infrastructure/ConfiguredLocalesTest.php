<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Tests\Unit\Infrastructure;

use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;
use AlexandreBulete\DddFoundation\Infrastructure\Locale\ConfiguredLocales;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ConfiguredLocalesTest extends TestCase
{
    #[Test]
    public function no_list_is_the_default_language_alone(): void
    {
        $locales = new ConfiguredLocales([], 'fr');

        self::assertSame(['fr'], self::codes($locales));
        self::assertFalse($locales->isMultilingual());
    }

    #[Test]
    public function the_default_comes_first_and_once(): void
    {
        $locales = new ConfiguredLocales(['en', 'fr', 'es', 'en'], 'fr');

        self::assertSame(['fr', 'en', 'es'], self::codes($locales));
        self::assertTrue($locales->isMultilingual());
        self::assertTrue($locales->isEnabled(LocaleVO::fromString('es')));
        self::assertFalse($locales->isEnabled(LocaleVO::fromString('de')));
    }

    /**
     * @return list<string>
     */
    private static function codes(ConfiguredLocales $locales): array
    {
        return array_map(static fn (LocaleVO $l): string => $l->value(), $locales->enabled());
    }
}
