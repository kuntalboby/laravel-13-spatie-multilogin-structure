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
        Schema::create('return_or_exchanges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_detail_id')
               ->constrained('order_details')->onDelete('cascade');
            $table->foreignId('action_takenby_id')
               ->constrained('users')->onDelete('cascade');   
            $table->string('action_type')->comment('R->return, E->exchange'); 
            $table->integer('returened_quantity');
               
            $table->index(['order_detail_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_or_exchanges');
    }
};
