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
        Schema::create('kamuses', function (Blueprint $table) {
           $table->id();
            $table->string('term'); // Istilah hukum
            $table->text('definition'); // Definisi
            $table->string('source')->nullable(); // Sumber pasal, peraturan, dsb.
            $table->string('slug')->unique();
            $table->unsignedBigInteger('view')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamuses');
    }
};
