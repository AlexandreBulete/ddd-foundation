<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

/**
 * Checks the contents of one or more kinds, declared by the module that owns
 * them. A list asks for a whole page at once: a checker reads what it needs
 * in as few queries as it can, never one per content.
 */
interface ContentCheckerInterface
{
    public const string TAG = 'ddd.content_checker';

    public function supports(string $kind): bool;

    /**
     * @param list<string> $ids
     *
     * @return array<string, list<ContentCheck>> by id; an unknown id is left out
     */
    public function check(string $kind, array $ids): array;
}
