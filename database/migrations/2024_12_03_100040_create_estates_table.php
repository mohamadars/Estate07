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
        Schema::create('estates', function (Blueprint $table) {
            $table->id();
            $table->string('es_title')->nullable();
            $table->string('area_id')->nullable();
            $table->string('es_desc')->nullable();
            $table->string('es_image')->nullable();
            $table->string('es_address')->nullable();
            $table->string('es_type')->nullable();
            $table->string('es_action_type')->nullable();
            $table->string('es_price')->nullable();
            $table->string('es_discount')->nullable();
            $table->string('es_done')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estates');
    }
};
