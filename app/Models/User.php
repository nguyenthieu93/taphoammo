<?php

namespace App\Models;

use App\Helpers\CommonHelper;
use App\Notifications\GeneralNotification;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\HasApiTokens;
use function React\Promise\all;
use Illuminate\Support\Facades\Crypt;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public static int $STATUS_ACTIVE = 1;

    public static int $STATUS_INACTIVE = 0;

    public static int $STATUS_BANNED = -1;

    public static array $statuses = [
        1 => 'Hoạt động',
        0 => 'Chưa kích hoạt',
        -1 => 'Bị khóa',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role',
        'name',
        'email',
        'password',
        'provider_user_id',
        'provider_name',
        'secret_code',
        'avatar',
        'status',
        'reset_password_token',
        'reset_password_token_expired_at',
        'options',
        'last_activity',
        'uuid'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'deposit_code',
        'status_text',
        'status_html',
        'href',
        'timezone',
        'name_with_label',
        'last_activity_human',
        'is_online_html'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'options' => 'array',
            'last_activity' => 'datetime'
        ];
    }

    public function getDepositCodeAttribute(): string
    {
        return 'MMO' . $this->id;
    }
    public function shop(): HasOne
    {
        return $this->hasOne(Shop::class, 'user_id');
    }
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'user_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class, 'user_id');
    }

    public function telegram(): HasOne
    {
        return $this->hasOne(UserTelegram::class, 'user_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }

    public function bank(): HasOne
    {
        return $this->hasOne(Bank::class, 'user_id');
    }
    

    public function cryptoWallets(): HasMany
    {
        return $this->hasMany(CryptoWallet::class, 'user_id');
    }

    public function getAvatarAttribute($value): string
    {
        return $value ? str_replace('http://', 'https://', $value) : 'https://ui-avatars.com/api/?name=' . $this->name;
    }

    public function getNameWithLabelAttribute(): string
    {
        return $this->name;
    }

    public function getStatusTextAttribute(): string
    {
        if ($this->status == self::$STATUS_ACTIVE) {
            return 'Hoạt động';
        }
        if ($this->status == self::$STATUS_INACTIVE) {
            return 'Chưa kích hoạt';
        }
        if ($this->status == self::$STATUS_BANNED) {
            return 'Bị khóa';
        }

        return '';
    }

    public function getStatusHtmlAttribute(): string
    {
        if ($this->status == self::$STATUS_ACTIVE) {
            return '<span class="badge bg-green">' . __('general.status-active') . '</span>';
        }
        if ($this->status == self::$STATUS_INACTIVE) {
            return '<span class="badge bg-yellow">' . __('general.status-inactive') . '</span>';
        }
        if ($this->status == self::$STATUS_BANNED) {
            return '<span class="badge bg-red">' . __('general.status-banned') . '</span>';
        }

        return '';
    }

    public function getHrefAttribute(): string
    {
        // Admin: Xem full thông tin member
        if (auth()->guard('admin')->check()) {
            return "<a href='" . route('admin.members.show', ['id' => $this->id]) . "'>{$this->name}</a>";
        }

        // Seller: Xem trang đánh giá buyer
        // Chỉ hiển thị link nếu user hiện tại là seller
        if (auth()->check() && auth()->user()->role === 'seller') {
            return "<a href='" . route('user.review', ['id' => $this->id]) . "'>{$this->name}</a>";
        }

        // Buyer/Guest: Chỉ hiển thị tên, không có link
        return $this->name;
    }

    public function initOptions($options = []): void
    {
        $this->options = [
            'completed_tour' => false,
            'timezone' => 'Asia/Ho_Chi_Minh',
            'lang' => app()->getLocale(),
            ...$options
        ];
        $this->save();
    }

    public function updateOptions($options): void
    {
        $this->options = array_merge($this->options, $options);
        $this->save();
    }

    public function getTimezoneAttribute(): string
    {
        try {
            return $this->options['timezone'] ?? config('app.timezone');
        } catch (\Throwable $e) {
            return config('app.timezone');
        }
    }

    public function isOnline(): bool
    {
        return Cache::has('user-online-' . $this->id);
    }

    public function getLastActivityHumanAttribute(): string
    {
        return $this->last_activity ? $this->last_activity->diffForHumans() : '';
    }

    public function getIsOnlineHtmlAttribute(): string
    {
        return $this->isOnline() ? '<span class="badge bg-green">Online</span>' : '<span class="badge bg-gray">Offline</span>';
    }

    static function getGuest(): array|User|\LaravelIdea\Helper\App\Models\_IH_User_C|null
    {
        return User::whereId(1)->first();
    }

    static function currentUser(): Admin|User|\LaravelIdea\Helper\App\Models\_IH_User_C|array|\Illuminate\Contracts\Auth\Authenticatable|null
    {
        return auth()->check() ? auth()->user() : self::getGuest();
    }

    /**
     * Reviews mà user đã viết
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Reviews nhận được (nếu là shop owner)
     */
    public function receivedReviews()
    {
        return $this->hasManyThrough(
            Review::class,
            Shop::class,
            'user_id', // Foreign key on shops table
            'shop_id', // Foreign key on reviews table
            'id',      // Local key on users table
            'id'       // Local key on shops table
        );
    }

    /**
     * Rating trung bình của user (nếu là shop owner)
     */
    public function averageRating()
    {
        return $this->receivedReviews()->avg('rating') ?? 0;
    }

        /**
     * Tự động mã hóa khi set secret_code
     */
    public function setSecretCodeAttribute($value)
    {
        $this->attributes['secret_code'] = $value ? Crypt::encryptString($value) : null;
    }

    /**
     * Tự động giải mã khi get secret_code
     */
    public function getSecretCodeAttribute($value)
    {
        if (!$value) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            \Log::error('Failed to decrypt secret_code for user ' . $this->id);
            return null;
        }
    }
}
