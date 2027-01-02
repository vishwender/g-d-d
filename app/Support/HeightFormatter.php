<?php

namespace App\Support;

final class HeightFormatter
{
    public static function formatPartnerRange(mixed $height, string $emptyValue = '-'): string
    {
        $value = trim((string) $height);

        // The partner-preference slider saves positions 1–28, starting at 4 ft 6 in.
        if (ctype_digit($value) && (int) $value >= 1 && (int) $value <= 28) {
            $totalInches = 54 + (int) $value - 1;

            return self::fromParts(intdiv($totalInches, 12), $totalInches % 12);
        }

        return self::format($height, $emptyValue);
    }

    /**
     * Both ends of a partner height preference, as [from, to] text.
     *
     * Older profiles hold feet ("5" to "5.6"); the slider holds positions 1–28.
     * A decimal on either end, or both ends within 5–7, means feet.
     */
    public static function partnerBounds(mixed $from, mixed $to, string $emptyValue = '-'): array
    {
        $ends = array_map(static function ($end): string {
            $end = trim((string) $end);

            return is_numeric($end) && (float) $end <= 0 ? '' : $end;
        }, [$from, $to]);
        $given = array_filter($ends, static fn (string $end): bool => $end !== '');
        $inFeet = str_contains(implode('', $given), '.')
            || array_diff($given, ['5', '6', '7']) === [];

        return array_map(static fn (string $end): string => $inFeet
            ? self::format($end, $emptyValue)
            : self::formatPartnerRange($end, $emptyValue), $ends);
    }

    public static function partnerRange(mixed $from, mixed $to, string $emptyValue = 'Not provided'): string
    {
        return ProfileValue::range(...[...self::partnerBounds($from, $to, ''), $emptyValue]);
    }

    /** Slider positions (1–28) of a saved partner height preference. */
    public static function partnerSliderPositions(mixed $from, mixed $to, int $defaultFrom = 1, int $defaultTo = 14): array
    {
        $position = static fn (string $text, int $default): int => preg_match('/^(\d+) ft (\d+) in$/', $text, $parts)
            ? max(1, min(28, (int) $parts[1] * 12 + (int) $parts[2] - 53))
            : $default;
        [$from, $to] = self::partnerBounds($from, $to, '');

        return [$position($from, $defaultFrom), $position($to, $defaultTo)];
    }

    public static function format(mixed $height, string $emptyValue = '-'): string
    {
        if ($height === null) {
            return $emptyValue;
        }

        $value = trim((string) $height);

        if ($value === '') {
            return $emptyValue;
        }

        if (preg_match('/^(\d+)\s*(?:ft|feet|\')\s*(\d+)\s*(?:in|inches|\")?$/i', $value, $matches)) {
            return self::fromParts((int) $matches[1], (int) $matches[2]);
        }

        if (! preg_match('/^(\d+)(?:\.(\d+))?$/', $value, $matches)) {
            return $value;
        }

        return self::fromParts(
            (int) $matches[1],
            isset($matches[2]) ? (int) $matches[2] : 0,
        );
    }

    private static function fromParts(int $feet, int $inches): string
    {
        return sprintf('%d ft %d in', $feet, $inches);
    }
}
