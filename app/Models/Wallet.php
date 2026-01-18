<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'total_deposit'
    ];

    protected $appends = [
        'balance_formatted',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getBalanceFormattedAttribute()
    {
        return number_format($this->balance, 0, ',', '.').'₫';
    }
}
