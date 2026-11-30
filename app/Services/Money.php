<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

/**
 * Decimal-safe Monetary Arithmetic Helper (Integer Minor Units / Paise).
 *
 * Avoids IEEE-754 floating-point precision drift (ISS-05) by converting
 * DECIMAL(12,2) strings and numeric inputs into integer cents/paise.
 */
final class Money
{
    /**
     * Convert a decimal string, int, or float into integer minor units (cents/paise).
     */
    public static function toCents(string|int|float $amount): int
    {
        if (is_int($amount)) {
            return $amount * 100;
        }

        if (is_float($amount)) {
            if (!is_finite($amount)) {
                throw new InvalidArgumentException('Monetary amount must be a finite number.');
            }
            return (int) round($amount * 100);
        }

        $trimmed = trim($amount);
        if ($trimmed === '' || !preg_match('/^([+-])?(\d+)(?:\.(\d+))?$/', $trimmed, $m)) {
            throw new InvalidArgumentException("Invalid monetary amount: '{$amount}'.");
        }

        $sign = ($m[1] ?? '') === '-' ? -1 : 1;
        $whole = (int) $m[2];
        $frac = $m[3] ?? '';

        // Pad or round fractional digits to 2 decimal places
        if (strlen($frac) <= 2) {
            $cents = (int) str_pad($frac, 2, '0', STR_PAD_RIGHT);
        } else {
            $firstTwo = (int) substr($frac, 0, 2);
            $third = (int) $frac[2];
            $cents = $firstTwo + ($third >= 5 ? 1 : 0);
            if ($cents >= 100) {
                $whole += 1;
                $cents -= 100;
            }
        }

        return $sign * (($whole * 100) + $cents);
    }

    /**
     * Format integer minor units as a canonical DECIMAL(12,2) string (e.g. "1500.00").
     */
    public static function fromCents(int $cents): string
    {
        $sign = $cents < 0 ? '-' : '';
        $abs = abs($cents);
        $whole = intdiv($abs, 100);
        $rem = $abs % 100;
        return sprintf('%s%d.%02d', $sign, $whole, $rem);
    }

    /**
     * Convert integer minor units to float for legacy callers/views requiring float.
     */
    public static function toFloat(int $cents): float
    {
        return (float) self::fromCents($cents);
    }

    public static function add(int $aCents, int $bCents): int
    {
        return $aCents + $bCents;
    }

    public static function sub(int $aCents, int $bCents): int
    {
        return $aCents - $bCents;
    }

    public static function maxZero(int $cents): int
    {
        return max(0, $cents);
    }
}

