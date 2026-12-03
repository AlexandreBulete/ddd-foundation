<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Domain\Exception\Translation;

use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;

/**
 * Translating a record into the language it is already in.
 */
final class SameLanguageException extends \DomainException
{
    public function __construct(
        public readonly LocaleVO $locale,
    ) {
        parent::__construct(sprintf('This is already in "%s".', $locale->value()));
    }
}
