<?php

namespace App\Models;

use App\Enums\SellerTransactionTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerTransaction extends Model
{
    use HasFactory;

    // Tên bảng (nếu bạn đặt đúng chuẩn số nhiều thì không cần, nhưng khai báo cho chắc chắn)
    protected $table = 'seller_transactions';
    // Định nghĩa loại giao dịch
    const TYPE_INCOME = 'income';           // Tiền vào (Bán hàng)
    const TYPE_WITHDRAW = 'withdraw';         // Tiền ra (Rút tiền)
    const TYPE_REFUND = 'refund';   // Tiền ra (Hoàn tiền khách)
    const TYPE_PENALTY = 'penalty'; // Tiền ra (Bị phạt)


    public static int $STATUS_PENDING = 0;

    public static int $STATUS_SUCCESS = 1;

    public static int $STATUS_CANCEL = 2;

    // Các trường được phép nạp dữ liệu hàng loạt (Mass Assignment)
    protected $fillable = [
        'user_id',
        'shop_id',
        'transaction_hash',
        'transaction_type',
        'amount',
        'fee',
        'status',
        'approver_id',
        'note',
    ];

    protected $appends = [
        'status_text',
        'status_color',
        'transaction_type_text',
        'amount_formatted',
        'amount_text',
        'color_transaction_type',
        'group_transaction_type',
    ];

    // Ép kiểu dữ liệu (Cực kỳ quan trọng cho tiền tệ)
    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'created_at' => 'datetime',
        'transaction_type' => SellerTransactionTypeEnum::class,
    ];

    /**
     * Liên kết với User (Người bán)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Liên kết với Admin (Người duyệt)
     */
    public function approver()
    {
        return $this->belongsTo(Admin::class, 'approver_id');
    }

    public function getStatusTextAttribute(): string
    {
        return match ((int)$this->status) {
            self::$STATUS_PENDING => __('general.status-pending'),
            self::$STATUS_SUCCESS => __('general.status-success'),
            self::$STATUS_CANCEL => __('general.status-cancel'),
            default => 'Unknown',
        };
    }

    public function getTransactionTypeTextAttribute(): string
    {
        return SellerTransactionTypeEnum::getDescription($this->transaction_type);
    }

    public function getStatusColorAttribute(): string
    {
        return match ((int)$this->status) {
            self::$STATUS_PENDING => 'primary',
            self::$STATUS_SUCCESS => 'success',
            self::$STATUS_CANCEL => 'danger',
            default => 'Unknown',
        };
    }

    public function getAmountFormattedAttribute(): string
    {
        return number_format($this->amount, 0, ',', '.') . 'đ';
    }

    public function getAmountTextAttribute(): string
    {
        $group = SellerTransactionTypeEnum::getGroup($this->transaction_type);
        $prefix = match ($group) {
            'income' => '+',
            'expense' => '-',
            default => '',
        };
        return $prefix . number_format($this->amount, 0, ',', '.') . 'đ';
    }

    public function getColorTransactionTypeAttribute(): string
    {
        $group = SellerTransactionTypeEnum::getGroup($this->transaction_type);
        return match ($group) {
            'income' => 'green',
            'expense' => 'red',
            default => '',
        };
    }

    public function getGroupTransactionTypeAttribute(): string
    {
        return SellerTransactionTypeEnum::getGroup($this->transaction_type);
    }

    /**
     * Scope để lọc nhanh các giao dịch tiền vào
     */
    public function scopeMoneyIn($query)
    {
        return $query->where('transaction_type', self::TYPE_INCOME);
    }

    /**
     * Scope để lọc nhanh các giao dịch tiền ra
     */
    public function scopeMoneyOut($query)
    {
        return $query->whereIn('transaction_type', [
            self::TYPE_WITHDRAW, 
            self::TYPE_REFUND, 
            self::TYPE_PENALTY]);
    }
    public static function getPendingWithdrawCount()
    {
        $count = self::where('transaction_type', self::TYPE_WITHDRAW)
                    ->where('status', self::$STATUS_PENDING)
                    ->count();

        return $count;
    }
}