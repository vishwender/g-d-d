<?php

namespace App\Website\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InstagramFeedService
{
    public function getLatestMedia(int $limit = 6): Collection
    {
        $instagram = config('site.current.instagram', []);
        $accessToken = $instagram['access_token'] ?? null;
        $limit = (int) ($instagram['feed_limit'] ?? $limit);

        if (! ($instagram['enabled'] ?? false) || empty($accessToken) || $limit < 1) {
            return collect();
        }

        $key = $this->cacheKey();
        $cached = Cache::get($key);
        // Older entries contain Collections that restricted unserialization rejects.
        if (! is_array($cached)) {
            Cache::forget($key);
            $cached = [];
        }

        if (! isset($cached[$limit]) || ! is_array($cached[$limit])) {
            $media = $this->fetchMedia($accessToken, $limit);

            // Cache only successful responses, so the feed recovers as soon as Instagram does.
            if ($media === null) {
                return collect();
            }

            $cached[$limit] = $media;
            Cache::put($key, $cached, now()->addMinutes((int) config('site.current.instagram.cache_minutes', config('instagram.cache_minutes', 60))));
        }

        return collect($cached[$limit]);
    }

    /**
     * The latest media, or null when the request failed.
     */
    private function fetchMedia(string $accessToken, int $limit): ?array
    {
        try {
            $response = Http::timeout(15)->retry(
                2,
                500,
                // Retry only network errors and Instagram outages; an expired token stays expired.
                fn (\Throwable $exception) => $exception instanceof ConnectionException
                    || ($exception instanceof RequestException && $exception->response->serverError()),
                throw: false
            )->get(
                rtrim(config('site.current.instagram.api_base_url', 'https://graph.instagram.com'), '/').
                    (config('site.current.instagram.api_version') ? '/'.config('site.current.instagram.api_version') : '').
                    '/'.(config('site.current.instagram.user_id') ?: 'me').'/media',
                [
                    'fields' => 'id,caption,media_type,media_product_type,media_url,thumbnail_url,permalink,timestamp',
                    'limit' => $limit,
                    'access_token' => $accessToken,
                ]
            );

            if ($response->failed()) {
                // Instagram's error object names the cause, e.g. code 190 for an expired or invalid token.
                Log::warning('Instagram API request failed', [
                    'site' => config('site.current.key'),
                    'status' => $response->status(),
                    'error_code' => $response->json('error.code'),
                    'error_subcode' => $response->json('error.error_subcode'),
                    'error_type' => $response->json('error.type'),
                    'error_message' => $this->redact((string) $response->json('error.message'), $accessToken),
                ]);

                return null;
            }

            $data = $response->json('data', []);

            return is_array($data) ? array_values(array_filter($data, 'is_array')) : [];
        } catch (\Throwable $exception) {
            Log::warning('Instagram feed request failed', [
                'site' => config('site.current.key'),
                'exception' => $exception::class,
                // HTTP exception messages can contain the access token in the URL.
                'message' => $this->redact($exception->getMessage(), $accessToken),
            ]);

            return null;
        }
    }

    private function redact(string $text, string $accessToken): string
    {
        return mb_substr(str_replace([$accessToken, rawurlencode($accessToken)], '[token]', $text), 0, 500);
    }

    public function clearCache(): void
    {
        Cache::forget($this->cacheKey());
    }

    private function cacheKey(): string
    {
        return 'instagram_feed_'.md5(config('site.current.key') ?? request()->getHost());
    }
}
