<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\Validation\ValidatesWhenResolved;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Hoặc check auth nếu bắt buộc login
    }

    public function rules()
    {
        return [
            'product_id' => 'required|exists:products,id',
            'seller_id' => 'required|exists:users,id',
            'shop_id' => 'required|exists:shops,id',
            'category_id' => 'required|integer',
            'category_name' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'product_id.required' => 'Vui lòng chọn sản phẩm',
            'product_id.exists' => 'Sản phẩm không tồn tại',
            'quantity.required' => 'Vui lòng nhập số lượng',
            'quantity.min' => 'Số lượng phải lớn hơn 0',
            'email.email' => 'Email không hợp lệ',
        ];
    }
}