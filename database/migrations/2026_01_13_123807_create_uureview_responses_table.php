<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Seller trả lời
            $table->text('response');
            $table->timestamps();
            
            $table->index('review_id');
            
            // Mỗi review chỉ có 1 response từ seller
            $table->unique('review_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_responses');
    }
};