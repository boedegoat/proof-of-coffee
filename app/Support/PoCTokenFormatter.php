<?php

namespace App\Support;

class PoCTokenFormatter
{
    public const TOKEN_DECIMALS = 2;
    public const DISPLAY_PRECISION = 0;

    public static function format(string $rawValue, int $precision = self::DISPLAY_PRECISION): string
    {
        $normalized = self::normalizeNumericString($rawValue);
        if ($normalized === "0") {
            return $precision > 0 ? "0." . str_repeat("0", $precision) : "0";
        }

        $decimals = self::TOKEN_DECIMALS;
        if (strlen($normalized) <= $decimals) {
            $normalized = str_pad($normalized, $decimals + 1, "0", STR_PAD_LEFT);
        }

        $intPart = substr($normalized, 0, -$decimals) ?: "0";
        $fraction = substr($normalized, -$decimals);

        $precision = max(0, $precision);
        if ($precision === 0) {
            return self::formatThousands($intPart);
        }

        $fraction = substr($fraction, 0, $precision);
        $fraction = str_pad($fraction, $precision, "0");

        return self::formatThousands($intPart) . "." . $fraction;
    }

    public static function toWholeTokens(string $rawValue): int
    {
        $normalized = self::normalizeNumericString($rawValue);
        if ($normalized === "0") {
            return 0;
        }

        $decimals = self::TOKEN_DECIMALS;
        if (strlen($normalized) <= $decimals) {
            return 0;
        }

        $whole = substr($normalized, 0, -$decimals) ?: "0";
        return (int) $whole;
    }

    private static function normalizeNumericString(string $value): string
    {
        $digits = preg_replace("/[^0-9]/", "", $value);
        if ($digits === null || $digits === "") {
            return "0";
        }

        $trimmed = ltrim($digits, "0");
        return $trimmed === "" ? "0" : $trimmed;
    }

    private static function formatThousands(string $value): string
    {
        return preg_replace("/\B(?=(\d{3})+(?!\d))/", ",", $value) ?? $value;
    }
}
