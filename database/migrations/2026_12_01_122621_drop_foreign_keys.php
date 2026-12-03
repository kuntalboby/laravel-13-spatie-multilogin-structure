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
        Schema::table('order_details', function (Blueprint $table) {
            //
            $table->dropForeign(['category_id']);
            $table->dropForeign(['brand_id']);
            $table->dropForeign(['color_id']);
            $table->dropForeign(['brand_size_id']);
            $table->dropForeign(['gender_id']);

            // Now drop the columns (this CAN be an array)
            $table->dropColumn([
                'category_id',
                'brand_id',
                'color_id',
                'brand_size_id',
                'gender_id',
            ]);
            $table->foreignId('product_price_id')->nullable()->constrained('product_prices')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            //
        });
    }
};
