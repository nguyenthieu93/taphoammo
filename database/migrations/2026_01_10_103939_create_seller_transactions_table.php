<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('shop_id')->index();
            
            // Liên kết với đơn hàng hoặc khiếu nại (nếu có)
            $table->string('reference_id')->nullable()->comment('ID đơn hàng hoặc mã rút tiền');
            
            // Phân loại giao dịch
            $table->string('transaction_type')->comment('in: bán hàng, out: rút tiền, refund: hoàn tiền khách, penalty: phạt');
            
            // Số tiền: sử dụng decimal để tránh sai số
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('fee', 15, 2)->default(0)->comment('Phí giao dịch nếu có');
            
            // Đối soát số dư (Quan trọng nhất)
            $table->decimal('balance_before', 15, 2)->default(0);
            $table->decimal('balance_after', 15, 2)->default(0);
            
            $table->string('status')->default('pending')->comment('pending, success, failed, cancelled');
            $table->unsignedBigInteger('approver_id')->nullable()->comment('ID admin duyệt');
            
            $table->text('note')->nullable();
            $table->string('ip_address', 45)->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_transactions');
    }
};