<?php

namespace App\Filament\Resources\PutusanTypeResource\Pages;

use App\Filament\Resources\PutusanTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPutusanType extends EditRecord
{
    protected static string $resource = PutusanTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
