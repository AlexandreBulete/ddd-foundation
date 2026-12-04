<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

use AlexandreBulete\DddFoundation\Application\Query\AsQueryHandler;

#[AsQueryHandler]
final readonly class FindContentChecksHandler
{
    /**
     * @param iterable<ContentCheckerInterface> $checkers
     */
    public function __construct(
        private iterable $checkers,
    ) {}

    /**
     * @return array<string, ContentChecks> by id, every id given
     */
    public function __invoke(FindContentChecksQuery $query): array
    {
        $checks = array_fill_keys($query->ids, []);
        if ($query->ids !== []) {
            foreach ($this->checkers as $checker) {
                if (!$checker->supports($query->kind)) {
                    continue;
                }
                foreach ($checker->check($query->kind, $query->ids) as $id => $found) {
                    if (array_key_exists($id, $checks)) {
                        $checks[$id] = [...$checks[$id], ...$found];
                    }
                }
            }
        }

        return array_map(static fn (array $found): ContentChecks => new ContentChecks($found), $checks);
    }
}
