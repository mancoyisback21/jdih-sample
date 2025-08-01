<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KamusResource\Pages;
use App\Models\Kamus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KamusResource extends Resource
{
    protected static ?string $model = Kamus::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Konten';

    // protected static ?string $recordTitleAttribute = 'term';

    protected static ?string $modelLabel = 'Kamus Hukum';

    protected static ?string $pluralModelLabel = 'Kamus Hukum';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('term')
                            ->label('Istilah')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                                $operation === 'create' ? $set('slug', str($state)->slug()) : null
                            ),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->dehydrated()
                            ->disabled(),
                        Forms\Components\RichEditor::make('definition')
                            ->label('Definisi')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'link',
                                'orderedList',
                                'unorderedList',
                            ])
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('source')
                            ->label('Sumber')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('term')
                    ->label('Istilah')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('definition')
                    ->label('Definisi')
                    ->html()
                    ->searchable()
                    ->limit(100)
                    ->wrap(),
                Tables\Columns\TextColumn::make('source')
                    ->label('Sumber')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('view')
                    ->label('Dilihat')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalWidth('lg'),
                Tables\Actions\EditAction::make()
                    ->modalWidth('lg'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('term', 'asc')
            ->emptyStateHeading('Belum ada data kamus')
            ->emptyStateDescription('Buat data kamus baru dengan mengklik tombol di bawah ini.')
            ->emptyStateIcon('heroicon-o-book-open');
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
            'index' => Pages\ListKamuses::route('/'),
            'create' => Pages\CreateKamus::route('/create'),
            'edit' => Pages\EditKamus::route('/{record}/edit'),
        ];
    }

    // public static function getGloballySearchableAttributes(): array
    // {
    //     return ['term', 'definition', 'source'];
    // }

    // public static function getGlobalSearchResultDetails($record): array
    // {
    //     return [
    //         'Definisi' => str($record->definition)->limit(100),
    //         'Sumber' => $record->source,
    //     ];
    // }
}