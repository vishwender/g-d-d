<?php

namespace App\Website\Support;

/**
 * A search a guest ran before signing in. The auth middleware stores its URL
 * as the intended one; only searches are honoured, because background requests
 * from expired pages can also be stored there.
 */
class PendingSearch
{
    /** The pending search's URL, or the member dashboard when there is none. */
    public static function urlOrHome(): string
    {
        $intended = session('url.intended');

        return is_string($intended) && str_starts_with($intended, route('search-results').'?')
            ? $intended
            : route('home');
    }

    public static function forget(): void
    {
        session()->forget('url.intended');
    }
}
