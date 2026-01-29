<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreProductRequest;
use App\Http\Requests\Seller\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductItem;
use App\Models\Shop;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // Lấy shop của seller hiện tại
        $shop = Auth::user()->shop;
        
        if (!$shop) {
            return redirect()->route('user.create-shop.index')
                ->with('error', 'Vui lòng tạo shop trước khi quản lý sản phẩm');
        }

        // Lấy danh sách sản phẩm của shop với phân trang
        $products = Product::where('shop_id', $shop->id)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('seller.products.index', compact('products', 'shop'));
    }

    public function create()
    {
        // Lấy shop của seller
        $shop = Auth::user()->shop;
        
        if (!$shop) {
            return redirect()->route('user.create-shop.index')
                ->with('error', 'Vui lòng tạo shop trước khi thêm sản phẩm');
        }

        // Lấy danh sách categories
        $categories = Category::select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();

        return view('seller.products.add', compact('categories', 'shop'));
    }

    public function store(StoreProductRequest $request)
    {
        //dd($request->all());
        $imagePath = null;
        try {
            DB::beginTransaction();

            $shop = Auth::user()->shop;
            
            if (!$shop) {
                return redirect()->route('user.create-shop.index')
                    ->with('error', 'Không tìm thấy shop');
            }

            // Xử lý upload ảnh
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            // Tạo sản phẩm mới
            $product = Product::create([
                'user_id' => Auth::user()->id,
                'shop_id' => $shop->id,
                'name' => $request->name,
                'image' => $imagePath,
                'content' => $request->content,
                'category_id' => $request->category_id,
                'category_name' => $request->category_name,
                'delivery_type' => $request->delivery_type,
                'price' => $request->price,
                'stock' => $request->stock ?? 0,
                'sold' => 0,
                'reviews_count' => 0,
                'reviews_avg_rating' => 0.00,
                'warranty' => $request->warranty,
            ]);

            DB::commit();

            return redirect()->route('user.seller.product')
                ->with('success', 'Thêm sản phẩm thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            // Xóa ảnh đã upload nếu có lỗi xảy ra
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            Log::error('Error creating product: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Có lỗi xảy ra khi thêm sản phẩm. Vui lòng thử lại.');
        }
    }

    // Method mới: Cập nhật nhanh giá và tồn kho qua Ajax
    public function quickUpdate(Request $request, $id)
    {
        try {
            $shop = Auth::user()->shop;
            
            $product = Product::where('shop_id', $shop->id)->findOrFail($id);

            $validated = $request->validate([
                'field' => 'required|in:price,stock',
                'value' => 'required|numeric|min:0',
            ]);

            if ($validated['field'] === 'price') {
                $product->price = $validated['value'];
            } elseif ($validated['field'] === 'stock') {
                $product->stock = (int)$validated['value'];
            }

            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thành công!',
                'data' => [
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'formatted_price' => number_format($product->price, 0, ',', '.')
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Quick update error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật!'
            ], 422);
        }
    }

    public function edit($id)
    {
        $shop = Auth::user()->shop;
        
        $product = Product::where('shop_id', $shop->id)
            ->findOrFail($id);

        $categories = Category::select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();

        return view('seller.products.edit', compact('product', 'categories', 'shop'));
    }

    public function update(UpdateProductRequest $request, $id)
    {
        try {
            DB::beginTransaction();
    
            $shop = Auth::user()->shop;
            
            if (!$shop) {
                return redirect()->route('user.create-shop.index')
                    ->with('error', 'Không tìm thấy shop');
            }
    
            // Tìm sản phẩm
            $product = Product::where('id', $id)
                ->where('shop_id', $shop->id)
                ->firstOrFail();
    
            // Xử lý upload ảnh mới (nếu có)
            $imagePath = $product->image; // Giữ ảnh cũ
            if ($request->hasFile('image')) {
                // Xóa ảnh cũ nếu có
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                
                // Upload ảnh mới
                $imagePath = $request->file('image')->store('products', 'public');
            }
    
            // Cập nhật sản phẩm
            $product->update([
                'name' => $request->name,
                'image' => $imagePath,
                'content' => $request->content,
                'category_id' => $request->category_id,
                'category_name' => $request->category_name,
                'delivery_type' => $request->delivery_type,
                'price' => $request->price,
                'stock' => $request->stock ?? 0,
                'warranty' => $request->warranty,
            ]);
    
            DB::commit();
    
            return redirect()->route('user.seller.product')
                ->with('success', 'Cập nhật sản phẩm thành công!');
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating product: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật sản phẩm. Vui lòng thử lại.');
        }
    }

    // public function destroy($id)
    // {
    //     try {
    //         $shop = Auth::user()->shop;
    //         $product = Product::where('shop_id', $shop->id)->findOrFail($id);

    //         // Xóa ảnh nếu có
    //         if ($product->image) {
    //             Storage::disk('public')->delete($product->image);
    //         }

    //         $product->delete();

    //         return redirect()->route('user.seller.product')
    //             ->with('success', 'Xóa sản phẩm thành công!');

    //     } catch (\Exception $e) {
    //         Log::error('Error deleting product: ' . $e->getMessage());
            
    //         return back()->with('error', 'Có lỗi xảy ra khi xóa sản phẩm.');
    //     }
    // }

    public function destroy($id)
    {
        try {
            $shop = Auth::user()->shop;
            $product = Product::where('shop_id', $shop->id)->findOrFail($id);
    
            // ✅ Xóa tất cả ProductItem liên quan trước
            ProductItem::where('product_id', $product->id)->delete();
    
            // Xóa ảnh sản phẩm nếu có
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
    
            // Xóa product
            $product->delete();
    
            // Kiểm tra nếu là Ajax request
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Xóa sản phẩm thành công!'
                ]);
            }
    
            // Fallback cho form submit thông thường
            return redirect()->route('user.seller.product')
                ->with('success', 'Xóa sản phẩm thành công!');
    
        } catch (\Exception $e) {
            Log::error('Error deleting product: ' . $e->getMessage());
            
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi xóa sản phẩm.'
                ], 500);
            }
            
            return back()->with('error', 'Có lỗi xảy ra khi xóa sản phẩm.');
        }
    }


    public function addItems(Request $request, $productId)
    {
        $request->validate([
            'items' => 'nullable|string',
            'item_file' => 'nullable|file|mimes:txt,csv|max:5120',
            'shop_id' => 'required|exists:shops,id' // ✅ Validate shop_id
        ]);
    
        $items = [];
    
        // Xử lý nhập thủ công
        if ($request->filled('items')) {
            $items = explode("\n", $request->items);
            $items = array_filter(array_map('trim', $items));
        }
        
        // Xử lý upload file txt/csv
        if ($request->hasFile('item_file')) {
            $file = $request->file('item_file');
            $content = file_get_contents($file->getRealPath());
            $items = explode("\n", $content);
            $items = array_filter(array_map('trim', $items));
        }
    
        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'Không có dữ liệu để thêm!'
            ], 400);
        }
    
        $inserted = 0;
        foreach ($items as $item) {
            if (!empty($item)) {
                ProductItem::create([
                    'product_id' => $productId,
                    'shop_id' => $request->shop_id, // ✅ Lấy từ request
                    'content' => $item,
                    'status' => 'available',
                ]);
                $inserted++;
            }
        }
    
        return response()->json([
            'success' => true,
            'message' => "Đã thêm thành công {$inserted} items!"
        ]);
    }
}