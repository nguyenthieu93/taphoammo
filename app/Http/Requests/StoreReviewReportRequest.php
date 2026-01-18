<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreReviewReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Bất kỳ user nào cũng có thể báo cáo
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'reason' => [
                'required',
                Rule::in(['spam', 'fake', 'offensive', 'irrelevant', 'other'])
            ],
            'description' => 'required_if:reason,other|nullable|string|min:20|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'Vui lòng chọn lý do báo cáo',
            'reason.in' => 'Lý do báo cáo không hợp lệ',
            
            'description.required_if' => 'Vui lòng mô tả chi tiết khi chọn lý do "Khác"',
            'description.min' => 'Mô tả phải có ít nhất 20 ký tự',
            'description.max' => 'Mô tả không được quá 500 ký tự',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'reason' => 'lý do báo cáo',
            'description' => 'mô tả chi tiết',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Kiểm tra user đã báo cáo review này chưa
            $reviewId = $this->route('reviewId');
            $userId = auth()->id();
            
            $existingReport = \App\Models\ReviewReport::where('review_id', $reviewId)
                ->where('reporter_id', $userId)
                ->exists();
            
            if ($existingReport) {
                $validator->errors()->add('review', 'Bạn đã báo cáo đánh giá này rồi');
            }
        });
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
}