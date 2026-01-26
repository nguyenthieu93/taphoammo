<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Ticket;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryKeys = implode(',', Ticket::getCategoryKeys());
        
        return [
            'order_id' => 'nullable|exists:orders,id',
            'title' => 'required|string|max:255',
            'category' => "required|in:{$categoryKeys}",
            'content' => 'required|string',
            'attachments_file' => 'nullable|array|max:5',
            'attachments_file.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được bỏ trống',
            'category.required' => 'Vui lòng chọn danh mục',
            'category.in' => 'Danh mục không hợp lệ',
            'content.required' => 'Nội dung không được bỏ trống',
            'attachments_file.*.image' => 'File đính kèm phải là hình ảnh',
            'attachments_file.*.max' => 'Kích thước file không được vượt quá 2MB',
        ];
    }
}