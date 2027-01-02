{{--
    Photo, name, badges and key facts at the top of a profile.
    $name, $profileId, $photo, $fallback, $verified, $premium
    $photos   photo addresses for the full-screen viewer, main photo first; empty when there is only the default picture
    $facts    [icon, label, value] rows
    $heading  'h1' or 'h2';  $likeId  member id for the like button, or null;  $inactive  show the Inactive badge
    $activateUrl  page for the Activate Profile button beside that badge, or null
--}}
@php($heading ??= 'h1')
<section class="pv-hero" aria-label="Profile summary">
    <div class="pv-photos">
        <div class="pv-photo">
            @if(count($photos))
            <button type="button" class="pv-photo-open" data-photo-index="0" aria-label="View larger photo of {{ $name }}">
                <img src="{{ $photo }}" data-photo-fallback="{{ $fallback }}" alt="{{ $name }}">
                <span class="pv-photo-hint" aria-hidden="true"><i data-lucide="maximize-2"></i> {{ count($photos) > 1 ? count($photos) . ' photos' : 'View photo' }}</span>
            </button>
            @else
            <img src="{{ $photo }}" data-photo-fallback="{{ $fallback }}" alt="{{ $name }} has not added a photo">
            @endif
            @isset($likeId)
            <button type="button" class="pv-like" id="likeBtn" data-profile-id="{{ $likeId }}" aria-label="Like profile" title="Like"><i data-lucide="heart" aria-hidden="true"></i></button>
            @endisset
        </div>
        @if(count($photos) > 1)
        <div class="pv-thumbs">
            @foreach($photos as $url)
            <button type="button" data-photo-index="{{ $loop->index }}" aria-label="View photo {{ $loop->iteration }} of {{ $loop->count }}"><img src="{{ $url }}" data-photo-fallback="{{ $fallback }}" alt="" loading="lazy"></button>
            @endforeach
        </div>
        @endif
    </div>

    <div class="pv-summary">
        <{{ $heading }} class="pv-name">{{ $name }}</{{ $heading }}>
        <p class="pv-id">Profile ID {{ $profileId }}</p>
        @if($verified || $premium || ($inactive ?? false))
        <div class="pv-badges">
            @if($verified)<span class="pv-badge pv-badge--verified"><i data-lucide="badge-check" aria-hidden="true"></i> Verified Profile</span>@endif
            @if($premium)<span class="pv-badge pv-badge--premium"><i data-lucide="star" aria-hidden="true"></i> Premium Member</span>@endif
            @if($inactive ?? false)<span class="pv-badge">Inactive</span>@endif
            @isset($activateUrl)<a href="{{ $activateUrl }}" class="btn-primary-sm pv-activate"><i data-lucide="zap" width="15" height="15" aria-hidden="true"></i> Activate Profile</a>@endisset
        </div>
        @endif
        <dl class="pv-facts">
            @foreach($facts as [$icon, $label, $value])
            <div><dt><i data-lucide="{{ $icon }}" aria-hidden="true"></i> {{ $label }}</dt><dd>{{ filled($value) ? $value : 'Not provided' }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>

@if(count($photos))
<dialog class="pv-viewer" id="photoViewer" aria-label="Photos of {{ $name }}" data-photos="{{ json_encode(array_values($photos)) }}" data-fallback="{{ $fallback }}">
    <img class="pv-viewer-image" id="photoViewerImage" alt="">
    <button type="button" class="pv-viewer-btn pv-viewer-close" data-viewer="close" aria-label="Close photo"><i data-lucide="x" aria-hidden="true"></i></button>
    @if(count($photos) > 1)
    <button type="button" class="pv-viewer-btn pv-viewer-prev" data-viewer="prev" aria-label="Previous photo"><i data-lucide="chevron-left" aria-hidden="true"></i></button>
    <button type="button" class="pv-viewer-btn pv-viewer-next" data-viewer="next" aria-label="Next photo"><i data-lucide="chevron-right" aria-hidden="true"></i></button>
    <p class="pv-viewer-count" id="photoViewerCount" aria-live="polite"></p>
    @endif
</dialog>
@endif
