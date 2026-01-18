<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_type');
            $table->string('transaction_hash')->nullable();
            $table->decimal('amount', 20, 2);
            $table->text('note')->nullable();
            $table->string('status')->default('pending');
            
            $table->index('transaction_type');
            $table->index('transaction_hash');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
