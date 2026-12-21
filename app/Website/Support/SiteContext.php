<?php

namespace App\Website\Support;

use Illuminate\Support\Facades\Config;
use RuntimeException;

class SiteContext
{
    public static function normalizeHost(?string $host): string
    {
        $host = strtolower(trim((string) $host));
        $host = preg_replace('/:\d+$/', '', $host) ?? $host;

        return str_starts_with($host, 'www.') ? substr($host, 4) : $host;
    }

    /**
     * Resolve the current site configuration for a host.
     */
    /** This installation serves the one site named by SITE, on any hostname. */
    public static function resolve(): array
    {
        $sites = config('site.sites');
        $key = config('site.key');

        if (! is_string($key) || ! isset($sites[$key])) {
            throw new RuntimeException('Set SITE in .env to one of: '.implode(', ', array_keys($sites)).'.');
        }

        return array_merge($sites[$key], ['key' => $key]);
    }

    public static function apply(?string $host = null): array
    {
        $site = static::resolve();
        $connection = 'site';

        $resolvedHost = static::normalizeHost(
            $host ?: request()->getHost()
        );

        $appUrl = str_ends_with($resolvedHost, '.ddev.site')
            ? request()->getScheme().'://'.$resolvedHost
            : ($site['app_url'] ?? config('app.url'));

        $currentSite = array_merge($site, [
            'key' => $site['key'],
            'host' => $resolvedHost,
            'connection' => $connection,
            'app_url' => $appUrl,

            'name' => $site['name']
                ?? config('app.name'),

            'display_name' => $site['display_name']
                ?? $site['name']
                ?? config('app.name'),

            'logo' => $site['logo']
                ?? 'assets/images/himrishtey-logo.png',

            'tagline' => $site['tagline']
                ?? 'Connecting hearts across Himachal Pradesh & beyond.',

            'footer_text' => $site['footer_text']
                ?? 'Trusted matrimony services for families.',

            'primary_color' => $site['primary_color']
                ?? '#b92c3d',

            'secondary_color' => $site['secondary_color']
                ?? '#2f2d5c',

            'accent_color' => $site['accent_color']
                ?? '#f4c86c',

            'support_email' => $site['support_email']
                ?? null,

            'support_phone' => $site['support_phone']
                ?? null,

            'support_address' => $site['support_address']
                ?? null,

            'social' => $site['social']
                ?? [],

            'android_app_url' => $site['android_app_url']
                ?? null,

            'ios_app_url' => $site['ios_app_url']
                ?? null,

            'session_cookie' => $site['session_cookie']
                ?? sprintf(
                    '%s_session',
                    preg_replace('/[^a-z0-9]+/i', '_', $resolvedHost)
                ),
        ]);

        $currentSite = SiteContentSettings::apply($currentSite);

        Config::set('site.current', $currentSite);
        Config::set('app.name', $currentSite['display_name']);

        if (! empty($currentSite['app_url'])) {
            Config::set('app.url', $currentSite['app_url']);
        }

        if (! empty($currentSite['session_cookie'])) {
            Config::set('session.cookie', $currentSite['session_cookie']);
        }

        return $currentSite;
    }
}
