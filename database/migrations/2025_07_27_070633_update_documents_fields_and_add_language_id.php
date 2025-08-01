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
            // Rename columns
            // $table->renameColumn('thumbnail_url', 'subject');
            // $table->renameColumn('preview_url', 'attachment');
            // $table->renameColumn('has_translation', 'abstract');

            // // Change column type (from boolean to string)
            // $table->string('abstract')->nullable()->change();

            // // Add new foreign key column
            // $table->unsignedBigInteger('language_id')->nullable()->index();

            // // (Optional) Add foreign key constraint
            // $table->foreign('language_id')->references('id')->on('languages')->onDelete('set null');
              if (Schema::hasColumn('documents', 'thumbnail_url')) {
                $table->renameColumn('thumbnail_url', 'subject');
            }
            if (Schema::hasColumn('documents', 'preview_url')) {
                $table->renameColumn('preview_url', 'attachment');
            }
            if (Schema::hasColumn('documents', 'has_translation')) {
                $table->renameColumn('has_translation', 'abstract');
            }

            // Change column type from boolean to string (if exists)
            if (Schema::hasColumn('documents', 'abstract')) {
                $table->string('abstract')->nullable()->change();
            }

            // Add new foreign key column
            if (!Schema::hasColumn('documents', 'language_id')) {
                $table->unsignedBigInteger('language_id')->nullable()->index();
                $table->foreign('language_id')->references('id')->on('languages')->onDelete('set null');
            }
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('documents', function (Blueprint $table) {
            // Revert rename kolom
            // $table->renameColumn('subject', 'thumbnail_url');
            // $table->renameColumn('attachment', 'preview_url');
            // $table->renameColumn('abstract', 'has_translation');

            // // Kembalikan ke boolean (default false)
            // $table->boolean('has_translation')->default(false)->change();

            // // Drop foreign key dan kolom
            // $table->dropForeign(['language_id']);
            // $table->dropColumn('language_id');

             if (Schema::hasColumn('documents', 'subject')) {
                $table->renameColumn('subject', 'thumbnail_url');
            }
            if (Schema::hasColumn('documents', 'attachment')) {
                $table->renameColumn('attachment', 'preview_url');
            }
            if (Schema::hasColumn('documents', 'abstract')) {
                $table->renameColumn('abstract', 'has_translation');
                // Revert to boolean
                $table->boolean('has_translation')->default(false)->change();
            }

            // Drop foreign key and column
            if (Schema::hasColumn('documents', 'language_id')) {
                $table->dropForeign(['language_id']);
                $table->dropColumn('language_id');
            }
        });
    }
};
