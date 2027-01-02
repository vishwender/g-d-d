@extends('layouts.dashboard')

@section('title', 'Rate Us - ' . $siteName)

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/memberships.css') }}?v={{ filemtime(public_path('assets/css/memberships.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/member-status.css') }}?v={{ filemtime(public_path('assets/css/member-status.css')) }}">
@endsection

@section('content')
<section class="mp-page member-status-page" aria-labelledby="rate-heading">
    <div class="mp-card" id="rate-card">
        <h1 id="rate-heading" tabindex="-1">Rate your experience</h1>
        <p class="status-lead" id="rate-lead">Your feedback helps us improve {{ $siteName }}.</p>

        <form id="rating-form" class="rate-form">
            @csrf
            <fieldset>
                <legend>Your rating</legend>
                <div class="rate-stars">
                    @for ($rating = 1; $rating <= 5; $rating++)
                    <label>
                        <input type="radio" name="stars" value="{{ $rating }}" required aria-label="{{ $rating }} {{ $rating === 1 ? 'star' : 'stars' }}">
                        <i data-lucide="star" aria-hidden="true"></i>
                    </label>
                    @endfor
                </div>
            </fieldset>

            <label class="rate-label" for="feedback">Feedback <span class="rate-optional">(optional)</span></label>
            <textarea id="feedback" name="feedback" rows="5" maxlength="1000"></textarea>

            <button class="mp-button mp-button--primary" type="submit">Submit rating</button>
            <p class="rate-message" id="rating-message" role="alert"></p>
        </form>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.getElementById('rating-form').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = event.currentTarget;
    const button = form.querySelector('[type=submit]');
    const message = document.getElementById('rating-message');
    message.textContent = '';
    button.disabled = true;
    try {
        const response = await fetch(@json(route('user-rate')), {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name=_token]').value },
            body: new FormData(form),
        });
        const result = await response.json();
        if (result.redirect) {
            window.location.assign(result.url);
            return;
        }
        if (!response.ok || !result.success) throw new Error(result.message);
        const heading = document.getElementById('rate-heading');
        heading.textContent = 'Thank you';
        document.getElementById('rate-lead').textContent = result.message;
        form.remove();
        heading.focus();
    } catch (error) {
        message.textContent = error instanceof TypeError || error instanceof SyntaxError || !error.message
            ? 'We could not send your rating. Please try again.'
            : error.message;
        button.disabled = false;
    }
});
</script>
@endsection
