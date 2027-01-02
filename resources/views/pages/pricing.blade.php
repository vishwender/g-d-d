@extends('layouts.public')

@section('title', $siteName . ' Membership Plans & Pricing')
@section('description', 'Compare membership plans and benefits on ' . $siteName . '.')

@push('head')
<style>

/* Scoped to #hr-pricing. Colours come from the site theme (--brand, --deep, --gold and the
   surface/text variables), so the page follows each site's brand and the dark theme. */
#hr-pricing{
  --pr-accent:var(--brand);
  --pr-soft:color-mix(in srgb,var(--brand) 9%,var(--surface));
  --pr-line:var(--border);
  --pr-gold:var(--gold);
  --pr-green:#27856a;
  color:var(--text);background:var(--page);font-family:var(--font-body,"Inter",sans-serif);line-height:1.65;overflow:hidden
}
html[data-theme="dark"] #hr-pricing{
  /* The brand colour is too dark to read as text on dark surfaces. */
  --pr-accent:color-mix(in srgb,var(--brand) 45%,#ffffff);
  --pr-soft:color-mix(in srgb,var(--brand) 22%,var(--surface));
  --pr-green:#6fcf9f;
}
#hr-pricing *{box-sizing:border-box}
#hr-pricing a{text-decoration:none;color:inherit}
#hr-pricing svg{flex-shrink:0}
#hr-pricing .container{width:min(1320px,calc(100% - 64px));margin:0 auto}
#hr-pricing .section{padding:40px 0}
#hr-pricing .section.alt{background:var(--surface-soft)}
#hr-pricing .eyebrow{display:inline-flex;align-items:center;padding:.45rem .9rem;border-radius:var(--radius-full);background:var(--pr-soft);color:var(--pr-accent);font-size:11px;font-weight:700;letter-spacing:.13em;text-transform:uppercase}
#hr-pricing h1,#hr-pricing h2,#hr-pricing h3,#hr-pricing p{margin-top:0;color:inherit}
#hr-pricing h1,#hr-pricing h2{overflow-wrap:normal;word-break:normal;hyphens:manual}
#hr-pricing h1{max-width:none;font-size:clamp(34px,4.6vw,56px);font-weight:800;line-height:1.08;letter-spacing:-.04em;margin:18px 0 0;color:var(--text)}
#hr-pricing h1 span{color:var(--pr-accent)}
#hr-pricing h2{font-size:clamp(26px,3vw,32px);font-weight:700;line-height:1.25;letter-spacing:-.025em;margin:14px 0 0;color:var(--text)}
#hr-pricing h3{font-size:18px;font-weight:700;letter-spacing:-.02em;color:var(--text)}
#hr-pricing .lead{max-width:560px;color:var(--muted);font-size:15px;line-height:1.75;margin:18px 0 26px}
#hr-pricing .section-head{text-align:center;max-width:700px;margin:0 auto 24px}
#hr-pricing .section-head p{color:var(--muted);font-size:15px;margin:12px auto 0}

/* Hero (not called .hero: the home page's global .hero rules would apply) */
#hr-pricing .pr-hero{padding:44px 0 40px;background:radial-gradient(ellipse at 88% 12%,color-mix(in srgb,var(--brand) 10%,transparent),transparent 40%),radial-gradient(ellipse at 6% 92%,color-mix(in srgb,var(--gold) 12%,transparent),transparent 36%),var(--page)}
#hr-pricing .hero-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:48px;align-items:center}
#hr-pricing .actions{display:flex;flex-wrap:wrap;gap:12px}
#hr-pricing .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:12px 22px;border-radius:var(--radius-full);font-size:14px;font-weight:700;border:1px solid transparent;transition:background .2s,border-color .2s,transform .2s,box-shadow .2s}
#hr-pricing .btn:hover{transform:translateY(-2px)}
#hr-pricing .btn-primary{background:var(--brand);color:#fff;box-shadow:0 10px 22px color-mix(in srgb,var(--brand) 24%,transparent)}
#hr-pricing .btn-primary:hover{background:color-mix(in srgb,var(--brand) 82%,#000)}
#hr-pricing .btn-outline{border-color:color-mix(in srgb,var(--brand) 35%,var(--border));background:var(--surface);color:var(--pr-accent)}
#hr-pricing .btn-outline:hover{border-color:var(--pr-accent);background:var(--pr-soft)}
#hr-pricing .trust{display:flex;flex-wrap:wrap;gap:10px 20px;margin-top:26px;color:var(--muted);font-size:13px}
#hr-pricing .trust span{display:inline-flex;align-items:center;gap:8px}
#hr-pricing .trust span:before{content:"";width:6px;height:6px;background:var(--pr-green);border-radius:50%}

