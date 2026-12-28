<?php

namespace App\Support;

class PhoneNormalizer
{
    public static function normalizeUg(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '256') && strlen($digits) === 12) {
            return '+' . $digits;
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '+256' . substr($digits, 1);
        }

        if (strlen($digits) === 9 && str_starts_with($digits, '7')) {
            return '+256' . $digits;
        }

        return str_starts_with(trim($phone), '+') ? trim($phone) : '+' . $digits;
    }
}