<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MonografiResource\Pages;
use App\Filament\Resources\MonografiResource\RelationManagers;
use App\Models\Monografi;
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

class MonografiResource extends Resource
{
    protected static ?string $model = Monografi::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'JDIH Document';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('📚 Informasi Dasar Monografi')
                    ->description('Masukkan informasi dasar tentang monografi')
                    ->icon('heroicon-o-book-open')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('teu')
                                    ->label('TEU (Tajuk Entri Utama)')
                                    ->placeholder('Masukkan TEU...')
                                    ->maxLength(100)
                                    ->required()
                                    ->helperText('Tajuk Entri Utama untuk katalogisasi')
                                    ->prefixIcon('heroicon-o-hashtag'),
                                
                                Forms\Components\Select::make('penulis_id')
                                    ->label('Lokasi')
                                    ->placeholder('Pilih pengarang...')
                                    ->relationship('penulis', 'nama_pengarang')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (callable $set, $state) {
                                        if (!$state) {
                                            $set('badan', null);
                                            return;
                                        }
                                        
                                        $penulis = \App\Models\Penulis::find($state);
                                        $set('badan', $penulis?->badan ?? '');
                                    })
                                    ->helperText('Pilih Lokasi, data badan akan terisi otomatis')
                                    ->prefixIcon('heroicon-o-user'),
                            ]),
                        
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Monografi')
                            ->placeholder('Masukkan judul lengkap monografi...')
                            ->required()
                            ->maxLength(255)
                            ->debounce(1000)
                            ->afterStateUpdated(fn ($state, callable $set) =>
                                $set('slug', Str::slug($state))
                            )
                            ->helperText('Judul akan otomatis menghasilkan slug')
                            ->prefixIcon('heroicon-o-document-text'),
                        
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug URL')
                            ->disabled()
                            ->dehydrated(true)
                            ->required()
                            ->helperText('Slug otomatis dibuat dari judul')
                            ->prefixIcon('heroicon-o-link'),
                        
                        Forms\Components\RichEditor::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('Masukkan deskripsi singkat tentang monografi...')
                            ->maxLength(65535)
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->helperText('Deskripsi singkat untuk membantu pencarian dan identifikasi'),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('📖 Detail Publikasi')
                    ->description('Informasi detail tentang publikasi monografi')
                    ->icon('heroicon-o-information-circle')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('nomor_panggil')
                                    ->label('Nomor Panggil')
                                    ->placeholder('Contoh: 340.1 IND p')
                                    ->maxLength(100)
                                    ->helperText('Nomor klasifikasi untuk penempatan di rak')
                                    ->prefixIcon('heroicon-o-bookmark'),
                                
                                Forms\Components\TextInput::make('cetakan')
                                    ->label('Cetakan')
                                    ->placeholder('Contoh: Cetakan ke-1')
                                    ->maxLength(100)
                                    ->helperText('Informasi cetakan atau edisi')
                                    ->prefixIcon('heroicon-o-document-duplicate'),
                                
                                Forms\Components\TextInput::make('tahun')
                                    ->label('Tahun Terbit')
                                    ->placeholder('Contoh: 2024')
                                    ->numeric()
                                    ->minValue(1900)
                                    ->maxValue(date('Y') + 5)
                                    ->maxLength(10)
                                    ->helperText('Tahun publikasi monografi')
                                    ->prefixIcon('heroicon-o-calendar'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('tempat_terbit')
                                    ->label('Tempat Terbit')
                                    ->placeholder('Contoh: Jakarta')
                                    ->maxLength(100)
                                    ->helperText('Kota atau tempat penerbitan')
                                    ->prefixIcon('heroicon-o-map-pin'),
                                
                                Forms\Components\TextInput::make('penerbit')
                                    ->label('Penerbit')
                                    ->placeholder('Contoh: Gramedia Pustaka Utama')
                                    ->maxLength(100)
                                    ->helperText('Nama penerbit atau institusi')
                                    ->prefixIcon('heroicon-o-building-office'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('fisik')
                                    ->label('Deskripsi Fisik')
                                    ->placeholder('Contoh: xii, 250 hlm. : ilus. ; 23 cm')
                                    ->maxLength(100)
                                    ->helperText('Jumlah halaman, ilustrasi, dan ukuran')
                                    ->prefixIcon('heroicon-o-cube'),
                                
                                Forms\Components\TextInput::make('subjek')
                                    ->label('Subjek')
                                    ->placeholder('Contoh: Hukum Pidana -- Indonesia')
                                    ->maxLength(100)
                                    ->helperText('Topik atau subjek utama monografi')
                                    ->prefixIcon('heroicon-o-tag'),
                            ]),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('🔢 Identifikasi & Lokasi')
                    ->description('Nomor identifikasi dan informasi lokasi')
                    ->icon('heroicon-o-identification')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('isbn')
                                    ->label('ISBN')
                                    ->placeholder('Contoh: 978-602-1234-56-7')
                                    ->maxLength(50)
                                    ->helperText('International Standard Book Number')
                                    ->prefixIcon('heroicon-o-qr-code'),
                                
                                Forms\Components\TextInput::make('nib')
                                    ->label('NIB')
                                    ->placeholder('Masukkan NIB...')
                                    ->maxLength(50)
                                    ->helperText('Nomor Induk Buku')
                                    ->prefixIcon('heroicon-o-finger-print'),
                                
                                Forms\Components\TextInput::make('lokasi')
                                    ->label('Lokasi Fisik')
                                    ->placeholder('Contoh: Rak A-1, Lantai 2')
                                    ->maxLength(100)
                                    ->helperText('Lokasi penyimpanan fisik buku')
                                    ->prefixIcon('heroicon-o-map'),
                            ]),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('🏷️ Kategorisasi')
                    ->description('Pengkategorian dan pelabelan monografi')
                    ->icon('heroicon-o-tag')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('language_id')
                                    ->label('Bahasa')
                                    ->placeholder('Pilih bahasa...')
                                    ->relationship('language', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Bahasa utama yang digunakan dalam monografi')
                                    ->prefixIcon('heroicon-o-language'),
                                
                                Forms\Components\Select::make('label_id')
                                    ->label('Label Kategori')
                                    ->placeholder('Pilih label...')
                                    ->relationship('label', 'label_name')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Label untuk mengkategorikan monografi')
                                    ->prefixIcon('heroicon-o-bookmark'),
                            ]),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('📁 Media & Lampiran')
                    ->description('Upload file dan media pendukung')
                    ->icon('heroicon-o-photo')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\FileUpload::make('thumbnail')
                                    ->label('Gambar Sampul')
                                    ->image()
                                    ->disk('public')
                                    ->directory('monografijpg')
                                    ->imagePreviewHeight('200')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048)
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '3:4',
                                        '2:3',
                                    ])
                                    ->visibility('public')
                                    ->helperText('Upload gambar sampul (max 2MB). Format: JPG, PNG, WebP')
                                    ->columnSpanFull(),
                                
                                Forms\Components\TextInput::make('lampiran')
                                    ->label('Deskripsi Lampiran')
                                    ->placeholder('Contoh: Lampiran berisi tabel statistik')
                                    ->maxLength(100)
                                    ->helperText('Deskripsi singkat tentang lampiran yang ada')
                                    ->prefixIcon('heroicon-o-paper-clip'),
                                
                                Forms\Components\FileUpload::make('attachment_pdf')
                                    ->label('File PDF Monografi')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->directory('monografipdf')
                                    ->disk('public')
                                    ->maxSize(10240)
                                    ->preserveFilenames()
                                    ->visibility('public')
                                    ->downloadable()
                                    ->openable()
                                    ->moveFiles()
                                    ->helperText('Upload file PDF lengkap (max 10MB)')
                                    ->columnSpanFull(),
                            ]),
                        
                        Forms\Components\Toggle::make('publish')
                            ->label('Status Publikasi')
                            ->default(false)
                            ->helperText('Aktifkan untuk mempublikasikan monografi ke publik')
                            ->visible(fn () => Auth::user()->hasRole('super_admin'))
                            ->hidden(fn () => !Auth::user()->hasRole('super_admin'))
                            ->inline(false)
                            ->onIcon('heroicon-o-eye')
                            ->offIcon('heroicon-o-eye-slash')
                            ->onColor('success')
                            ->offColor('gray'),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Sampul')
                    ->disk('public')
                    ->size(50)
                    ->circular()
                    ->defaultImageUrl('/images/no-image.png'),
                
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul Monografi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(60)
                    ->tooltip(fn ($record) => $record->judul)
                    ->description(fn ($record) => $record->penulis?->nama_pengarang ?? '-'),
                
                Tables\Columns\TextColumn::make('teu')
                    ->label('TEU')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('penerbit')
                    ->label('Penerbit')
                    ->searchable()
                    ->limit(30)
                    ->description(fn ($record) => $record->tempat_terbit ?? '-'),
                
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable()
                    ->badge()
                    ->color('warning'),
                
                Tables\Columns\TextColumn::make('subjek')
                    ->label('Subjek')
                    ->searchable()
                    ->limit(40)
                    ->badge()
                    ->color('gray'),
                
                Tables\Columns\TextColumn::make('language.name')
                    ->label('Bahasa')
                    ->sortable()
                    ->badge()
                    ->color('success'),
                
                Tables\Columns\IconColumn::make('attachment_pdf')
                    ->label('PDF')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->tooltip(fn ($record) => $record->attachment_pdf ? 'Ada file PDF' : 'Tidak ada file PDF'),
                
                Tables\Columns\IconColumn::make('publish')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye')
                    ->falseIcon('heroicon-o-eye-slash')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->tooltip(fn ($record) => $record->publish ? 'Dipublikasikan' : 'Draft')
                    ->visible(fn () => Auth::user()->hasRole('super_admin')),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('language_id')
                    ->label('Bahasa')
                    ->relationship('language', 'name')
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('penulis_id')
                    ->label('Lokasi')
                    ->relationship('penulis', 'nama_pengarang')
                    ->searchable()
                    ->preload(),
                
                Tables\Filters\Filter::make('tahun')
                    ->form([
                        Forms\Components\TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->placeholder('Contoh: 2024'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['tahun'],
                            fn (Builder $query, $tahun): Builder => $query->where('tahun', $tahun),
                        );
                    }),
                
                Tables\Filters\TernaryFilter::make('publish')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Dipublikasikan')
                    ->falseLabel('Draft')
                    ->visible(fn () => Auth::user()->hasRole('super_admin')),
                
                Tables\Filters\TernaryFilter::make('has_pdf')
                    ->label('File PDF')
                    ->placeholder('Semua')
                    ->trueLabel('Ada PDF')
                    ->falseLabel('Tanpa PDF')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('attachment_pdf'),
                        false: fn (Builder $query) => $query->whereNull('attachment_pdf'),
                    ),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn ($record) => 'Pratinjau: ' . $record->judul)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('7xl')
                    ->visible(fn ($record) => !blank($record->attachment_pdf))
                    ->modalContent(fn ($record) => view('pdf-preview-modal', [
                        'url' => Storage::url($record->attachment_pdf),
                        'filename' => basename($record->attachment_pdf)
                    ])),
                
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Monografi')
                    ->modalDescription(fn ($record) => 'Yakin ingin menghapus "' . $record->judul . '"?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->action(function ($record) {
                        if ($record->attachment_pdf) {
                            Storage::disk('public')->delete($record->attachment_pdf);
                        }
                        if ($record->thumbnail) {
                            Storage::disk('public')->delete($record->thumbnail);
                        }
                        $record->delete();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Data Terpilih')
                        ->modalDescription('Yakin ingin menghapus semua data yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->attachment_pdf) {
                                    Storage::disk('public')->delete($record->attachment_pdf);
                                }
                                if ($record->thumbnail) {
                                    Storage::disk('public')->delete($record->thumbnail);
                                }
                            }
                        }),
                ]),
            ])
            ->emptyStateHeading('Belum Ada Data Monografi')
            ->emptyStateDescription('Klik tombol "Tambah" untuk menambahkan monografi pertama.')
            ->emptyStateIcon('heroicon-o-book-open')
            ->striped()
            ->paginated([10, 25, 50])
            ->defaultSort('updated_at', 'desc');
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
            'index' => Pages\ListMonografis::route('/'),
            'create' => Pages\CreateMonografi::route('/create'),
            'edit' => Pages\EditMonografi::route('/{record}/edit'),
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
        return 'info';
    }
}
