<?php

namespace App\Models;

use App\Enums\TransactionTypeEnum;
use Illuminate\Database\Eloquent\Model;
use function Laravel\Prompts\select;

class Transaction extends Model
{
    public static int $STATUS_PENDING = 0;

    public static int $STATUS_SUCCESS = 1;

    public static int $STATUS_CANCEL = 2;

    protected $fillable = [
        'user_id',
        'transaction_hash',
        'transaction_type',
        'amount',
        'note',
        'status',
        'extra'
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

    public function casts(): array
    {
        return [
            'transaction_type' => TransactionTypeEnum::class,
            'extra' => 'array'
        ];
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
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
        return TransactionTypeEnum::getDescription($this->transaction_type);
    }

    public function getStatusColorAttribute(): string
    {
        return match ((int)$this->status) {
            self::$STATUS_PENDING => 'warning',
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
        $group = TransactionTypeEnum::getGroup($this->transaction_type);
        $prefix = match ($group) {
            'income' => '+',
            'expense' => '-',
            default => '',
        };
        return $prefix . number_format($this->amount, 0, ',', '.') . 'đ';
    }

    public function getColorTransactionTypeAttribute(): string
    {
        $group = TransactionTypeEnum::getGroup($this->transaction_type);
        return match ($group) {
            'income' => 'green',
            'expense' => 'red',
            default => '',
        };
    }

    public function getGroupTransactionTypeAttribute(): string
    {
        return TransactionTypeEnum::getGroup($this->transaction_type);
    }

    public function transactionAffiliate(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(AffiliateTransaction::class, 'transaction_wallet_id');
    }
}
