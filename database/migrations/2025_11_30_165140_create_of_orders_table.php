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
        Schema::create('of_orders', function (Blueprint $table) {
            $table->id();
             $table->string('o_name')->nullable();
            $table->string('o_regtype')->nullable();
            $table->string('o_start')->nullable();
            $table->string('o_end')->nullable();
            $table->string('o_status')->nullable();
            $table->string('o_paid')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('of_orders');
    }
};
