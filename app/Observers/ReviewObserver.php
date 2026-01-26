<?php

namespace App\Observers;

use App\Models\Review;
use App\Models\Shop;
use App\Models\Product;

class ReviewObserver
{
    /**
     * Handle the Review "created" event.
     */
    public function created(Review $review)
    {
        $this->updateShopRating($review->shop_id);
        $this->updateProductRating($review);
    }

    /**
     * Handle the Review "updated" event.
     */
    public function updated(Review $review)
    {
        $this->updateShopRating($review->shop_id);
        $this->updateProductRating($review);
        
        // Nếu đổi shop (trường hợp hiếm)
        if ($review->isDirty('shop_id')) {
            $this->updateShopRating($review->getOriginal('shop_id'));
        }
    }

    /**
     * Handle the Review "deleted" event.
     */
    public function deleted(Review $review)
    {
        $this->updateShopRating($review->shop_id);
        $this->updateProductRating($review);
    }

    /**
     * Update shop rating statistics
     */
    private function updateShopRating($shopId)
    {
        if (!$shopId) return;
        
        $stats = Review::where('shop_id', $shopId)
            ->selectRaw('
                AVG(rating) as avg_rating,
                COUNT(*) as total_count,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as rating_5,
                SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as rating_4,
                SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as rating_3,
                SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as rating_2,
                SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as rating_1
            ')
            ->first();

        Shop::where('id', $shopId)->update([
            'rating_avg' => round($stats->avg_rating ?? 0, 2),
            'rating_count' => $stats->total_count ?? 0,
            'rating_breakdown' => [
                '5' => (int)($stats->rating_5 ?? 0),
                '4' => (int)($stats->rating_4 ?? 0),
                '3' => (int)($stats->rating_3 ?? 0),
                '2' => (int)($stats->rating_2 ?? 0),
                '1' => (int)($stats->rating_1 ?? 0),
            ],
        ]);
    }

    /**
     * Update product rating statistics
     */
    private function updateProductRating(Review $review)
    {
        // Lấy product từ order
        $product = $review->order?->product;
        
        if (!$product) return;
        
        $stats = Review::whereHas('order', function($q) use ($product) {
                $q->where('product_id', $product->id);
            })
            ->selectRaw('
                AVG(rating) as avg_rating,
                COUNT(*) as total_count
            ')
            ->first();

        $product->update([
            'reviews_count' => $stats->total_count ?? 0,
            'reviews_avg_rating' => round($stats->avg_rating ?? 0, 2),
        ]);
    }
}