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
        Schema::create('master_stock_trackers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_price_id')->constrained('product_prices')->onDelete('cascade');
            $table->integer('opening_stock_quantity')->default(0);
            $table->integer('add_stock_quantity')->default(0);
            $table->integer('sold_stock_quantity')->default(0);
            $table->integer('damaged_stock_quantity')->default(0);
            $table->integer('closing_stock_quantity')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_stock_trackers');
    }
};
