@extends('layouts.dashboard')

@section('title', 'Viewed Contact - ' . $siteName)

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/viewed-contact.css') }}?v={{ filemtime(public_path('assets/css/viewed-contact.css')) }}" />
@endsection

@section('content')

<div class="vc-main">

    <div class="vc-header">
        <h1 class="vc-title">Viewed Contacts</h1>
        <p class="vc-subtitle">Profiles whose contact details you've viewed.</p>
    </div>

    @if(empty($data['contacts']))
    <div class="profile-empty-state">
        <div class="profile-empty-icon"><i data-lucide="phone" width="32" height="32" aria-hidden="true"></i></div>
        <h2>No contacts viewed yet</h2>
        <p>When you view a member's contact details, they will be saved here.</p>
        <a href="{{ route('quick-search') }}" class="btn btn-primary">Search profiles</a>
    </div>
    @else
    <div class="vc-grid">

        @foreach($data['contacts'] as $member)

        @include('dashboard.partials.profile-card', ['profile' => $member])

        @endforeach

    </div>
    @endif

</div>
@endsection