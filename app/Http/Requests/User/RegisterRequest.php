<?php

namespace App\Http\Requests\User;

use App\Rules\ValidateRecaptchaRule;
use App\Rules\ValidateTurnstileRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'cf-turnstile-response' => ['required', new ValidateTurnstileRule()],
            //'g-recaptcha-response' => ['required', new ValidateRecaptchaRule()],
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|max:255',
            'password_confirmation' => 'required|same:password',
            'agree_terms' => 'required',
        ];
    }
}
