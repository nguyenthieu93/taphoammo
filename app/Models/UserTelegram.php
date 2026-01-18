<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTelegram extends Model
{
    protected $fillable = [
        'site_id',
        'user_id',
        'telegram_chat_id',
        'telegram_name',
        'telegram_username',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
