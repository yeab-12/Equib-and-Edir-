<?php

namespace App\Support;

class PhoneNumber
{
    /**
     * Normalize an Ethiopian phone number to +2519XXXXXXXX format.
     */
    public static function normalize(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $phone = preg_replace('/[\s\-\(\)]/', '', trim($phone));

        if ($phone === null || $phone === '') {
            return null;
        }

        if (preg_match('/^\+2519\d{8}$/', $phone) === 1) {
            return $phone;
        }

        if (preg_match('/^2519\d{8}$/', $phone) === 1) {
            return '+'.$phone;
        }

        if (preg_match('/^09\d{8}$/', $phone) === 1) {
            return '+251'.substr($phone, 1);
        }

        return null;
    }
}
