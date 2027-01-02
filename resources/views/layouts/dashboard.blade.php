<!DOCTYPE html>
<html lang="en" data-theme="light" data-site="{{ $siteKey }}">

<head>
    @include('partials.robots')
  @include('partials.favicon')
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="site-name" content="{{ $siteName }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="{{ asset('assets/js/csrf.js') }}?v={{ filemtime(public_path('assets/js/csrf.js')) }}"></script>
  <script src="{{ asset('assets/js/profile-photo-url.js') }}?v={{ filemtime(public_path('assets/js/profile-photo-url.js')) }}"></script>
  <script>
    try {
      const savedTheme = localStorage.getItem('site-theme') || localStorage.getItem('hr-theme') || localStorage.getItem('public-theme') || 'light';
      document.documentElement.dataset.theme = savedTheme;
    } catch (e) {}
  </script>
  <title>@yield('title', $siteName . ' – Find Your Life Partner')</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/rateus.css') }}?v={{ filemtime(public_path('assets/css/rateus.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/toast-manager.css') }}?v={{ filemtime(public_path('assets/css/toast-manager.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/public-footer.css') }}?v={{ filemtime(public_path('assets/css/public-footer.css')) }}" />
  @yield('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/theme-overrides.css') }}?v={{ filemtime(public_path('assets/css/theme-overrides.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/dashboard-profile-card.css') }}?v={{ filemtime(public_path('assets/css/dashboard-profile-card.css')) }}">
  <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}?v={{ filemtime(public_path('assets/css/buttons.css')) }}">
  <style>
    :root {
      --site-primary: {{ $sitePrimaryColor ?? '#b92c3d' }};
      --site-secondary: {{ $siteSecondaryColor ?? '#2f2d5c' }};
      --site-accent: {{ $siteAccentColor ?? '#f4c86c' }};
      --brand: var(--site-primary);
      --deep: var(--site-secondary);
      --gold: var(--site-accent);
    }
  </style>
  @include('partials.google-analytics')
</head>

