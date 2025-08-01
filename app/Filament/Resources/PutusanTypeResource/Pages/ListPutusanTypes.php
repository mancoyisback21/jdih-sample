<?php

namespace App\Filament\Resources\PutusanTypeResource\Pages;

use App\Filament\Resources\PutusanTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPutusanTypes extends ListRecords
{
    protected static string $resource = PutusanTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
