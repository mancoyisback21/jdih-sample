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
            if (Schema::hasColumn('documents', 'teu')) {
                $table->dropColumn('teu');
            }
        });

        Schema::table('document_types', function (Blueprint $table) {
            $table->string('badan')->nullable()->after('singkatan');
            $table->string('pengarang')->nullable()->after('badan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('teu', 100)->nullable()->after('title');
        });

        Schema::table('document_types', function (Blueprint $table) {
            if (Schema::hasColumns('document_types', ['badan', 'pengarang'])) {
                $table->dropColumn(['badan', 'pengarang']);
            }
        });
    }
}; 