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
        Schema::create('customer_order_addresses', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number')->nullable();
            $table->string('alt_phone_number')->nullable();
            $table->string('map')->nullable();
            $table->string('city');
            $table->string('district')->nullable();
            $table->string('pin');
            $table->text('landmark')->nullable();
            $table->text('addressline_1')->nullable();
            $table->text('addressline_2')->nullable();
            $table->string('state')->nullable();
            $table->text('instruction')->nullable();
            $table->enum('address_type', ['H', 'W'])->comment('H->home, W->work')->default('H');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_order_addresses');
    }
};
