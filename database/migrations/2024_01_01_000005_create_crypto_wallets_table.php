<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crypto_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('currency');
            $table->string('network');
            $table->string('address');
            $table->uuid('uuid')->unique();
            $table->decimal('total_deposit', 20, 8)->default(0);
            $table->decimal('total_deposit_usd', 20, 2)->default(0);
            
            $table->index('user_id');
            $table->index('currency');
            $table->index('uuid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crypto_wallets');
    }
};
