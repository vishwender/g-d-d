<?php

namespace App\Website\Http\Controllers;

use App\Website\Http\Requests\ContactRequest;
use App\Website\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $first = random_int(1, 9);
        $second = random_int(1, 9);
        $request->session()->put('contact_captcha', [
            'answer' => $first + $second,
            'expires_at' => now()->addMinutes(30)->timestamp,
        ]);

        return view('pages.contact', ['captchaQuestion' => "$first + $second"]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        unset($validated['website'], $validated['captcha']);
        $request->session()->forget('contact_captcha');

        $message = ContactMessage::create($validated + [
            'site_key' => config('site.current.key'),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
        ]);

        // Email sending is disabled.

        return redirect()->route('contact-us')->with(
            'contact_success',
            'Thank you! Your message has been received. Our support team will contact you shortly.'
        );
    }
}
