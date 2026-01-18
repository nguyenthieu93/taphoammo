<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_sellers', function (Blueprint $table) {
            $table->string('pin', 6)->nullable()->after('shop_id');
        });
    }

    public function down(): void
    {
        Schema::table('wallet_sellers', function (Blueprint $table) {
            $table->dropColumn('pin');
        });
    }
};