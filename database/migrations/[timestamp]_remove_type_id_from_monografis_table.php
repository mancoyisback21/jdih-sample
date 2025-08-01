<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monografis', function (Blueprint $table) {
            $table->dropForeign(['type_id']);
            $table->dropColumn('type_id');
        });
    }

    public function down(): void
    {
        Schema::table('monografis', function (Blueprint $table) {
            $table->unsignedBigInteger('type_id')->index();
            $table->foreign('type_id')->references('type_id')->on('document_types')->cascadeOnDelete();
        });
    }
};