#hr-pricing .hero-visual{display:grid;place-items:center}
#hr-pricing .trust-card{width:min(380px,100%);padding:28px;border:1px solid var(--pr-line);border-radius:var(--radius-xl);background:var(--surface);box-shadow:var(--shadow)}
#hr-pricing .icon-tile{width:48px;height:48px;display:grid;place-items:center;border-radius:14px;background:var(--pr-soft);color:var(--pr-accent)}
#hr-pricing .icon-tile svg{width:22px;height:22px}
#hr-pricing .trust-card .icon-tile{margin-bottom:18px}
#hr-pricing .trust-card h3{font-size:22px;line-height:1.3;letter-spacing:-.03em;margin:0 0 20px}
#hr-pricing .trust-points{display:grid;gap:14px;margin:0;padding:0;list-style:none}
#hr-pricing .trust-points li{display:flex;align-items:center;gap:12px;color:var(--text);font-size:14px;font-weight:600;line-height:1.45}
#hr-pricing .tick{width:24px;height:24px;display:grid;place-items:center;border-radius:50%;background:var(--pr-soft);color:var(--pr-accent)}
#hr-pricing .tick svg{width:14px;height:14px;stroke-width:3}

/* Plans: centred rows, so a short last row sits in the middle */
#hr-pricing .plans{--gap:20px;display:flex;flex-wrap:wrap;justify-content:center;gap:var(--gap)}
#hr-pricing .plan{position:relative;flex:0 1 calc((100% - 2 * var(--gap)) / 3);display:flex;flex-direction:column;padding:26px 24px 22px;border:1px solid var(--pr-line);border-radius:var(--radius-lg);background:var(--surface);box-shadow:0 8px 26px color-mix(in srgb,var(--deep) 6%,transparent);transition:transform .22s,box-shadow .22s,border-color .22s}
#hr-pricing .plan:hover{transform:translateY(-4px);border-color:color-mix(in srgb,var(--brand) 40%,var(--border));box-shadow:var(--shadow)}
#hr-pricing .plan-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:18px}
#hr-pricing .plan-kicker{font-size:10px;color:var(--muted);font-weight:700;letter-spacing:.13em;text-transform:uppercase}
#hr-pricing .plan h3{margin:0;font-size:19px}
#hr-pricing .price{margin:8px 0 16px;color:var(--pr-accent);font-size:36px;line-height:1.1;font-weight:800;letter-spacing:-.04em}
#hr-pricing .plan-desc{font-size:14px;line-height:1.65;color:var(--muted);margin:-6px 0 16px}
#hr-pricing .plan-rule{height:1px;background:var(--pr-line);margin-bottom:16px}
#hr-pricing .features{list-style:none;padding:0;margin:0 0 22px;display:grid;gap:11px;flex:1}
#hr-pricing .features li{display:flex;align-items:center;gap:10px;font-size:14px;line-height:1.5;color:var(--text)}
#hr-pricing .check{width:20px;height:20px;display:grid;place-items:center;border-radius:50%;background:color-mix(in srgb,var(--pr-green) 14%,var(--surface));color:var(--pr-green)}
#hr-pricing .check svg{width:12px;height:12px;stroke-width:3}
#hr-pricing .plan .btn{width:100%;font-size:13px}
#hr-pricing .section-note{text-align:center;color:var(--muted);font-size:12px;margin:22px 0 0}
#hr-pricing .section-note a,#hr-pricing .answer a{color:var(--pr-accent);text-decoration:underline;text-underline-offset:2px}

/* Comparison table */
#hr-pricing .table-wrap{border:1px solid var(--pr-line);border-radius:var(--radius-lg);overflow:hidden;background:var(--surface);box-shadow:0 8px 26px color-mix(in srgb,var(--deep) 5%,transparent)}
#hr-pricing .table-scroll{overflow-x:auto}
#hr-pricing table{width:100%;min-width:850px;border-collapse:collapse;text-align:center;font-size:14px;color:var(--text)}
#hr-pricing th,#hr-pricing td{padding:15px 12px;border-bottom:1px solid var(--pr-line)}
#hr-pricing thead th{background:var(--surface-soft);color:var(--text);font-size:13px;font-weight:700}
#hr-pricing thead th:first-child,#hr-pricing tbody td:first-child{text-align:left;padding-left:22px}
#hr-pricing tbody td:first-child{min-width:240px;font-weight:600}
#hr-pricing tbody tr:last-child td{border-bottom:0}
#hr-pricing .table-note{margin:12px 2px 0;color:var(--muted);font-size:12px}

