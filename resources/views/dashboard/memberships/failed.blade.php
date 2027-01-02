@extends('layouts.dashboard')

@section('title', 'Payment failed - ' . $siteName)

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/memberships.css') }}?v={{ filemtime(public_path('assets/css/memberships.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/member-status.css') }}?v={{ filemtime(public_path('assets/css/member-status.css')) }}">
@endsection

{{-- Return to the same plan's checkout when that is where the member came from. --}}
@php($retryUrl = str_starts_with(url()->previous(), url('membership/checkout').'/') ? url()->previous() : route('memberships'))

@section('content')
<section class="mp-page member-status-page" aria-labelledby="payment-heading">
    <div class="mp-card">
        <span class="status-icon status-icon--failed"><i data-lucide="x" aria-hidden="true"></i></span>
        <h1 id="payment-heading">Payment failed</h1>
        <p class="status-lead">{{ session('error', 'We could not complete your membership payment.') }}</p>

        <div class="status-actions">
            <a href="{{ $retryUrl }}" class="mp-button mp-button--primary">Try again</a>
            <a href="{{ route('home') }}" class="mp-button mp-button--outline">Go to dashboard</a>
        </div>

        <p class="status-help">If money has left your account but your membership is not active, please do not pay again. <a href="{{ route('contact-us') }}">Contact us</a> and we will check it.</p>
    </div>
</section>
@endsection
