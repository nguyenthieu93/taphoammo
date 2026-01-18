<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_rating_summary', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            
            // Thống kê khi là seller (được buyer đánh giá)
            $table->decimal('seller_avg_rating', 3, 2)->default(0);
            $table->integer('seller_total_reviews')->default(0);
            $table->integer('seller_5star')->default(0);
            $table->integer('seller_4star')->default(0);
            $table->integer('seller_3star')->default(0);
            $table->integer('seller_2star')->default(0);
            $table->integer('seller_1star')->default(0);
            
            // Chi tiết đánh giá seller
            $table->decimal('seller_product_quality_avg', 3, 2)->default(0);
            $table->decimal('seller_communication_avg', 3, 2)->default(0);
            $table->decimal('seller_delivery_speed_avg', 3, 2)->default(0);
            
            // Thống kê khi là buyer (được seller đánh giá)
            $table->decimal('buyer_avg_rating', 3, 2)->default(0);
            $table->integer('buyer_total_reviews')->default(0);
            
            $table->timestamps();
            
            $table->index(['seller_avg_rating', 'seller_total_reviews']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_rating_summary');
    }
};