<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Kiểm tra user có quyền review order này không
        $order = \App\Models\Order::find($this->route('orderId'));
        
        if (!$order) {
            return false;
        }

        $userId = auth()->id();
        return $order->buyer_id == $userId || $order->seller_id == $userId;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000|min:10',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            
            // Sub ratings - chỉ áp dụng khi buyer đánh giá seller
            'product_quality_rating' => 'nullable|integer|min:1|max:5',
            'communication_rating' => 'nullable|integer|min:1|max:5',
            'delivery_speed_rating' => 'nullable|integer|min:1|max:5',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'rating.required' => 'Vui lòng chọn số sao đánh giá',
            'rating.integer' => 'Đánh giá phải là số nguyên',
            'rating.min' => 'Đánh giá tối thiểu là 1 sao',
            'rating.max' => 'Đánh giá tối đa là 5 sao',
            
            'comment.max' => 'Nhận xét không được quá 1000 ký tự',
            'comment.min' => 'Nhận xét phải có ít nhất 10 ký tự',
            
            'images.array' => 'Hình ảnh phải là một mảng',
            'images.max' => 'Tối đa 5 hình ảnh',
            'images.*.image' => 'File phải là hình ảnh',
            'images.*.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, webp',
            'images.*.max' => 'Kích thước hình ảnh tối đa 2MB',
            
            'product_quality_rating.integer' => 'Đánh giá chất lượng sản phẩm phải là số nguyên',
            'product_quality_rating.min' => 'Đánh giá chất lượng sản phẩm tối thiểu là 1 sao',
            'product_quality_rating.max' => 'Đánh giá chất lượng sản phẩm tối đa là 5 sao',
            
            'communication_rating.integer' => 'Đánh giá giao tiếp phải là số nguyên',
            'communication_rating.min' => 'Đánh giá giao tiếp tối thiểu là 1 sao',
            'communication_rating.max' => 'Đánh giá giao tiếp tối đa là 5 sao',
            
            'delivery_speed_rating.integer' => 'Đánh giá tốc độ giao hàng phải là số nguyên',
            'delivery_speed_rating.min' => 'Đánh giá tốc độ giao hàng tối thiểu là 1 sao',
            'delivery_speed_rating.max' => 'Đánh giá tốc độ giao hàng tối đa là 5 sao',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'rating' => 'đánh giá',
            'comment' => 'nhận xét',
            'images' => 'hình ảnh',
            'product_quality_rating' => 'đánh giá chất lượng sản phẩm',
            'communication_rating' => 'đánh giá giao tiếp',
            'delivery_speed_rating' => 'đánh giá tốc độ giao hàng',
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
                'message' => 'Bạn không có quyền đánh giá đơn hàng này'
            ], 403)
        );
    }
}