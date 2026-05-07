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
        Schema::create('oservices', function (Blueprint $table) {
            $table->id();
              $table->string('os_id')->nullable();
              $table->string('user_id')->nullable();
              $table->string('os_title')->nullable();
              $table->string('os_desc')->nullable();
              $table->string('os_price')->nullable();
              $table->string('os_status')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oservices');
    }
};
