<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->foreignId('id_category')->constrained('categories')->onDelete('cascade');
            $table->string('delivery_type');
            $table->decimal('price', 20, 2);
            $table->integer('stock')->default(0);
            $table->string('warranty')->nullable();
            $table->timestamp('account_created_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('id_category');
            $table->index('delivery_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
