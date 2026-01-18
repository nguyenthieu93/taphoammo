<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_sellers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            
            // Số dư hiện tại (sau khi trừ phí)
            $table->decimal('balance', 15, 2)->default(0);
            
            // Tổng doanh thu 
            $table->decimal('total_revenue', 15, 2)->default(0);
            
            // Tổng đã rút
            $table->decimal('total_withdraw', 15, 2)->default(0);
            
            $table->timestamps();
            
            // Constraints
            $table->unique('shop_id'); // 1 shop = 1 wallet
            
            // Indexes
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_sellers');
    }
};