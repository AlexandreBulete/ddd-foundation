<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Infrastructure\Locale;

use AlexandreBulete\DddFoundation\Application\Locale\LocalesInterface;
use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;

/**
 * The languages as configured: Symfony's `kernel.default_locale` and
 * `kernel.enabled_locales`. An empty list means the default language alone;
 * the default is put first even when the list has it elsewhere, or not at all.
 */
final readonly class ConfiguredLocales implements LocalesInterface
{
    private LocaleVO $default;

    /** @var non-empty-list<LocaleVO> */
    private array $enabled;

    /**
     * @param list<string> $enabled
     */
    public function __construct(array $enabled, string $default)
    {
        $this->default = LocaleVO::fromString($default);
        $locales = [$this->default->value() => $this->default];
        foreach ($enabled as $code) {
            $locale = LocaleVO::fromString($code);
            $locales[$locale->value()] ??= $locale;
        }
        $this->enabled = array_values($locales);
    }

    public function default(): LocaleVO
    {
        return $this->default;
    }

    public function enabled(): array
    {
        return $this->enabled;
    }

    public function isEnabled(LocaleVO $locale): bool
    {
        foreach ($this->enabled as $enabled) {
            if ($enabled->equals($locale)) {
                return true;
            }
        }

        return false;
    }

    public function isMultilingual(): bool
    {
        return \count($this->enabled) > 1;
    }
}
