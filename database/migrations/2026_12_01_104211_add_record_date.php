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
        Schema::table('master_stock_trackers', function (Blueprint $table) {
            //
            $table->foreignId('product_id')->after('id')->constrained('products')->onDelete('cascade');  
            $table->date('record_date')->after('product_price_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_stock_trackers', function (Blueprint $table) {
            //
        });
    }
};
