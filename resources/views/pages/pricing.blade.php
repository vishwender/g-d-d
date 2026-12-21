@extends('layouts.public')

@section('title', $siteName . ' Membership Plans & Pricing')
@section('description', 'Compare membership plans and benefits on ' . $siteName . '.')

@push('head')
<style>

/* Scoped styles: designed to avoid changing the existing Laravel website header/footer */
#hr-pricing{
  --hr-red:#b72f49;--hr-red-dark:#98243b;--hr-ink:#211a20;--hr-muted:#716b70;
  --hr-line:#eee7e8;--hr-soft:#f8f5f4;--hr-gold:#c99b42;--hr-green:#27856a;
  color:var(--hr-ink);background:#fff;font-family:"Inter",Arial,sans-serif;line-height:1.65;overflow:hidden
}
#hr-pricing *{box-sizing:border-box}
#hr-pricing a{text-decoration:none;color:inherit}
#hr-pricing .container{width:min(1160px,calc(100% - 40px));margin:0 auto}
#hr-pricing .section{padding:76px 0}
#hr-pricing .eyebrow{display:inline-flex;align-items:center;gap:9px;color:var(--hr-red);font-size:11px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
#hr-pricing .eyebrow:before{display:none;content:none}
#hr-pricing h1,#hr-pricing h2,#hr-pricing h3,#hr-pricing p{margin-top:0}
#hr-pricing h1{font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.08;letter-spacing:-.045em;margin:17px 0}
#hr-pricing h1 span{color:var(--hr-red)}
#hr-pricing h2{font-size:31px;font-weight:700;line-height:1.25;letter-spacing:-.025em;margin:12px 0}
#hr-pricing h3{font-size:18px;font-weight:700;letter-spacing:-.02em}
#hr-pricing .lead{max-width:650px;color:var(--hr-muted);font-size:14px;line-height:1.8;margin:18px 0 25px}
#hr-pricing .section-head{text-align:center;max-width:700px;margin:0 auto 38px}
#hr-pricing .section-head p{color:var(--hr-muted);font-size:14px;margin:10px auto 0}
#hr-pricing .hero{padding:82px 0 72px;background:radial-gradient(ellipse at 88% 12%,rgba(183,47,73,.08),transparent 34%),radial-gradient(ellipse at 8% 90%,rgba(201,155,66,.09),transparent 30%),linear-gradient(115deg,#fbf9f8,#fff 58%,#f8f4f2)}
#hr-pricing .hero-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:42px;align-items:center}
#hr-pricing .actions{display:flex;flex-wrap:wrap;gap:12px}
#hr-pricing .btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 22px;border-radius:50px;font-size:14px;font-weight:700;border:1px solid transparent;transition:background .2s,transform .2s,box-shadow .2s}
#hr-pricing .btn:hover{transform:translateY(-2px)}
#hr-pricing .btn-primary{background:var(--hr-red);color:#fff;box-shadow:0 8px 20px rgba(183,47,73,.18)}
#hr-pricing .btn-primary:hover{background:var(--hr-red-dark)}
#hr-pricing .btn-outline{border-color:#dfb0b9;background:#fff;color:var(--hr-red)}
#hr-pricing .trust{display:flex;flex-wrap:wrap;gap:10px 18px;margin-top:24px;color:#746c71;font-size:12px}
#hr-pricing .trust span:before{content:"";display:inline-block;width:6px;height:6px;margin:0 8px 1px 0;background:var(--hr-green);border-radius:50%}

