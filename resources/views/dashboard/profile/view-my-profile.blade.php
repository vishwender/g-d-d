@extends('layouts.dashboard')

@section('title', 'My Profile – ' . $siteName)

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/memberships.css') }}?v={{ filemtime(public_path('assets/css/memberships.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/profile-detail.css') }}?v={{ filemtime(public_path('assets/css/profile-detail.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/view-profile-layout.css') }}?v={{ filemtime(public_path('assets/css/view-profile-layout.css')) }}">
@endsection

@section('content')
@php
$profileFallback = asset('images/profile_photos/' . (strtolower(trim((string) $profile->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg'));
$viewerPhotos = collect(filled($profile->photo) ? [$profile->profile_photo_url] : [])
    ->merge($profilegallery->map(fn ($photo) => \App\Website\Services\ProfilePhotoUrl::get($photo->photo)))
    ->filter()->unique()->values();
$accountStatus = strtolower(trim((string) $profile->active));
@endphp

<div class="profile-view-page my-profile-page">
<div class="mp-page pv-introduction">
    <a href="{{ route('home') }}" class="mp-back"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to dashboard</a>
    <header class="mp-heading">
        <h1>My profile</h1>
        <p>This is how your profile looks to other members.</p>
    </header>
</div>
@include('dashboard.profile.partials.photo-header', [
    'heading' => 'h2',
    'name' => filled($profile->full_name) ? $profile->full_name : 'Name not provided',
    'profileId' => $profile->profile_id,
    'photo' => $profile->profile_photo_url,
    'fallback' => $profileFallback,
    'photos' => $viewerPhotos->all(),
    'verified' => $profile->isVerified(),
    'premium' => $profile->isPremium(),
    'inactive' => $accountStatus !== 'yes',
    'activateUrl' => $accountStatus === 'yes' ? null : route('memberships'),
    'facts' => [
        ['calendar-heart', 'Age', $profile->age_years ? $profile->age_years . ' years' : null],
        ['ruler', 'Height', filled($profile->height) ? $profile->formatted_height : null],
        ['map-pin', 'Location', collect([$profile->city_living_in, $profile->state_living_in])->filter()->implode(', ')],
        ['users', 'Community', collect([$profile->cast, $profile->religion])->filter()->implode(', ')],
        ['graduation-cap', 'Education', $profile->education],
        ['briefcase', 'Occupation', $profile->occupation],
    ],
])

<!-- ===================== MAIN CONTENT ===================== -->
<div class="pd-main container-xl">
    <div class="pd-layout">

        <!-- LEFT COLUMN: Detail Sections -->
        <div class="pd-details-col">


            <!-- ── BASIC DETAILS ── -->
            <div class="pd-section" id="sec-basic">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: var(--brand-ink);">
                        <i data-lucide="user-circle" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Basic Details</h2>
                </div>
                <div class="pd-section-body">
                    @php
                    $basicDetails = [
                        ['user-round', 'Profile created for', $profile->profile_created_for],
                        ['calendar-heart', 'Age', $profile->age_years !== null ? $profile->age_years . ' years' : null],
                        ['badge', 'Profile ID', $profile->profile_id],
                        ['heart-handshake', 'Marital status', \App\Support\ProfileValue::text($profile->marital_status, '')],
                        ['sun', 'Religion', $profile->religion],
                        ['users-round', 'Community', $profile->cast],
                        ['map-pin', 'Lives in', $profile->city_living_in],
                    ];
                    @endphp
                    <div class="pd-basic-intro">
                        <span class="pd-basic-intro-icon"><i data-lucide="message-square-heart" aria-hidden="true"></i></span>
                        <div><h3>A little about me</h3><p>{{ filled($profile->about_me) ? $profile->about_me : 'Not provided' }}</p></div>
                    </div>
                    <dl class="pd-basic-grid">
                        @foreach($basicDetails as [$icon, $label, $value])
                        <div class="pd-basic-item">
                            <span class="pd-basic-item-icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></span>
                            <div><dt>{{ $label }}</dt><dd>{{ filled($value) ? $value : 'Not provided' }}</dd></div>
                        </div>
                        @endforeach
                    </dl>
                </div>
            </div>
            <!-- ── ASTRO & KUNDLI ── -->
            <div class="pd-section" id="sec-kundli">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #4f8ef7;">
                        <i data-lucide="star" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Astro & Kundli Details</h2>
                </div>
                <div class="pd-section-body">
                    <div class="pd-info-grid">
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="calendar-days" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Date of Birth</span>
                                <span class="pd-info-value">{{ filled($profile->date) ? $profile->date : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="clock-3" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Time of Birth</span>
                                <span class="pd-info-value" id="tobValue">
                                {{ filled($profile->time) ? $profile->time : 'Not provided' }}
                            </span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="map-pin" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Place of Birth</span>
                                <span class="pd-info-value" id="pobValue">
                                {{ filled($profile->birth_place) ? $profile->birth_place : 'Not provided' }}
                            </span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="sparkles" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Manglik</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::text($profile->manglik) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── RELIGION INFORMATION ── -->
            <div class="pd-section" id="sec-religion">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #f97316;">
                        <i data-lucide="sun" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Religion Information</h2>
                </div>
                <div class="pd-section-body">
                    <div class="pd-info-grid">
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Community</span>
                                <span class="pd-info-value">{{ filled($profile->cast) ? $profile->cast : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users-round" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Sub Community</span>
                                <span class="pd-info-value">{{ filled($profile->sub_cast) ? $profile->sub_cast : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="git-branch" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Gotra</span>
                                <span class="pd-info-value">{{ filled($profile->gotra) ? $profile->gotra : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="house" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Native Place</span>
                                <span class="pd-info-value">{{ filled($profile->native_place) ? $profile->native_place : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="languages" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Mother Tongue</span>
                                <span class="pd-info-value">{{ filled($profile->mother_tongue) ? $profile->mother_tongue : 'Not provided' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── CONTACT DETAILS ── -->
            <div class="pd-section" id="sec-contact">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #ea4c2a;">
                        <i data-lucide="phone" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Contact Details</h2>
                </div>
                <div class="pd-section-body">
                    <div class="pd-info-grid">
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="phone" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Contact Number</span>
                                <span class="pd-info-value" id="mobileValue">
                                {{ filled($profile->mobile_number) ? $profile->mobile_number : 'Not provided' }}
                            </span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="message-circle" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">WhatsApp Number</span>
                                <span class="pd-info-value" id="waValue">
                                {{ filled($profile->whatsapp_number) ? $profile->whatsapp_number : 'Not provided' }}
                            </span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="phone" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Alternate Number</span>
                                <span class="pd-info-value" id="alternateNumberValue">
                                {{ filled($profile->alternate_number) ? $profile->alternate_number : 'Not provided' }}
                            </span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="mail" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Email</span>
                                <span class="pd-info-value" id="emailValue">
                                {{ filled($profile->email) ? $profile->email : 'Not provided' }}
                            </span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="pd-unlock-strip" id="contactUnlock">
                                <span>Want to get full contact information?</span>
                                <button class="pd-btn-unlock pd-btn-unlock-orange" onclick="openUnlockModal('contact')">
                                    <i data-lucide="lock-open" width="15" height="15"></i> Unlock Now
                                </button>
                            </div> -->
                </div>
            </div>

            <!-- ── EDUCATION & CAREER ── -->
            <div class="pd-section" id="sec-edu">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #16a34a;">
                        <i data-lucide="graduation-cap" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Education & Career</h2>
                </div>
                <div class="pd-section-body">
                    <div class="pd-info-grid">
                        <div class="pd-info-row pd-info-row--full pd-field-card">
                            <i data-lucide="book-open" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">About Education & Career</span>
                                <span class="pd-info-value">{{ filled($profile->about_my_education) ? $profile->about_my_education : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="graduation-cap" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Education</span>
                                <span class="pd-info-value">{{ filled($profile->education) ? $profile->education : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">About My Career</span>
                                <span class="pd-info-value">{{ filled($profile->about_my_career) ? $profile->about_my_career : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="award" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Other Qualification</span>
                                <span class="pd-info-value">{{ filled($profile->any_other_qualifications) ? $profile->any_other_qualifications : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="building-2" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Employed In</span>
                                <span class="pd-info-value">{{ filled($profile->employed_in) ? $profile->employed_in : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Occupation</span>
                                <span class="pd-info-value">{{ filled($profile->occupation) ? $profile->occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="badge" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Designation</span>
                                <span class="pd-info-value">{{ filled($profile->designation) ? $profile->designation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="building-2" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Currently Working At</span>
                                <span class="pd-info-value">{{ filled($profile->organization_name) ? $profile->organization_name : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="map-pin" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Job Location</span>
                                <span class="pd-info-value">{{ filled($profile->job_location) ? $profile->job_location : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="indian-rupee" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Annual Income</span>
                                <span class="pd-info-value">{{ filled($profile->annual_income) ? $profile->annual_income : 'Not provided' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── FAMILY DETAILS ── -->
            <div class="pd-section" id="sec-family">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #0d9488;">
                        <i data-lucide="users" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Family Details</h2>
                </div>
                <div class="pd-section-body">
                    <div class="pd-info-grid">
                        <div class="pd-info-row pd-info-row--full pd-field-card">
                            <i data-lucide="heart-handshake" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">About My Family</span>
                                <span class="pd-info-value">{{ filled($profile->about_family) ? $profile->about_family : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="user-round" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Father's Name</span>
                                <span class="pd-info-value">{{ filled($profile->father_name) ? $profile->father_name : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="user-round" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Mother's Name</span>
                                <span class="pd-info-value">{{ filled($profile->mother_name) ? $profile->mother_name : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="house" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Family Status</span>
                                <span class="pd-info-value">{{ filled($profile->family_status) ? $profile->family_status : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Father's Occupation</span>
                                <span class="pd-info-value">{{ filled($profile->father_occupation) ? $profile->father_occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Mother's Occupation</span>
                                <span class="pd-info-value">{{ filled($profile->mother_occupation) ? $profile->mother_occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Brothers</span>
                                <span class="pd-info-value">{{ filled($profile->no_of_brothers) ? $profile->no_of_brothers : 'Not provided' }} | ( {{ filled($profile->married_brothers) ? $profile->married_brothers : 'Not provided' }} Married)</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Sisters</span>
                                <span class="pd-info-value">{{ filled($profile->no_of_sisters) ? $profile->no_of_sisters : 'Not provided' }} | ( {{ filled($profile->married_sisters) ? $profile->married_sisters : 'Not provided' }} Married)</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="house" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Native Place</span>
                                <span class="pd-info-value">{{ filled($profile->native_place) ? $profile->native_place : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="house" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Family Type</span>
                                <span class="pd-info-value">{{ filled($profile->family_type) ? $profile->family_type : 'Not provided' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── LIFESTYLE ── -->
            <div class="pd-section" id="sec-lifestyle">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #ca8a04;">
                        <i data-lucide="coffee" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Lifestyle</h2>
                </div>
                <div class="pd-section-body">
                    <div class="pd-lifestyle-grid">
                        <div class="pd-lifestyle-chip">
                            <i data-lucide="utensils" width="16" height="16"></i>
                            <div>
                                <span class="pd-lc-label">Diet</span>
                                <span class="pd-lc-value">{{ \App\Support\ProfileValue::text($profile->diet) }}</span>
                            </div>
                        </div>
                        <div class="pd-lifestyle-chip">
                            <i data-lucide="cigarette-off" width="16" height="16"></i>
                            <div>
                                <span class="pd-lc-label">Smoking</span>
                                <span class="pd-lc-value">{{ filled($profile->is_smoking) ? $profile->is_smoking : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-lifestyle-chip">
                            <i data-lucide="wine-off" width="16" height="16"></i>
                            <div>
                                <span class="pd-lc-label">Drinking</span>
                                <span class="pd-lc-value">{{ filled($profile->is_drinking) ? $profile->is_drinking : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-lifestyle-chip">
                            <i data-lucide="accessibility" width="16" height="16"></i>
                            <div>
                                <span class="pd-lc-label">Disability</span>
                                <span class="pd-lc-value">{{ filled($profile->any_disability) ? $profile->any_disability : 'Not provided' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── PARTNER PREFERENCES ── -->
            <div class="pd-section" id="sec-partner">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #e11d48;">
                        <i data-lucide="heart-handshake" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">Partner Preferences</h2>
                </div>
                <div class="pd-section-body">
                    <div class="pd-info-grid">
                        <div class="pd-info-row pd-info-row--full pd-field-card">
                            <i data-lucide="heart" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">About My Partner</span>
                                <span class="pd-info-value">{{ filled($profile->about_my_partner) ? $profile->about_my_partner : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="calendar-heart" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Age Range</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::range((int) $profile->partner_age_from ?: null, (int) $profile->partner_age_to ?: null) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="ruler" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Height Range</span>
                                <span class="pd-info-value">{{ \App\Support\HeightFormatter::partnerRange($profile->partner_height_from, $profile->partner_height_to) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="heart-handshake" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Marital Status</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::text($profile->looking_for) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="sun" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Religion</span>
                                <span class="pd-info-value">{{ filled($profile->partner_religion) ? $profile->partner_religion : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="languages" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Mother Tongue</span>
                                <span class="pd-info-value">{{ filled($profile->partner_mothertongue) ? $profile->partner_mothertongue : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Community</span>
                                <span class="pd-info-value">{{ filled($profile->partner_cast) ? $profile->partner_cast : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="sparkles" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Is Manglik</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::text($profile->is_partner_manglik) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="graduation-cap" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Highest Qualification</span>
                                <span class="pd-info-value">{{ filled($profile->partner_education) ? $profile->partner_education : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Partner Occupation</span>
                                <span class="pd-info-value">{{ filled($profile->partner_occupation) ? $profile->partner_occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="indian-rupee" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Annual Income</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::range($profile->partner_annual_income_from, $profile->partner_annual_income_to) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <aside class="pd-aside">
            <div class="pd-action-card">
                <div class="pd-action-btns">
                    <a href="{{ route('edit-profile') }}" class="pd-btn-interest pd-btn-edit-profile"><i data-lucide="pencil" width="17" height="17"></i> Edit Profile</a>
                    <button type="button" class="pd-btn-shortlist" id="galleryActionBtn"><i data-lucide="images" width="17" height="17"></i> Manage Photos</button>
                </div>
            </div>
            @if($accountStatus !== 'yes')
            <div class="pd-upgrade-card pd-activate-card">
                <div class="pd-upgrade-icon"><i data-lucide="power" width="24" height="24" aria-hidden="true"></i></div>
                <h3>Activate your profile</h3>
                <p>Your profile is inactive, so other members can't find it. Choose a membership plan to activate it.</p>
                <a href="{{ route('memberships') }}" class="pd-btn-upgrade"><i data-lucide="zap" width="15" height="15" aria-hidden="true"></i> Activate Profile</a>
                <p class="pd-activate-help">Already paid? <a href="{{ url('contact-us') }}">Contact us</a></p>
            </div>
            @endif
        </aside>
    </div>
</div>

</div><!-- /profile-view-page -->

<!-- ===================== GALLERY LIGHTBOX ===================== -->
<div class="pd-gallery-overlay" id="galleryOverlay"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-label="Manage profile photos"
    data-upload-url="{{ route('upload-photos') }}"
    data-delete-url="{{ url('gallery-photos/__PHOTO__') }}">

    <div class="pd-gallery-modal">

        <button class="pd-gallery-close"
            id="galleryClose"
            aria-label="Close gallery">
            <i data-lucide="x" width="22" height="22"></i>
        </button>

        <div class="pd-gallery-header">
            <div>
                <h2>Manage Photos</h2>
                <p>Add up to five gallery photos or remove photos you no longer want to show.</p>
            </div>
            <label class="pd-gallery-add-btn" for="galleryPhotoInput">
                <i data-lucide="plus" width="17" height="17"></i> Add Photos
            </label>
            <input id="galleryPhotoInput" type="file" accept="image/jpeg,image/png,image/webp" multiple hidden>
        </div>

        <div class="pd-gallery-grid" id="galleryGrid">

            @forelse($profilegallery as $photo)

            <div class="pd-gallery-item">

                <img
                    data-photo-fallback="{{ asset('images/profile_photos/' . (strtolower(trim((string) $profile->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg')) }}" src="{{ \App\Website\Services\ProfilePhotoUrl::get($photo->photo) }}"
                    alt="Profile Photo"
                    class="pd-gallery-image"
                    loading="lazy">
                <button type="button" class="pd-gallery-remove" data-photo-id="{{ $photo->id }}" aria-label="Remove this photo">
                    <i data-lucide="trash-2" width="16" height="16"></i>
                </button>

            </div>

            @empty

            <div class="pd-gallery-empty">

                <i data-lucide="image-off" width="48" height="48"></i>

                <h5>No Photos Available</h5>

                <p>This member hasn't uploaded any gallery photos yet.</p>

            </div>

            @endforelse

        </div>

    </div>

</div>

<!-- Toast notification -->
<div class="pd-toast" id="pdToast" role="alert" aria-live="polite"></div>

@endsection

@section('scripts')
<script src="{{ asset('assets/js/profile-detail.js') }}?v={{ filemtime(public_path('assets/js/profile-detail.js')) }}"></script>
@endsection