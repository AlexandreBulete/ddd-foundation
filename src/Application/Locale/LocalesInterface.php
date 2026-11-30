<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Locale;

use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;

/**
 * The languages a site is written in, the first being its default. One
 * language only is a site that is not multilingual: use cases asked without a
 * language work in the default one.
 */
interface LocalesInterface
{
    public function default(): LocaleVO;

    /**
     * Every language of the site, the default first.
     *
     * @return non-empty-list<LocaleVO>
     */
    public function enabled(): array;

    public function isEnabled(LocaleVO $locale): bool;

    public function isMultilingual(): bool;
}
