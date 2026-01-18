<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable()->comment('Tiêu đề banner');
            $table->string('image', 500)->comment('Đường dẫn ảnh');
            $table->string('link', 500)->nullable()->comment('Link khi click vào banner');
            $table->enum('type', ['main', 'thumb'])->default('main')->comment('Loại banner: main=slider chính, thumb=ảnh nhỏ bên cạnh');
            $table->integer('sort_order')->default(0)->comment('Thứ tự hiển thị');
            $table->boolean('is_active')->default(true)->comment('Trạng thái hiển thị');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};