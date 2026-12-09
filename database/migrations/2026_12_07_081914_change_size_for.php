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
        Schema::table('brand_sizes', function (Blueprint $table) {
            $table->string('product_type')->comment('T=Topwear, B=Bottomwear, S=Shoes, F=Free Size')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brand_sizes', function (Blueprint $table) {
            //
        });
    }
};
