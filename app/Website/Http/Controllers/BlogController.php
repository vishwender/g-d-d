<?php

namespace App\Website\Http\Controllers;

use App\Website\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->published()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::query()
            ->published()
            ->whereKeyNot($post->getKey())
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->limit(3)
            ->get();

        [$content, $contents] = $this->withContents((string) $post->content);

        return view('blog.show', compact('post', 'relatedPosts', 'content', 'contents'));
    }

    /** Gives each main heading an id and returns the article with its [id => heading] list. */
    private function withContents(string $html): array
    {
        $contents = [];
        $linked = preg_replace_callback('~<h2\b([^>]*)>(.*?)</h2>~is', static function (array $heading) use (&$contents): string {
            $text = trim(preg_replace('~\s+~u', ' ', html_entity_decode(strip_tags($heading[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '', " \n\u{A0}");
            if ($text === '') {
                return $heading[0];
            }
            $id = 'section-'.(count($contents) + 1);
            $contents[$id] = $text;

            return '<h2 id="'.$id.'"'.preg_replace('~\sid=("[^"]*"|\'[^\']*\'|[^\s>]+)~i', '', $heading[1]).'>'.$heading[2].'</h2>';
        }, $html);

        // A short article does not need a contents list.
        if ($linked === null || count($contents) < 3) {
            return [$html, []];
        }

        // The list shown above the article takes the place of one typed into it.
        $typedList = '~<p>\s*(?:<strong>)?\s*Table of Contents:?\s*(?:</strong>)?\s*</p>(?:\s*<p>\s*\d+\.(?:(?!</p>).)*</p>)+~is';

        return [preg_replace($typedList, '', $linked, 1) ?? $linked, $contents];
    }
}
