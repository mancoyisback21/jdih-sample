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
        // Ubah struktur tabel documents
        Schema::table('documents', function (Blueprint $table) {
            // Rename field sesuai permintaan
            $table->renameColumn('thumbnail_url', 'subjek');
            $table->renameColumn('preview_url', 'lampiran');
            
            // Hapus field has_translation yang lama (boolean)
            $table->dropColumn('has_translation');
        });
        
        // Tambahkan field baru dalam schema table terpisah
        Schema::table('documents', function (Blueprint $table) {
            // Tambahkan field abstract sebagai string
            $table->string('abstract')->nullable()->after('lampiran');
            
            // Tambahkan kolom description2 dan ubah description menjadi nullable
            $table->text('description2')->nullable()->after('description');
            $table->text('description')->nullable()->change();
            $table->boolean("publish")->default(false);
            
            // Tambahkan kolom language_id setelah publish (jika belum ada)
            if (!Schema::hasColumn('documents', 'language_id')) {
                $table->unsignedBigInteger('language_id')->nullable()->after('publish');
                $table->foreign('language_id')->references('id')->on('languages')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan perubahan pada tabel documents
        Schema::table('documents', function (Blueprint $table) {
            // Kembalikan nama field ke semula
            $table->renameColumn('subjek', 'thumbnail_url');
            $table->renameColumn('lampiran', 'preview_url');
            
            // Hapus field abstract
            if (Schema::hasColumn('documents', 'abstract')) {
                $table->dropColumn('abstract');
            }
            
            // Tambahkan kembali field has_translation sebagai boolean
            $table->boolean('has_translation')->default(false);
            
            // Rename kolom publish menjadi has_consolidation
            if (Schema::hasColumn('documents', 'publish')) {
                $table->renameColumn('publish', 'has_consolidation');
            }
            
            // Hapus kolom description2
            if (Schema::hasColumn('documents', 'description2')) {
                $table->dropColumn('description2');
            }
            
            // Ubah kolom description menjadi tidak nullable
            $table->text('description')->nullable(false)->change();
            
            // Hapus kolom language_id (jika ada)
            if (Schema::hasColumn('documents', 'language_id')) {
                $table->dropForeign(['language_id']);
                $table->dropColumn('language_id');
            }
        });
    }
};