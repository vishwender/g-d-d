<?php

namespace App\Website\Http\Controllers;

use App\Website\Models\Post;
use App\Website\Support\CanonicalUrl;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = $this->baseUrl();

        $routes = [
            'welcome',
            'about-us',
            'success-stories',
            'pricing',
            'contact-us',
            'faqs',
            'blog.index',
            'privacy-policy',
            'terms-and-conditions',
            'refund-policy',
            'child-safety-standard',
        ];

        $urls = [];

        foreach ($routes as $route) {
            $urls[] = [
                'loc' => $baseUrl . route($route, [], false),
            ];
        }

        $posts = Post::query()
            ->published()
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->get(['slug', 'updated_at']);

        foreach ($posts as $post) {
            $urls[] = [
                'loc' => $baseUrl . route('blog.show', $post->slug, false),
                'lastmod' => $post->updated_at?->toDateString(),
            ];
        }

        $xml = ltrim(view('sitemap', compact('urls'))->render());

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nDisallow:\n";

        if (config('site.current')) {
            $content .= "\nSitemap: "
                . $this->baseUrl()
                . "/sitemap.xml\n";
        }

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    private function baseUrl(): string
    {
        return CanonicalUrl::baseUrl();
    }
}
