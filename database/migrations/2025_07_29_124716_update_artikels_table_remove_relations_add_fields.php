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
         Schema::table('artikels', function (Blueprint $table) {
            // Drop foreign key constraints first
           $table->dropForeign(['heading_id']);
            $table->dropForeign(['type_id']);
            $table->dropForeign(['penulis_id']);
            $table->dropForeign(['theme_id']);
            
            // Drop the columns
            $table->dropColumn(['heading_id', 'type_id', 'penulis_id', 'theme_id']);
            
            // Add new fields
            $table->string('teu')->nullable()->after('deskripsi');
            $table->string('subject')->nullable()->after('teu');
            $table->string('lampiran')->nullable()->after('subject');
            $table->string('lampiran2')->nullable()->after('lampiran');
            $table->text('description2')->nullable()->after('lampiran2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artikels', function (Blueprint $table) {
            // Remove new fields
            $table->dropColumn(['teu', 'subject', 'lampiran', 'lampiran2', 'description2']);
            
            // Add back the columns
            $table->unsignedBigInteger('heading_id')->nullable()->index()->after('deskripsi');
            $table->unsignedBigInteger('type_id')->nullable()->index()->after('heading_id');
            $table->unsignedBigInteger('penulis_id')->nullable()->index()->after('type_id');
            $table->unsignedBigInteger('theme_id')->nullable()->index()->after('penulis_id');
            
            // Add back foreign key constraints
            $table->foreign('heading_id')->references('heading_id')->on('main_entry_headings')->nullOnDelete();
            $table->foreign('type_id')->references('type_id')->on('document_types')->nullOnDelete();
            $table->foreign('penulis_id')->references('id')->on('penulis')->nullOnDelete();
            $table->foreign('theme_id')->references('theme_id')->on('themes')->nullOnDelete();
        });
    }
};
