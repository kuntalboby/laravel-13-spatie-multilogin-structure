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
        Schema::table('return_or_exchanges', function (Blueprint $table) {
            //
            $table->renameColumn('returened_quantity', 'returned_quantity');
            $table->decimal('selling_price', 12, 2)->after('returned_quantity')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('return_or_exchanges', function (Blueprint $table) {
            //
        });
    }
};
