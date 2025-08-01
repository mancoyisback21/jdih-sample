<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->unsignedBigInteger('penulis_id')->nullable()->index();
            $table->foreign('penulis_id')->references('id')->on('penulis')->nullOnDelete();
        });

        Schema::table('putusans', function (Blueprint $table) {
            $table->unsignedBigInteger('penulis_id')->nullable()->index();
            $table->foreign('penulis_id')->references('id')->on('penulis')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['penulis_id']);
            $table->dropColumn('penulis_id');
        });

        Schema::table('putusans', function (Blueprint $table) {
            $table->dropForeign(['penulis_id']);
            $table->dropColumn('penulis_id');
        });
    }
};