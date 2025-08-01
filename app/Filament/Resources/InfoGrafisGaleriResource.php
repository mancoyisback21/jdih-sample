<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InfoGrafisGaleriResource\Pages;
use App\Filament\Resources\InfoGrafisGaleriResource\RelationManagers;
use App\Models\InfoGrafisGaleri;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InfoGrafisGaleriResource extends Resource
{
    protected static ?string $model = InfoGrafisGaleri::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    
    protected static ?string $navigationGroup = 'Management Content';
    
    protected static ?int $navigationSort = 2;
    


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('info_grafis_id')
                    ->relationship('infoGrafis', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\FileUpload::make('path')
                    ->label('Gambar')
                    ->image()
                     ->disk('public')
                    ->directory('infografisgaleri')
                    ->directory('info-grafis')
                    ->visibility('public')
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('1920')
                    ->imageResizeTargetHeight('1080')
                    ->maxSize(10240)
                    ->visibility('public'),
                Forms\Components\TextInput::make('caption')
                    ->label('Keterangan')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('order', 'asc')
            ->reorderable('order')
            ->columns([
                Tables\Columns\ImageColumn::make('path')
                    ->label('Gambar')
                    ->circular()
                    ->placeholder('No Image'),
                Tables\Columns\TextColumn::make('infoGrafis.title')
                    ->label('Info Grafis')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('caption')
                    ->label('Keterangan')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('info_grafis_id')
                    ->label('Info Grafis')
                    ->relationship('infoGrafis', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalWidth('lg'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInfoGrafisGaleris::route('/'),
            'create' => Pages\CreateInfoGrafisGaleri::route('/create'),
            'edit' => Pages\EditInfoGrafisGaleri::route('/{record}/edit'),
        ];
    }
}
