<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductItem extends Model
{
    protected $fillable = [
        'shop_id',
        'product_id',
        'buyer_id',
        'order_id',
        'content',
    ];
    protected $casts = [
        'content' => 'encrypted',
    ];
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
