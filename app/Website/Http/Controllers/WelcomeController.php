<?php

namespace App\Website\Http\Controllers;

use App\Website\Models\Page;
use App\Website\Models\SuccessStory;
use App\Website\Services\HomepageCities;
use App\Website\Services\HomepageProfiles;
use App\Website\Services\InstagramFeedService;
use App\Website\Services\PublicPageData;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    public function __construct(
        private readonly PublicPageData $pageData,
        private readonly HomepageProfiles $profiles,
        private readonly HomepageCities $cities,
        private readonly InstagramFeedService $instagram,
    ) {}

    public function index(): View
    {
        return view('pages.home', [
            'instagramItems' => $this->instagram->getLatestMedia(),
            'data' => $this->pageData->homeSummary(),
            'featuredProfiles' => $this->profiles->get(),
            'searchCities' => $this->cities->get(),
            'successStories' => SuccessStory::where('status', 1)->inRandomOrder()->limit(2)->get(),
        ]);
    }

    public function about(): View
    {
        $aboutUs = Page::where('id', 1)->value('about_us');

        return view('pages.about-us', compact('aboutUs'));
    }

    public function success_stories(): View
    {
        $stories = SuccessStory::where('status', 1)->get();

        return view('pages.success-stories', compact('stories'));
    }

    public function privacy_policy(): View
    {
        $data = $this->withoutBlankLines(Page::where('id', 1)->value('privacy_policy'));

        return view('pages.privacy-policy', compact('data'));
    }

    public function refund_policy(): View
    {
        $data = $this->withoutBlankLines(Page::where('id', 1)->value('refund_policy'));

        return view('pages.refund-policy', compact('data'));
    }

    public function terms_and_conditions(): View
    {
        $data = $this->withoutBlankLines(Page::where('id', 1)->value('terms_and_conditions'));

        return view('pages.terms-and-conditions', compact('data'));
    }

    /**
     * Drops the empty lines that editors leave in pasted text, for display only.
     * The pages' own CSS spaces the paragraphs.
     */
    private function withoutBlankLines(?string $html): string
    {
        $html = (string) $html;
        $blank = '(?:\s|&nbsp;|<br\s*/?>)*+';

        do {
            $before = $html;
            $html = preg_replace('~<(p|div|h[1-6])\b[^>]*>'.$blank.'</\1>~iu', ' ', $html) ?? $html;
            // An empty inline tag may hold the only break between two lines, so keep one.
            $html = preg_replace_callback(
                '~<(span|strong|b)\b[^>]*>('.$blank.')</\1>~iu',
                fn (array $match) => stripos($match[2], '<br') !== false ? '<br>' : ' ',
                $html,
            ) ?? $html;
        } while ($html !== $before);

        return preg_replace('~(?:<br\s*/?>\s*)+(?=<(?:p|div|h[1-6]|ul|ol)\b)~iu', '', $html) ?? $html;
    }

    public function child_safety(): View
    {
        return view('pages.child-safety');
    }

    public function pricing(): View
    {
        $pricings = $this->pageData->membershipPlans();

        return view('pages.pricing', compact('pricings'));
    }

    public function faqs(): View
    {
        return view('pages.faqs');
    }
}
