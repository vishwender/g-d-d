<?php

namespace App\Website\Support;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Issues and checks the one-time codes sent by SMS, with limits on both.
 *
 * Each purpose (login, account, password) keeps its own code together with the
 * mobile number it was sent to, so a code for one can never be used for another.
 * Limits live in the cache, since a new session would reset them.
 */
class OtpCodes
{
    private const MINUTES_VALID = 5;

    private const MAX_TRIES = 5;

    /** Create a code for this number. Stops the request with a 429 when too many were sent. */
    public static function issue(string $purpose, string $mobile): int
    {
        // The same phone may be stored with or without a country code.
        $phone = substr(preg_replace('/\D/', '', $mobile), -10);

        self::limit([
            // key => [maximum, seconds]
            'otp-send:'.$phone => [3, 600],
            'otp-send-day:'.$phone => [10, 86400],
            'otp-send-ip:'.request()->ip() => [30, 3600],
        ]);

        $code = random_int(1000, 9999);

        session()->put('otp_codes.'.$purpose, [
            'id' => Str::random(20),
            'code' => (string) $code,
            'mobile' => $mobile,
            'expires' => now()->addMinutes(self::MINUTES_VALID)->getTimestamp(),
        ]);

        return $code;
    }

    /**
     * Check a code and use it up. Returns the mobile number it was sent to, or
     * stops the request with an error. A code is cancelled after MAX_TRIES wrong tries.
     */
    public static function verify(string $purpose, mixed $given): string
    {
        $key = 'otp_codes.'.$purpose;
        $issued = session($key);

        if (! is_array($issued) || now()->getTimestamp() > $issued['expires']) {
            session()->forget($key);
            self::fail('OTP expired. Please request a new OTP.', 422);
        }

        $triesKey = 'otp-try:'.$issued['id'];
        $tries = self::locked(fn () => RateLimiter::hit($triesKey, self::MINUTES_VALID * 60 + 60));

        if ($tries <= self::MAX_TRIES && hash_equals($issued['code'], (string) $given)) {
            session()->forget($key);

            return $issued['mobile'];
        }

        if ($tries >= self::MAX_TRIES) {
            session()->forget($key);
            self::fail('Too many wrong attempts. Please request a new OTP.', 429);
        }

        self::fail('Invalid OTP.', 422);
    }

    private static function limit(array $limits): void
    {
        $wait = self::locked(function () use ($limits) {
            foreach ($limits as $key => [$max]) {
                if (RateLimiter::tooManyAttempts($key, $max)) {
                    return max(1, RateLimiter::availableIn($key));
                }
            }
            foreach ($limits as $key => [, $seconds]) {
                RateLimiter::hit($key, $seconds);
            }

            return 0;
        });

        if ($wait > 0) {
            $minutes = (int) ceil($wait / 60);
            $time = $minutes >= 60
                ? ceil($minutes / 60).' hour(s)'
                : $minutes.' minute(s)';
            self::fail('Too many OTP requests. Please try again in '.$time.'.', 429);
        }
    }

    /** File cache counters are not atomic, so parallel requests must take turns. */
    private static function locked(callable $callback): mixed
    {
        return Cache::lock('otp-limits', 10)->block(5, $callback);
    }

    private static function fail(string $message, int $status): never
    {
        throw new HttpResponseException(
            response()->json(['status' => 'error', 'message' => $message], $status)
        );
    }
}
