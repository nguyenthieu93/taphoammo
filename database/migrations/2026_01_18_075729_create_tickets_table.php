<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->enum('category', [
                'general_question',      // Câu hỏi chung
                'technical_issue',       // Vấn đề kỹ thuật
                'payment',               // Thanh toán
                'product_service',       // Sản phẩm dịch vụ
                'complaint'              // Khiếu nại
            ]);
            $table->text('content');
            $table->json('attachments_file')->nullable(); // Lưu mảng đường dẫn file
            $table->enum('status', [
                'pending',    // Đang chờ trả lời
                'completed',  // Đã trả lời
                'cancel'      // Đã đóng
            ])->default('pending');
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('status');
            $table->index('category');
            $table->index('created_at');
            
            // Foreign key (nếu có bảng users)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};