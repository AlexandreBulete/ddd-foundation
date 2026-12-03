<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Domain\Exception\Translation;

use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;

/**
 * One version per language: the record already has one in that language.
 */
final class TranslationExistsException extends \DomainException
{
    public function __construct(
        public readonly LocaleVO $locale,
        public readonly string $title,
    ) {
        parent::__construct(sprintf('There is already a version in "%s": "%s".', $locale->value(), $title));
    }
}
