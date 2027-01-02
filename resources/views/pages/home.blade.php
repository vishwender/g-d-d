 @php
 // Use a compressed companion when available, preserving custom banner URLs.
 $heroBackground = $siteHeroBackground;
 if (is_string($heroBackground) && str_starts_with($heroBackground, 'assets/images/')) {
 $webpBackground = preg_replace('/\.(png|jpe?g)$/i', '.webp', $heroBackground);
 if ($webpBackground !== $heroBackground && is_file(public_path($webpBackground))) {
 $heroBackground = $webpBackground;
 }
 }
 @endphp
 <!doctype html>
 <html lang="en" data-site="{{ $siteKey }}">

 <head>
     @include('partials.google-site-verification')
     @include('partials.robots')
     @include('partials.canonical')
     @include('partials.favicon')
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width,initial-scale=1">
     <link rel="preload" as="image" href="{{ asset($heroBackground) }}" fetchpriority="high">
     <meta name="csrf-token" content="{{ csrf_token() }}">
     <script src="{{ asset('assets/js/csrf.js') }}?v={{ filemtime(public_path('assets/js/csrf.js')) }}"></script>
     <script>
         try {
             const savedTheme = localStorage.getItem('site-theme') || localStorage.getItem('public-theme') || (matchMedia('(prefers-color-scheme:dark)').matches ? 'dark' : 'light');
             document.documentElement.dataset.theme = savedTheme;
         } catch (e) {}
     </script>
     @include('partials.google-analytics')
     @if (config('site.current.google_tag_manager_id'))
     <!-- Google Tag Manager -->
     <script>
         (function(w, d, s, l, i) {
             w[l] = w[l] || [];
             w[l].push({
                 'gtm.start': new Date().getTime(),
                 event: 'gtm.js'
             });
             var f = d.getElementsByTagName(s)[0],
                 j = d.createElement(s),
                 dl = l != 'dataLayer' ? '&l=' + l : '';
             j.async = true;
             j.src =
                 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
             f.parentNode.insertBefore(j, f);
         })(window, document, 'script', 'dataLayer', @json(config('site.current.google_tag_manager_id')));
     </script>
     <!-- End Google Tag Manager -->
     @endif
     <title>{{ $siteMetaTitle }}</title>
     <meta name="description" content="{{ $siteMetaDescription }}">
     @include('partials.homepage-schema')
     @if (trim($siteMetaKeywords) !== '')
     <meta name="keywords" content="{{ $siteMetaKeywords }}">
     @endif
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
     @vite(['resources/css/home/home.css', 'resources/js/home.js'])
     @include('partials.meta-pixel')
 </head>

 <body class="public-site public-home tenant-{{ \Illuminate\Support\Str::slug($siteKey) }}" style="
        --site-primary: {{ $sitePrimaryColor }};
        --site-secondary: {{ $siteSecondaryColor }};
        --site-accent: {{ $siteAccentColor }};
        --brand: {{ $sitePrimaryColor }};
        --deep: {{ $siteSecondaryColor }};
        --gold: {{ $siteAccentColor }};
    ">
     @if (config('site.current.google_tag_manager_id'))
     <!-- Google Tag Manager (noscript) -->
     <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('site.current.google_tag_manager_id') }}"
             height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
     <!-- End Google Tag Manager (noscript) -->
     @endif
     @include('partials.meta-pixel-noscript')
     @include('partials.public-header')
     <main>
         <section class="hero" style="--hero-image: url('{{ asset($heroBackground) }}');">
             <img class="hero-mobile-image" src="{{ asset($heroBackground) }}" alt="" fetchpriority="high" loading="eager">
             <div class="hero-copy">
                 <h1>{{ $siteHeroTitle }}</h1>
                 <p class="hero-lead">{{ $siteHeroTitleSecondary }}</p>
                 <p>
                     @foreach(preg_split('~<br\s* /?\s*>|\r\n|\r|\n~i', $siteHeroSubtitle ?? '') as $line)
                         {{ $line }}@unless($loop->last)<br>@endunless
                         @endforeach
                 </p>
                 <div class="hero-buttons">
                     <a class="solid public-cta public-cta-primary" href="#featured">
                         <i data-lucide="heart" aria-hidden="true"></i>Find Matches
                     </a>
                     <a class="outline public-cta public-cta-secondary" href="{{ route('register-form') }}">
                         <i data-lucide="user-plus" aria-hidden="true"></i>Register Free
                     </a>
                 </div>
                 <div class="trusted">
                     @if($featuredProfiles->isNotEmpty())
                     <span class="mini-faces" aria-hidden="true">
                         @foreach($featuredProfiles->take(3) as $trustedProfile)
                         <img src="{{ \App\Website\Services\ProfilePhotoUrl::get($trustedProfile->photo) }}" alt="" width="27" height="27">
                         @endforeach
                     </span>
                     @endif
                     <small>Trusted by thousands of<br><span class="trusted-caption">happy members <i data-lucide="heart" aria-hidden="true"></i></span></small>
                 </div>
             </div>
         </section>

         <form class="finder" id="search" action="{{ route('search-results') }}" method="get">
             {{-- Guests are sent to register, then on to these results. --}}
             <input type="hidden" name="_source" value="advanced">
             <label for="lookingFor">
                 <span>Looking for</span>
                 <span class="finder-control">
                     <i data-lucide="user-search" aria-hidden="true"></i>
                     <select id="lookingFor" name="looking_for">
                         <option value="Female">Bride</option>
                         <option value="Male">Groom</option>
                     </select>
                 </span>
             </label>
             <label for="ageFrom">
                 <span>Age</span>
                 <span class="finder-control">
                     <i data-lucide="calendar-range" aria-hidden="true"></i>
                     <span class="finder-age-fields">
                         <select id="ageFrom" name="partner_age_from" aria-label="Minimum age">
                             @for ($age = 18; $age <= 70; $age++)
                                 <option value="{{ $age }}" @selected($age===24)>{{ $age }}</option>
                                 @endfor
                         </select>
                         <span aria-hidden="true">to</span>
                         <select id="ageTo" name="partner_age_to" aria-label="Maximum age">
                             @for ($age = 18; $age <= 70; $age++)
                                 <option value="{{ $age }}" @selected($age===30)>{{ $age }}</option>
                                 @endfor
                         </select>
                     </span>
                 </span>
             </label>
             <label for="partnerReligion">
                 <span>Religion</span>
                 <span class="finder-control">
                     <i data-lucide="landmark" aria-hidden="true"></i>
                     <select id="partnerReligion" name="partner_religion">
                         <option value="">Any</option>
                         <option value="Hindu">Hindu</option>
                         <option value="Sikh">Sikh</option>
                         <option value="Christian">Christian</option>
                         <option value="Buddhist">Buddhist</option>
                         <option value="Muslim">Muslim</option>
                     </select>
                 </span>
             </label>
             <label for="cityName">
                 <span>City</span>
                 <span class="finder-control">
                     <i data-lucide="map-pin" aria-hidden="true"></i>
                     <select id="cityName" name="city_name">
                         <option value="">Any city</option>
                         @foreach($searchCities as $city)
                         <option value="{{ $city }}">{{ $city }}</option>
                         @endforeach
                     </select>
                 </span>
             </label>
             <button class="public-cta public-cta-primary" type="submit">
                 <i data-lucide="search" aria-hidden="true"></i>
                 <span>Search Matches</span>
             </button>
         </form>

         @if($featuredProfiles->isNotEmpty())

         <section class="members wrap" id="featured" data-profile-slider aria-labelledby="members-title">
             <h2 id="members-title">Meet our <span class="heading-accent">verified members</span></h2>
            <p class="section-tagline">Real people. Verified profiles. Meaningful possibilities.</p>
            <div class="section-heart" aria-hidden="true"><i data-lucide="heart"></i></div>
             <div class="members-slider">
                 <button type="button" class="members-arrow members-arrow-prev" data-members-prev aria-label="Previous members" hidden><i data-lucide="chevron-left" aria-hidden="true"></i></button>
                 <ul class="members-row" data-members-row>
                     @foreach($featuredProfiles as $profile)
                     @php
                     $isFemale = strtolower(trim((string) $profile->gender)) === 'female';
                     $occupation = trim((string) $profile->occupation);
                     $occupation = in_array(strtoupper($occupation), ['NA', 'N/A'], true) ? '' : $occupation;
                     @endphp
                     <li>
                         {{-- Guests need an account before they can open a full profile. --}}
                         <a class="member-card" href="{{ auth('member')->check() ? route('view-profile', $profile->profile_id) : route('register-form') }}">
                             <span class="member-photo">
                                 <img
                                     src="{{ \App\Website\Services\ProfilePhotoUrl::get($profile->photo) }}"
                                     alt="" width="300" height="375" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset('images/profile_photos/'.($isFemale ? 'girl.jpg' : 'boy.jpg')) }}'">
                                 <span class="member-verified"><i data-lucide="badge-check" aria-hidden="true"></i>Verified</span>
                             </span>
                             <span class="member-info">
                                 <b>{{ $profile->full_name }}{{ $profile->age ? ', '.$profile->age : '' }}</b>
                                 @if(filled($profile->city_living_in))
                                 <span><i data-lucide="map-pin" aria-hidden="true"></i>{{ $profile->city_living_in }}</span>
                                 @endif
                                 @if($occupation !== '')
                                 <span><i data-lucide="briefcase" aria-hidden="true"></i>{{ $occupation }}</span>
                                 @endif
                             </span>
                         </a>
                     </li>
                     @endforeach
                 </ul>
                 <button type="button" class="members-arrow members-arrow-next" data-members-next aria-label="Next members" hidden><i data-lucide="chevron-right" aria-hidden="true"></i></button>
             </div>
             <a class="more outline public-cta public-cta-secondary" href="{{ auth('member')->check() ? route('advance-search') : route('register-form') }}">View More Profiles</a>
         </section>

         @endif


         <section class="home-how" id="how" aria-labelledby="how-title">
             <div class="wrap">
                 <h2 id="how-title">How <span class="heading-accent">it works</span></h2>
                 <p class="section-tagline">Simple steps to find your life partner.</p>
                <div class="section-heart" aria-hidden="true"><i data-lucide="heart"></i></div>
                 <ol class="home-steps">
                     <li>
                            <span class="how-number" aria-hidden="true">1</span>
                            <div class="how-card">
                                <h3>Create your profile</h3>
                                <p>Register free and add your photo, family, education and job details.</p>
                            </div>
                        </li>
                     <li>
                            <span class="how-number" aria-hidden="true">2</span>
                            <div class="how-card">
                                <h3>Activate your profile</h3>
                                <p>Choose a Normal or Premium plan. Our team checks your details and activates your profile.</p>
                            </div>
                        </li>
                     <li>
                            <span class="how-number" aria-hidden="true">3</span>
                            <div class="how-card">
                                <h3>Find matches</h3>
                                <p>Browse recent profiles, or search by age, community, city and more.</p>
                            </div>
                        </li>
                     <li>
                            <span class="how-number" aria-hidden="true">4</span>
                            <div class="how-card">
                                <h3>Send an interest</h3>
                                <p>When both sides are interested, your families can take it forward.</p>
                            </div>
                        </li>
                 </ol>
             </div>
         </section>

         <section class="home-info-section home-why" id="why" aria-labelledby="why-title">
             <div class="why-layout">
                 <div class="why-introduction">
                     <span class="why-eyebrow">A trusted matrimonial platform</span>
                     <h2 id="why-title">Why choose<br><span class="heading-accent">{{ $siteName }}?</span></h2>
                     <div class="why-divider" aria-hidden="true"><i data-lucide="heart"></i></div>
                     <p>We are committed to providing a safe, trusted and comfortable platform to help you find a compatible life partner from your community.</p>
                     <a class="public-cta public-cta-primary why-join" href="{{ route('register-form') }}">Join Now for Free <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                 </div>
                 <div class="why-art" aria-hidden="true">
                     <span class="why-art-heart"><i data-lucide="heart"></i></span>
                     <picture>
                         {{-- Drawn at most ~330px wide (~250px on phones); the browser picks the file for its pixel density. --}}
                         <source type="image/webp"
                             srcset="{{ asset('assets/images/why-choose-couple-v2-400.webp') }} 400w,
                                     {{ asset('assets/images/why-choose-couple-v2-683.webp') }} 683w,
                                     {{ asset('assets/images/why-choose-couple-v2.webp') }} 1024w"
                             sizes="(max-width: 700px) 250px, 330px">
                         <img src="{{ asset('assets/images/why-choose-couple-v2.png') }}" alt="" width="1024" height="1536" loading="lazy">
                     </picture>
                 </div>
                 <div class="home-benefits-grid">
                     <p><span class="why-benefit-icon why-benefit-icon--badge-check" aria-hidden="true"><i data-lucide="badge-check"></i></span><span class="why-benefit-copy"><b>Verified &amp; Genuine</b><small>Every profile is manually verified for authenticity.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--eye-off" aria-hidden="true"><i data-lucide="eye-off"></i></span><span class="why-benefit-copy"><b>Privacy Controls</b><small>You are in control of your privacy and visibility.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--crown" aria-hidden="true"><i data-lucide="crown"></i></span><span class="why-benefit-copy"><b>Normal &amp; Premium Plans</b><small>Choose the plan that suits your search journey and needs.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--sliders-horizontal" aria-hidden="true"><i data-lucide="sliders-horizontal"></i></span><span class="why-benefit-copy"><b>Advanced Search</b><small>Find matches by caste, district, profession, education, age and lifestyle preferences.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--sparkles" aria-hidden="true"><i data-lucide="sparkles"></i></span><span class="why-benefit-copy"><b>Smart Matching</b><small>Advanced matching for better and meaningful connections.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--users-round" aria-hidden="true"><i data-lucide="users-round"></i></span><span class="why-benefit-copy"><b>Community Focused</b><small>Find matches from your community and cultural background.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--heart" aria-hidden="true"><i data-lucide="heart"></i></span><span class="why-benefit-copy"><b>Send Interest</b><small>Express interest, receive responses, and take the next step with ease.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--shield-check" aria-hidden="true"><i data-lucide="shield-check"></i></span><span class="why-benefit-copy"><b>Secure Contact Access</b><small>Connect only when you are comfortable and ready.</small></span></p>
                     <p><span class="why-benefit-icon why-benefit-icon--headset" aria-hidden="true"><i data-lucide="headset"></i></span><span class="why-benefit-copy"><b>Dedicated Support</b><small>Friendly support whenever you need help.</small></span></p>
                 </div>
             </div>
         </section>

         @php
         $instagramPosts = $instagramItems->filter(fn ($item) => filled($item['permalink'] ?? null)
             && filled($item['thumbnail_url'] ?? $item['media_url'] ?? null));
         $instagramProfile = $siteSocial['instagram'] ?? null;
         @endphp
         @if(config('site.current.instagram.enabled') && $instagramPosts->isNotEmpty())
         <section class="home-instagram" id="instagram" aria-labelledby="instagram-title">
             <div class="wrap">
                 <h2 id="instagram-title">Latest <span class="heading-accent">from Instagram</span></h2>
                 <p class="section-tagline">New rishtas and updates from our page.</p>
                 <div class="section-heart" aria-hidden="true"><i data-lucide="heart"></i></div>
                 @if(filled($instagramProfile))
                 @php
                 $instagramHandle = trim((string) parse_url($instagramProfile, PHP_URL_PATH), '/');
                 @endphp
                 <a class="public-cta public-cta-secondary instagram-follow" href="{{ $instagramProfile }}" target="_blank" rel="noopener noreferrer">
                     <span>Follow us on Instagram</span>
                     @if(preg_match('/^[\w.]+$/', $instagramHandle))
                     <span>{{ '@' . $instagramHandle }}</span>
                     @endif
                 </a>
                 @endif
                 <ul class="instagram-row">
                     @foreach($instagramPosts as $item)
                     @php
                     // Hashtags are for Instagram's own search; they only add noise here.
                     $instagramCaption = \Illuminate\Support\Str::squish(preg_replace('/#[\p{L}\p{M}\p{N}_]+/u', '', $item['caption'] ?? '') ?? '');
                     $instagramTime = strtotime((string) ($item['timestamp'] ?? ''));
                     @endphp
                     <li>
                         <a class="instagram-card" href="{{ $item['permalink'] }}" target="_blank" rel="noopener noreferrer">
                             <img
                                 src="{{ $item['thumbnail_url'] ?? $item['media_url'] }}"
                                 alt="{{ $instagramCaption === '' ? 'Instagram post' : '' }}"
                                 loading="lazy" decoding="async" referrerpolicy="no-referrer"
                                 onerror="this.closest('li').hidden = true">
                             <span class="instagram-card-body">
                                 @if($instagramCaption !== '')
                                 <span class="instagram-caption">{{ \Illuminate\Support\Str::limit($instagramCaption, 140) }}</span>
                                 @endif
                                 <span class="instagram-card-foot">
                                     @if($instagramTime)
                                     <time datetime="{{ date('Y-m-d', $instagramTime) }}">{{ date('j M Y', $instagramTime) }}</time>
                                     @endif
                                     <span class="instagram-view">View on Instagram</span>
                                 </span>
                             </span>
                         </a>
                     </li>
                     @endforeach
                 </ul>
             </div>
         </section>
         @endif

         <section class="app-download-section">

             {{-- LEFT CONTENT --}}
             <div class="app-download-content">

                 <h2>Keep looking on the go with the <strong>{{ $siteName }} app</strong></h2>

                 <div class="app-store-buttons">

                     {{-- GOOGLE PLAY --}}
                     @if ($siteAndroidAppUrl)
                     <a
                         href="{{ $siteAndroidAppUrl }}"
                         target="_blank"
                         rel="noopener noreferrer"
                         class="app-store-btn">
                         <svg
                             class="app-store-icon play-icon"
                             viewBox="0 0 28 31"
                             aria-hidden="true">
                             <path fill="#00d4ff"
                                 d="M2 2.2 16.3 15.5 2 28.8c-.6-.7-1-1.7-1-2.9V5.1c0-1.2.4-2.2 1-2.9Z" />
                             <path fill="#00e676"
                                 d="m2.8 1.5 17.5 10-4 4L2 2.2c.2-.3.5-.5.8-.7Z" />
                             <path fill="#ffcf3f"
                                 d="m16.3 15.5 4-4 5.1 2.9c1.5.8 1.5 2.3 0 3.2l-5.1 2.9-4-5Z" />
                             <path fill="#ff4b55"
                                 d="m2 28.8 14.3-13.3 4 5L2.8 29.5c-.3-.2-.6-.4-.8-.7Z" />
                         </svg>

                         <span>
                             <small>GET IT ON</small>
                             <strong>Google Play</strong>
                         </span>
                     </a>
                     @endif
                     {{-- APP STORE: falls back to the Him Rishtey app, like the iOS QR code --}}
                     <a
                         href="{{ $siteIosAppUrl ?: 'https://apps.apple.com/in/app/him-rishtey/id1669261836' }}"
                         target="_blank"
                         rel="noopener noreferrer"
                         class="app-store-btn">
                         <svg
                             class="app-store-icon apple-icon"
                             viewBox="0 0 24 24"
                             aria-hidden="true">
                             <path
                                 fill="currentColor"
                                 d="M17.1 12.5c0-2.6 2.1-3.9 2.2-4-1.2-1.8-3.1-2-3.8-2-1.6-.2-3.1.9-3.9.9-.8 0-2-1-3.4-.9-1.7 0-3.4 1-4.3 2.6-1.9 3.2-.5 8 1.3 10.6.9 1.3 1.9 2.7 3.3 2.6 1.3-.1 1.8-.8 3.4-.8 1.6 0 2 .8 3.4.8 1.4 0 2.3-1.3 3.2-2.6 1-1.5 1.5-3 1.5-3.1-.1 0-2.9-1.1-2.9-4.1ZM14.4 4.8c.7-.9 1.2-2.1 1.1-3.3-1.1.1-2.4.7-3.2 1.6-.7.8-1.3 2-1.1 3.2 1.2.1 2.4-.6 3.2-1.5Z" />
                         </svg>

                         <span>
                             <small>Download on the</small>
                             <strong>App Store</strong>
                         </span>
                     </a>


                 </div>

                 @if ($siteAndroidAppQr || $siteIosAppQr)
                 <div class="app-qr-codes">
                     @if ($siteAndroidAppQr)
                     <figure class="app-qr">
                         <img
                             src="{{ asset($siteAndroidAppQr) }}"
                             alt="Scan to download {{ $siteName }} on Google Play">
                         <figcaption>Android</figcaption>
                     </figure>
                     @endif
                     @if ($siteIosAppQr)
                     <figure class="app-qr">
                         <img
                             src="{{ asset($siteIosAppQr) }}"
                             alt="Scan to download {{ $siteName }} on the App Store">
                         <figcaption>iOS</figcaption>
                     </figure>
                     @endif
                 </div>
                 @endif
             </div>


             {{-- RIGHT MOCKUPS --}}
             <div class="app-phone-showcase">

                 <div class="phone-mockup phone-mockup-main">
                     <picture>
                         <source type="image/webp" srcset="{{ asset('assets/images/app/profile-screen.webp') }}">
                         <img
                             src="{{ asset('assets/images/app/profile-screen.png') }}"
                             width="1013" height="1552" loading="lazy"
                             alt="{{ $siteName }} app login screen">
                     </picture>
                 </div>

                 <div class="phone-mockup phone-mockup-secondary">
                     <picture>
                         <source type="image/webp" srcset="{{ asset('assets/images/app/matches-screen.webp') }}">
                         <img
                             src="{{ asset('assets/images/app/matches-screen.png') }}"
                             width="1013" height="1552" loading="lazy"
                             alt="{{ $siteName }} app dashboard">
                     </picture>
                 </div>

             </div>

         </section>
         <div class="home-info-background">
             <section class="stories wrap" id="stories">
                 <h2>Real stories. <span class="heading-accent">Real happiness.</span></h2>
                 <div class="story-grid">
                     @forelse ($successStories as $story)
                     <article>
                         <span class="story-photo">
                             <img class="story-photo-backdrop"
                                 src="{{ \App\Services\SuccessStoryPhoto::url($story->photo) }}"
                                 alt="" aria-hidden="true" loading="lazy">
                             <img class="story-photo-image"
                                 src="{{ \App\Services\SuccessStoryPhoto::url($story->photo) }}"
                                 alt="{{ $story->groom_name }} and {{ $story->bride_name }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ asset('uploads/success-stories/default-story.webp') }}';">
                         </span>
                         <div>
                             <b>{{ $story->groom_name }} &amp; {{ $story->bride_name }}</b>
                             <p>{{ \Illuminate\Support\Str::limit(strip_tags($story->detail ?? ''), 220) }}</p>
                         </div>
                     </article>
                     @empty
                     <p>Success stories from {{ $siteName }} will appear here soon.</p>
                     @endforelse
                 </div><a class="more outline public-cta public-cta-secondary" href="{{ route('success-stories') }}">Read More Success Stories</a>
             </section>
         </div>
     </main>
     @include('partials.public-footer', ['withScene' => true])
     @if ($siteAndroidAppUrl || $siteIosAppUrl)
     @include('partials.app-popup')
     @endif
     <script src="{{ asset('assets/js/number-inputs.js') }}" defer></script>
 </body>

 </html>