/* Help strip */
#hr-pricing .help-strip{padding:24px 0;background:var(--surface);border-top:1px solid var(--pr-line);border-bottom:1px solid var(--pr-line)}
#hr-pricing .help-inner{display:flex;flex-direction:column;align-items:center;gap:14px;text-align:center}
#hr-pricing .help-inner h2{font-size:21px;line-height:1.3;margin:0}
#hr-pricing .help-links{display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:10px}
#hr-pricing .help-link{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:8px 16px;border:1px solid var(--pr-line);border-radius:var(--radius-full);background:var(--surface);color:var(--text);font-size:13px;font-weight:600;line-height:1;transition:border-color .2s,color .2s,background .2s}
#hr-pricing .help-link:hover{border-color:var(--pr-accent);color:var(--pr-accent);background:var(--pr-soft)}
#hr-pricing .help-link svg{width:16px;height:16px;color:var(--pr-accent)}
#hr-pricing .help-note{font-size:12px;color:var(--muted);margin:0}

/* Benefits */
#hr-pricing .benefits{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
#hr-pricing .benefit{padding:24px;border:1px solid var(--pr-line);border-radius:var(--radius-lg);background:var(--surface)}
#hr-pricing .benefit .icon-tile{margin-bottom:14px}
#hr-pricing .benefit h3{font-size:16px;margin:0 0 6px}
#hr-pricing .benefit p{font-size:14px;line-height:1.7;color:var(--muted);margin:0}

/* FAQ */
#hr-pricing .faq{max-width:none;margin:0 auto;padding:8px 28px;border:1px solid var(--pr-line);border-radius:var(--radius-xl);background:var(--surface)}
#hr-pricing details{border-bottom:1px solid var(--pr-line)}
#hr-pricing details:last-child{border-bottom:0}
#hr-pricing summary{list-style:none;display:flex;justify-content:space-between;align-items:center;gap:18px;padding:20px 0;cursor:pointer;font-size:16px;font-weight:600;color:var(--text)}
#hr-pricing summary::-webkit-details-marker{display:none}
#hr-pricing summary:after{content:"+";flex:0 0 32px;width:32px;height:32px;display:grid;place-items:center;border-radius:50%;background:var(--pr-soft);color:var(--pr-accent);font-size:20px;font-weight:400;line-height:1}
#hr-pricing details[open] summary:after{content:"\2212"}
#hr-pricing .answer{padding:0 48px 20px 0;color:var(--muted);font-size:15px;line-height:1.8}

/* Call to action: same gradient as the site footer */
#hr-pricing .cta{padding:44px 0;background:linear-gradient(135deg,color-mix(in srgb,var(--brand) 88%,#000) 0%,var(--deep) 100%);color:#fff;text-align:center}
#hr-pricing .cta .eyebrow{background:rgba(255,255,255,.12);color:#fff}
#hr-pricing .cta h2{max-width:720px;margin:16px auto 12px;font-size:clamp(28px,4vw,42px);color:#fff}
#hr-pricing .cta p{max-width:650px;margin:0 auto 26px;color:rgba(255,255,255,.82);font-size:15px}
#hr-pricing .cta .actions{justify-content:center}
#hr-pricing .cta .btn-primary{background:#fff;color:color-mix(in srgb,var(--brand) 88%,#000);box-shadow:none}
#hr-pricing .cta .btn-primary:hover{background:rgba(255,255,255,.9)}
#hr-pricing .cta .btn-outline{background:transparent;color:#fff;border-color:rgba(255,255,255,.55)}
#hr-pricing .cta .btn-outline:hover{background:rgba(255,255,255,.1);border-color:#fff}

