@extends('layouts.public')

@section('title', 'Child Safety Standards | ' . $siteName)
@section('description', $siteName . ' is an adults-only matrimonial service. Learn how to report child-safety concerns and prohibited activity.')


@section('content')
<div class="legal-page" id="main-content">
    <section class="legal-hero" aria-labelledby="childSafetyTitle">
        <p class="legal-kicker"><i data-lucide="shield-check" width="14" height="14"></i> Trust &amp; Safety</p>
        <h1 id="childSafetyTitle">Child Safety Standard</h1>
        <p>@include('partials.child-safety-intro')</p>
    </section>
    <article class="legal-card" aria-label="Child safety standard">
        <header class="legal-card-header">
            <div class="legal-card-icon" aria-hidden="true"><i data-lucide="shield-alert" width="23" height="23"></i></div>
            <h2>Our commitment to <span class="heading-accent">child safety</span></h2>
        </header>
        <div class="legal-content">
            @include('partials.child-safety-sections')
        </div>
    </article>
    <section class="legal-support"><i data-lucide="shield-alert" width="22" height="22"></i>
        <p>Report a child-safety concern to our support team immediately.</p><a class="public-cta public-cta-primary" href="{{ route('contact-us') }}">Report a Concern</a>
    </section>
</div>
@endsection
