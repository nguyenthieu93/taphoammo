<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class CreateShopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                'unique:shops,slug', 
            ],
            'description' => 'required|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'contact' => 'nullable|array',
            'contact.*.type' => 'required_with:contact.*.value|string|in:facebook,telegram,zalo,phone,email,website',
            'contact.*.value' => 'required_with:contact.*.type|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên cửa hàng.',
            'name.string' => 'Tên cửa hàng phải là chuỗi ký tự.',
            'name.max' => 'Tên cửa hàng không được vượt quá 255 ký tự.',
            
            'slug.required' => 'Đường dẫn (slug) không được để trống.',
            'slug.unique' => 'Đường dẫn này đã tồn tại, vui lòng chọn tên khác.',
            'slug.alpha_dash' => 'Đường dẫn chỉ được chứa chữ cái, số và dấu gạch ngang.',
            'slug.max' => 'Đường dẫn không được vượt quá 255 ký tự.',
            
            'description.required' => 'Mô tả cửa hàng là bắt buộc.',
            'description.max' => 'Mô tả không được vượt quá 500 ký tự.',
            
            'logo.image' => 'Logo phải là file ảnh.',
            'logo.mimes' => 'Logo phải có định dạng: jpeg, jpg, png, gif, webp.',
            'logo.max' => 'Kích thước logo không được vượt quá 2MB.',
            
            'contact.*.type.required_with' => 'Vui lòng chọn loại liên hệ.',
            'contact.*.type.in' => 'Loại liên hệ không hợp lệ.',
            'contact.*.value.required_with' => 'Vui lòng nhập thông tin liên hệ.',
            'contact.*.value.max' => 'Thông tin liên hệ không được vượt quá 255 ký tự.',
        ];
    }
}