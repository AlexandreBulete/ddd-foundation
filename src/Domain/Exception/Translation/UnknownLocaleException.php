<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Domain\Exception\Translation;

use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;

/**
 * A language the site is not written in (not in its enabled locales).
 */
final class UnknownLocaleException extends \DomainException
{
    public function __construct(
        public readonly LocaleVO $locale,
    ) {
        parent::__construct(sprintf('The site is not written in "%s".', $locale->value()));
    }
}
