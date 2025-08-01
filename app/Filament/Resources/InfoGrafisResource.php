<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InfoGrafisResource\Pages;
use App\Filament\Resources\InfoGrafisResource\RelationManagers;
use App\Models\InfoGrafis;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InfoGrafisResource extends Resource
{
    protected static ?string $model = InfoGrafis::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Informasi Dasar')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Judul')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                                        $operation === 'create' ? $set('slug', str($state)->slug()) : null
                                    )
                                    ->placeholder('Masukkan judul infografis')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->dehydrated()
                                    ->disabled()
                                    ->helperText('Slug akan dibuat otomatis dari judul')
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('description')
                                    ->label('Deskripsi')
                                    ->required()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'link',
                                        'orderedList',
                                        'unorderedList',
                                    ])
                                    ->placeholder('Masukkan deskripsi infografis')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Status & Pengaturan')
                            ->schema([
                                Forms\Components\FileUpload::make('thumbnail')
                                    ->label('Gambar Thumbnail')
                                    ->image()
                                    ->disk('public')
                                    ->directory('infografisthumb')
                                    ->visibility('public')
                                    ->imageEditor()
                                    ->imageResizeMode('cover')
                                    ->imageCropAspectRatio('16:9')
                                    ->imageResizeTargetWidth('1920')
                                    ->imageResizeTargetHeight('1080')
                                    ->maxSize(10240)
                                    ->helperText('Format: JPG, PNG. Ukuran maksimal: 10MB')
                                    ->columnSpanFull(),
                                Forms\Components\DateTimePicker::make('published_at')
                                    ->label('Tanggal Publikasi')
                                    ->nullable()
                                    ->format('d/m/Y H:i')
                                    ->native(false)
                                    ->helperText('Kosongkan jika belum ingin dipublikasi'),
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'draft' => 'Draft',
                                        'published' => 'Published',
                                        'archived' => 'Archived',
                                    ])
                                    ->default('draft')
                                    ->required()
                                    ->native(false)
                                    ->helperText('Status publikasi infografis'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),

                Forms\Components\Section::make('Galeri Infografis')
                    ->schema([
                        Forms\Components\Repeater::make('galleries')
                            ->relationship()
                            ->schema([
                                Forms\Components\FileUpload::make('path')
                                    ->label('File')
                                    ->required()
                                    ->directory('infografisgaleri')
                                    ->disk('public')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(10240)
                                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg'])
                                    ->columnSpanFull()
                                    ->visibility('public')
                                    ->helperText('Format: JPG, PNG. Ukuran maksimal: 10MB'),
                                Forms\Components\TextInput::make('caption')
                                    ->label('Keterangan')
                                    ->maxLength(255)
                                    ->required()
                                    ->placeholder('Masukkan keterangan gambar'),
                                Forms\Components\Select::make('media_type')
                                    ->label('Tipe Media')
                                    ->options([
                                        'image' => 'Image',
                                        'video' => 'Video',
                                        'document' => 'Document',
                                    ])
                                    ->required()
                                    ->default('image')
                                    ->native(false),
                                Forms\Components\TextInput::make('order')
                                    ->label('Urutan')
                                    ->required()
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->step(1),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->collapsed()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => 
                                isset($state['caption']) ? $state['caption'] : null
                            ),
                    ])
                    ->collapsible()
                    ->collapsed()
                    ->columnSpanFull(),
            ])
            ->columns([
                'default' => 1,
                'lg' => 3,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->circular()
                    ->placeholder('No Image'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'archived' => 'danger',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('published_at')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('view')
                    ->numeric()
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
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListInfoGrafis::route('/'),
            'create' => Pages\CreateInfoGrafis::route('/create'),
            'edit' => Pages\EditInfoGrafis::route('/{record}/edit'),
        ];
    }
}
