<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreReviewResponseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Kiểm tra user có phải là người được review không (seller)
        $review = \App\Models\Review::find($this->route('reviewId'));
        
        if (!$review) {
            return false;
        }

        return $review->reviewee_id == auth()->id();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'response' => 'required|string|min:10|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'response.required' => 'Vui lòng nhập nội dung trả lời',
            'response.string' => 'Nội dung trả lời phải là chuỗi ký tự',
            'response.min' => 'Nội dung trả lời phải có ít nhất 10 ký tự',
            'response.max' => 'Nội dung trả lời không được quá 500 ký tự',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'response' => 'nội dung trả lời',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 422)
        );
    }

    /**
     * Handle a failed authorization attempt.
     */
    protected function failedAuthorization()
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền trả lời đánh giá này'
            ], 403)
        );
    }
}