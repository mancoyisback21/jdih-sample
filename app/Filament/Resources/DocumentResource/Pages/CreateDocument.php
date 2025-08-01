<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    public static function canCreate(): bool
    {
        return \Illuminate\Support\Facades\Auth::check();
    }

    // protected function getFooterWidgets(): array
    // {
    //     return [
    //         \App\Http\Livewire\DocumentBase64Upload::class,
    //     ];
    // }
}
