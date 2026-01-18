<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class ValidateTurnstileRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
        $data = [
            'secret' => config('custom.turnstile_secret_key'),
            'response' => $value,
        ];
        $res = Http::post($url, $data)->json();
        if (!$res['success']) {
            $fail('Xác nhận captcha không thành công');
        }
    }
}
