<?php

namespace App\Models;

use App\Enums\OrderServiceEnum;
use App\Enums\OrderStatusEnum;
use App\Enums\TransactionTypeEnum;
use App\Events\WalletTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;  // ✅ Thêm dòng này
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'shop_id',
        'image',
        'content',
        'category_id',
        'category_name',
        'name',
        'delivery_type',
        'price',
        'stock',
        'sold',
        'warranty',
        'reviews_count',   
        'reviews_avg_rating',
    ];

    protected $appends = [
        'name_label',
        'buyer_href',
        'seller_href',
        'status_text',
        'quantity_formatted',
        'price_formatted',
        'amount_formatted',
        'status_color',
        'created_at_formatted',
        'updated_at_formatted',
        'scan_at_formatted',
    ];

    // ==================== RELATIONSHIPS ====================
    
    /**
     * User sở hữu product (seller)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Shop của product
     */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class, 'shop_id');
    }

    /**
     * Category của product
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Orders của product
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Product Items (tài khoản chưa bán)
     */
    public function productItems(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }
    
    public function getNameLabelAttribute(): string
    {
        return $this->name;
    }

    public function getHrefAttribute(): string
    {
        if (auth()->guard('admin')->check()) {
            return "<a href='" . route('admin.products.show', $this->id) . "'>{$this->name}</a>";
        }
        
        return "<a href='" . route('user.product', $this->id) . "'>{$this->name}</a>";
    }

    /**
     * Reviews qua orders (hasManyThrough)
     * Product -> Orders -> Reviews
     */
    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            Review::class,      // Model đích
            Order::class,       // Model trung gian
            'product_id',       // Foreign key trên orders table
            'order_id',         // Foreign key trên reviews table  
            'id',               // Local key trên products table
            'id'                // Local key trên orders table
        );
    }

    // ==================== REVIEW HELPERS ====================

    /**
     * Lấy rating trung bình
     * @return float
     */
    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Lấy tổng số reviews
     * @return int
     */
    public function totalReviews(): int
    {
        return $this->reviews()->count();
    }

    /**
     * Lấy phân bổ rating (1-5 sao)
     * @return array
     */
    public function ratingBreakdown(): array
    {
        $breakdown = $this->reviews()
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray();

        // Đảm bảo có đủ 5 level (1-5 sao)
        return [
            5 => $breakdown[5] ?? 0,
            4 => $breakdown[4] ?? 0,
            3 => $breakdown[3] ?? 0,
            2 => $breakdown[2] ?? 0,
            1 => $breakdown[1] ?? 0,
        ];
    }

    /**
     * Lấy % rating theo số sao
     * @param int $star
     * @return float
     */
    public function ratingPercentage(int $star): float
    {
        $total = $this->totalReviews();
        if ($total === 0) return 0;

        $count = $this->reviews()->where('rating', $star)->count();
        return round(($count / $total) * 100, 1);
    }

    // ==================== SCOPES ====================

    /**
     * Scope products có stock > 0
     */
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Scope products theo category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope products theo shop
     */
    public function scopeByShop($query, $shopId)
    {
        return $query->where('shop_id', $shopId);
    }

    // ==================== ATTRIBUTES ====================

    /**
     * Buyer href (nếu cần)
     */
    public function getBuyerHrefAttribute(): string
    {
        return route('user.product', $this->id);
    }

    /**
     * Seller href (nếu cần)
     */
    public function getSellerHrefAttribute(): string
    {
        return route('user.detail-shop', $this->shop_id);
    }

    /**
     * Status text
     */
    public function getStatusTextAttribute(): string
    {
        return $this->stock > 0 ? 'Còn hàng' : 'Hết hàng';
    }

    /**
     * Quantity formatted
     */
    public function getQuantityFormattedAttribute(): string
    {
        return number_format($this->stock ?? 0);
    }

    /**
     * Price formatted
     */
    public function getPriceFormattedAttribute(): string
    {
        return number_format($this->price, 0, ',', '.') . 'đ';
    }

    /**
     * Amount formatted (nếu cần)
     */
    public function getAmountFormattedAttribute(): string
    {
        return number_format($this->price * ($this->stock ?? 0), 0, ',', '.') . 'đ';
    }

    /**
     * Status color
     */
    public function getStatusColorAttribute(): string
    {
        return $this->stock > 0 ? 'success' : 'danger';
    }

    /**
     * Created at formatted
     */
    public function getCreatedAtFormattedAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('d/m/Y H:i:s') : 'N/A';
    }

    /**
     * Updated at formatted
     */
    public function getUpdatedAtFormattedAttribute(): string
    {
        return $this->updated_at ? $this->updated_at->format('d/m/Y H:i:s') : 'N/A';
    }

    /**
     * Scan at formatted (nếu có field scan_at)
     */
    public function getScanAtFormattedAttribute(): ?string
    {
        return isset($this->scan_at) ? Carbon::parse($this->scan_at)->format('d/m/Y H:i:s') : null;
    }

    // ==================== HELPER METHODS ====================

    /**
     * Kiểm tra product còn hàng không
     */
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Kiểm tra có đủ stock không
     */
    public function hasEnoughStock(int $quantity): bool
    {
        return $this->stock >= $quantity;
    }

    /**
     * Giảm stock
     */
    public function decreaseStock(int $quantity): bool
    {
        if (!$this->hasEnoughStock($quantity)) {
            return false;
        }

        $this->stock -= $quantity;
        $this->sold += $quantity;
        $this->save();

        return true;
    }

    /**
     * Tăng stock (khi hoàn trả)
     */
    public function increaseStock(int $quantity): void
    {
        $this->stock += $quantity;
        $this->sold = max(0, $this->sold - $quantity);
        $this->save();
    }

    /**
     * Lấy thumbnail URL
     */
    public function getImageUrlAttribute(): string
    {
        return $this->image 
            ? asset('storage/' . $this->image) 
            : 'https://via.placeholder.com/300x200';
    }

    /**
     * Kiểm tra product có reviews không
     */
    public function hasReviews(): bool
    {
        return $this->reviews()->exists();
    }

    /**
     * Lấy latest reviews
     */
    public function latestReviews(int $limit = 5)
    {
        return $this->reviews()
            ->with('reviewer')
            ->latest()
            ->limit($limit)
            ->get();
    }
}