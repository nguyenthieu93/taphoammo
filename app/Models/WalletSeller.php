<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletSeller extends Model
{
    protected $fillable = [
        'user_id',
        'shop_id',
        'pin',
        'balance',
        'total_revenue',
        'total_withdraw',
        'total_commission',
    ];

    protected $appends = [
        'balance_formatted',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'total_revenue' => 'decimal:2',
        'total_withdraw' => 'decimal:2',
        'total_commission' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * Helpers
     */
    public function canWithdraw($amount)
    {
        $minimumDeposit = 200000; // Tiền ký quỹ
        $remainingBalance = $this->balance - $amount;
        
        return $remainingBalance >= $minimumDeposit;
    }

    public function getAvailableBalanceAttribute()
    {
        $minimumDeposit = 200000;
        return max(0, $this->balance - $minimumDeposit);
    }

    public function getBalanceFormattedAttribute()
    {
        return number_format($this->balance, 0, ',', '.').'₫';
    }
}