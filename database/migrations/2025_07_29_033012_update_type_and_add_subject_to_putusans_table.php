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
        Schema::table('putusans', function (Blueprint $table) {
           // Tambahkan kolom 'subject' jika belum ada
            if (!Schema::hasColumn('putusans', 'subject')) {
                $table->string('subject')->nullable()->after('type_id')->index();
            }

            // Tambahkan foreign key baru untuk 'type_id' ke 'putusan_types'
            // Pastikan foreign key belum ada sebelumnya
            try {
                $table->foreign('type_id')
                    ->references('type_id')
                    ->on('putusan_types')
                    ->onDelete('cascade');
            } catch (\Throwable $e) {
                // Jika FK sudah ada atau error lain, bisa diabaikan atau log
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('putusans', function (Blueprint $table) {
            // Drop foreign key ke 'putusan_types' jika ada
            try {
                $table->dropForeign(['type_id']);
            } catch (\Throwable $e) {
                // Abaikan jika tidak ada foreign key
            }

            // Hapus kolom 'subject' jika ada
            if (Schema::hasColumn('putusans', 'subject')) {
                $table->dropColumn('subject');
            }

            // Kembalikan foreign key lama ke 'document_types'
            try {
                $table->foreign('type_id')
                    ->references('type_id')
                    ->on('document_types')
                    ->onDelete('cascade');
            } catch (\Throwable $e) {
                // Abaikan jika gagal (misal FK sudah tidak ada)
            }
        });
    }
};
