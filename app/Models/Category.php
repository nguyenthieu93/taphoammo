<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'alias',
        'type',
    ];

    protected $appends = [
        'name_label',
        'href'
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public static function getCategory($type = null)
    {
        $query = self::query();
        
        if ($type) {
            $query->byType($type);
        }
        
        return $query->get()->map(function ($category) {
            return [
                'key' => $category->id,
                'name' => $category->name,
            ];
        })->toArray();
    }

    // ✅ Thêm accessor
    public function getNameLabelAttribute(): string
    {
        return $this->name;
    }

    public function getHrefAttribute(): string
    {
        // Nếu admin thì hiển thị link, nếu không thì chỉ hiển thị tên
        if (auth()->guard('admin')->check()) {
            return "<a href='" . route('admin.categories.show', $this->id) . "'>{$this->name}</a>";
        }
        
        return $this->name;
    }
}