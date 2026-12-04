<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Check;

/**
 * Where a content stands on one check (ADR: explicit checks, no score).
 */
enum CheckStatus: string
{
    case Ok = 'ok';
    /** Publishable, but something is off. */
    case Review = 'review';
    /** Something expected does not exist. */
    case Missing = 'missing';
}
