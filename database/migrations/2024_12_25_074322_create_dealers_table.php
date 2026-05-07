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
        Schema::create('dealers', function (Blueprint $table) {
            $table->id();
            $table->string('de_title')->nullable();
            $table->string('de_owner')->nullable();
            $table->string('de_phone')->nullable();
            $table->string('de_email')->nullable();
            $table->string('de_address')->nullable();
            $table->string('de_image')->nullable();
            $table->string('de_desc')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dealers');
    }
};
