<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Application\Authorization;

/**
 * On a command or a query: anyone may run it, signed in or not — reading what
 * a public site shows, sending a contact form.
 *
 * Without it, a use case requires a permission (see {@see Permission}), and a
 * signed-in user lacking it is refused even where an anonymous visitor would
 * pass. A public use case is not a permission: no role has to grant it, and a
 * role screen does not list it.
 *
 * Exclusive with #[Permission]: a use case is either open or guarded.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final readonly class PublicAccess
{
}
