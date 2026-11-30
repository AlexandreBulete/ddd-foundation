<?php

declare(strict_types=1);

namespace AlexandreBulete\DddFoundation\Domain\ValueObject;

use Webmozart\Assert\Assert;

/**
 * The language of a piece of content: a language code, with a region when it
 * matters (`fr`, `en`, `pt_BR`). Written the way ICU and Symfony write
 * locales, so a value goes from a route to the domain unchanged; `pt-br` is
 * accepted and stored as `pt_BR`.
 */
readonly class LocaleVO extends StringVO
{
    public const string PATTERN = '[a-z]{2,3}(?:_[A-Z]{2})?';

    protected function normalize(string $value): string
    {
        $parts = preg_split('/[-_]/', trim($value), 2);
        if ($parts === false) {
            return $value;
        }

        return strtolower($parts[0]).(isset($parts[1]) ? '_'.strtoupper($parts[1]) : '');
    }

    protected function validate(string $value): void
    {
        Assert::regex($value, '/^'.self::PATTERN.'$/', 'A locale is a language code, with an optional region: "fr", "en", "pt_BR".');
    }

    /**
     * The language alone: `pt` for `pt_BR`.
     */
    public function language(): string
    {
        return explode('_', $this->value, 2)[0];
    }
}
