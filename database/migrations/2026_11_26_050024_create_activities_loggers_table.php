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
        Schema::create('activities_loggers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('task performed by user')
                ->constrained('users')->onDelete('cascade');
            $table->string('action_type');
            $table->text('message');
            $table->boolean('status')->default(true);
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities_loggers');
    }
};
