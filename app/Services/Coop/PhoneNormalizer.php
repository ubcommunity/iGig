<?php

namespace App\Services\Coop;

use InvalidArgumentException;

/**
 * Normalizes Kenyan mobile numbers to the 2547XXXXXXXX / 2541XXXXXXXX form
 * that Co-op's STK API expects.
 */
class PhoneNormalizer
{
    public function normalize(string $phone): string
    {
        $cleaned = preg_replace('/\D+/', '', $phone);

        if ($cleaned === '') {
            throw new InvalidArgumentException('Invalid phone number provided.');
        }

        if (str_starts_with($cleaned, '254')) {
            return $cleaned;
        }

        if (str_starts_with($cleaned, '0')) {
            return '254'.substr($cleaned, 1);
        }

        if (strlen($cleaned) === 9 && (str_starts_with($cleaned, '7') || str_starts_with($cleaned, '1'))) {
            return '254'.$cleaned;
        }

        if (strlen($cleaned) === 12) {
            return $cleaned;
        }

        throw new InvalidArgumentException('Invalid phone number provided.');
    }
}
