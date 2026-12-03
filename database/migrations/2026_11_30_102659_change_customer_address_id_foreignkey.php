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
        Schema::table('orders', function (Blueprint $table) {
            // 1. Drop the foreign key constraint first
            $table->dropForeign(['customer_address_id']);
            
            // 2. Now safely drop the column
            $table->dropColumn('customer_address_id');
             $table->foreignId('customer_order_address_id')->constrained('customer_order_addresses')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_address_id')->constrained();
        });
    }
};
