<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('reviews_count')->default(0)->after('sold');
            $table->decimal('reviews_avg_rating', 3, 2)->default(0)->after('reviews_count');
            $table->index('reviews_avg_rating'); // Để sort nhanh
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['reviews_avg_rating']);
            $table->dropColumn(['reviews_count', 'reviews_avg_rating']);
        });
    }
};