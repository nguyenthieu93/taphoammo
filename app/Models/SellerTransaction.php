<?php

namespace App\Models;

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

    // Định nghĩa trạng thái
    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAIL = 'fail';
    const STATUS_CANCEL = 'cancel';

    // Các trường được phép nạp dữ liệu hàng loạt (Mass Assignment)
    protected $fillable = [
        'user_id',
        'shop_id',
        'reference_id',
        'transaction_type',
        'amount',
        'fee',
        'balance_before',
        'balance_after',
        'status',
        'approver_id',
        'note',
        'ip_address'
    ];

    // Ép kiểu dữ liệu (Cực kỳ quan trọng cho tiền tệ)
    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'created_at' => 'datetime',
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
                    ->where('status', self::STATUS_PENDING)
                    ->count();

        return $count;
    }
}