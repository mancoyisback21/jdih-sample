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
        Schema::table('documents', function (Blueprint $table) {
            // Tambah kolom baru
            $table->string('teu')->nullable()->after('heading_id');
            $table->string('tempat')->nullable()->after('teu');
            $table->string('sumber')->nullable()->after('tempat');

            // Ubah tipe kolom has_translation dari boolean ke string
            $table->string('has_translation')->nullable()->change();

            // Hapus kolom has_consolidation
            $table->dropColumn('has_consolidation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Kembalikan kolom has_consolidation
            $table->boolean('has_consolidation')->default(false);

            // Kembalikan tipe kolom has_translation ke boolean
            $table->boolean('has_translation')->default(false)->change();

            // Hapus kolom baru
            $table->dropColumn(['teu', 'tempat', 'sumber']);
        });
    }
}; 