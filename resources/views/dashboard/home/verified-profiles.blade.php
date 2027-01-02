<!-- Verified Profiles -->
<section class="profile-row-section matching-bg container-xxl home-profile-section" aria-label="Verified Profiles">
    <div class="section-header">
        <div class="section-title-group">
            <h2 class="section-title">Verified Profiles</h2>
            <p class="home-section-description">Members with a verified account.</p>
        </div>
        <a href="{{ route('recent-profiles', ['profile' => 'verified']) }}" class="section-view-all section-view-all-right">View All <i data-lucide="arrow-right" width="14" height="14"></i></a>
    </div>
    <div class="profile-scroll-track" role="list">
        @foreach(($verifiedProfiles ?? []) as $profile)
        @include('dashboard.partials.profile-card', ['profile' => $profile])
        @endforeach
    </div>
</section>