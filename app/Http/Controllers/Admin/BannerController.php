<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use function Sentry\captureException;

class BannerController extends Controller
{
    const BANNER_TYPES = [
        'main' => 'Banner chính (Slider)',
        'thumb' => 'Banner phụ (Thumbnail)',
    ];

    public function index()
    {
        $bannersMain = Banner::where('type', 'main')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $bannersThumb = Banner::where('type', 'thumb')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $bannerTypes = self::BANNER_TYPES;
        
        return view('admin.banner.index', compact('bannersMain', 'bannersThumb', 'bannerTypes'));
    }
    public function updateSort(Request $request, $id)
    {
        try {
            $banner = Banner::findOrFail($id);
            $banner->sort_order = $request->sort_order;
            $banner->save();

            // Clear cache
            \Cache::forget('banners_main');
            \Cache::forget('banners_thumb');

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thứ tự thành công'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'link' => 'nullable|url|max:500',
            'type' => 'required|in:main,thumb',
        ], [
            'title.required' => 'Tiêu đề không được để trống',
            'image.required' => 'Vui lòng chọn ảnh banner',
            'image.image' => 'File phải là ảnh',
            'image.mimes' => 'Ảnh phải có định dạng: jpeg, jpg, png, gif, webp',
            'image.max' => 'Ảnh không được vượt quá 2MB',
            'link.url' => 'Link không hợp lệ',
            'type.required' => 'Vui lòng chọn loại banner',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Upload image
            $imagePath = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $imagePath = $file->storeAs('banners', $filename, 'public');
            }

            // Get max sort_order
            $maxSortOrder = Banner::max('sort_order') ?? 0;

            Banner::create([
                'title' => $request->title,
                'image' => $imagePath,
                'link' => $request->link,
                'type' => $request->type,
                'sort_order' => $maxSortOrder + 1,
                'is_active' => 1,
            ]);

            // Clear cache
            \Cache::forget('banners_main');
            \Cache::forget('banners_thumb');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Thêm banner thành công!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded file if error
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            
            \Log::error('Error creating banner: ' . $e->getMessage());
            
            if (function_exists('captureException')) {
                captureException($e);
            }

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại!'
            ], 500);
        }
    }

    public function edit($id)
    {
        try {
            $banner = Banner::findOrFail($id);
            return response()->json([
                'success' => true,
                'banner' => $banner
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy banner'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'link' => 'nullable|url|max:500',
            'type' => 'required|in:main,thumb',
            'sort_order' => 'required|integer|min:0',
        ], [
            'title.required' => 'Tiêu đề không được để trống',
            'link.url' => 'Link không hợp lệ',
            'type.required' => 'Vui lòng chọn loại banner',
            'sort_order.required' => 'Thứ tự không được để trống',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $banner = Banner::findOrFail($id);

            $banner->update([
                'title' => $request->title,
                'link' => $request->link,
                'type' => $request->type,
                'sort_order' => $request->sort_order,
            ]);

            // Clear cache
            \Cache::forget('banners_main');
            \Cache::forget('banners_thumb');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật banner thành công!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating banner: ' . $e->getMessage());
            
            if (function_exists('captureException')) {
                captureException($e);
            }

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại!'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $banner = Banner::findOrFail($id);
            
            // Delete image file
            if ($banner->image && Storage::disk('public')->exists($banner->image)) {
                Storage::disk('public')->delete($banner->image);
            }

            // Clear cache
            \Cache::forget('banners_main');
            \Cache::forget('banners_thumb');
            
            $banner->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa banner thành công!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error deleting banner: ' . $e->getMessage());
            
            if (function_exists('captureException')) {
                captureException($e);
            }

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại!'
            ], 500);
        }
    }

    public function toggleStatus($id)
    {
        try {
            $banner = Banner::findOrFail($id);
            $banner->is_active = !$banner->is_active;
            $banner->save();

            // Clear cache
            \Cache::forget('banners_main');
            \Cache::forget('banners_thumb');

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công',
                'is_active' => $banner->is_active,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra',
            ], 500);
        }
    }
    public function batchUpdateSort(Request $request)
{
    try {
        DB::beginTransaction();
        
        foreach ($request->updates as $update) {
            Banner::where('id', $update['id'])
                ->update(['sort_order' => $update['sort_order']]);
        }
        
        // Clear cache
        \Cache::forget('banners_main');
        \Cache::forget('banners_thumb');
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật thứ tự'
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra'
        ], 500);
    }
}
}