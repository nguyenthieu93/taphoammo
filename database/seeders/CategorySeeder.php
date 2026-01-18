<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Software
            ['name' => 'Tài khoản TikTok', 'alias' => 'account-tiktok', 'type' => 'software'],
            ['name' => 'Tài khoản Facebook', 'alias' => 'account-facebook', 'type' => 'software'],
            ['name' => 'Tài khoản Instagram', 'alias' => 'account-instagram', 'type' => 'software'],
            
            // Gaming
            ['name' => 'Liên Quân Mobile', 'alias' => 'lien-quan-mobile', 'type' => 'gaming'],
            ['name' => 'Free Fire', 'alias' => 'free-fire', 'type' => 'gaming'],
            ['name' => 'PUBG Mobile', 'alias' => 'pubg-mobile', 'type' => 'gaming'],
            
            // Social
            ['name' => 'Twitter/X', 'alias' => 'twitter-x', 'type' => 'social'],
            ['name' => 'LinkedIn', 'alias' => 'linkedin', 'type' => 'social'],
            
            // Email
            ['name' => 'Gmail', 'alias' => 'gmail', 'type' => 'email'],
            ['name' => 'Outlook', 'alias' => 'outlook', 'type' => 'email'],
            
            // Streaming
            ['name' => 'Netflix', 'alias' => 'netflix', 'type' => 'streaming'],
            ['name' => 'Spotify', 'alias' => 'spotify', 'type' => 'streaming'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}