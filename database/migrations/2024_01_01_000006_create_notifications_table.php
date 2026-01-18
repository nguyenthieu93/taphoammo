<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('type');
            $table->morphs('notifiable'); // Đã tự động tạo index rồi
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            
            // Không cần thêm index cho notifiable nữa vì morphs() đã tạo sẵn
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
