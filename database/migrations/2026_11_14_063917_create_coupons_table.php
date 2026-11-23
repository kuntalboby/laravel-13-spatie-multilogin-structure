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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('randomid')->unique();
            $table->string('coupon_code')->unique();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->foreignId('created_by')->comment('Who Created')->constrained('users')->onDelete('cascade');
            $table->dateTime('starts_from');
            $table->dateTime('ends_at');
            $table->decimal('minimum_bill',12,2)->nullable();
            $table->enum('discount_type', ['P', 'A'])->comment('P->Percentage of billing amount,A->Amount');
            $table->decimal('deduction_value', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
