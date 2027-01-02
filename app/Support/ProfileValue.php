<?php

namespace App\Support;

final class ProfileValue
{
    /** Text of a saved profile field; blanks and saved dropdown placeholders count as not given. */
    public static function text(mixed $value, string $emptyValue = 'Not provided'): string
    {
        $text = trim((string) $value);

        return in_array(strtolower($text), ['', 'select option', 'select', 'select...', 'null', 'undefined'], true)
            ? $emptyValue
            : $text;
    }

    public static function range(mixed $from, mixed $to, string $emptyValue = 'Not provided'): string
    {
        $from = self::text($from, '');
        $to = self::text($to, '');

        return match (true) {
            $from === '' && $to === '' => $emptyValue,
            $to === '' => 'From '.$from,
            $from === '' => 'Up to '.$to,
            $from === $to => $from,
            default => $from.' – '.$to,
        };
    }
}
