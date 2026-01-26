<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SyncAllRatings extends Command
{
    protected $signature = 'ratings:sync-all';
    protected $description = 'Sync all ratings (shops + products)';

    public function handle()
    {
        $this->info('🚀 Starting sync all ratings...');
        $this->newLine();
        
        // Sync shops
        $this->call('shops:sync-ratings');
        
        $this->newLine();
        
        // Sync products
        $this->call('products:sync-ratings');
        
        $this->newLine();
        $this->info('🎉 All ratings synced!');
    }
}