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
        Schema::create('putusans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('heading_id')->nullable()->index();
            $table->unsignedBigInteger('type_id')->index();
            $table->string('nomor_putusan');
            $table->string('tempat_putusan');
            $table->date('tanggal_putusan');
            $table->string('sumber');
            $table->unsignedBigInteger('theme_id')->nullable()->index();
            $table->unsignedBigInteger('language_id')->nullable()->index();
            $table->unsignedBigInteger('label_id')->nullable()->index();
            $table->string('lampiran');
            $table->string('attachment_pdf');
            $table->unsignedBigInteger('create_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->boolean('publish')->default(false);
            $table->timestamps();
            $table->foreign('heading_id')->references('heading_id')->on('main_entry_headings')->nullOnDelete();
            $table->foreign('type_id')->references('type_id')->on('document_types')->cascadeOnDelete();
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
        Schema::dropIfExists('putusans');
    }
};
