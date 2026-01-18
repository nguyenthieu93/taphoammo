<?php

namespace App\Observers;

use App\Models\Review;
use App\Models\Shop;

class ReviewObserver
{
    public function created(Review $review)
    {
        $this->updateShopRating($review->shop_id);
    }

    public function updated(Review $review)
    {
        $this->updateShopRating($review->shop_id);
    }

    public function deleted(Review $review)
    {
        $this->updateShopRating($review->shop_id);
    }

    private function updateShopRating($shopId)
    {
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
                '5' => $stats->rating_5 ?? 0,
                '4' => $stats->rating_4 ?? 0,
                '3' => $stats->rating_3 ?? 0,
                '2' => $stats->rating_2 ?? 0,
                '1' => $stats->rating_1 ?? 0,
            ],
        ]);
    }
}