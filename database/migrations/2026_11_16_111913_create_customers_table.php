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
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('phone_number')->nullable();
            $table->string('alt_phone_number')->nullable();
            $table->string('picture')->nullable();
            $table->string('city');
            $table->string('district')->nullable();
            $table->string('pin');
            $table->text('landmark')->nullable();
            $table->text('addressline_1');
            $table->text('addressline_2');
            $table->string('state')->nullable();
            $table->text('instruction')->nullable();
            $table->enum('address_type', ['H', 'W'])->comment('H->home, W->work')->default('H');
            $table->enum('is_default', [0,1])->comment('1->Yes')->default(0);
            $table->enum('block_address', [0,1])->comment('1->Yes')->default(0);
            $table->index(['user_id','phone_number', 'pin', 'city']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
