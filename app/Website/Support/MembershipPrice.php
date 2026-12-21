<?php

namespace App\Website\Support;

class MembershipPrice
{
    public static function calculate(float $amount, ?string $siteKey): array
    {
        $base = (int) round($amount * 100);
        $tax = $siteKey === 'himrishtey.com' ? (int) round($base * 18 / 100) : 0;
        $platformFee = $siteKey === 'himrishtey.com' ? (int) round($base * 2 / 100) : 0;

        return ['base' => $base, 'tax' => $tax, 'platform_fee' => $platformFee, 'total' => $base + $tax + $platformFee];
    }
}
