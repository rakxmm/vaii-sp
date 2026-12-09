<?php

namespace App\Helpers;

use DateTime;

/**
 * Class Validator
 * Simple checks of values sent from forms, shared by several controllers.
 *
 * @package App\Helpers
 */
class Validator
{
    /**
     * Required text (not only spaces) with at most $maxLength characters.
     */
    public static function isText(mixed $value, int $maxLength): bool
    {
        if (!is_string($value) || trim($value) === '') {
            return false;
        }
        return mb_strlen($value) <= $maxLength;
    }

    /**
     * Whole number from $min to $max. Only digits are allowed, so "abc", "-5" or "2.5" are rejected.
     */
    public static function isNumber(mixed $value, int $min, int $max): bool
    {
        if (!is_string($value) || !ctype_digit($value)) {
            return false;
        }
        $number = (int)$value;
        return $number >= $min && $number <= $max;
    }

    /**
     * Date in the format YYYY-MM-DD that really exists. The text is turned into a date and back;
     * if it is not the same (e.g. 2026-02-30 becomes 2026-03-02), the date is invalid.
     */
    public static function isDate(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }
        $date = DateTime::createFromFormat('Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
