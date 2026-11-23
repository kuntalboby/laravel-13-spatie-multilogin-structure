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
            //
            $table->foreignId('coupon_id')->nullable()->after('delivery_charges')->constrained('coupons')->onDelete('cascade');
            $table->string('coupon_name')->after('coupon_id')->nullable();
            $table->decimal('coupon_deducted_amount')->after('coupon_name')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
