<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('production_id')->constrained('products')->onDelete('cascade');
            $table->decimal('price', 20, 2);
            $table->integer('amount');
            $table->string('status')->default('pending');
            $table->timestamp('created_at');
            $table->timestamp('completed_at')->nullable();
            
            $table->index('buyer_id');
            $table->index('seller_id');
            $table->index('production_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
