<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            $table->foreignId('wallet_seller_id')->constrained()->onDelete('cascade');
            
            $table->decimal('amount', 15, 2); // Số tiền rút
            $table->decimal('fee', 15, 2); // Phí rút
            $table->decimal('amount_received', 15, 2); // Số tiền thực nhận
            
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_account_name')->nullable();
            
            $table->tinyInteger('status')->default(0); // 0: pending, 1: approved, -1: rejected
            $table->text('note')->nullable();
            $table->text('admin_note')->nullable();
            
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('admins')->onDelete('set null');
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['shop_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_withdrawals');
    }
};