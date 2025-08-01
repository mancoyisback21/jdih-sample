<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\News\NewsList;
use App\Livewire\Pages\News\NewsDetail;
use App\Http\Controllers\DocumentController;
use App\Livewire\Pages\Home;
use App\Livewire\Pages\Document\DocumentIndex;
use App\Livewire\Pages\Document\DocumentShow;
use App\Livewire\Pages\Putusan\Shows;
use App\Livewire\Pages\Putusan\Index;

Route::get('/hukum', function () {
    return view('livewire.pages.dokumen-hukum');
});

Route::get('/news', NewsList::class)->name('news.index');
Route::get('/news/{slug}', NewsDetail::class)->name('news.show');

Route::get('/documents', DocumentIndex::class)->name('documents.index');
Route::get('/documents/{slug}', DocumentShow::class)->name('documents.show')->middleware('track.document.views');

Route::get('/putusan', Index::class)->name('putusan.index');
Route::get('/putusan/{slug}', Shows::class)->name('putusan.shows')->middleware('track.document.views');


Route::get('/', Home::class)->name('home');
