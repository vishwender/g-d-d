@extends('layouts.dashboard')

@section('title', 'Payment successful - ' . $siteName)

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/memberships.css') }}?v={{ filemtime(public_path('assets/css/memberships.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/member-status.css') }}?v={{ filemtime(public_path('assets/css/member-status.css')) }}">
@endsection

@php($activePlan = auth('member')->user()?->membershipPlan?->plan_name)

@section('content')
<section class="mp-page member-status-page" aria-labelledby="payment-heading">
    <div class="mp-card">
        <span class="status-icon status-icon--success"><i data-lucide="check" aria-hidden="true"></i></span>
        <h1 id="payment-heading">Payment successful</h1>
        <p class="status-lead">Thank you. Your {{ $siteName }} membership is now active.</p>

        @if(filled($activePlan))
        <dl class="status-plan"><dt>Your plan</dt><dd>{{ $activePlan }}</dd></dl>
        @endif

        <div class="status-actions">
            <a href="{{ route('quick-search') }}" class="mp-button mp-button--primary">Search profiles</a>
            <a href="{{ route('home') }}" class="mp-button mp-button--outline">Go to dashboard</a>
        </div>
    </div>
</section>
@endsection
