<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        // Main banners
        Banner::create([
            'title' => 'Khuyến mãi lớn',
            'image' => 'https://blog.coccoc.com/wp-content/uploads/2020/12/Cong-bo-hop-tac-VTV-Digital-Coc-Coc_Blog.jpg',
            'link' => '/products',
            'type' => 'main',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Sản phẩm mới',
            'image' => 'https://blog.coccoc.com/wp-content/uploads/2021/03/NON123_NULL_Blog_Thumbnail_900x500_Sf.625x500.png',
            'link' => '/products?filter=new',
            'type' => 'main',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Flash Sale',
            'image' => 'https://blog.coccoc.com/wp-content/uploads/2019/11/luot-web-chat-coc-coc.png',
            'link' => '/flash-sale',
            'type' => 'main',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Thumb banners
        Banner::create([
            'title' => 'Promo 1',
            'image' => 'https://blog.coccoc.com/wp-content/uploads/2020/03/Coc-Coc-Love-video-thumbnail-scaled-1536x864.jpg',
            'link' => '/category/tiktok',
            'type' => 'thumb',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Promo 2',
            'image' => 'https://blog.coccoc.com/wp-content/uploads/2020/08/CAM032-01_Telco_Blog_Thumbnail_900x500_Sf.625x500-1536x854.png',
            'link' => '/category/facebook',
            'type' => 'thumb',
            'sort_order' => 2,
            'is_active' => true,
        ]);
    }
}