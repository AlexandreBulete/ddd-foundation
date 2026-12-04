<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

/**
 * One explicit check of a content: what was checked, where it stands, and
 * why, as a translation key and its parameters. Only checks that apply are
 * made: no translation check on a site in one language.
 */
final readonly class ContentCheck
{
    /**
     * @param string                    $id         stable, dotted (`text.words`)
     * @param string                    $message    translation key, saying why
     * @param array<string, string|int> $parameters for the message
     */
    public function __construct(
        public string $id,
        public CheckStatus $status,
        public string $message,
        public array $parameters = [],
    ) {}

    public function isOk(): bool
    {
        return $this->status === CheckStatus::Ok;
    }
}
