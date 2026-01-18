<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use App\Models\ProductItem;
use Illuminate\Support\Str;

class ProductItemSeeder extends Seeder
{
    public function run(): void
    {
        // Product 1: TikTok 10k Follow - 50 items
        for ($i = 1; $i <= 50; $i++) {
            ProductItem::create([
                'product_id' => 1,
                'shop_id' => 1,
                'content' => $this->generateTikTokAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 2: TikTok 50k Follow - 30 items
        for ($i = 1; $i <= 30; $i++) {
            ProductItem::create([
                'product_id' => 2,
                'shop_id' => 1,
                'content' => $this->generateTikTokAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 3: TikTok 100k Follow - 15 items
        for ($i = 1; $i <= 15; $i++) {
            ProductItem::create([
                'product_id' => 3,
                'shop_id' => 1,
                'content' => $this->generateTikTokAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 4: TikTok 500k Follow VIP - 5 items
        for ($i = 1; $i <= 5; $i++) {
            ProductItem::create([
                'product_id' => 4,
                'shop_id' => 1,
                'content' => $this->generateTikTokAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 5: Facebook cá nhân - 100 items
        for ($i = 1; $i <= 100; $i++) {
            ProductItem::create([
                'product_id' => 5,
                'shop_id' => 1,
                'content' => $this->generateFacebookAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 6: Facebook 5000 bạn - 60 items
        for ($i = 1; $i <= 60; $i++) {
            ProductItem::create([
                'product_id' => 6,
                'shop_id' => 1,
                'content' => $this->generateFacebookAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 7: Facebook clone - 200 items
        for ($i = 1; $i <= 200; $i++) {
            ProductItem::create([
                'product_id' => 7,
                'shop_id' => 1,
                'content' => $this->generateFacebookAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 8: Facebook BM - 35 items
        for ($i = 1; $i <= 35; $i++) {
            ProductItem::create([
                'product_id' => 8,
                'shop_id' => 1,
                'content' => $this->generateFacebookBMAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 9: TikTok mới tạo - 150 items
        for ($i = 1; $i <= 150; $i++) {
            ProductItem::create([
                'product_id' => 9,
                'shop_id' => 1,
                'content' => $this->generateTikTokAccount(),
                'buyer_id' => null,
            ]);
        }
        
        // Product 10: Facebook Page verified - 3 items
        for ($i = 1; $i <= 3; $i++) {
            ProductItem::create([
                'product_id' => 10,
                'shop_id' => 1,
                'content' => $this->generateFacebookPageAccount(),
                'buyer_id' => null,
            ]);
        }
    }
    
    private function generateTikTokAccount(): string
    {
        $uuid = Str::uuid();
        $password = 'Pass' . rand(1000, 9999) . '@';
        $email = 'tiktok' . rand(10000, 99999) . '@gmail.com';
        $phone = '0' . rand(300000000, 999999999);
        $token = Str::random(64);
        
        return "{$uuid}|{$password}|{$email}|{$phone}|{$token}";
    }
    
    private function generateFacebookAccount(): string
    {
        $uuid = Str::uuid();
        $password = 'Fb' . rand(1000, 9999) . '@abc';
        $email = 'facebook' . rand(10000, 99999) . '@gmail.com';
        $phone = '0' . rand(300000000, 999999999);
        $cookie = 'c_user=' . rand(100000000000, 999999999999) . '; xs=' . Str::random(40);
        $token = 'EAAA' . Str::random(200);
        
        return "{$uuid}|{$password}|{$email}|{$phone}|{$cookie}|{$token}";
    }
    
    private function generateFacebookBMAccount(): string
    {
        $uuid = Str::uuid();
        $password = 'BM' . rand(1000, 9999) . '@secure';
        $email = 'fbbm' . rand(10000, 99999) . '@gmail.com';
        $phone = '0' . rand(300000000, 999999999);
        $bmId = 'BM-' . rand(1000000000, 9999999999);
        $cookie = 'c_user=' . rand(100000000000, 999999999999) . '; xs=' . Str::random(40);
        $token = 'EAAA' . Str::random(200);
        
        return "{$uuid}|{$password}|{$email}|{$phone}|{$bmId}|{$cookie}|{$token}";
    }
    
    private function generateFacebookPageAccount(): string
    {
        $uuid = Str::uuid();
        $password = 'Page' . rand(1000, 9999) . '@VIP';
        $email = 'fbpage' . rand(10000, 99999) . '@gmail.com';
        $phone = '0' . rand(300000000, 999999999);
        $pageId = 'PAGE-' . rand(1000000000, 9999999999);
        $pageName = 'Verified Page ' . rand(100, 999);
        $cookie = 'c_user=' . rand(100000000000, 999999999999) . '; xs=' . Str::random(40);
        $token = 'EAAA' . Str::random(200);
        
        return "{$uuid}|{$password}|{$email}|{$phone}|{$pageId}|{$pageName}|{$cookie}|{$token}";
    }
}