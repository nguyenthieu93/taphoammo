<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = auth()->user();
        $shop = $user->shop;
        
        return [
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shops', 'slug')->ignore($shop->id), // Bỏ qua shop hiện tại
            ],
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'contact' => 'nullable|array',
            'contact.*.type' => 'nullable|string',
            'contact.*.value' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên shop không được để trống',
            'slug.required' => 'Slug không được để trống',
            'slug.unique' => 'Slug đã được sử dụng',
            'logo.image' => 'Logo phải là file ảnh',
            'logo.mimes' => 'Logo chỉ chấp nhận định dạng: jpeg, png, jpg, gif',
            'logo.max' => 'Logo không được vượt quá 2MB',
        ];
    }
}