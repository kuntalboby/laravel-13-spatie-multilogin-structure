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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('randomid')->unique();
            $table->string('order_number')->unique();
            $table->string('invoice_number')->unique();
            $table->timestamp('order_date');
            $table->foreignId('customer_id')->comment('Its a user id')->constrained('users')->onDelete('cascade');
            $table->foreignId('order_placed_by_id')->comment('for Inventory , who placed order')->nullable()
            ->constrained('users')->onDelete('cascade');
            $table->decimal('extra_gst', 10, 2)->default(0);
            $table->decimal('discount_percentage', 10, 2)->default(0);
            $table->decimal('delivery_charges', 10, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->text('comment')->nullable();
            $table->enum('is_deleted', [0, 1])->default(0)->comment('1->Deleted');
            $table->index(['order_number','invoice_number','order_date','customer_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
