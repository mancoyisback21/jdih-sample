<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArtikelResource\Pages;
use App\Filament\Resources\ArtikelResource\RelationManagers;
use App\Models\Artikel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Tabs;
use Filament\Infolists\Components\Section as InfoSection;

class ArtikelResource extends Resource
{
    protected static ?string $model = Artikel::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'JDIH Document';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Artikel';
    protected static ?string $modelLabel = 'Artikel';
    protected static ?string $pluralModelLabel = 'Artikel';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Section 1: Informasi Utama
                Forms\Components\Section::make('📝 Informasi Utama')
                    ->description('Masukkan informasi dasar artikel')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('judul')
                                    ->label('Judul Artikel')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Masukkan judul artikel...')
                                    ->debounce(1000)
                                    ->afterStateUpdated(fn ($state, callable $set) =>
                                        $set('slug', Str::slug($state))
                                    )
                                    ->columnSpanFull(),
                                
                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->disabled()
                                    ->dehydrated(true)
                                    ->required()
                                    ->helperText('Slug akan dibuat otomatis dari judul')
                                    ->columnSpanFull(),
                            ]),
                        
                        Forms\Components\RichEditor::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('Masukkan deskripsi artikel...')
                            ->maxLength(65535)
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->columnSpanFull(),
                        
                        Forms\Components\Textarea::make('description2')
                            ->label('Deskripsi Tambahan')
                            ->placeholder('Masukkan deskripsi tambahan...')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->persistCollapsed(),
                
                // Section 2: Detail & Metadata
                Forms\Components\Section::make('📋 Detail & Metadata')
                    ->description('Informasi detail dan metadata artikel')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('teu')
                                    ->label('TEU')
                                    ->maxLength(255)
                                    ->placeholder('Masukkan TEU...'),
                                
                                Forms\Components\TextInput::make('subject')
                                    ->label('Subject')
                                    ->maxLength(255)
                                    ->placeholder('Masukkan subject...'),
                                
                                Forms\Components\TextInput::make('sumber')
                                    ->label('Sumber')
                                    ->maxLength(255)
                                    ->placeholder('Masukkan sumber...'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('lampiran')
                                    ->label('Lampiran')
                                    ->maxLength(255)
                                    ->placeholder('Masukkan lampiran...'),
                                
                                Forms\Components\TextInput::make('lampiran2')
                                    ->label('Lampiran 2')
                                    ->maxLength(255)
                                    ->placeholder('Masukkan lampiran 2...'),
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->persistCollapsed(),
                
                // Section 3: Informasi Publikasi
                Forms\Components\Section::make('📅 Informasi Publikasi')
                    ->description('Detail waktu dan tempat publikasi')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('tahun_artikel')
                                    ->label('Tahun Artikel')
                                    ->numeric()
                                    ->minValue(1900)
                                    ->maxValue(date('Y') + 5)
                                    ->placeholder('YYYY')
                                    ->maxLength(4),
                                
                                Forms\Components\TextInput::make('tempat_artikel')
                                    ->label('Tempat Artikel')
                                    ->maxLength(100)
                                    ->placeholder('Masukkan tempat artikel...'),
                                
                                Forms\Components\DatePicker::make('tanggal_artikel')
                                    ->label('Tanggal Artikel')
                                    ->required()
                                    ->displayFormat('d/m/Y')
                                    ->format('Y-m-d')
                                    ->maxDate(now()),
                            ]),
                        
                        Forms\Components\TextInput::make('lokasi')
                            ->label('Lokasi')
                            ->maxLength(100)
                            ->placeholder('Masukkan lokasi...')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->persistCollapsed(),
                
                // Section 4: Kategori
                Forms\Components\Section::make('🏷️ Kategori')
                    ->description('Pilih kategori dan label untuk artikel')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('language_id')
                                    ->label('Bahasa')
                                    ->relationship('language', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih bahasa...'),
                                    // ->createOptionForm([
                                    //     Forms\Components\TextInput::make('name')
                                    //         ->label('Nama Bahasa')
                                    //         ->required(),
                                    // ]),
                                
                                Forms\Components\Select::make('label_id')
                                    ->label('Label')
                                    ->relationship('label', 'label_name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih label...'),
                                    // ->createOptionForm([
                                    //     Forms\Components\TextInput::make('label_name')
                                    //         ->label('Nama Label')
                                    //         ->required(),
                                    // ]),
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->persistCollapsed(),
                
                // Section 5: File & Media
                Forms\Components\Section::make('📎 File & Media')
                    ->description('Upload file PDF dan thumbnail artikel')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\FileUpload::make('attachment_pdf')
                                    ->label('File PDF Artikel')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->directory('artikelpdf')
                                    ->disk('public')
                                    ->maxSize(10240) // 10MB
                                    ->preserveFilenames()
                                    ->visibility('public')
                                    ->downloadable()
                                    ->openable()
                                    ->moveFiles()
                                    ->helperText('Maksimal ukuran file: 10MB. Hanya file PDF yang diterima.')
                                    ->columnSpan(1),
                                
                                Forms\Components\FileUpload::make('thumbnail')
                                    ->label('Thumbnail Artikel')
                                    ->directory('artikeljpg')
                                    ->disk('public')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->imagePreviewHeight('200')
                                    ->maxSize(2048) // 2MB
                                    ->imageEditor()
                                    ->visibility('public')
                                    ->helperText('Maksimal 2MB. Format: JPG, PNG, atau WebP.')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->persistCollapsed(),
                
                // Section 6: Pengaturan Publikasi (hanya untuk super_admin)
                Forms\Components\Section::make('👁️ Pengaturan Publikasi')
                    ->description('Atur status publikasi artikel')
                    ->schema([
                        Forms\Components\Toggle::make('publish')
                            ->label('Status Publikasi')
                            ->default(false)
                            ->helperText('Aktifkan untuk mempublikasi artikel ke publik')
                            ->inline(false),
                    ])
                    ->visible(fn () => Auth::user()->hasRole('super_admin'))
                    ->collapsible()
                    ->persistCollapsed(),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('')
                    ->disk('public')
                    ->size(50)
                    ->circular()
                    ->defaultImageUrl(url('/images/default-article.png'))
                    ->tooltip(fn ($record) => $record->judul),
                
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul Artikel')
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->tooltip(function ($record) {
                        return $record->judul;
                    })
                    ->weight('medium'),
                
                Tables\Columns\TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('tahun_artikel')
                    ->label('Tahun')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('gray'),
                
                Tables\Columns\TextColumn::make('tanggal_artikel')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->alignCenter(),
                
                Tables\Columns\TextColumn::make('language.name')
                    ->label('Bahasa')
                    ->badge()
                    ->color('info')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('label.label_name')
                    ->label('Label')
                    ->badge()
                    ->color('success')
                    ->toggleable(),
                
                Tables\Columns\IconColumn::make('publish')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->alignCenter()
                    ->visible(fn () => Auth::user()->hasRole('super_admin')),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diupdate')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('language_id')
                    ->label('Bahasa')
                    ->relationship('language', 'name')
                    ->multiple()
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('label_id')
                    ->label('Label')
                    ->relationship('label', 'label_name')
                    ->multiple()
                    ->preload(),
                
                Tables\Filters\Filter::make('tanggal_artikel')
                    ->form([
                        Forms\Components\DatePicker::make('tanggal_dari')
                            ->label('Tanggal Dari')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\DatePicker::make('tanggal_sampai')
                            ->label('Tanggal Sampai')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['tanggal_dari'], fn($q, $date) => $q->whereDate('tanggal_artikel', '>=', $date))
                            ->when($data['tanggal_sampai'], fn($q, $date) => $q->whereDate('tanggal_artikel', '<=', $date));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['tanggal_dari'] ?? null) {
                            $indicators['tanggal_dari'] = 'Dari: ' . \Carbon\Carbon::parse($data['tanggal_dari'])->format('d M Y');
                        }
                        if ($data['tanggal_sampai'] ?? null) {
                            $indicators['tanggal_sampai'] = 'Sampai: ' . \Carbon\Carbon::parse($data['tanggal_sampai'])->format('d M Y');
                        }
                        return $indicators;
                    }),
                
                Tables\Filters\Filter::make('tahun_artikel')
                    ->form([
                        Forms\Components\Select::make('tahun')
                            ->label('Tahun')
                            ->options(function () {
                                $years = [];
                                for ($i = date('Y'); $i >= 1990; $i--) {
                                    $years[$i] = $i;
                                }
                                return $years;
                            })
                            ->placeholder('Pilih tahun...')
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when($data['tahun'], fn($q, $year) => $q->where('tahun_artikel', $year));
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if ($data['tahun'] ?? null) {
                            return 'Tahun: ' . $data['tahun'];
                        }
                        return null;
                    }),
                
                Tables\Filters\TernaryFilter::make('publish')
                    ->label('Status Publikasi')
                    ->placeholder('Semua status')
                    ->trueLabel('Dipublikasi')
                    ->falseLabel('Draft')
                    ->visible(fn () => Auth::user()->hasRole('super_admin')),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('preview')
                        ->label('Pratinjau PDF')
                        ->icon('heroicon-o-eye')
                        ->color('info')
                        ->modalHeading(fn ($record) => 'Pratinjau: ' . $record->judul)
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup')
                        ->modalWidth('7xl')
                        ->hidden(fn ($record) => blank($record->attachment_pdf))
                        ->modalContent(fn ($record) => view('pdf-preview-modal', [
                            'url' => Storage::url($record->attachment_pdf),
                            'filename' => basename($record->attachment_pdf)
                        ])),
                    
                    Tables\Actions\EditAction::make()
                        ->label('Edit')
                        ->icon('heroicon-o-pencil-square')
                        ->color('warning'),
                    
                    Tables\Actions\Action::make('duplicate')
                        ->label('Duplikasi')
                        ->icon('heroicon-o-document-duplicate')
                        ->color('gray')
                        ->action(function ($record) {
                            $newRecord = $record->replicate();
                            $newRecord->judul = $record->judul . ' (Copy)';
                            $newRecord->slug = Str::slug($newRecord->judul);
                            $newRecord->publish = false;
                            $newRecord->save();
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Duplikasi Artikel')
                        ->modalDescription('Artikel akan diduplikasi dengan status draft.')
                        ->modalSubmitActionLabel('Ya, Duplikasi'),
                    
                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Artikel')
                        ->modalDescription('Apakah Anda yakin ingin menghapus artikel ini? File PDF dan thumbnail yang terkait juga akan dihapus.')
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->action(function ($record) {
                            if ($record->attachment_pdf) {
                                Storage::disk('public')->delete($record->attachment_pdf);
                            }
                            if ($record->thumbnail) {
                                Storage::disk('public')->delete($record->thumbnail);
                            }
                            $record->delete();
                        })
                ])
                ->label('Aksi')
                ->icon('heroicon-m-ellipsis-vertical')
                ->size('sm')
                ->color('gray')
                ->button()
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->attachment_pdf) {
                                    Storage::disk('public')->delete($record->attachment_pdf);
                                }
                                if ($record->thumbnail) {
                                    Storage::disk('public')->delete($record->thumbnail);
                                }
                            }
                            $records->each->delete();
                        }),
                    
                    Tables\Actions\BulkAction::make('publish')
                        ->label('Publikasi Terpilih')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['publish' => true]);
                            });
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Publikasi Artikel')
                        ->modalDescription('Artikel yang dipilih akan dipublikasikan.')
                        ->modalSubmitActionLabel('Ya, Publikasi')
                        ->visible(fn () => Auth::user()->hasRole('super_admin')),
                    
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('Jadikan Draft')
                        ->icon('heroicon-o-eye-slash')
                        ->color('warning')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['publish' => false]);
                            });
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Jadikan Draft')
                        ->modalDescription('Artikel yang dipilih akan dijadikan draft.')
                        ->modalSubmitActionLabel('Ya, Jadikan Draft')
                        ->visible(fn () => Auth::user()->hasRole('super_admin')),
                ]),
            ])
            ->emptyStateHeading('Belum ada artikel')
            ->emptyStateDescription('Mulai dengan membuat artikel pertama Anda.')
            ->emptyStateIcon('heroicon-o-document-text')
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25);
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
            'index' => Pages\ListArtikels::route('/'),
            'create' => Pages\CreateArtikel::route('/create'),
            'edit' => Pages\EditArtikel::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
}