/* Four or five plans fit in one row on wide screens. */
@media(min-width:1200px){
  #hr-pricing .plans:has(.plan:nth-child(4)):not(:has(.plan:nth-child(5))) .plan{flex-basis:calc((100% - 3 * var(--gap)) / 4)}
  #hr-pricing .plans:has(.plan:nth-child(5)):not(:has(.plan:nth-child(6))){--gap:16px}
  #hr-pricing .plans:has(.plan:nth-child(5)):not(:has(.plan:nth-child(6))) .plan{flex-basis:calc((100% - 4 * var(--gap)) / 5);padding-inline:18px}
  #hr-pricing .plans:has(.plan:nth-child(5)):not(:has(.plan:nth-child(6))) .btn{padding-inline:6px}
}
@media(max-width:900px){
  #hr-pricing .hero-grid{grid-template-columns:1fr;gap:36px}
  #hr-pricing .hero-visual{justify-items:start}
  #hr-pricing .plan{flex-basis:calc((100% - var(--gap)) / 2)}
  #hr-pricing .benefits{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:640px){
  #hr-pricing h1{font-size:clamp(30px,9vw,36px);line-height:1.12}
  #hr-pricing .container{width:calc(100% - 32px)}
  #hr-pricing .section{padding:32px 0}
  #hr-pricing .pr-hero{padding:28px 0}
  #hr-pricing .hero-visual{justify-items:stretch}
  #hr-pricing .trust-card{width:100%;padding:24px 22px}
  #hr-pricing .trust-card h3{font-size:20px}
  #hr-pricing .plan{flex-basis:100%}
  #hr-pricing .benefits{grid-template-columns:1fr}
  #hr-pricing .actions .btn{width:100%}
  #hr-pricing .table-scroll{-webkit-overflow-scrolling:touch;overscroll-behavior-x:contain}
  #hr-pricing table{font-size:13px}
  #hr-pricing th,#hr-pricing td{padding:13px 10px}
  #hr-pricing tbody td:first-child{min-width:200px}
  #hr-pricing .faq{padding:4px 18px}
  #hr-pricing .answer{padding-right:0}
  #hr-pricing .help-link{font-size:12px;padding:8px 12px}
}

