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
       
         Schema::table('monografis', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['heading_id']);
            $table->dropForeign(['type_id']);
            // Drop the heading_id column
            $table->dropColumn(['heading_id', 'type_id']);
           
            
            // Add new fields
            $table->string('subjek')->nullable()->after('deskripsi');
            $table->string('teu')->nullable()->after('subjek');
            $table->unsignedBigInteger('label_id')->nullable()->index()->after('language_id');
            
            // Tambahkan foreign key constraint
            $table->foreign('label_id')->references('label_id')->on('labels')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('monografis', function (Blueprint $table) {
            // Remove new fields
            $table->dropColumn(['subjek', 'teu']);
            
            // Add back the columns and foreign keys
            $table->unsignedBigInteger('heading_id')->nullable()->index()->after('deskripsi');
            $table->unsignedBigInteger('type_id')->index()->after('heading_id');
            
            // Add back foreign key constraints
            $table->foreign('heading_id')->references('heading_id')->on('main_entry_headings')->nullOnDelete();
            $table->foreign('type_id')->references('type_id')->on('document_types')->cascadeOnDelete();
               // Hapus foreign key constraint
            $table->dropForeign(['label_id']);
            
            // Hapus kolom label_id
            $table->dropColumn('label_id');
        });
    }
};
