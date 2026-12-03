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
            $table->decimal('selling_price', 10, 2)->comment('per stock selling price')
            ->default(0)->after('opening_stock_quantity');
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
