<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use function Sentry\captureException;

class CategoryController extends Controller
{
    // Định nghĩa const cho type categories
    const TYPE_CATEGORIES = [
        'gaming' => 'Gaming',
        'social' => 'Social Media',
        'email' => 'Email',
        'streaming' => 'Streaming',
        'software' => 'Software',
        'buy-card' => 'Buy Card',
        'seller-card' => 'Seller Card',
    ];

    public function index()
    {
        $categories = Category::orderBy('created_at', 'desc')
            ->paginate(20);
        
        $typeCategories = self::TYPE_CATEGORIES;
        
        return view('admin.category.index', compact('categories', 'typeCategories'));
    }

    public function create()
    {
        $typeCategories = self::TYPE_CATEGORIES;
        return view('admin.category.create', compact('typeCategories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', array_keys(self::TYPE_CATEGORIES)),
            'alias' => 'required|string|max:255|unique:categories,alias|regex:/^[a-z0-9-]+$/',
        ], [
            'name.required' => 'Tên danh mục không được để trống',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự',
            'type.required' => 'Vui lòng chọn loại danh mục',
            'type.in' => 'Loại danh mục không hợp lệ',
            'alias.required' => 'Alias không được để trống',
            'alias.unique' => 'Alias này đã tồn tại',
            'alias.regex' => 'Alias chỉ được chứa chữ thường, số và dấu gạch ngang',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            Category::create([
                'name' => $request->name,
                'alias' => Str::slug($request->alias),
                'type' => $request->type,
            ]);

            // Clear cache
            \Cache::forget("categories_{$request->type}");

            DB::commit();

            CommonHelper::flashSuccess('Thêm danh mục thành công!');
            return redirect()->route('admin.category.index');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating category: ' . $e->getMessage());
            
            if (function_exists('captureException')) {
                captureException($e);
            }

            CommonHelper::flashError('Có lỗi xảy ra. Vui lòng thử lại!');
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $typeCategories = self::TYPE_CATEGORIES;
        
        return view('admin.category.edit', compact('category', 'typeCategories'));
    }

    public function update(Request $request, $id) 
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', array_keys(self::TYPE_CATEGORIES)),
            'alias' => 'required|string|max:255|unique:categories,alias,' . $id . '|regex:/^[a-z0-9-]+$/',
        ], [
            'name.required' => 'Tên danh mục không được để trống',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự',
            'type.required' => 'Vui lòng chọn loại danh mục',
            'type.in' => 'Loại danh mục không hợp lệ',
            'alias.required' => 'Alias không được để trống',
            'alias.unique' => 'Alias này đã tồn tại',
            'alias.regex' => 'Alias chỉ được chứa chữ thường, số và dấu gạch ngang',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $category = Category::findOrFail($id);
            
            $category->update([
                'name' => $request->name,
                'alias' => Str::slug($request->alias),
                'type' => $request->type,
            ]);

            // Clear cache
            \Cache::forget("categories_{$request->type}");
            \Cache::forget("categories_{$category->getOriginal('type')}");

            DB::commit();

            CommonHelper::flashSuccess('Cập nhật danh mục thành công!');
            return redirect()->route('admin.category.index');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating category: ' . $e->getMessage());
            
            if (function_exists('captureException')) {
                captureException($e);
            }

            CommonHelper::flashError('Có lỗi xảy ra. Vui lòng thử lại!');
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $category = Category::findOrFail($id);
            
            // Kiểm tra xem có sản phẩm nào đang dùng category này không
            if ($category->products()->count() > 0) {
                CommonHelper::flashError('Không thể xóa danh mục này vì đang có sản phẩm sử dụng!');
                return redirect()->back();
            }

            // Clear cache
            \Cache::forget("categories_{$category->type}");
            
            $category->delete();

            DB::commit();

            CommonHelper::flashSuccess('Đã xóa danh mục thành công!');
            return redirect()->route('admin.category.index');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error deleting category: ' . $e->getMessage());
            
            if (function_exists('captureException')) {
                captureException($e);
            }

            CommonHelper::flashError('Có lỗi xảy ra. Vui lòng thử lại!');
            return redirect()->back();
        }
    }
}