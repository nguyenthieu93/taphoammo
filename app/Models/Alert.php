<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'site_id',
        'title',
        'content',
        'user_id',
        'is_active',
        'started_at',
        'ended_at',
        'is_pin',
    ];

    public $appends = [
        'created_at_formatted',
        'is_active_readable',
        'is_pin_readable',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'is_active' => 'boolean',
            'is_pin' => 'boolean',
        ];
    }

    public function getCreatedAtFormattedAttribute()
    {
        return Carbon::parse($this->created_at)->format('d/m/Y H:i:s');
    }

    public function getIsActiveReadableAttribute()
    {
        return $this->is_active ? 'Đang hiển thị' : 'Đã ẩn';
    }

    public function getIsPinReadableAttribute()
    {
        return $this->is_pin ? 'Đang ghim' : 'Không ghim';
    }
}
