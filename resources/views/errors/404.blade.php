@extends('layouts.public')

@section('title', 'Page not found')

@push('head')
<style>
    .public-main:has(> .not-found) { display: grid; align-items: center; }
    .not-found { max-width: 640px; margin: 0 auto; padding: clamp(40px, 6vw, 72px) 24px; text-align: center; }
    .not-found h1 { margin: 0 0 16px; font-size: clamp(32px, 5vw, 48px); line-height: 1.15; }
    .not-found p { margin: 0 auto 32px; max-width: 44ch; font-size: 17px; line-height: 1.7; }
    .not-found-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
</style>
@endpush

@section('content')
<section class="not-found">
    <h1>Page not found</h1>
    <p>This page may have moved, or the link may be wrong.</p>
    <div class="not-found-actions">
        @auth('member')
        <a class="solid public-solid" href="{{ route('home') }}">Go to my account</a>
        @else
        <a class="solid public-solid" href="{{ route('welcome') }}">Go to homepage</a>
        @endauth
        <a class="outline public-outline" href="{{ route('contact-us') }}">Contact us</a>
    </div>
</section>
@endsection
