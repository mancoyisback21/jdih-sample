<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->unsignedInteger('view')->default(0)->after('publish');
            $table->unsignedInteger('download')->default(0)->after('view');
        });

        Schema::table('monografis', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('judul');
            $table->unsignedInteger('view')->default(0)->after('publish');
            $table->unsignedInteger('download')->default(0)->after('view');
        });

        Schema::table('putusans', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('judul');
            $table->unsignedInteger('view')->default(0)->after('publish');
            $table->unsignedInteger('download')->default(0)->after('view');
        });

        Schema::table('artikels', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('judul');
            $table->unsignedInteger('view')->default(0)->after('publish');
            $table->unsignedInteger('download')->default(0)->after('view');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['slug', 'view', 'download']);       
        });

        Schema::table('monografis', function (Blueprint $table) {
            $table->dropColumn(['slug', 'view', 'download']);
        });

        Schema::table('putusans', function (Blueprint $table) {
            $table->dropColumn(['slug', 'view', 'download']);
        });

        Schema::table('artikels', function (Blueprint $table) {
            $table->dropColumn(['slug', 'view', 'download']);
        });
    }
};