#hr-pricing .trust-card{width:min(370px,100%);padding:27px 28px;border:1px solid #fff;border-radius:23px;background:rgba(255,255,255,.92);box-shadow:0 24px 65px rgba(48,27,34,.10);transform:rotate(.5deg)}
#hr-pricing .trust-card .visual-icon{margin-bottom:18px}
#hr-pricing .trust-card h3{font-size:23px;line-height:1.25;letter-spacing:-.035em;margin:0 0 22px;color:var(--hr-ink)}
#hr-pricing .trust-points{display:grid;gap:15px;margin:0;padding:0;list-style:none}
#hr-pricing .trust-points li{display:flex;align-items:center;gap:11px;color:#514a4f;font-size:13px;font-weight:650;line-height:1.45}
#hr-pricing .trust-check{flex:0 0 23px;width:23px;height:23px;display:grid;place-items:center;border-radius:50%;background:#f9e9ec;color:var(--hr-red);font-size:14px;font-weight:900}
#hr-pricing .help-strip{padding:31px 0 35px;background:#fff;border-top:1px solid #f4eeee;border-bottom:1px solid #f4eeee}
#hr-pricing .help-inner{display:flex;flex-direction:column;align-items:center;gap:14px;text-align:center}
#hr-pricing .help-inner h2{font-size:21px;line-height:1.3;margin:0;color:var(--hr-ink);letter-spacing:-.025em}
#hr-pricing .help-links{display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:10px}
#hr-pricing .help-link{display:inline-flex;align-items:center;gap:9px;min-height:38px;padding:7px 14px;border:1px solid #d8d8d8;border-radius:999px;background:#fff;color:#4e4a4d;font-size:13px;font-weight:600;line-height:1;text-decoration:none;transition:border-color .2s,color .2s,background .2s}
#hr-pricing .help-link:hover{border-color:#b72f49;color:#98243b;background:#fffafb}
#hr-pricing .help-link svg{width:16px;height:16px;flex:0 0 16px;stroke:#27856a;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
#hr-pricing .help-note{font-size:11px;color:#8b8287;margin:0}

#hr-pricing .hero-visual{min-height:280px;display:grid;place-items:center;position:relative}
#hr-pricing .visual-card{width:min(330px,100%);padding:28px;border:1px solid #fff;border-radius:23px;background:rgba(255,255,255,.88);box-shadow:0 24px 65px rgba(48,27,34,.10);transform:rotate(1.5deg)}
#hr-pricing .visual-icon{width:50px;height:50px;display:grid;place-items:center;border-radius:16px;background:#f9e9ec;color:var(--hr-red);font-size:27px;margin-bottom:20px}
#hr-pricing .visual-card h3{font-size:24px;margin-bottom:6px}
#hr-pricing .visual-card p{font-size:13px;color:var(--hr-muted);margin:0}
#hr-pricing .visual-stamp{position:absolute;right:2%;bottom:3%;display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 23px;border:1px solid rgba(255,255,255,.28);border-radius:999px;background:linear-gradient(135deg,#c13a55 0%,#ad2945 100%);color:#fff;font-size:13px;font-weight:750;letter-spacing:-.01em;white-space:nowrap;box-shadow:0 12px 26px rgba(183,47,73,.25),inset 0 1px 0 rgba(255,255,255,.16);transform:none;transition:transform .2s ease,box-shadow .2s ease}
#hr-pricing .visual-stamp:hover{transform:translateY(-2px);box-shadow:0 15px 30px rgba(183,47,73,.3),inset 0 1px 0 rgba(255,255,255,.16)}

#hr-pricing .journey-card{width:min(370px,100%);padding:24px 25px;transform:rotate(1deg)}
#hr-pricing .journey-card .visual-icon{margin-bottom:13px}
#hr-pricing .journey-card h3{font-size:20px;line-height:1.35;margin-bottom:16px}
#hr-pricing .journey-steps{list-style:none;padding:0;margin:0;display:grid;gap:11px}
#hr-pricing .journey-steps li{display:flex;align-items:center;gap:11px;font-size:12px;line-height:1.4;color:#514950}
#hr-pricing .journey-steps li span{flex:0 0 25px;width:25px;height:25px;display:grid;place-items:center;border-radius:50%;background:#f8edef;color:var(--hr-red);font-size:11px;font-weight:800}
#hr-pricing .journey-steps li strong{font-weight:650}

#hr-pricing .plans{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:19px;align-items:stretch}
#hr-pricing .plan{position:relative;display:flex;flex-direction:column;padding:24px 23px 21px;border:1px solid var(--hr-line);border-radius:17px;background:#fff;box-shadow:0 8px 28px rgba(36,22,28,.045);transition:transform .22s,box-shadow .22s,border-color .22s}
#hr-pricing .plan:hover{transform:translateY(-4px);border-color:#e5c0c8;box-shadow:0 17px 38px rgba(36,22,28,.09)}
#hr-pricing .plan.popular{border:1.5px solid var(--hr-gold);background:linear-gradient(180deg,#fffdf8,#fff 38%);box-shadow:0 12px 32px rgba(145,105,37,.12)}
#hr-pricing .popular-tag{position:absolute;top:-13px;left:50%;transform:translateX(-50%);white-space:nowrap;padding:5px 13px;border-radius:30px;background:var(--hr-red);color:#fff;font-size:10px;font-weight:850;letter-spacing:.1em}
#hr-pricing .plan-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:16px}
#hr-pricing .plan-icon{width:41px;height:41px;display:grid;place-items:center;border-radius:13px;background:#f8edef;color:var(--hr-red);font-size:20px}
#hr-pricing .popular .plan-icon{background:#f8efd9;color:#a77b2b}
#hr-pricing .plan-kicker{font-size:10px;color:#9a858b;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
#hr-pricing .plan h3{margin:0;font-size:19px}

