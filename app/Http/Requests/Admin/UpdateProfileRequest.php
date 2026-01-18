<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|max:255|unique:admins,email,'.auth()->id(),
            'name' => 'required|max:255',
            'password' => 'required',
            'new_password' => 'nullable|min:6|max:255',
            'new_password_confirmation' => 'nullable|same:new_password',
        ];
    }
}
