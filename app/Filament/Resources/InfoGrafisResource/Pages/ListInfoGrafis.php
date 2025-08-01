<?php

namespace App\Filament\Resources\InfoGrafisResource\Pages;

use App\Filament\Resources\InfoGrafisResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInfoGrafis extends ListRecords
{
    protected static string $resource = InfoGrafisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
