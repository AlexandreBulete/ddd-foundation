<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

/**
 * One version of a content, as the translation checks read it.
 */
final readonly class TranslatedVersion
{
    public function __construct(
        public string $id,
        public string $locale,
        public string $title,
        public bool $online,
    ) {}
}
