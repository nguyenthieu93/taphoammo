<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'alias',
        'type',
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
}