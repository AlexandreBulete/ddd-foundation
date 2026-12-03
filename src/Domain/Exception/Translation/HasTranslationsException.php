<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Domain\Exception\Translation;

/**
 * An original goes after its translations: deleting it would leave them
 * pointing nowhere.
 */
final class HasTranslationsException extends \DomainException
{
    public readonly string $languages;

    /**
     * @param list<string> $locales
     */
    public function __construct(
        public readonly array $locales,
    ) {
        $this->languages = implode(', ', $locales);
        parent::__construct(sprintf('Delete its translations first (%s).', $this->languages));
    }
}
