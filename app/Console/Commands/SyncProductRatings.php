<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Review;

class SyncProductRatings extends Command
{
    protected $signature = 'products:sync-ratings';
    protected $description = 'Sync rating cache for all products';

    public function handle()
    {
        $this->info('Syncing product ratings...');
        
        $bar = $this->output->createProgressBar(Product::count());

        Product::chunk(100, function ($products) use ($bar) {
            foreach ($products as $product) {
                $stats = Review::whereHas('order', function($q) use ($product) {
                        $q->where('product_id', $product->id);
                    })
                    ->selectRaw('
                        AVG(rating) as avg_rating,
                        COUNT(*) as total_count
                    ')
                    ->first();
                
                $product->reviews_count = $stats->total_count ?? 0;
                $product->reviews_avg_rating = round($stats->avg_rating ?? 0, 2);
                $product->save();
                
                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info('✅ Done!');
    }
}