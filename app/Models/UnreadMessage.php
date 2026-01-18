<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnreadMessage extends Model
{
    protected $fillable = [
        'user_id',
        'message_id',
        'participant_id',
        'conversation_id',
    ];
}