<body class="site-{{ \Illuminate\Support\Str::slug($siteKey) }}">
  <!-- Skip link -->
  <!-- <a href="#main-content" class="skip-link">Skip to main content</a> -->

  <!-- SIDEBAR OVERLAY -->
  <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>
  <!-- SIDEBAR / SIDE DRAWER -->
  <aside class="sidebar" id="sidebar" role="complementary" aria-label="Navigation menu">
    @php($sidebarIsActive = strtolower(trim((string) $dashboardMember?->active)) === 'yes')
    <div class="sidebar-header">
      <button type="button" class="sidebar-close-btn" id="sidebarClose" aria-label="Close menu">
        <i data-lucide="x" width="20" height="20"></i>
      </button>
      <div class="sidebar-avatar-wrap">
        <img
          data-photo-fallback="{{ asset('images/profile_photos/' . (strtolower(trim((string) $dashboardMember?->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg')) }}" src="{{ $dashboardMember?->photo ? \App\Website\Services\ProfilePhotoUrl::get($dashboardMember->photo) : asset('images/profile_photos/' . (strtolower(trim((string) $dashboardMember?->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg')) }}"
          alt="{{ $dashboardMember?->full_name ?? 'User' }}"
          width="52"
          height="52"
          loading="lazy"
          class="sidebar-avatar"
          id="profileAvatar" />
        <button type="button" class="sidebar-avatar-badge" aria-label="Change profile photo">
          <i data-lucide="camera" width="12" height="12" aria-hidden="true"></i>
        </button>
        <input type="file" id="profilePhotoInput" accept="image/*" hidden>
      </div>
      <div class="sidebar-user-info">
        <h2 class="sidebar-user-name">{{ $dashboardMember?->full_name ?? 'User' }}</h2>
        <p class="sidebar-user-id">{{ $dashboardMember?->profile_id ?? 'N/A' }}</p>
      </div>
      <div class="sidebar-chips">
        <span class="sidebar-chip {{ $sidebarIsActive ? 'is-active' : 'is-inactive' }}"><span class="visually-hidden">Profile status: </span>{{ $sidebarIsActive ? 'Active' : 'Inactive' }}</span>
        @if(strtolower(trim((string) $dashboardMember?->member_type)) === 'verified')
        <span class="sidebar-chip"><i data-lucide="badge-check" aria-hidden="true"></i> Verified</span>
        @endif
        <span class="sidebar-chip"><i data-lucide="crown" aria-hidden="true"></i><span class="visually-hidden">Plan: </span>{{ $dashboardPlan?->plan_name ?? 'Free' }}</span>
      </div>
    </div>

    <nav class="sidebar-nav" aria-label="Main navigation">
      {{-- Each link: route name, icon, text. --}}
      @foreach([
        '' => [['home', 'home', 'Dashboard']],
        'Find a match' => [
          ['quick-search', 'search', 'Quick Search'],
          ['advance-search', 'sliders', 'Advanced Search'],
          ['search-by-profile-id', 'user-search', 'Search by Profile ID'],
        ],
        'Activity' => [
          ['interest-box', 'inbox', 'Interest Box'],
          ['viewed-contacts', 'phone', 'Viewed Contacts'],
        ],
        'My account' => [
          ['view-my-profile', 'user-round', 'My Profile'],
          ['edit-profile', 'pencil', 'Edit Profile'],
          ['memberships', 'crown', 'Membership'],
          ['change-password', 'key-round', 'Change Password'],
          ['delete-profile', 'user-x', 'Delete Profile'],
        ],
      ] as $sidebarGroup => $sidebarLinks)
      @if($sidebarGroup)
      <h3 class="sidebar-nav-label">{{ $sidebarGroup }}</h3>
      @endif
      <ul role="list">
        @foreach($sidebarLinks as [$linkRoute, $linkIcon, $linkText])
        <li><a href="{{ route($linkRoute) }}" class="sidebar-nav-item" @if(request()->routeIs($linkRoute) || ($linkRoute === 'memberships' && request()->routeIs('plans', 'membership.*'))) aria-current="page" @endif><i data-lucide="{{ $linkIcon }}" aria-hidden="true"></i><span>{{ $linkText }}</span></a></li>
        @endforeach
      </ul>
      @endforeach

      <h3 class="sidebar-nav-label">Help</h3>
      <ul role="list">
        @if($siteSupportPhone)
        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSupportPhone) }}" class="sidebar-nav-item"><i data-lucide="phone-call" aria-hidden="true"></i><span>Helpline: {{ preg_replace('/^\+91\s*/', '', $siteSupportPhone) }}</span></a></li>
        @endif
        <li><a href="javascript:void(0)" class="sidebar-nav-item" id="openRateModal"><i data-lucide="star" aria-hidden="true"></i><span>Rate Us</span></a></li>
      </ul>
    </nav>

    <form class="sidebar-footer" method="POST" action="{{ route('member-logout') }}">
      @csrf
      <button type="submit" class="sidebar-nav-item sidebar-logout-btn"><i data-lucide="log-out" aria-hidden="true"></i><span>Log Out</span></button>
    </form>
  </aside>
  <!-- TOP NAVBAR -->
  <header class="top-navbar" role="banner">
    <div class="navbar-inner container-fluid">
      <div class="navbar-left">
        <button class="hamburger-btn" id="sidebarToggle" aria-label="Open menu" aria-expanded="false" aria-controls="sidebar">
          <i data-lucide="menu" width="22" height="22"></i>
        </button>
        <div class="navbar-brand">
          <a href="{{route('home')}}"><img src="{{ asset($siteLogo) }}" alt="{{ $siteName }} Logo" class="navbar-logo"></a>
        </div>
        <span class="navbar-greeting">Hi, <strong>{{ $dashboardMember?->full_name ?? 'User' }}</strong> 👋</span>
      </div>
      <div class="navbar-right">
        <div class="navbar-wallet">
          <i data-lucide="wallet" width="18" height="18"></i>
          <span class="wallet-balance">₹{{ $dashboardMember?->wallet_balance ?? '0' }}</span>
        </div>
        <button class="theme-toggle-btn" data-theme-toggle aria-label="Switch to dark mode">
          <i data-lucide="moon" width="18" height="18"></i>
        </button>
        <button class="theme-toggle-btn notif-btn" id="notifBtn" type="button" aria-label="Notifications" aria-expanded="false" aria-controls="notifPanel">
          <i data-lucide="bell" width="20" height="20"></i>
          <span class="notif-count" id="notifCount" aria-hidden="true" hidden></span>
        </button>
        <button class="profile-avatar-btn" id="profileQuickViewBtn" aria-label="Your account" aria-expanded="false" aria-controls="profileQuickView">
          <img data-photo-fallback="{{ asset('images/profile_photos/' . (strtolower(trim((string) $dashboardMember?->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg')) }}" src="{{ $dashboardMember?->photo ? \App\Website\Services\ProfilePhotoUrl::get($dashboardMember->photo) : asset('images/profile_photos/' . (strtolower(trim((string) $dashboardMember?->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg')) }}" alt="{{ $dashboardMember?->full_name ?? 'User' }}" width="40" height="40" class="navbar-avatar" loading="lazy" id="navbarProfileAvatar" />
          <span class="online-dot" aria-hidden="true"></span>
        </button>
      </div>
    </div>
  </header>

  <!-- NOTIFICATIONS, opened by the bell in the top bar -->
  <div class="profile-quickview notif-panel" id="notifPanel" role="dialog" aria-labelledby="notifTitle" aria-hidden="true" data-member="{{ $dashboardMember?->id }}">
    <strong class="notif-title" id="notifTitle">Notifications</strong>
    @forelse($dashboardNotifications as $group)
    <section class="notif-group">
      <div class="notif-head">
        <span>{{ $group['title'] }}</span>
        <a href="{{ $group['all'] }}">{{ $group['allText'] }}</a>
      </div>
      @foreach($group['items'] as $item)
      <a class="notif-item" href="{{ $item['url'] }}" data-key="{{ $item['key'] }}" @if($item['recent']) data-recent @endif>
        <img src="{{ $item['photo'] }}" data-photo-fallback="{{ $item['fallback'] }}" alt="" width="40" height="40" loading="lazy" />
        <span class="notif-text">
          <span><strong>{{ $item['name'] }}</strong> {{ $item['text'] }}</span>
          @if($item['time'])
          <small>{{ $item['time'] }}</small>
          @endif
        </span>
        <span class="notif-dot"><span class="visually-hidden">New</span></span>
      </a>
      @endforeach
    </section>
    @empty
    <p class="notif-empty" tabindex="-1">No notifications yet. New interests and profile views will show here.</p>
    @endforelse
  </div>

  <!-- ACCOUNT MENU, opened by the photo in the top bar -->
  <div class="profile-quickview" id="profileQuickView" role="dialog" aria-label="Your account" aria-hidden="true">
    <div class="pqv-user">
      <img data-photo-fallback="{{ asset('images/profile_photos/' . (strtolower(trim((string) $dashboardMember?->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg')) }}" src="{{ $dashboardMember?->photo ? \App\Website\Services\ProfilePhotoUrl::get($dashboardMember->photo) : asset('images/profile_photos/' . (strtolower(trim((string) $dashboardMember?->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg')) }}" alt="" width="48" height="48" loading="lazy" class="pqv-avatar" id="quickViewProfileAvatar" />
      <div class="pqv-user-text">
        <div class="pqv-name-row">
          <strong class="pqv-name">{{ $dashboardMember?->full_name ?? 'User' }}</strong>
          <span class="pqv-status {{ $sidebarIsActive ? 'is-active' : 'is-inactive' }}"><span class="visually-hidden">Profile status: </span>{{ $sidebarIsActive ? 'Active' : 'Inactive' }}</span>
        </div>
        <span class="pqv-profile-id">{{ $dashboardMember?->profile_id ?? 'N/A' }}</span>
        @if($dashboardMember?->isVerified())
        <span class="pqv-verified"><i data-lucide="badge-check" aria-hidden="true"></i> Verified</span>
        @endif
      </div>
    </div>
    <nav class="pqv-menu" aria-label="Your account">
      <a href="{{ route('view-my-profile') }}"><i data-lucide="user-round" aria-hidden="true"></i> My Profile</a>
      <a href="{{ route('edit-profile') }}"><i data-lucide="pencil" aria-hidden="true"></i> Edit Profile</a>
      <a href="{{ route('wallet.index') }}"><i data-lucide="wallet" aria-hidden="true"></i> Wallet <span class="pqv-value">₹{{ $dashboardMember?->wallet_balance ?? '0' }}</span></a>
      <a href="{{ route('memberships') }}"><i data-lucide="crown" aria-hidden="true"></i> Membership <span class="pqv-value">{{ $dashboardPlan?->plan_name ?? 'Free' }}</span></a>
      <a href="{{ route('change-password') }}"><i data-lucide="key-round" aria-hidden="true"></i> Change Password</a>
    </nav>
    <form class="pqv-menu pqv-logout" method="POST" action="{{ route('member-logout') }}">
      @csrf
      <button type="submit"><i data-lucide="log-out" aria-hidden="true"></i> Log Out</button>
    </form>
  </div>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="main-content">
    @yield('content')
  </main>

  <!-- PAGE FOOTER -->
  @include('partials.public-footer')

  <!-- Rate Us Modal -->
  <div class="rate-modal-overlay" id="rateModal">
    <div class="rate-modal">

      <button class="rate-close" id="closeRateModal">
        &times;
      </button>

      <h2>Rate Us</h2>

      <div class="rating-stars" id="ratingStars">
        <span class="star" data-value="1">★</span>
        <span class="star" data-value="2">★</span>
        <span class="star" data-value="3">★</span>
        <span class="star" data-value="4">★</span>
        <span class="star" data-value="5">★</span>
      </div>

      <input type="hidden" id="ratingValue" value="0">

      <textarea
        id="review"
        placeholder="Enter your feedback here..."
        maxlength="500"></textarea>

      <button class="rate-submit">
        Submit
      </button>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @vite('resources/js/public/toast-manager.js')
  @if(session('account_verified'))
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      window.HimRishteyToast.success(@json(session('account_verified')));
    });
  </script>
  @endif
  <!-- Custom JS -->
  <script src="{{ asset('assets/js/script.js') }}?v={{ filemtime(public_path('assets/js/script.js')) }}"></script>
  <script>
    const uploadProfilePhotosUrl = "{{ route('profile.photo.update') }}";
  </script>
  <script src="{{ asset('assets/js/profile-photo.js') }}"></script>
  <script>
    window.profileCardActionsConfig = {
      like: @json(route('like-profile')),
      shortlist: @json(route('short-profile')),
      checkLike: @json(url('check-profile-like/__ID__')),
      checkShortlist: @json(route('check-shortlist'))
    };
  </script>
  <script>window.dashboardProfileUrl = @json(route('view-profile', '__PROFILE__'));</script>
  <script src="{{ asset('assets/js/dashboard-profile-card.js') }}?v={{ filemtime(public_path('assets/js/dashboard-profile-card.js')) }}"></script>
  <script src="{{ asset('assets/js/profile-card-actions.js') }}?v={{ filemtime(public_path('assets/js/profile-card-actions.js')) }}"></script>
  @yield('scripts')
<script src="{{ asset('assets/js/number-inputs.js') }}" defer></script>
</body>

</html>
