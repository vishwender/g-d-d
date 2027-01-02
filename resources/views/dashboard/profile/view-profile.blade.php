@extends('layouts.dashboard')

@section('title', 'Profile Detail – ' . $siteName)

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/memberships.css') }}?v={{ filemtime(public_path('assets/css/memberships.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/view-profile-layout.css') }}?v={{ filemtime(public_path('assets/css/view-profile-layout.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/profile-detail.css') }}?v={{ filemtime(public_path('assets/css/profile-detail.css')) }}">
@endsection

@section('content')
@php
$profileFallback = asset(strtolower(trim((string) $usr->gender)) === 'female' ? 'images/profile_photos/girl.jpg' : 'images/profile_photos/boy.jpg');
$publicShareUrl = route('profile.share-preview', $usr->profile_id);
$publicShareText = \App\Website\Services\ProfileShareData::text($usr, $publicShareUrl);
@endphp
<div class="profile-view-page">
<div class="mp-page pv-introduction">
    <a href="{{ route('home') }}" class="mp-back"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to dashboard</a>
</div>
@include('dashboard.profile.partials.photo-header', [
    'name' => $usr->full_name,
    'profileId' => $usr->profile_id,
    'photo' => $usr->photo ?: $profileFallback,
    'fallback' => $profileFallback,
    'photos' => $viewerPhotos->all(),
    'verified' => $usr->is_verified,
    'premium' => $usr->is_premium,
    'likeId' => $usr->id,
    'facts' => [
        ['calendar-heart', 'Age', $usr->age_years ? $usr->age_years . ' years' : null],
        ['ruler', 'Height', \App\Support\HeightFormatter::format($usr->height, '')],
        ['map-pin', 'Location', collect([$usr->city_living_in, $usr->state_living_in])->filter()->implode(', ')],
        ['users', 'Community', collect([$usr->cast, $usr->religion])->filter()->implode(', ')],
        ['graduation-cap', 'Education', $usr->education],
        ['briefcase', 'Occupation', $usr->occupation],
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
                        ['user-round', 'Created by', $usr->profile_created_for],
                        ['calendar-heart', 'Age', $usr->age_years !== null ? $usr->age_years . ' years' : null],
                        ['badge', 'Profile ID', $usr->profile_id],
                        ['heart-handshake', 'Marital status', \App\Support\ProfileValue::text($usr->marital_status, '')],
                        ['sun', 'Religion', $usr->religion],
                        ['users-round', 'Community', $usr->cast],
                        ['map-pin', 'Lives in', $usr->city_living_in],
                    ];
                    @endphp
                    <div class="pd-basic-intro">
                        <span class="pd-basic-intro-icon"><i data-lucide="message-square-heart" aria-hidden="true"></i></span>
                        <div><h3>A little about me</h3><p>{{ filled($usr->about_me) ? $usr->about_me : 'Not provided' }}</p></div>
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
                                <span class="pd-info-value">{{ $usr->birth_date ?: 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="clock-3" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Time of Birth</span>
                                <span class="pd-info-value">{{ $usr->birth_time ?: 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="map-pin" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Place of Birth</span>
                                <span class="pd-info-value">{{ $usr->birth_place ?: 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="sparkles" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Manglik</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::text($usr->manglik) }}</span>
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
                                <span class="pd-info-value">{{ filled($usr->cast) ? $usr->cast : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users-round" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Sub Community</span>
                                <span class="pd-info-value">{{ filled($usr->sub_cast) ? $usr->sub_cast : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="git-branch" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Gotra</span>
                                <span class="pd-info-value">{{ filled($usr->gotra) ? $usr->gotra : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="house" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Native Place</span>
                                <span class="pd-info-value">{{ filled($usr->native_place) ? $usr->native_place : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="languages" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Mother Tongue</span>
                                <span class="pd-info-value">{{ filled($usr->mother_tongue) ? $usr->mother_tongue : 'Not provided' }}</span>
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
                        <div class="pd-info-row pd-contact-row pd-field-card">
                            <i data-lucide="phone" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Contact Number</span>
                                <span class="pd-info-value{{ $usr->contact_unlocked ? '' : ' pd-locked' }}" id="mobileValue">
                                    {{ $usr->contact_unlocked ? ($usr->mobile_number ?: '-') : $usr->mobile_number_masked }}
                                </span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-contact-row pd-field-card">
                            <i data-lucide="message-circle" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">WhatsApp</span>
                                <span class="pd-info-value{{ $usr->contact_unlocked ? '' : ' pd-locked' }}" id="waValue">
                                    {{ $usr->contact_unlocked ? ($usr->whatsapp_number ?: '-') : $usr->whatsapp_number_masked }}
                                </span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-contact-row pd-field-card">
                            <i data-lucide="mail" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Email</span>
                                <span class="pd-info-value{{ $usr->contact_unlocked ? '' : ' pd-locked' }}" id="emailValue">
                                    {{ $usr->contact_unlocked ? ($usr->email ?: '-') : $usr->email_masked }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @unless($usr->contact_unlocked)
                    <div class="pd-unlock-strip" id="contactUnlock">
                        <span>Want to get full contact information?</span>
                        <button class="pd-btn-unlock pd-btn-unlock-orange" onclick="openUnlockModal('contact')">
                            <i data-lucide="lock-open" width="15" height="15"></i> Unlock Now
                        </button>
                    </div>
                    @endunless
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
                                <span class="pd-info-value">{{ filled($usr->about_my_education) ? $usr->about_my_education : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="graduation-cap" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Education</span>
                                <span class="pd-info-value">{{ filled($usr->education) ? $usr->education : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="award" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Other Qualification</span>
                                <span class="pd-info-value">{{ filled($usr->any_other_qualifications) ? $usr->any_other_qualifications : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="building-2" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Employed In</span>
                                <span class="pd-info-value">{{ filled($usr->employed_in) ? $usr->employed_in : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Occupation</span>
                                <span class="pd-info-value">{{ filled($usr->occupation) ? $usr->occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="building-2" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Currently Working At</span>
                                <span class="pd-info-value">{{ filled($usr->organization_name) ? $usr->organization_name : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="map-pin" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Job Location</span>
                                <span class="pd-info-value">{{ filled($usr->job_location) ? $usr->job_location : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="indian-rupee" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Annual Income</span>
                                <span class="pd-info-value">{{ filled($usr->annual_income) ? $usr->annual_income : 'Not provided' }}</span>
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
                                <span class="pd-info-value">{{ filled($usr->about_family) ? $usr->about_family : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Father's Occupation</span>
                                <span class="pd-info-value">{{ filled($usr->father_occupation) ? $usr->father_occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Mother's Occupation</span>
                                <span class="pd-info-value">{{ filled($usr->mother_occupation) ? $usr->mother_occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Brothers</span>
                                <span class="pd-info-value">{{$usr->no_of_brothers}} ({{ $usr->married_brothers }} Married)</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Sisters</span>
                                <span class="pd-info-value">{{$usr->no_of_sisters}} ({{ $usr->married_sisters }} Married)</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="house" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Native Place</span>
                                <span class="pd-info-value">{{ collect([$usr->native_place, $usr->state_living_in])->filter()->implode(', ') ?: 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="house" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Family Type</span>
                                <span class="pd-info-value">{{ filled($usr->family_type) ? $usr->family_type : 'Not provided' }}</span>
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
                                <span class="pd-lc-value">{{ \App\Support\ProfileValue::text($usr->diet) }}</span>
                            </div>
                        </div>
                        <div class="pd-lifestyle-chip">
                            <i data-lucide="cigarette-off" width="16" height="16"></i>
                            <div>
                                <span class="pd-lc-label">Smoking</span>
                                <span class="pd-lc-value">{{ \App\Support\ProfileValue::text($usr->is_smoking) }}</span>
                            </div>
                        </div>
                        <div class="pd-lifestyle-chip">
                            <i data-lucide="wine-off" width="16" height="16"></i>
                            <div>
                                <span class="pd-lc-label">Drinking</span>
                                <span class="pd-lc-value">{{ \App\Support\ProfileValue::text($usr->is_drinking) }}</span>
                            </div>
                        </div>
                        <div class="pd-lifestyle-chip">
                            <i data-lucide="accessibility" width="16" height="16"></i>
                            <div>
                                <span class="pd-lc-label">Disability</span>
                                <span class="pd-lc-value">{{ \App\Support\ProfileValue::text($usr->any_disability) }}</span>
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
                                <span class="pd-info-value">{{ filled($usr->about_my_partner) ? $usr->about_my_partner : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="calendar-heart" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Age Range</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::range((int) $usr->partner_age_from ?: null, (int) $usr->partner_age_to ?: null) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="ruler" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Height Range</span>
                                <span class="pd-info-value">{{ \App\Support\HeightFormatter::partnerRange($usr->partner_height_from, $usr->partner_height_to) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="heart-handshake" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Marital Status</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::text($usr->looking_for) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="sun" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Religion</span>
                                <span class="pd-info-value">{{ filled($usr->partner_religion) ? $usr->partner_religion : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="languages" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Mother Tongue</span>
                                <span class="pd-info-value">{{ filled($usr->partner_mothertongue) ? $usr->partner_mothertongue : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="users" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Community</span>
                                <span class="pd-info-value">{{ filled($usr->partner_cast) ? $usr->partner_cast : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="sparkles" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Is Manglik</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::text($usr->is_partner_manglik) }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="graduation-cap" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Highest Qualification</span>
                                <span class="pd-info-value">{{ filled($usr->partner_education) ? $usr->partner_education : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="briefcase-business" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Partner Occupation</span>
                                <span class="pd-info-value">{{ filled($usr->partner_occupation) ? $usr->partner_occupation : 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="pd-info-row pd-field-card">
                            <i data-lucide="indian-rupee" aria-hidden="true"></i>
                            <div class="pd-field-content">
                                <span class="pd-info-label">Annual Income</span>
                                <span class="pd-info-value">{{ \App\Support\ProfileValue::range($usr->partner_annual_income_from, $usr->partner_annual_income_to) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── ABOUT ── -->
            <div class="pd-section" id="sec-about">
                <div class="pd-section-header">
                    <div class="pd-section-icon" style="--icon-color: #6366f1;">
                        <i data-lucide="file-text" width="20" height="20"></i>
                    </div>
                    <h2 class="pd-section-title">About</h2>
                </div>
                <div class="pd-section-body">
                    @php
                        $aboutHeight = \App\Support\HeightFormatter::format($usr->height, '');
                        $aboutFacts = collect([$aboutHeight ? $aboutHeight . ' tall' : null, $usr->age_years ? $usr->age_years . ' years old' : null])->filter()->implode(' and ');
                        $aboutPlace = collect([$usr->city_living_in, $usr->state_living_in])->filter()->implode(', ');
                    @endphp
                    <p class="pd-about-text">
                        Thank you for visiting my profile. @if($aboutFacts)I am {{ $aboutFacts }}. @endif @if($aboutPlace)I belong to {{ $aboutPlace }}. @endif I am looking for a suitable match. If you find my profile suitable, please contact me.
                    </p>
                </div>
            </div>

            <!-- ── REPORT ── -->
            <div class="pd-report-wrap">
                <button class="pd-report-btn" id="reportBtn">
                    <i data-lucide="flag" width="16" height="16"></i>
                    Report this profile
                </button>
            </div>

        </div><!-- / pd-details-col -->

        <!-- Action card: sticky sidebar on desktop, above details on mobile -->
        <aside class="pd-aside">
            <div class="pd-action-card">
                <div class="pd-action-btns" id="actionBtns">

                    <button
                        type="button"
                        class="pd-btn-interest"
                        id="sendInterestBtn"
                        data-profile-id="{{ $usr->id }}"
                        data-membership-active="{{ $usr->is_free_member ? 'false' : 'true' }}"
                        onclick="handleInterestAction()">
                        <i data-lucide="send" width="17" height="17"></i>
                        Send Interest
                    </button>



                    @if(! $usr->is_free_member)
                    <!-- Shortlist -->
                    <button
                        class="pd-btn-shortlist"
                        id="asideShortlistBtn"
                        data-profile-id="{{ $usr->id }}"
                        onclick="toggleShortlist()">
                        <i data-lucide="bookmark" width="17" height="17"></i>
                        Shortlist
                    </button>
                    @endif
                </div>
                <div class="pd-action-divider"></div>

                <button type="button" id="shareBtn" class="pd-btn-share-profile"

                    data-url="{{ $publicShareUrl }}"
                    data-share-text="{{ $publicShareText }}">
                    <i data-lucide="share-2" width="16" height="16"></i>
                    Share Profile
                </button>

            </div>
            @if($usr->is_free_member)
            <!-- Upgrade card (shown when plan not active) -->
            <div class="pd-upgrade-card" id="upgradeCard">
                <div class="pd-upgrade-icon">
                    <i data-lucide="crown" width="24" height="24"></i>
                </div>
                <h3>Activate Membership</h3>
                <p>Unlock contact details and send interests with a Premium plan.</p>
                <a href="{{route('memberships')}}" class="pd-btn-upgrade">
                    <i data-lucide="zap" width="15" height="15"></i>
                    View Plans
                </a>
            </div>
            @endif
        </aside>

    </div><!-- / pd-layout -->
</div>

</div><!-- /profile-view-page -->

<dialog id="profileShareDialog" class="pd-share-dialog" aria-labelledby="profileShareTitle" aria-describedby="profileShareDescription">
    <div class="pd-share-heading">
        <span class="pd-share-symbol"><i data-lucide="share-2" aria-hidden="true"></i></span>
        <form method="dialog"><button class="pd-share-close" aria-label="Close share dialog"><i data-lucide="x" aria-hidden="true"></i></button></form>
    </div>
    <h2 id="profileShareTitle">Share this profile</h2>
    <p id="profileShareDescription">A thoughtful introduction could be the start of something special.</p>
    <div class="pd-share-member">
        <img src="{{ $usr->photo ?: $profileFallback }}" onerror="this.onerror=null;this.src='{{ $profileFallback }}';" alt="" width="56" height="56">
        <div><strong>{{ $usr->full_name }}</strong><span>{{ $usr->profile_id }} · {{ $usr->city_living_in }}</span></div>
    </div>
    <label for="profileShareUrl">Profile link</label>
    <div class="pd-share-link-row">
        <input id="profileShareUrl" type="url" readonly onclick="this.select()">
        <button type="button" class="pd-share-copy" onclick="copyProfileLink()"><i data-lucide="copy" width="16" aria-hidden="true"></i> Copy link</button>
    </div>
    <p class="pd-share-hint">Anyone with this link can view the profile preview.</p>
    <div class="pd-share-actions">
        <a id="profileShareWhatsApp" class="pd-share-whatsapp" target="_blank" rel="noopener noreferrer"><i data-lucide="message-circle" width="18" aria-hidden="true"></i> Share via WhatsApp</a>
        <a id="profileSharePreview" class="pd-share-preview" target="_blank" rel="noopener noreferrer">Open preview <i data-lucide="external-link" width="16" aria-hidden="true"></i></a>
    </div>
    <p class="pd-share-hint">WhatsApp includes the full profile summary and preview link.</p>
    <p id="profileShareStatus" role="status" aria-live="polite"></p>
</dialog>

<!-- ===================== UNLOCK MODAL ===================== -->
<div class="pd-modal-overlay" id="unlockModalOverlay" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="pd-modal">
        <div class="pd-modal-header">
            <h3 id="unlockModalTitle">Unlock Profile</h3>
            <button class="pd-modal-close" onclick="closeUnlockModal('contact')" aria-label="Close">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <div class="pd-modal-body">
            <div class="pd-modal-profile">
                <div class="pd-modal-avatar">
                    <img src="{{ $usr->photo ?: $profileFallback }}"
                        onerror="this.onerror=null;this.src='{{ $profileFallback }}';"
                        alt="{{ $usr->full_name }}" width="64" height="64">
                </div>
                <strong>{{ $usr->full_name }}</strong>
            </div>
            <div class="pd-modal-row">
                <span>Profile view price</span>
                <span>{{ $usr->profile_view_price === null ? 'Rate unavailable — contact support' : '₹ '.$usr->profile_view_price }}</span>
            </div>
            <div class="pd-modal-wallet">
                <div>
                    <span>Wallet Balance</span>
                    <small class="pd-wallet-low" id="walletLowNote" style="display:none;">Low balance</small>
                </div>

                <span id="walletBalance">₹ {{ $wallet->wallet_balance ?? 0 }}</span>
            </div>
        </div>
        <div class="pd-modal-footer">
            <button class="pd-modal-cancel" onclick="closeUnlockModal()">Cancel</button>
            <button class="pd-modal-confirm" data-profile-id="{{ $usr->id }}"
                data-unlock-url="{{ route('unlock.contact', $usr->id) }}"
                data-unlock-price="{{ $usr->profile_view_price }}" id="unlockConfirmBtn" onclick="confirmUnlock()" @disabled($usr->profile_view_price === null)>
                Unlock
            </button>
        </div>
    </div>
</div>

<!-- ===================== REPORT BOTTOM SHEET ===================== -->
<div class="pd-sheet-overlay" id="reportSheetOverlay" aria-hidden="true">
    <div class="pd-sheet" id="reportSheet" role="dialog" aria-modal="true" aria-label="Report Profile">
        <div class="pd-sheet-handle"></div>
        <h3 class="pd-sheet-title">Report Profile</h3>
        <p class="pd-sheet-subtitle">Why are you reporting this profile? Your report is anonymous.</p>
        <ul class="pd-report-list" role="list">
            <li><button onclick="submitReport(this)">I don't like this profile.</button></li>
            <li><button onclick="submitReport(this)">Bullying or unwanted content.</button></li>
            <li><button onclick="submitReport(this)">Violence, hate or exploitation.</button></li>
            <li><button onclick="submitReport(this)">Selling or promoting restricted items.</button></li>
            <li><button onclick="submitReport(this)">Nudity or sexual activity.</button></li>
            <li><button onclick="submitReport(this)">Scam, fraud or spam.</button></li>
            <li><button onclick="submitReport(this)">False Information.</button></li>
        </ul>
    </div>
</div>

<!-- Toast notification -->
<div class="pd-toast" id="pdToast" role="alert" aria-live="polite"></div>

@endsection

@section('scripts')
<script src="{{ asset('assets/js/profile-detail.js') }}?v={{ filemtime(public_path('assets/js/profile-detail.js')) }}"></script>
@endsection
