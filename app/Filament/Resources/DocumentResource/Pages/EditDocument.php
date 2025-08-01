<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDocument extends EditRecord
{
    protected static string $resource = DocumentResource::class;

    public static function canEdit(\App\Models\Document $record): bool
    {
        return \Illuminate\Support\Facades\Auth::check();
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['slug'] = $this->record->slug; // Mengambil nilai slug dari database
        $data['singkatan'] = $this->record->documentType?->singkatan;
        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->visible(fn () => \Illuminate\Support\Facades\Auth::check()),
        ];
    }
}
