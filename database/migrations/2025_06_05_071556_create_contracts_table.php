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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->string('d_id')->nullable();
            $table->string('es_id')->nullable();
            $table->string('c_name')->nullable();
            $table->string('c_address')->nullable();
            $table->string('c_mobile')->nullable();
            $table->string('d_name')->nullable();
            $table->string('d_address')->nullable();
            $table->string('d_mobile')->nullable();
            $table->string('es_title')->nullable();
            $table->string('es_desc')->nullable();
            $table->string('es_area')->nullable();
            $table->string('es_address')->nullable();
            $table->string('c_start')->nullable();
            $table->string('c_end')->nullable();
            $table->string('c_cost')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