@media(prefers-reduced-motion:reduce){#hr-pricing *{transition:none!important}#hr-pricing .btn:hover,#hr-pricing .plan:hover{transform:none}}

</style>
@endpush

@section('content')
@php
    $chooseUrl = auth('member')->check() ? route('memberships') : route('register-form');
    $supportDigits = preg_replace('/\D+/', '', $siteSupportPhone ?? '');
@endphp
<div id="hr-pricing">
    <section class="pr-hero" id="main-content">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">{{ $siteName }} Membership Plans</span>
                <h1>Explore {{ $siteName }} Membership Plans <span>&amp; Premium Benefits</span></h1>
                <p class="lead">Choose a membership that suits your matrimonial needs and connect with families on {{ $siteName }}.</p>
                <div class="actions">
                    <a class="btn btn-primary" href="#hr-plans">Explore Memberships</a>
                    <a class="btn btn-outline" href="{{ $chooseUrl }}">{{ auth('member')->check() ? 'View Memberships' : 'Register Free' }}</a>
                </div>
                <div class="trust"><span>Plans for different needs</span><span>Support options available</span><span>Find meaningful connections</span></div>
            </div>
            <div class="hero-visual">
                <div class="trust-card">
                    <div class="icon-tile" aria-hidden="true"><i data-lucide="shield-check"></i></div>
                    <h3>Your Trust Matters at Every Step</h3>
                    <ul class="trust-points">
                        <li><span class="tick" aria-hidden="true"><i data-lucide="check"></i></span><span>Secure Payment Process</span></li>
                        <li><span class="tick" aria-hidden="true"><i data-lucide="check"></i></span><span>Transparent Membership Pricing</span></li>
                        <li><span class="tick" aria-hidden="true"><i data-lucide="check"></i></span><span>Membership Assistance &amp; Support</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="hr-plans">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Membership options</span>
                <h2>Choose the plan that feels right</h2>
                <p>Every family has its own way of finding a match. Pick the membership that gives you the access and support you need.</p>
            </div>
            <div class="plans">
                @forelse ($pricings as $plan)
                    <article class="plan">
                        <div class="plan-top"><span class="icon-tile" aria-hidden="true"><i data-lucide="heart"></i></span><span class="plan-kicker">Membership</span></div>
                        <h3>{{ $plan->plan_name }}</h3>
                        <div class="price">₹{{ number_format((float) $plan->final_cost, 0) }}</div>
                        @if ($plan->plan_description)<p class="plan-desc">{{ $plan->plan_description }}</p>@endif
                        <div class="plan-rule"></div>
                        <ul class="features">
                            <li><span class="check" aria-hidden="true"><i data-lucide="check"></i></span>{{ $plan->duration_days }} days membership</li>
                            <li><span class="check" aria-hidden="true"><i data-lucide="check"></i></span>{{ $plan->view_contact }} contact views</li>
                        </ul>
                        <a class="btn btn-outline" href="{{ $chooseUrl }}">{{ auth('member')->check() ? 'View membership plans' : 'Register to choose this plan' }}</a>
                    </article>
                @empty
                    <p>Membership plans are currently unavailable. Please contact support for assistance.</p>
                @endforelse
            </div>
            <p class="section-note">Membership benefits are subject to the applicable <a href="{{ route('terms-and-conditions') }}">Terms &amp; Conditions</a>.</p>
        </div>
    </section>

    @if ($pricings->isNotEmpty())
    <section class="section alt">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Side-by-side comparison</span><h2>Compare membership benefits</h2><p>See what is included in each plan before choosing the one that is right for you.</p></div>
            <div class="table-wrap"><div class="table-scroll" tabindex="0" aria-label="Membership comparison table. Scroll horizontally to see all plans.">
                <table>
                    <thead><tr><th scope="col">Plan Features</th>@foreach ($pricings as $plan)<th scope="col">{{ $plan->plan_name }}</th>@endforeach</tr></thead>
                    <tbody>
                        <tr><td>Membership Price</td>@foreach ($pricings as $plan)<td>₹{{ number_format((float) $plan->final_cost, 0) }}</td>@endforeach</tr>
                        <tr><td>Membership Validity</td>@foreach ($pricings as $plan)<td>{{ $plan->duration_days }} days</td>@endforeach</tr>
                        <tr><td>Contact Views</td>@foreach ($pricings as $plan)<td>{{ $plan->view_contact }}</td>@endforeach</tr>
                    </tbody>
                </table>
            </div></div>
            <p class="table-note">On mobile devices, swipe horizontally to compare plans.</p>
        </div>
    </section>
    @endif

    <section class="help-strip" aria-label="Membership and payment assistance">
        <div class="container help-inner">
            <h2>Need any help in making payment?</h2>
            <div class="help-links">
                @if ($supportDigits)
                    <a class="help-link" href="https://wa.me/{{ $supportDigits }}" target="_blank" rel="noopener noreferrer"><i data-lucide="message-circle" aria-hidden="true"></i>Chat with Us</a>
                    <a class="help-link" href="tel:+{{ $supportDigits }}"><i data-lucide="phone" aria-hidden="true"></i>{{ $siteSupportPhone }}</a>
                @endif
                <a class="help-link" href="{{ route('contact-us') }}"><i data-lucide="headset" aria-hidden="true"></i>Contact Support</a>
            </div>
            <p class="help-note">For assistance with membership plans, payments and related queries.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head"><span class="eyebrow">The {{ $siteName }} difference</span><h2>More than just a matrimonial platform</h2><p>Thoughtful features and support options to make your search for a life partner more convenient.</p></div>
            <div class="benefits">
                <article class="benefit"><div class="icon-tile" aria-hidden="true"><i data-lucide="users"></i></div><h3>Profile Discovery</h3><p>Explore profiles and get to know potential matches.</p></article>
                <article class="benefit"><div class="icon-tile" aria-hidden="true"><i data-lucide="search"></i></div><h3>Easy Profile Search</h3><p>Explore profiles using your preferences.</p></article>
                <article class="benefit"><div class="icon-tile" aria-hidden="true"><i data-lucide="heart-handshake"></i></div><h3>Membership Support</h3><p>Contact our team for help with plans and payments.</p></article>
            </div>
        </div>
    </section>

    <section class="section alt" id="hr-faq">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Need a little clarity?</span><h2>Pricing FAQ</h2><p>Quick answers to common questions about {{ $siteName }} memberships.</p></div>
            <div class="faq">
                <details name="pricing-faq"><summary>How do I compare membership plans?</summary><div class="answer">Compare the prices, validity periods and contact views above. Plan descriptions provide further details where available.</div></details>
                <details name="pricing-faq"><summary>How do I choose a membership?</summary><div class="answer">Register or sign in to explore your membership options and choose a plan.</div></details>
                <details name="pricing-faq"><summary>How can I get help with my membership?</summary><div class="answer">Please <a href="{{ route('contact-us') }}">contact our support team</a> for help with membership benefits, upgrades or payments.</div></details>
            </div>
        </div>
    </section>
    <section class="cta">
        <div class="container"><span class="eyebrow">Your trusted matrimony partner</span><h2>Ready to Find Your Perfect Match? Choose the Right Plan &amp; Begin Today</h2><p>Explore matrimonial profiles and find meaningful connections on {{ $siteName }}.</p><div class="actions"><a class="btn btn-primary" href="{{ $chooseUrl }}">{{ auth('member')->check() ? 'View Memberships' : 'Register Now' }}</a><a class="btn btn-outline" href="{{ route('contact-us') }}">Contact Us</a></div></div>
    </section>
</div>
@endsection
