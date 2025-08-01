<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monografis', function (Blueprint $table) {
            $table->dropForeign(['theme_id']);
            $table->dropForeign(['label_id']);
            $table->dropColumn(['theme_id', 'label_id']);
        });
    }

    public function down(): void
    {
        Schema::table('monografis', function (Blueprint $table) {
            $table->unsignedBigInteger('theme_id')->nullable()->index();
            $table->unsignedBigInteger('label_id')->nullable()->index();
            $table->foreign('theme_id')->references('theme_id')->on('themes')->nullOnDelete();
            $table->foreign('label_id')->references('label_id')->on('labels')->nullOnDelete();
        });
    }
};