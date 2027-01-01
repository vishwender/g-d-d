<?php

namespace App\Website\Http\Requests;

use App\Website\Models\ContactMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    /**
     * Web addresses, which nearly all spam has. Email addresses and degrees like "B.Com" are allowed,
     * and so is a full stop without a space after it ("my profile.in Shimla"): endings that are also
     * words need a path.
     */
    private const LINK = '~https?://|\bwww\.|(?<![@\w.-])(?:[a-z0-9-]+\.)*[a-z0-9-]{2,}\.(?:(?:com|net|org|info|biz|xyz|top|ru|io|ly|ph|cc)(?![\w@-])|(?:in|co|me|us|uk|eu|de|site|online|shop|store|live|app|pro|club|link|click|page|dev)/\w)~i';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $noLinks = function ($attribute, $value, $fail) {
            if (preg_match(self::LINK, (string) $value)) {
                $fail($attribute === 'name'
                    ? 'Please enter your name without a web link.'
                    : 'Please remove web links from your message. To tell us about a profile, enter its Profile ID.');
            }
        };

        return [
            'name' => ['bail', 'required', 'string', 'max:100', $noLinks],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'profile_id' => ['nullable', 'string', 'max:50'],
            'subject' => ['required', 'string', Rule::in(ContactMessage::SUBJECTS)],
            'message' => ['bail', 'required', 'string', 'min:10', 'max:3000', $noLinks],
            'website' => ['nullable', 'max:0'],
            'captcha' => ['bail', 'required', 'integer', function ($attribute, $value, $fail) {
                $challenge = $this->session()->get('contact_captcha');
                if (! $challenge || $challenge['expires_at'] < now()->timestamp || (int) $value !== $challenge['answer']) {
                    $fail('Please answer the security question correctly. Refresh the page if it has expired.');
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'website.max' => 'Your message could not be submitted.',
            'captcha.required' => 'Please answer the security question.',
            'captcha.integer' => 'Please enter a whole number.',
        ];
    }
}
