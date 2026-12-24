<?php

namespace Webkul\BagistoApi\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class JoinedAddressLines implements ValidationRule
{
    /**
     * The most characters the street lines may take once joined, the width of the address column.
     */
    public const MAX_LENGTH = 255;

    /**
     * Fail street lines that overflow the column once joined, on a core without its own rule for it.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value)) {
            return;
        }

        $lines = array_map(fn ($line) => is_scalar($line) ? (string) $line : '', $value);

        if (mb_strlen(implode(PHP_EOL, $lines)) > self::MAX_LENGTH) {
            $fail('validation.max.string')->translate(['max' => self::MAX_LENGTH]);
        }
    }
}
