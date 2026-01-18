<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Hiển thị sản phẩm theo category
     */
    public function show($alias)
    {
        // Tìm category theo alias
        $category = Category::where('alias', $alias)->firstOrFail();

        // TODO: Lấy products theo category (khi có bảng products)
        // $products = Product::where('category_id', $category->id)->paginate(20);

        return view('user.category.show', compact('category'));
    }
}