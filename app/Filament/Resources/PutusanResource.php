<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PutusanResource\Pages;
use App\Filament\Resources\PutusanResource\RelationManagers;
use App\Models\Putusan;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PutusanResource extends Resource
{
    protected static ?string $model = Putusan::class;

    protected static ?string $navigationIcon = 'heroicon-o-scale';
    protected static ?string $navigationGroup = 'JDIH Document';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('⚖️ Informasi Dasar Putusan')
                    ->description('Masukkan informasi dasar tentang putusan hukum')
                    ->icon('heroicon-o-scale')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('judul')
                                    ->label('Judul Putusan')
                                    ->placeholder('Masukkan judul lengkap putusan...')
                                    ->required()
                                    ->maxLength(255)
                                    ->debounce(1000)
                                    ->afterStateUpdated(fn ($state, callable $set) =>
                                        $set('slug', Str::slug($state))
                                    )
                                    ->helperText('Judul akan otomatis menghasilkan slug')
                                    ->prefixIcon('heroicon-o-document-text')
                                    ->columnSpanFull(),
                                
                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->disabled()
                                    ->dehydrated(true)
                                    ->required()
                                    ->helperText('Slug otomatis dibuat dari judul')
                                    ->prefixIcon('heroicon-o-link')
                                    ->columnSpanFull(),
                            ]),
                        
                        Forms\Components\RichEditor::make('deskripsi')
                            ->label('Deskripsi Putusan')
                            ->placeholder('Masukkan deskripsi singkat tentang putusan...')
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
                
                Forms\Components\Section::make('📋 Detail Putusan')
                    ->description('Informasi spesifik tentang putusan hukum')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('nomor_putusan')
                                    ->label('Nomor Putusan')
                                    ->placeholder('Contoh: 001/Pid.B/2024/PN.Jkt.Sel')
                                    ->required()
                                    ->maxLength(100)
                                    ->helperText('Nomor resmi putusan pengadilan')
                                    ->prefixIcon('heroicon-o-hashtag'),
                                
                                Forms\Components\Select::make('type_id')
                                    ->label('Jenis Putusan')
                                    ->placeholder('Pilih jenis putusan...')
                                    ->relationship('type', 'nama')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (callable $set, $state) {
                                        $type = \App\Models\PutusanType::find($state);
                                        $set('singkatan', $type?->singkatan);
                                    })
                                    ->helperText('Pilih jenis, singkatan akan terisi otomatis')
                                    ->prefixIcon('heroicon-o-tag'),
                                
                                Forms\Components\TextInput::make('singkatan')
                                    ->label('Singkatan')
                                    ->dehydrated(true)
                                    ->disabled()
                                    ->helperText('Singkatan otomatis dari jenis putusan')
                                    ->prefixIcon('heroicon-o-code-bracket'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('tempat_putusan')
                                    ->label('Tempat Putusan')
                                    ->placeholder('Contoh: Pengadilan Negeri Jakarta Selatan')
                                    ->maxLength(100)
                                    ->helperText('Nama pengadilan atau tempat putusan dibuat')
                                    ->prefixIcon('heroicon-o-building-office-2'),
                                
                                Forms\Components\DatePicker::make('tanggal_putusan')
                                    ->label('Tanggal Putusan')
                                    ->required()
                                    ->helperText('Tanggal putusan dikeluarkan')
                                    ->prefixIcon('heroicon-o-calendar-days')
                                    ->displayFormat('d/m/Y')
                                    ->format('Y-m-d'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('sumber')
                                    ->label('Sumber')
                                    ->placeholder('Contoh: Mahkamah Agung RI')
                                    ->maxLength(100)
                                    ->helperText('Sumber atau instansi yang mengeluarkan')
                                    ->prefixIcon('heroicon-o-building-library'),
                                
                                Forms\Components\TextInput::make('subject')
                                    ->label('Subjek Perkara')
                                    ->placeholder('Contoh: Tindak Pidana Korupsi')
                                    ->required()
                                    ->maxLength(100)
                                    ->helperText('Subjek atau topik utama perkara')
                                    ->prefixIcon('heroicon-o-chat-bubble-left-ellipsis'),
                            ]),
                    ])
                    ->columns(1),
                
                Forms\Components\Section::make('🏷️ Kategorisasi & Referensi')
                    ->description('Pengkategorian dan referensi putusan')
                    ->icon('heroicon-o-tag')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('heading_id')
                                    ->label('Tajuk Entri Utama (T.E.U)')
                                    ->placeholder('Pilih tajuk entri...')
                                    ->relationship('heading', 'heading_name')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Tajuk entri untuk katalogisasi')
                                    ->prefixIcon('heroicon-o-bookmark'),
                                
                                Forms\Components\Select::make('status_id')
                                    ->label('Status Hukum')
                                    ->placeholder('Pilih status hukum...')
                                    ->relationship('status', 'status_name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Status berlaku tidaknya putusan')
                                    ->prefixIcon('heroicon-o-shield-check'),
                                
                                Forms\Components\Select::make('language_id')
                                    ->label('Bahasa')
                                    ->placeholder('Pilih bahasa...')
                                    ->relationship('language', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Bahasa yang digunakan dalam putusan')
                                    ->prefixIcon('heroicon-o-language'),
                            ]),
                        
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('label_id')
                                    ->label('Label Kategori')
                                    ->placeholder('Pilih label...')
                                    ->relationship('label', 'label_name')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Label untuk mengkategorikan putusan')
                                    ->prefixIcon('heroicon-o-rectangle-stack'),
                                
                                Forms\Components\Select::make('penulis_id')
                                    ->label('Lokasi Pembuatan')
                                    ->placeholder('Pilih lokasi...')
                                    ->relationship('penulis', 'nama_pengarang')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Lokasi atau instansi pembuat putusan')
                                    ->prefixIcon('heroicon-o-map-pin'),
                                
                                Forms\Components\Select::make('theme_id')
                                    ->label('Tema Hukum')
                                    ->placeholder('Pilih tema...')
                                    ->relationship('theme', 'theme_name')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Tema atau bidang hukum yang relevan')
                                    ->prefixIcon('heroicon-o-academic-cap'),
                            ]),
                    ])
                    ->columns(1),
                
                Forms\Components\Section::make('📁 Lampiran & Publikasi')
                    ->description('Upload file dan pengaturan publikasi')
                    ->icon('heroicon-o-paper-clip')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('lampiran')
                                    ->label('Deskripsi Lampiran')
                                    ->placeholder('Contoh: Lampiran berisi bukti-bukti perkara')
                                    ->maxLength(100)
                                    ->helperText('Deskripsi singkat tentang lampiran yang ada')
                                    ->prefixIcon('heroicon-o-document-plus'),
                                
                                Forms\Components\FileUpload::make('attachment_pdf')
                                    ->label('File PDF Putusan')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->disk('public')
                                    ->directory('putusanpdf')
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
                            ->helperText('Aktifkan untuk mempublikasikan putusan ke publik')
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
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul Putusan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->judul)
                    ->description(fn ($record) => 'No: ' . $record->nomor_putusan),
                
                Tables\Columns\TextColumn::make('type.nama')
                    ->label('Jenis')
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->icon('heroicon-o-tag'),
                
                Tables\Columns\TextColumn::make('tanggal_putusan')
                    ->label('Tanggal Putusan')
                    ->date('d M Y')
                    ->sortable()
                    ->badge()
                    ->color('warning')
                    ->icon('heroicon-o-calendar-days'),
                
                Tables\Columns\TextColumn::make('tempat_putusan')
                    ->label('Tempat')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->tempat_putusan)
                    ->icon('heroicon-o-building-office-2'),
                
                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek Perkara')
                    ->searchable()
                    ->limit(40)
                    ->badge()
                    ->color('gray')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis'),
                
                Tables\Columns\TextColumn::make('status.status_name')
                    ->label('Status Hukum')
                    ->badge()
                    ->color(fn ($record) => match($record->status?->status_name) {
                        'Berlaku' => 'success',
                        'Tidak Berlaku' => 'danger',
                        'Dicabut' => 'warning',
                        default => 'gray'
                    })
                    ->icon('heroicon-o-shield-check'),
                
                Tables\Columns\TextColumn::make('heading.heading_name')
                    ->label('T.E.U')
                    ->limit(25)
                    ->tooltip(fn ($record) => $record->heading?->heading_name)
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-bookmark'),
                
                Tables\Columns\TextColumn::make('theme.theme_name')
                    ->label('Tema')
                    ->badge()
                    ->color('purple')
                    ->icon('heroicon-o-academic-cap'),
                
                Tables\Columns\TextColumn::make('language.name')
                    ->label('Bahasa')
                    ->badge()
                    ->color('success')
                    ->icon('heroicon-o-language'),
                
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
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->since()
                    ->tooltip(fn ($record) => $record->updated_at->format('l, d F Y H:i:s'))
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('tanggal_putusan')
                    ->form([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('tanggal_putusan_from')
                                    ->label('Dari Tanggal')
                                    ->placeholder('Pilih tanggal mulai'),
                                Forms\Components\DatePicker::make('tanggal_putusan_until')
                                    ->label('Sampai Tanggal')
                                    ->placeholder('Pilih tanggal akhir'),
                            ]),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['tanggal_putusan_from'], fn($q, $date) => $q->whereDate('tanggal_putusan', '>=', $date))
                            ->when($data['tanggal_putusan_until'], fn($q, $date) => $q->whereDate('tanggal_putusan', '<=', $date));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['tanggal_putusan_from'] ?? null) {
                            $indicators[] = 'Dari: ' . \Carbon\Carbon::parse($data['tanggal_putusan_from'])->format('d M Y');
                        }
                        if ($data['tanggal_putusan_until'] ?? null) {
                            $indicators[] = 'Sampai: ' . \Carbon\Carbon::parse($data['tanggal_putusan_until'])->format('d M Y');
                        }
                        return $indicators;
                    }),
                
                Tables\Filters\SelectFilter::make('type_id')
                    ->label('Jenis Putusan')
                    ->relationship('type', 'nama')
                    ->multiple()
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('status_id')
                    ->label('Status Hukum')
                    ->relationship('status', 'status_name')
                    ->multiple()
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('theme_id')
                    ->label('Tema Hukum')
                    ->relationship('theme', 'theme_name')
                    ->multiple()
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('language_id')
                    ->label('Bahasa')
                    ->relationship('language', 'name')
                    ->multiple()
                    ->preload(),
                
                Tables\Filters\TernaryFilter::make('publish')
                    ->label('Status Publikasi')
                    ->placeholder('Semua Status')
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
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('preview')
                        ->label('Pratinjau PDF')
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
                    
                    Tables\Actions\Action::make('download')
                        ->label('Unduh PDF')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->visible(fn ($record) => !blank($record->attachment_pdf))
                        ->action(fn ($record) => response()->download(
                            storage_path('app/public/' . $record->attachment_pdf),
                            $record->judul . '.pdf'
                        )),
                    
                    Tables\Actions\EditAction::make()
                        ->label('Edit')
                        ->icon('heroicon-o-pencil-square')
                        ->color('warning')
                        ->tooltip('Edit putusan')
                        ->slideOver(),
                    
                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->tooltip('Hapus putusan')
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Putusan')
                        ->modalDescription(fn ($record) => 'Apakah Anda yakin ingin menghapus "' . $record->judul . '"? File PDF yang terkait juga akan dihapus.')
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->action(function ($record) {
                            if ($record->attachment_pdf) {
                                Storage::disk('public')->delete($record->attachment_pdf);
                            }
                            $record->delete();
                        }),
                ])
                ->label('Aksi')
                ->icon('heroicon-o-ellipsis-vertical')
                ->size('sm')
                ->color('gray')
                ->button(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Putusan Terpilih')
                        ->modalDescription('Apakah Anda yakin ingin menghapus semua putusan yang dipilih? File PDF yang terkait juga akan dihapus.')
                        ->modalSubmitActionLabel('Ya, Hapus Semua')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->attachment_pdf) {
                                    Storage::disk('public')->delete($record->attachment_pdf);
                                }
                            }
                        }),
                    
                    Tables\Actions\BulkAction::make('publish')
                        ->label('Publikasikan')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Publikasikan Putusan')
                        ->modalDescription('Publikasikan semua putusan yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Publikasikan')
                        ->action(fn ($records) => $records->each->update(['publish' => true]))
                        ->visible(fn () => Auth::user()->hasRole('super_admin')),
                    
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('Batalkan Publikasi')
                        ->icon('heroicon-o-eye-slash')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Batalkan Publikasi')
                        ->modalDescription('Batalkan publikasi semua putusan yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Batalkan')
                        ->action(fn ($records) => $records->each->update(['publish' => false]))
                        ->visible(fn () => Auth::user()->hasRole('super_admin')),
                ]),
            ])
            ->emptyStateHeading('Belum Ada Putusan')
            ->emptyStateDescription('Mulai dengan menambahkan putusan hukum pertama Anda.')
            ->emptyStateIcon('heroicon-o-scale')
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->defaultSort('tanggal_putusan', 'desc');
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
            'index' => Pages\ListPutusans::route('/'),
            'create' => Pages\CreatePutusan::route('/create'),
            'edit' => Pages\EditPutusan::route('/{record}/edit'),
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
        return 'success';
    }
}
