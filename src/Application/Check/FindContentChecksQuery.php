<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

use AlexandreBulete\DddFoundation\Application\Authorization\Permission;
use AlexandreBulete\DddFoundation\Application\Query\QueryInterface;

/**
 * The checks of some contents of one kind, from every checker of that kind.
 * Whoever enters the back office reads them: they say what a content lacks,
 * nothing more than its edition screen shows.
 *
 * @implements QueryInterface<array<string, ContentChecks>>
 */
#[Permission('backoffice.access')]
final readonly class FindContentChecksQuery implements QueryInterface
{
    /**
     * @param list<string> $ids
     */
    public function __construct(
        public string $kind,
        public array $ids,
    ) {}
}
