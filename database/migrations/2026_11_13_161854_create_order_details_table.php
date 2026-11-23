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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
               ->constrained('orders')->onDelete('cascade');
            
            $table->foreignId('category_id')
               ->constrained('categories')->onDelete('cascade');
            $table->foreignId('product_id')
               ->constrained('products')->onDelete('cascade');
            $table->foreignId('brand_id')
               ->constrained('brands')->onDelete('cascade');   
            $table->foreignId('brand_size_id')
               ->constrained('brand_sizes')->onDelete('cascade');
            $table->foreignId('color_id')
               ->constrained('colors')->onDelete('cascade');
            $table->foreignId('gender_id')
               ->constrained('genders')->onDelete('cascade');      



            $table->string('product_sku');
            $table->string('category_name');
            $table->string('product_name');
            $table->string('brand_name');
            $table->string('brand_size_name');
            $table->string('color_name');
            $table->string('gender');

            $table->decimal('quantity', 12, 2)->default(0);
            $table->decimal('buying_price', 12, 2)->default(0);
            $table->decimal('gst', 10, 2)->default(0);
            $table->decimal('discount_percentage', 10, 2)->default(0);
            $table->decimal('mrp', 12, 2)->default(0);
            $table->decimal('selling_price', 12, 2)->default(0);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
