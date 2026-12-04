<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

/**
 * The checks of one content. Their count is the only summary: "7/9".
 */
final readonly class ContentChecks
{
    /**
     * @param list<ContentCheck> $checks
     */
    public function __construct(
        public array $checks = [],
    ) {}

    public function passed(): int
    {
        return count(array_filter($this->checks, static fn (ContentCheck $check): bool => $check->isOk()));
    }

    public function total(): int
    {
        return count($this->checks);
    }

    /**
     * The status to show for the whole: the worst of its checks.
     */
    public function status(): CheckStatus
    {
        $statuses = array_map(static fn (ContentCheck $check): CheckStatus => $check->status, $this->checks);

        return match (true) {
            in_array(CheckStatus::Missing, $statuses, true) => CheckStatus::Missing,
            in_array(CheckStatus::Review, $statuses, true) => CheckStatus::Review,
            default => CheckStatus::Ok,
        };
    }

    /**
     * The checks that are not ok, the missing ones first.
     *
     * @return list<ContentCheck>
     */
    public function toReview(): array
    {
        $missing = array_filter($this->checks, static fn (ContentCheck $check): bool => $check->status === CheckStatus::Missing);
        $review = array_filter($this->checks, static fn (ContentCheck $check): bool => $check->status === CheckStatus::Review);

        return [...array_values($missing), ...array_values($review)];
    }
}
