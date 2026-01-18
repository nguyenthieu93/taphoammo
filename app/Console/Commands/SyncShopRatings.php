<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Shop;
use App\Models\Review;

class SyncShopRatings extends Command
{
    protected $signature = 'shops:sync-ratings';
    protected $description = 'Sync rating cache for all shops';

    public function handle()
    {
        $this->info('Syncing shop ratings...');
        
        $bar = $this->output->createProgressBar(Shop::count());

        Shop::chunk(100, function ($shops) use ($bar) {
            foreach ($shops as $shop) {
                $stats = Review::where('shop_id', $shop->id)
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
                
                $shop->rating_avg = round($stats->avg_rating ?? 0, 2);
                $shop->rating_count = $stats->total_count ?? 0;
                $shop->rating_breakdown = [
                    '5' => $stats->rating_5 ?? 0,
                    '4' => $stats->rating_4 ?? 0,
                    '3' => $stats->rating_3 ?? 0,
                    '2' => $stats->rating_2 ?? 0,
                    '1' => $stats->rating_1 ?? 0,
                ];
                $shop->save();
                
                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info('✅ Done!');
    }
}