<?php

declare(strict_types=1);

namespace Larawell\Language\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Larawell\Language\Languages;

/**
 * Validates that the value is the id of an enabled language.
 */
final class EnabledLanguage implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! app(Languages::class)->isEnabled($value)) {
            $fail('language::validation.enabled_language')->translate();
        }
    }
}
