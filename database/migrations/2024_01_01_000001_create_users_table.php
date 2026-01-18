<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('avatar')->nullable();
            $table->string('provider_user_id')->nullable();
            $table->string('provider_name')->nullable();
            $table->string('secret_code')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('status')->default('active');
            $table->json('options')->nullable();
            $table->timestamp('last_activity')->nullable();
            $table->timestamps();
            
            $table->index('email');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
