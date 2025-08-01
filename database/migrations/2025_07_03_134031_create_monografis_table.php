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
        Schema::create('monografis', function (Blueprint $table) {
            $table->id();
            $table->string('thumbnail');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('heading_id')->nullable()->index(); // Instansi Pembuat
            $table->unsignedBigInteger('type_id')->index(); // Document Type
            $table->string('nomor_panggil');
            $table->string('cetakan');
            $table->string('tempat_terbit');
            $table->string('penerbit');
            $table->string('tahun');
            $table->string('fisik');
            $table->unsignedBigInteger('theme_id')->nullable()->index(); // Subjek/Theme
            $table->string('isbn');
            $table->unsignedBigInteger('language_id')->nullable()->index();
            $table->unsignedBigInteger('label_id')->nullable()->index();
            $table->string('nib');
            $table->string('lokasi');
            $table->string('lampiran');
            $table->string('attachment_pdf');
            $table->boolean('publish')->default(false);
            $table->unsignedBigInteger('penulis_id')->nullable()->index();
            $table->unsignedBigInteger('create_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('heading_id')->references('heading_id')->on('main_entry_headings')->nullOnDelete();
            $table->foreign('type_id')->references('type_id')->on('document_types')->cascadeOnDelete();
            $table->foreign('theme_id')->references('theme_id')->on('themes')->nullOnDelete();
            $table->foreign('language_id')->references('id')->on('languages')->nullOnDelete();
            $table->foreign('label_id')->references('label_id')->on('labels')->nullOnDelete();
            $table->foreign('penulis_id')->references('id')->on('penulis')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monografis');
    }
};
