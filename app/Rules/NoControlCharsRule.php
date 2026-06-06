<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

/**
 * Rejects carriage-return, line-feed and NUL bytes in a value.
 *
 * Defense-in-depth mitigation for CVE-2026-48019 (CRLF injection in the
 * default email rule). Applied to untrusted, externally-reachable inputs that
 * flow into mail headers so a header-injection payload cannot pass validation.
 * The mail transport (symfony/mime) already rejects such addresses; this closes
 * the validation gap above it without tightening RFC acceptance.
 */
class NoControlCharsRule implements Rule
{
    public function passes($attribute, $value)
    {
        return is_string($value) ? preg_match('/[\r\n\x00]/', $value) === 0 : true;
    }

    public function message()
    {
        return 'The :attribute contains invalid characters.';
    }
}
