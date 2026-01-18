<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use function Sentry\captureException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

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

        $getCate = Category::orderBy('created_at', 'desc')->select('id', 'name', 'alias')->get();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        return view('admin.category.index', compact('getCate'));
    }


    public function addCategory(Request $request)
    {
        $type_category = self::TYPE_CATEGORIES;
        return view('admin.category.add-category', compact('type_category'));
    }

    public function storeCategory(Request $request)
    {
        // Validation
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
                'alias' => Str::slug($request->alias), // Tự động chuyển thành slug
                'type' => $request->type,
            ]);

            // Clear cache menu khi thêm category mới
            \Cache::forget("categories_{$request->type}");

            DB::commit();

            CommonHelper::flashSuccess('Thêm danh mục thành công!');
            return redirect()->route('admin.category.index'); // Redirect về danh sách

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

    public function editCategory(Request $request, $id)
    {
        //echo 'a'; die;
        $currentCate = Categorys::findOrFail($id);
        $getCate = Categorys::orderBy('created_at', 'desc')->where('id_parent', 0)->select('id', 'name')->get();

        return view('admin.blog.edit-category', compact('getCate','currentCate'));
    }

    public function updateCategory(Request $request, $id) 
    {
        // dd($request->all());die;
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:300',
            'title' => 'required',
            'alias' => 'required|max:255|unique:categorys,alias,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors())->withInput();
        }

        // xử lí image
        if($request->on_save_img == 1) {
            $uniqueId = now()->timestamp;
            $imageUrl = $request->input('image');
            $extension = pathinfo($imageUrl, PATHINFO_EXTENSION);
            $filename = $request->alias . '.'.strtolower($extension);
            $path_save = public_path('uploads/thumbnail/c');
            $path_image = $path_save.'/'.$filename;
            $end_image = '/uploads/thumbnail/c/'.$filename;
            if(!file_exists($path_save)) {
                mkdir($path_save, 0755, true);
            }
            $client = new Client(['timeout' => 120]);
            $response = $client->get($imageUrl);
            $imageContents = $response->getBody()->getContents();
            file_put_contents($path_image, $imageContents);
        } else {
            $end_image = $request->image;
        }
        // xử lý ảnh content
        if($request->save_img_post == 1) {
            $content = $request->input('content');
            $imageUrls = $this->extractImageUrls($content);
            $savedPaths = $this->saveImagesFromUrls($imageUrls);
                if($savedPaths) {
                    $newContent = str_replace($imageUrls, $savedPaths, $content);
                    $newContent = $this->regexContent($newContent, $request->name);
                } else {
                    $newContent = $request->content;
                }
        } else {
            $newContent = $request->content;
        }
        $data = [
            'name' => $request->name,
            'title' => $request->title ?? '',
            'heading' => $request->heading ?? '',
            'alias' => $request->alias ?? '',
            'description' => $request->description ?? '',
            'content' => $newContent,
            'image' => $end_image,
            'id_parent' => $request->id_parent,
            'type' => $request->type,
    'created_at' => DB::raw('created_at'),
        ];
        // dd($data);
        // die;
        try {
            DB::beginTransaction();
            $post = Categorys::where('id', $id)->update($data);
            DB::commit();
            return redirect()->back()->with('success', __('message.general.update-cate-success'));
        } catch (\Exception $e) {
            DB::rollBack();
            captureException($e);
            return redirect()->back()->withErrors(['email' => __('message.general.occurred-error')]);
        }
    }


    public function desCategory($id)
    {
        $category = Categorys::findOrFail($id);
        $image = public_path($category->image);
        if(file_exists($image))
        {
            unlink($image);
        }
        $getImageContent = $this->extractImageUrls($category->content);
        if($getImageContent) {
            $deleteFilesSuccess = $this->removeImagesFromUrls($getImageContent);
        }
            $category->delete();
        CommonHelper::flashSuccess('Đã xoá chuyên mục');
            return redirect()->route('admin.blog.index');

    }

}