#hr-pricing .price-block{margin:8px 0 4px}
#hr-pricing .price-block .old-price{display:inline-block;margin-right:8px;color:#958a8f;font-size:14px;font-weight:500;text-decoration:line-through;text-decoration-thickness:1.5px}
#hr-pricing .discount-badge{display:inline-block;padding:3px 8px;border-radius:20px;background:#eaf5ef;color:#247653;font-size:10px;font-weight:800;letter-spacing:.03em;vertical-align:2px}
#hr-pricing .price-block .price{margin:5px 0 0;color:var(--hr-red);font-size:34px;line-height:1.1;font-weight:800;letter-spacing:-.05em}
#hr-pricing .price{font-size:34px;line-height:1.15;font-weight:850;letter-spacing:-.05em;margin:9px 0 3px}
#hr-pricing .validity{font-size:12px;color:var(--hr-muted);margin-bottom:15px}
#hr-pricing .plan-desc{font-size:14px;line-height:1.65;color:#6f686d;min-height:63px;margin-bottom:15px}
#hr-pricing .plan-rule{height:1px;background:var(--hr-line);margin-bottom:16px}
#hr-pricing .features{list-style:none;padding:0;margin:0 0 21px;display:grid;gap:10px;flex:1}
#hr-pricing .features li{display:flex;align-items:flex-start;gap:9px;font-size:14px;line-height:1.55;color:#514a4f}
#hr-pricing .check{flex:0 0 17px;width:17px;height:17px;display:grid;place-items:center;border-radius:50%;background:#e9f5f0;color:var(--hr-green);font-size:11px;font-weight:900;margin-top:1px}
#hr-pricing .plan .btn{width:100%;font-size:12px}
#hr-pricing .plan-note{text-align:center;color:#948b90;font-size:10px;margin-top:10px}
#hr-pricing .section-note{text-align:center;color:#8b8287;font-size:11px;margin:20px 0 0}
#hr-pricing .gold-feature{padding:62px 0;background:var(--hr-soft)}
#hr-pricing .gold-box{display:grid;grid-template-columns:1fr auto;align-items:center;gap:25px;padding:30px 34px;border:1px solid #ead9bd;border-radius:21px;background:#fff;box-shadow:0 12px 32px rgba(44,28,30,.045)}
#hr-pricing .gold-label{color:#9b742c;font-size:10px;font-weight:850;letter-spacing:.14em}
#hr-pricing .gold-box h2{font-size:28px;margin:8px 0}
#hr-pricing .gold-box p{max-width:650px;color:var(--hr-muted);font-size:14px;margin:0}
#hr-pricing .gold-price{text-align:right;white-space:nowrap}
#hr-pricing .gold-price strong{display:block;font-size:34px;letter-spacing:-.05em}
#hr-pricing .gold-price span{display:block;color:var(--hr-muted);font-size:12px;margin-bottom:13px}
#hr-pricing .table-wrap{border:1px solid var(--hr-line);border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 9px 28px rgba(35,22,27,.035)}
#hr-pricing .table-scroll{overflow-x:auto}
#hr-pricing table{width:100%;min-width:850px;border-collapse:collapse;text-align:center;font-size:13px}
#hr-pricing th,#hr-pricing td{padding:15px 12px;border-bottom:1px solid #f0ebec}
#hr-pricing thead th{background:#fbf7f6;color:#51464c;font-size:12px;font-weight:800}
#hr-pricing thead th:first-child,#hr-pricing tbody td:first-child{text-align:left;padding-left:21px}
#hr-pricing tbody td:first-child{min-width:250px;font-weight:650;color:#514950}
#hr-pricing tbody tr:last-child td{border-bottom:0}
#hr-pricing .gold-col{background:#fffaf0}
#hr-pricing .yes{color:var(--hr-green);font-size:17px;font-weight:900}
#hr-pricing .no{color:#c5bdc1;font-size:17px;font-weight:700}
#hr-pricing .table-note{margin:11px 2px 0;color:#8b8287;font-size:11px}
#hr-pricing .benefits{display:grid;grid-template-columns:repeat(3,1fr);gap:17px}
#hr-pricing .benefit{padding:22px;border:1px solid var(--hr-line);border-radius:15px;background:#fff}
#hr-pricing .benefit-icon{width:41px;height:41px;display:grid;place-items:center;border-radius:13px;background:#f9edef;color:var(--hr-red);font-size:19px;margin-bottom:13px}
#hr-pricing .benefit h3{font-size:16px;margin:0 0 6px}
#hr-pricing .benefit p{font-size:13px;line-height:1.7;color:var(--hr-muted);margin:0}
#hr-pricing .steps{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
#hr-pricing .step{padding:22px;border:1px solid var(--hr-line);border-radius:15px;background:#fff}
#hr-pricing .step-number{width:33px;height:33px;display:grid;place-items:center;border-radius:50%;background:#f8edef;color:var(--hr-red);font-size:12px;font-weight:850;margin-bottom:14px}
#hr-pricing .step h3{font-size:15px;margin:0 0 6px}
#hr-pricing .step p{font-size:12px;color:var(--hr-muted);margin:0}
#hr-pricing .faq-section{background:#fbf8f7}
#hr-pricing .faq{max-width:850px;margin:0 auto;border-top:1px solid #e9e1e2}
#hr-pricing details{border-bottom:1px solid #e9e1e2}
#hr-pricing summary{list-style:none;display:flex;justify-content:space-between;align-items:center;gap:18px;padding:18px 4px;cursor:pointer;font-size:16px;font-weight:700}
#hr-pricing summary::-webkit-details-marker{display:none}
#hr-pricing summary:after{content:"+";font-size:22px;font-weight:400;color:var(--hr-red)}
#hr-pricing details[open] summary:after{content:"−"}
#hr-pricing .answer{padding:0 38px 18px 4px;color:var(--hr-muted);font-size:14px;line-height:1.8}
#hr-pricing .cta{padding:67px 0;background:linear-gradient(120deg,#a92540,#bd3c54);color:#fff;text-align:center}
#hr-pricing .cta h2{max-width:720px;margin:12px auto;font-size:clamp(28px,4vw,42px)}
#hr-pricing .cta p{max-width:650px;margin:0 auto 23px;color:rgba(255,255,255,.84);font-size:14px}
#hr-pricing .cta .actions{justify-content:center}
#hr-pricing .cta .btn-primary{background:#fff;color:var(--hr-red);box-shadow:none}
#hr-pricing .cta .btn-outline{background:transparent;color:#fff;border-color:rgba(255,255,255,.6)}
#hr-pricing .foot{text-align:center;padding:17px;color:#8d858a;font-size:11px}
@media(max-width:900px){#hr-pricing .hero-grid{grid-template-columns:1fr .7fr;gap:24px}#hr-pricing .plans{grid-template-columns:repeat(2,minmax(0,1fr))}#hr-pricing .benefits{grid-template-columns:repeat(2,1fr)}#hr-pricing .steps{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){#hr-pricing .visual-stamp{right:3%;bottom:0;padding:11px 20px;min-height:44px;font-size:12px}#hr-pricing h1{font-size:36px;line-height:1.12}#hr-pricing h2{font-size:26px}#hr-pricing .container{width:calc(100% - 30px)}#hr-pricing .section{padding:52px 0}#hr-pricing .hero{padding:58px 0 48px}#hr-pricing .hero-grid{grid-template-columns:1fr}#hr-pricing .hero-visual{min-height:215px}#hr-pricing .visual-card{max-width:290px;padding:22px}#hr-pricing .journey-card{max-width:330px;padding:20px}#hr-pricing .journey-card h3{font-size:18px}#hr-pricing .journey-steps{gap:9px}#hr-pricing .journey-steps li{font-size:11px}#hr-pricing .plans,#hr-pricing .benefits,#hr-pricing .steps{grid-template-columns:1fr}#hr-pricing .plan-desc{min-height:0}#hr-pricing .gold-box{grid-template-columns:1fr;padding:24px}#hr-pricing .gold-price{text-align:left}#hr-pricing .actions .btn{width:100%}}

@media(max-width:640px){
  #hr-pricing .table-scroll{margin:0 -2px;padding-bottom:5px;overflow-x:auto;-webkit-overflow-scrolling:touch;overscroll-behavior-x:contain}
  #hr-pricing table{min-width:850px;font-size:12px}
  #hr-pricing th,#hr-pricing td{padding:13px 10px}
  #hr-pricing tbody td:first-child{min-width:220px}
}

@media(max-width:640px){
  #hr-pricing .trust-card{max-width:340px;padding:23px 22px;transform:none}
  #hr-pricing .trust-card h3{font-size:21px;margin-bottom:18px}
  #hr-pricing .trust-points{gap:13px}
  #hr-pricing .trust-points li{font-size:12px}
  #hr-pricing .help-strip{padding:27px 0}
  #hr-pricing .help-inner h2{font-size:19px}
  #hr-pricing .help-links{gap:8px}
  #hr-pricing .help-link{font-size:12px;padding:8px 12px}
}

@media(prefers-reduced-motion:reduce){#hr-pricing *{transition:none!important}}

#hr-pricing .btn-primary { color: #fff; }
#hr-pricing .btn-outline { color: var(--hr-red); }
#hr-pricing .cta .btn-primary { color: var(--hr-red); }
#hr-pricing .cta .btn-outline { color: #fff; }

</style>
@endpush

@section('content')
@php
    $chooseUrl = auth('member')->check() ? route('memberships') : route('register-form');
    $supportDigits = preg_replace('/\D+/', '', $siteSupportPhone ?? '');
@endphp
<div id="hr-pricing">
    <section class="hero" id="main-content">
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
                    <div class="visual-icon" aria-hidden="true">♡</div>
                    <h3>Your Trust Matters at Every Step</h3>
                    <ul class="trust-points">
                        <li><span class="trust-check" aria-hidden="true">✓</span><span>Secure Payment Process</span></li>
                        <li><span class="trust-check" aria-hidden="true">✓</span><span>Transparent Membership Pricing</span></li>
                        <li><span class="trust-check" aria-hidden="true">✓</span><span>Membership Assistance &amp; Support</span></li>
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
                        <div class="plan-top"><span class="plan-icon" aria-hidden="true">♡</span><span class="plan-kicker">Membership</span></div>
                        <h3>{{ $plan->plan_name }}</h3>
                        <div class="price-block"><div class="price">₹{{ number_format((float) $plan->final_cost, 0) }}</div></div>
                        <div class="validity">{{ $plan->duration_days }} days membership</div>
                        @if ($plan->plan_description)<p class="plan-desc">{{ $plan->plan_description }}</p>@endif
                        <div class="plan-rule"></div>
                        <ul class="features">
                            <li><span class="check" aria-hidden="true">✓</span>{{ $plan->duration_days }} days membership</li>
                            <li><span class="check" aria-hidden="true">✓</span>{{ $plan->view_contact }} contact views</li>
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
    <section class="section">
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
                    <a class="help-link" href="https://wa.me/{{ $supportDigits }}" target="_blank" rel="noopener noreferrer">Chat with Us</a>
                    <a class="help-link" href="tel:+{{ $supportDigits }}">{{ $siteSupportPhone }}</a>
                @endif
                <a class="help-link" href="{{ route('contact-us') }}">Contact Support</a>
            </div>
            <p class="help-note">For assistance with membership plans, payments and related queries.</p>
        </div>
    </section>

    <section class="section" style="background:#fbf8f7">
        <div class="container">
            <div class="section-head"><span class="eyebrow">The {{ $siteName }} difference</span><h2>More than just a matrimonial platform</h2><p>Thoughtful features and support options to make your search for a life partner more convenient.</p></div>
            <div class="benefits">
                <article class="benefit"><div class="benefit-icon" aria-hidden="true">✓</div><h3>Profile Discovery</h3><p>Explore profiles and get to know potential matches.</p></article>
                <article class="benefit"><div class="benefit-icon" aria-hidden="true">⌕</div><h3>Easy Profile Search</h3><p>Explore profiles using your preferences.</p></article>
                <article class="benefit"><div class="benefit-icon" aria-hidden="true">♡</div><h3>Membership Support</h3><p>Contact our team for help with plans and payments.</p></article>
            </div>
        </div>
    </section>

    <section class="section faq-section" id="hr-faq">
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
        <div class="container"><span class="eyebrow" style="color:#ffe5e9">YOUR TRUSTED MATRIMONY PARTNER</span><h2>Ready to Find Your Perfect Match? Choose the Right Plan &amp; Begin Today</h2><p>Explore matrimonial profiles and find meaningful connections on {{ $siteName }}.</p><div class="actions"><a class="btn btn-primary" href="{{ $chooseUrl }}">{{ auth('member')->check() ? 'View Memberships' : 'Register Now' }}</a><a class="btn btn-outline" href="{{ route('contact-us') }}">Contact Us</a></div></div>
    </section>
</div>
@endsection
