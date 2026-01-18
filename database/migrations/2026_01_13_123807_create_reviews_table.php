<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            
            // Relationships
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade'); // Buyer đánh giá product
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('reviewee_id')->constrained('users')->onDelete('cascade');
            $table->enum('reviewer_type', ['buyer', 'seller']);
            
            // Rating
            $table->tinyInteger('rating')->unsigned();
            $table->text('comment')->nullable();
            $table->json('images')->nullable();
            
            // Sub ratings - chỉ cho buyer đánh giá product
            $table->tinyInteger('product_quality_rating')->unsigned()->nullable();
            $table->tinyInteger('match_description_rating')->unsigned()->nullable(); // Đúng mô tả
            $table->tinyInteger('value_for_money_rating')->unsigned()->nullable(); // Đáng đồng tiền
            
            // Seller service ratings - đánh giá dịch vụ của seller
            $table->tinyInteger('seller_service_rating')->unsigned()->nullable();
            $table->tinyInteger('delivery_speed_rating')->unsigned()->nullable();
            
            // Metadata
            $table->boolean('is_verified')->default(true);
            $table->timestamps();
            
            // Indexes
            $table->index(['reviewee_id', 'reviewer_type']);
            $table->index(['product_id', 'is_verified']); // Index cho product
            $table->index('order_id');
            $table->index('created_at');
            
            // Unique constraints
            // Buyer chỉ đánh giá 1 product trong 1 order 1 lần
            $table->unique(['order_id', 'product_id', 'reviewer_type']);
        });

        // Check constraints
        DB::statement('ALTER TABLE reviews ADD CONSTRAINT check_rating CHECK (rating >= 1 AND rating <= 5)');
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};