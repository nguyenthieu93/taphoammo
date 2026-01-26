<?php

namespace App\Models;

use App\Enums\OrderServiceEnum;
use App\Enums\OrderStatusEnum;
use App\Enums\TransactionTypeEnum;
use App\Events\WalletTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use App\Services\OrderService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Order extends Model
{
    public static array $statuses = [
        'pending' => 'Đang chờ',
        'processing' => 'Đang xử lý',
        'completed' => 'Hoàn thành',
        'canceled' => 'Đã hủy',
        'refunded' => 'Đã hoàn tiền',
    ];

    protected $fillable = [
        'user_id',
        'seller_id',
        'shop_id',
        'category_id',
        'category_name',
        'product_id',
        'product_name',
        'quantity',
        'price',
        'amount',
        'status',
        'note',
        'scan_at',
        'expired_at',
    ];

    protected $appends = [
        'user_href',
        'seller_href',
        'status_text',
        'product_text',
        'quantity_formatted',
        'price_formatted',
        'amount_formatted',
        'status_color',
        'created_at_formatted',
        'updated_at_formatted',
        'scan_at_formatted',
    ];

    protected function casts()
    {
        return [
            'scan_at' => 'datetime',
            'expired_at' => 'datetime',
            'status' => OrderStatusEnum::class,
        ];
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function productItems()
    {
        return $this->hasMany(ProductItem::class, 'order_id');
    }
    
    public function buyer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
        
    public function getProductTextAttribute(): string 
    {
        return '<a href="' . route('user.product', ['id' => $this->product_id]) . '">' 
            . $this->product_name 
            . '</a>';
    }

    public function getStatusTextAttribute(): string
    {
        return OrderStatusEnum::getDescription($this->status);
    }

    public function scan()
    {
        
    }

    public function refund(): bool
    {
        

    }
    public function getUserHrefAttribute(): string
    {
        return $this->user->href ?? $this->user->name;
    }
    public function getSellerHrefAttribute(): string
    {
        // Lấy seller từ shop
        if (!$this->shop || !$this->shop->user) {
            return 'N/A';
        }
        
        return $this->shop->user->href;
    }

    public function getQuantityFormattedAttribute(): string
    {
        return number_format($this->quantity);
    }

    public function getPriceFormattedAttribute(): string
    {
        return number_format($this->price, 0, ',', '.') . 'đ';
    }
    public function getAmountFormattedAttribute(): string
    {
        return number_format($this->amount, 0, ',', '.') . 'đ';
    }

    public function getStatusColorAttribute(): string
    {
        return OrderStatusEnum::getColor($this->status);
    }

    public function getCreatedAtFormattedAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i:s');
    }

    public function getUpdatedAtFormattedAttribute(): string
    {
        return $this->updated_at->format('d/m/Y H:i:s');
    }


    public function getScanAtFormattedAttribute(): string|null
    {
        return $this->updated_at->format('d/m/Y H:i:s');
    }
    /**
     * Relationship với review
     * 1 order chỉ có 1 review từ buyer
     */
    // Relationship gốc: Trả về review của order (bất kể ai viết)
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    // Tạo thêm một thuộc tính phụ nếu bạn muốn kiểm tra nhanh cho user hiện tại
    public function userReview()
    {
        return $this->hasOne(Review::class)->where('reviewer_id', auth()->id());
    }
        

    /**
     * Kiểm tra đơn hàng đã được đánh giá chưa
     */
    public function hasReview()
    {
        return $this->review()->exists();
    }

    /**
     * Kiểm tra user hiện tại đã đánh giá chưa
     */
    public function hasReviewedBy($userId)
    {
        return $this->review()
            ->where('user_id', $userId)
            ->exists();
    }

    /**
     * Kiểm tra có thể đánh giá không
     */
    public function canReview()
    {
        return $this->status === \App\Enums\OrderStatusEnum::COMPLETED 
            && !$this->hasReview();
    }

    // Scope cho orders của shop
    public function scopeOfShop($query, $shopId)
    {
        return $query->where('shop_id', $shopId);
    }

    // Scope cho orders có khiếu nại
    public function scopeHasComplaints($query)
    {
        return $query->whereHas('tickets', function($q) {
            $q->where('status', 'pending');
        });
    }
}
