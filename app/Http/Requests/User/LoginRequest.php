<?php

namespace App\Http\Requests\User;

use App\Rules\ValidateRecaptchaRule;
use App\Rules\ValidateTurnstileRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|max:255',
            'password' => 'required',
            //'cf-turnstile-response' => ['required', new ValidateTurnstileRule()],
            //'g-recaptcha-response' => ['required', new ValidateRecaptchaRule()],
            'agree_terms' => 'required',
        ];
    }
}
