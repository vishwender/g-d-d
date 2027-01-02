@extends('layouts.dashboard')

@php
$collection = match ($profileFor) {
    'recent' => ['Recent profiles', 'Members who joined recently.', 'sparkles'],
    'verified' => ['Verified profiles', 'Members with a verified account.', 'badge-check'],
    'viewed', 'profile_viewed' => ['Who viewed my profile', 'Members who opened your profile.', 'eye'],
    'shortlist' => ['Shortlisted profiles', 'Members you saved.', 'bookmark'],
    'matching' => ['Matching profiles', 'Members who fit your partner preferences.', 'heart-handshake'],
    'likes' => ['Who liked my profile', 'Members who liked your profile.', 'heart'],
    'contacts' => ['Viewed contacts', 'Members whose contact details you have viewed.', 'contact-round'],
    default => ['Profiles', 'Browse member profiles.', 'users'],
};
@endphp

@section('title', $collection[0] . ' - ' . $siteName)

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/viewed-contact.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/recent-profiles.css') }}?v={{ filemtime(public_path('assets/css/recent-profiles.css')) }}">
@endsection

@section('content')
<section class="vc-main rp-page" aria-labelledby="profile-list-title">
    <a class="rp-back" href="{{ route('home') }}"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to dashboard</a>
    <header class="rp-header">
        <h1 id="profile-list-title">{{ $collection[0] }}</h1>
        <p>{{ $collection[1] }}</p>
    </header>
    <nav class="rp-collections" aria-label="Profile collections">
        @foreach(['recent' => 'Recent', 'verified' => 'Verified', 'viewed' => 'Who viewed me', 'shortlist' => 'Shortlisted', 'matching' => 'Matching'] as $key => $label)
        <a href="{{ route('recent-profiles', ['profile' => $key]) }}" @if($profileFor === $key || ($key === 'viewed' && $profileFor === 'profile_viewed')) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="rp-results-heading">
        @php
            $pages ??= null;
            $total = $pages?->total() ?? count($users);
            $first = $pages?->firstItem() ?? 1;
            $last = $first + count($users) - 1;
            $countText = count($users) > 0 && count($users) < $total
                ? 'Showing ' . ($first > 1 ? number_format($first) . '–' : '') . number_format($last) . ' of ' . number_format($total) . ' profiles'
                : number_format($total) . ($total === 1 ? ' profile' : ' profiles');
        @endphp
        <p class="rp-count" id="rpCount" aria-live="polite" data-first="{{ $first }}" data-total="{{ $total }}">{{ $countText }}</p>
        <a class="rp-search-link" href="{{ route('quick-search') }}"><i data-lucide="sliders-horizontal" aria-hidden="true"></i> Search profiles</a>
    </div>
    <div class="vc-grid" id="rpGrid">
        @forelse($users as $member)
        @include('dashboard.partials.profile-card', ['profile' => $member])
        @empty
        <div class="vc-empty" role="status">
            <span class="rp-empty-icon"><i data-lucide="{{ $collection[2] }}" aria-hidden="true"></i></span>
            <h2>{{ $profileFor === 'shortlist' ? 'Your shortlist starts here' : 'No profiles to show yet' }}</h2>
            @if($profileFor === 'matching')
            <p>No profiles currently have more than a 70% match. Update your partner preferences to find more matches.</p>
            <a class="rp-search-link" href="{{ route('edit-profile') }}#preferences">Update Partner Preferences <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            @else
            <p>{{ $profileFor === 'shortlist' ? 'Tap the bookmark on a profile to save it to this collection.' : 'Check back later or explore more profiles with a quick search.' }}</p>
            <a class="rp-search-link" href="{{ route('quick-search') }}">Explore profiles <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            @endif
        </div>
        @endforelse
    </div>
    @if($pages?->hasMorePages())
    <div class="rp-load-more">
        <a class="rp-load-more-btn" id="rpLoadMore" href="{{ $pages->nextPageUrl() }}">Load more</a>
    </div>
    @endif
</section>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/profile-list.js') }}?v={{ filemtime(public_path('assets/js/profile-list.js')) }}"></script>
@endsection
