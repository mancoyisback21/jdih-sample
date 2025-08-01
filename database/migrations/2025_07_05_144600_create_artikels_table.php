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
        Schema::create('artikels', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('heading_id')->nullable()->index();
            $table->unsignedBigInteger('type_id')->nullable()->index();
            $table->unsignedBigInteger('penulis_id')->nullable()->index();
            $table->string('tahun_artikel');
            $table->string('tempat_artikel');
            $table->date('tanggal_artikel');
            $table->text('Sumber')->nullable();
            $table->unsignedBigInteger('theme_id')->nullable()->index();
            $table->unsignedBigInteger('language_id')->nullable()->index();
            $table->unsignedBigInteger('label_id')->nullable()->index();
            $table->string('lokasi');
            $table->string('attachment_pdf');
            $table->boolean('publish')->default(false);
            $table->string('thumbnail')->nullable();
            $table->unsignedBigInteger('create_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('heading_id')->references('heading_id')->on('main_entry_headings')->nullOnDelete();
            $table->foreign('type_id')->references('type_id')->on('document_types')->nullOnDelete();
            $table->foreign('penulis_id')->references('id')->on('penulis')->nullOnDelete();
            $table->foreign('theme_id')->references('theme_id')->on('themes')->nullOnDelete();
            $table->foreign('language_id')->references('id')->on('languages')->nullOnDelete();
            $table->foreign('label_id')->references('label_id')->on('labels')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikels');
    }
};
