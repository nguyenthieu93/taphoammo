<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function category(Request $request, $alias)
    {
        // Tìm category theo alias
        $category = Category::where('alias', $alias)->firstOrFail();
        
        // Query products với reviews
        $query = Product::where('category_id', $category->id);
            //->withAvg('reviews', 'rating')      // ✅ Thêm: Lấy rating trung bình
            //->withCount('reviews');             // ✅ Thêm: Đếm số lượng reviews
        
        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%");
        }
        
        // Sắp xếp
        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'best_rating':                              // ✅ Thêm: Sắp xếp theo đánh giá cao nhất
                $query->orderByDesc('reviews_avg_rating')
                      ->orderByDesc('reviews_count');        // Nếu cùng rating thì ưu tiên nhiều đánh giá hơn
                break;
            case 'most_sold':                                // ✅ Thêm: Sắp xếp theo bán chạy nhất
                $query->orderByDesc('sold');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $products = $query->paginate(20)->withQueryString(); // withQueryString để giữ các param khi phân trang
        
        return view('user.product.index', compact('category', 'products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // Tăng view count (nếu có column views)
        // $product->increment('views');
        
        // Lấy sản phẩm liên quan (cùng category)
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('stock', '>', 0)
            ->latest()
            ->limit(4)
            ->get();
        
        return view('user.product.show', compact('product', 'relatedProducts'));
    }

        /**
     * Hiển thị chi tiết shop
     */
    public function detailShop(Request $request, $slug)
    {
        // Tìm shop theo slug
        $shop = Shop::where('slug', $slug)
            ->where('status', Shop::STATUS_ACTIVE)
            ->firstOrFail();
        
        // Query products của shop
        $query = Product::where('shop_id', $shop->id); // hoặc product status của bạn
        
        // Tìm kiếm sản phẩm trong shop
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%");
        }
        
        // Sắp xếp
        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'best_selling':
                $query->orderBy('sold', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $products = $query->paginate(12)->withQueryString();
        
        // Lấy reviews mới nhất
        $latestReviews = $shop->reviews()
            ->with(['reviewer:id,name,avatar', 'product:id,name,image'])
            ->latest()
            ->limit(10)
            ->get();
        
        return view('user.product.detail-shop', compact('shop', 'products', 'latestReviews'));
    }
}