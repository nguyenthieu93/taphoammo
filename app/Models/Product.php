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
    ];

    protected $appends = [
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class, 'shop_id');
    }
    
    /**
     * Relationship với reviews
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Lấy rating trung bình
     */
    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Lấy tổng số reviews
     */
    public function totalReviews()
    {
        return $this->reviews()->count();
    }

    /**
     * Lấy phân bổ rating (1-5 sao)
     */
    public function ratingBreakdown()
    {
        $reviews = $this->reviews;
        
        return [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];
    }

}