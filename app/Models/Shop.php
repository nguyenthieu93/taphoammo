<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Shop extends Model
{
    use HasFactory;

    // Trạng thái
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_BANNED = -1;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'logo',
        'contact',
        'status',
        'settings',
        'canceled_at',
        'rating_avg',
        'rating_count', 
        'rating_breakdown',
    ];
    protected $appends = [
        'status_text',
        'status_html',
        'href',
        'contact_html',
    ];

    protected $casts = [
        'status' => 'integer',
        'settings' => 'array',
        'contact' => 'array',
        'canceled_at' => 'datetime',
        'rating_avg' => 'decimal:2',
        'rating_count' => 'integer',
        'rating_breakdown' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function walletSeller(): HasOne
    {
        return $this->hasOne(WalletSeller::class, 'shop_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getHrefAttribute(): string
    {
        $url = '';
        
        // Admin: Xem trong admin panel
        if (auth()->guard('admin')->check()) {
            $url = route('admin.shop.detail', ['id' => $this->id]);
        }
        // Seller (chủ shop): Xem dashboard của shop mình
        elseif (auth()->check() && auth()->user()->role === 'seller' && auth()->id() === $this->user_id) {
            $url = route('user.shop.dashboard');
        }
        // Buyer/Guest/Seller khác: Xem shop public page
        else {
            $url = route('user.detail-shop', ['slug' => $this->slug]);
        }
        
        return "<a href='{$url}'>{$this->name}</a>";
    }
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function isBanned(): bool
    {
        return $this->status === self::STATUS_BANNED;
    }

    public function getStatusTextAttribute(): string
    {
        if ($this->isActive()) {
            return 'Hoạt động';
        }
        if ($this->isInactive()) {
            return 'Chưa kích hoạt';
        }
        if ($this->isBanned()) {
            return 'Bị khóa';
        }

        return '';
    }

    public function getStatusHtmlAttribute(): string
    {
        if ($this->isActive()) {
            return '<span class="badge bg-green">' . __('general.status-active') . '</span>';
        }
        if ($this->isInactive()) {
            return '<span class="badge bg-yellow">' . __('general.status-inactive') . '</span>';
        }
        if ($this->isBanned()) {
            return '<span class="badge bg-red">' . __('general.status-banned') . '</span>';
        }

        return '';
    }

    public function getContactHtmlAttribute()
    {
        if (empty($this->contact) || !is_array($this->contact)) {
            return '<span class="text-muted">Chưa có thông tin liên hệ</span>';
        }
        
        $html = '<div class="d-flex gap-2 flex-wrap">';
        
        foreach ($this->contact as $item) {
            $type = $item['type'] ?? '';
            $value = $item['value'] ?? '';
            
            if (empty($value)) {
                continue;
            }
            
            switch ($type) {
                case 'facebook':
                    $html .= '
                    <a href="' . e($value) . '" target="_blank" class="btn btn-sm btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3"/>
                        </svg>
                        Facebook
                    </a>';
                    break;
                    
                case 'telegram':
                    $html .= '
                    <a href="' . e($value) . '" target="_blank" class="btn btn-sm btn-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4"/>
                        </svg>
                        Telegram
                    </a>';
                    break;
                    
                case 'zalo':
                    $html .= '
                    <a href="' . e($value) . '" target="_blank" class="btn btn-sm btn-blue">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 20l1.3 -3.9c-2.324 -3.437 -1.426 -7.872 2.1 -10.374c3.526 -2.501 8.59 -2.296 11.845 .48c3.255 2.777 3.695 7.266 1.029 10.501c-2.666 3.235 -7.615 4.215 -11.574 2.293l-4.7 1"/>
                            <path d="M8 13c.5 -1 2.5 -1.5 4 -1.5"/>
                        </svg>
                        Zalo
                    </a>';
                    break;
                    
                case 'phone':
                    $html .= '
                    <a href="tel:' . e($value) . '" class="btn btn-sm btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                        </svg>
                        ' . e($value) . '
                    </a>';
                    break;
                    
                case 'email':
                    $html .= '
                    <a href="mailto:' . e($value) . '" class="btn btn-sm btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/>
                            <path d="M3 7l9 6l9 -6"/>
                        </svg>
                        ' . e($value) . '
                    </a>';
                    break;
                    
                case 'website':
                    $html .= '
                    <a href="' . e($value) . '" target="_blank" class="btn btn-sm btn-dark">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                            <path d="M3.6 9h16.8"/>
                            <path d="M3.6 15h16.8"/>
                            <path d="M11.5 3a17 17 0 0 0 0 18"/>
                            <path d="M12.5 3a17 17 0 0 1 0 18"/>
                        </svg>
                        Website
                    </a>';
                    break;
                    
                default:
                    $html .= '
                    <a href="' . e($value) . '" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5"/>
                            <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5"/>
                        </svg>
                        ' . ucfirst($type) . '
                    </a>';
                    break;
            }
        }
        
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Relationship với reviews
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Lấy rating trung bình của shop
     */
    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Lấy tổng số reviews của shop
     */
    public function totalReviews()
    {
        return $this->reviews()->count();
    }

    /**
     * Lấy reviews mới nhất
     */
    public function latestReviews($limit = 5)
    {
        return $this->reviews()
            ->with('user:id,name,avatar')
            ->latest()
            ->limit($limit)
            ->get();
    }
    /**
 * Lấy phân bổ rating (1-5 sao)
 */
public function ratingBreakdown()
{
    return $this->rating_breakdown ?? [
        '5' => 0, '4' => 0, '3' => 0, '2' => 0, '1' => 0
    ];
}

/**
 * Lấy phần trăm rating
 */
    public function ratingPercentage()
    {
        if ($this->rating_count === 0) {
            return ['5' => 0, '4' => 0, '3' => 0, '2' => 0, '1' => 0];
        }

        $breakdown = $this->ratingBreakdown();
        
        return [
            '5' => round(($breakdown['5'] / $this->rating_count) * 100, 1),
            '4' => round(($breakdown['4'] / $this->rating_count) * 100, 1),
            '3' => round(($breakdown['3'] / $this->rating_count) * 100, 1),
            '2' => round(($breakdown['2'] / $this->rating_count) * 100, 1),
            '1' => round(($breakdown['1'] / $this->rating_count) * 100, 1),
        ];
    }



}