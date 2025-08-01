<?php

namespace App\Filament\Resources\InfoGrafisGaleriResource\Pages;

use App\Filament\Resources\InfoGrafisGaleriResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInfoGrafisGaleri extends EditRecord
{
    protected static string $resource = InfoGrafisGaleriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
