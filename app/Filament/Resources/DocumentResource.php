<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Filament\Resources\DocumentResource\RelationManagers;
use App\Models\Document;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;


class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Peraturan';
    protected static ?string $navigationGroup = 'JDIH Document';
    protected static ?int $navigationSort = 1;
    protected static ?string $pluralModelLabel = 'Peraturan';
    protected static ?string $modelLabel = 'Peraturan';

    // public static function shouldRegisterNavigation(): bool
    // {
    //     $user = \Illuminate\Support\Facades\Auth::user();
    //     return $user && $user->role === 'admin';
    // }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar Dokumen')
                    ->description('Masukkan informasi dasar dokumen seperti judul, nomor, dan deskripsi')
                    ->icon('heroicon-o-document-text')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Judul Peraturan')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Masukkan judul dokumen...')
                                    ->helperText('Judul akan digunakan sebagai identitas utama dokumen')
                                   ->live(debounce: 1000)
                                    ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                        // Hapus kondisi operation !== 'create' agar slug berubah di semua mode
                                        $set('slug', Str::slug($state));
                                    }),
                                
                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->disabled()
                                    ->dehydrated(true)
                                    ->maxLength(255)
                                    ->placeholder('slug-dokumen')
                                    ->helperText('URL-friendly version dari judul')
                                    ->rules(['alpha_dash']),
                            ]),
                        
                        Forms\Components\RichEditor::make('description')
                            ->label('Judul Lengkap')
                            ->placeholder('Masukkan deskripsi dokumen...')
                            ->helperText('Deskripsi singkat tentang isi dokumen')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',

                            ])
                            ->columnSpanFull(),
                        
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('document_number')
                                    ->label('Nomor Peraturan')
                                    ->required()
                                    ->maxLength(100)
                                    ->placeholder('Nomer')
                                    ->helperText('Format: XXXX 6'),
                                
                                Forms\Components\TextInput::make('document_year')
                                    ->label('Tahun Peraturan')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1945)
                                    ->maxValue(date('Y') + 5)
                                    ->placeholder(date('Y'))
                                    ->default(date('Y')),

                                Forms\Components\Select::make('type_id')
                                    ->label('Jenis Peraturan')
                                    ->relationship('documentType', 'type_name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih jenis dokumen...')
                                    ->helperText('Kategori jenis dokumen')
                                    ->afterStateUpdated(function (callable $set, $state) {
                                        $type = \App\Models\DocumentType::find($state);
                                        $set('singkatan', $type?->singkatan);
                                    })
                                    ->helperText('Pilih jenis, singkatan akan terisi otomatis')
                                    ->prefixIcon('heroicon-o-tag')
                                
                                
                            ]),
                    ]),
                
                Forms\Components\Section::make('Klasifikasi dan Kategori')
                    ->description('Pilih kategori, status, dan klasifikasi dokumen')
                    ->icon('heroicon-o-tag')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('heading_id')
                                    ->label('T.E.U')
                                    ->relationship('mainEntryHeading', 'heading_name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih tajuk entri...')
                                    ->helperText('Klasifikasi utama dokumen'),

                                    Forms\Components\TextInput::make('singkatan')
                                    ->label('Singkatan')
                                    ->disabled()
                                    ->helperText('Singkatan otomatis dari jenis dokumen')
                                    ->prefixIcon('heroicon-o-code-bracket'),
                                
                                Forms\Components\Select::make('type_id')
                                    ->label('Jenis Dokumen')
                                    ->relationship('documentType', 'type_name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih jenis dokumen...')
                                    ->helperText('Kategori jenis dokumen'),
                            ]),
                        
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('status_id')
                                    ->label('Status Peraturan')
                                    ->relationship('documentStatus', 'status_name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih status...')
                                    ->helperText('Status berlaku dokumen'),
                                
                                Forms\Components\Select::make('language_id')
                                    ->label('Bahasa')
                                    ->relationship('language', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih bahasa...')
                                    ->default(1),
                                
                                Forms\Components\Select::make('penulis_id')
                                    ->label('Lokasi')
                                    ->relationship('penulis', 'nama_pengarang')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih penulis...')
                                    ->helperText('Penulis atau pembuat dokumen'),
                            ]),
                    ]),
                
                Forms\Components\Section::make('Informasi Tempat dan Waktu')
                    ->description('Masukkan informasi tempat dan tanggal terkait dokumen')
                    ->icon('heroicon-o-calendar-days')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('tempat')
                                    ->label('Tempat')
                                    ->maxLength(100)
                                    ->placeholder('Jakarta')
                                    ->helperText('Tempat penetapan/penerbitan'),
                                
                                Forms\Components\DatePicker::make('issuance_date')
                                    ->label('Tanggal Ditetapkan')
                                    ->displayFormat('d/m/Y')
                                    ->helperText('Tanggal dokumen ditetapkan'),
                                
                                Forms\Components\DatePicker::make('announcement_date')
                                    ->label('Tanggal Diundangkan')
                                    ->displayFormat('d/m/Y')
                                    ->helperText('Tanggal dokumen diundangkan'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('sumber')
                                    ->label('Sumber')
                                    ->maxLength(255)
                                    ->placeholder('Lembaran Negara, Berita Negara, dll')
                                    ->helperText('Sumber publikasi dokumen'),
                                
                                Forms\Components\TextInput::make('subject')
                                    ->label('Subjek')
                                    ->maxLength(255)
                                    ->placeholder('Subjek atau topik utama')
                                    ->helperText('Subjek atau topik utama Peraturan'),
                            ]),
                        
                        Forms\Components\RichEditor::make('description2')
                            ->label('Deskripsi Tambahan')
                            ->placeholder('Informasi tambahan tentang dokumen...')
                            ->helperText('Deskripsi atau catatan tambahan')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\Section::make('File dan Media')
                    ->description('Upload file PDF dan lampiran terkait dokumen')
                    ->icon('heroicon-o-document-arrow-up')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(1)
                            ->schema([
                                Forms\Components\FileUpload::make('file_path')
                                    ->label('File PDF Utama')
                                    ->required()
                                    ->disk('public')
                                    ->directory('documents/pdfs')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->maxSize(10240)
                                    ->preserveFilenames()
                                    ->visibility('public')
                                    ->downloadable()
                                    ->openable()
                                    ->moveFiles()
                                    ->helperText('Upload file PDF utama dokumen (Maksimal 10MB)')
                                    ->columnSpanFull(),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('attachment')
                                    ->label('Lampiran Eksternal')
                                    ->maxLength(255)
                                    ->placeholder('https://example.com/lampiran.pdf')
                                    ->helperText('URL lampiran eksternal (opsional)'),
                                
                                Forms\Components\FileUpload::make('abstract')
                                    ->label('File Abstrak')
                                    ->disk('public')
                                    ->directory('documents/abstracts')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->maxSize(5120)
                                    ->preserveFilenames()
                                    ->visibility('public')
                                    ->downloadable()
                                    ->openable()
                                    ->moveFiles()
                                    ->helperText('Upload file abstrak (Maksimal 5MB, opsional)'),
                            ]),
                    ]),
                
                Forms\Components\Section::make('Kategorisasi dan Publikasi')
                    ->description('Pilih tema, label, dan atur status publikasi')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('theme_id')
                                    ->label('Tema')
                                    ->relationship('themes', 'theme_name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih tema...')
                                    ->helperText('Tema atau kategori Peraturan (dapat memilih lebih dari satu)'),
                                
                                Forms\Components\Select::make('labels')
                                    ->label('Bidang Hukum')
                                    ->relationship('labels', 'label_name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih bidang hukum...')
                                    ->helperText('Bidang hukum yang relevan'),
                            ]),
                        
                        Forms\Components\Toggle::make('publish')
                            ->label('Status Publikasi')
                            ->helperText('Aktifkan untuk mempublikasikan dokumen ke publik')
                            ->default(false)
                            ->visible(fn () => Auth::user()->hasRole('super_admin'))
                            ->columnSpanFull(),
                    ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('document_number')
                    ->label('Nomor')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->tooltip(fn ($record) => "Nomor: {$record->document_number}")
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Dokumen')
                    ->searchable()
                    ->limit(60)
                    ->tooltip(fn ($record) => $record->title)
                    ->sortable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('document_year')
                    ->label('Tahun')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('documentType.type_name')
                    ->label('Jenis')
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('documentStatus.status_name')
                    ->label('Status')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Berlaku' => 'success',
                        'Tidak Berlaku' => 'danger',
                        'Dicabut' => 'warning',
                        default => 'gray',
                    })
                    ->toggleable(),

                Tables\Columns\TextColumn::make('mainEntryHeading.heading_name')
                    ->label('Tajuk Entri')
                    ->sortable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('issuance_date')
                    ->label('Tgl. Ditetapkan')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('language.name')
                    ->label('Bahasa')
                    ->badge()
                    ->color('secondary')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('create_by')
                    ->label('Dibuat Oleh')
                    ->formatStateUsing(fn (string $state): string => 
                        \App\Models\User::where('tim_id', $state)->value('name') ?? $state
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('publish')
                    ->label('Status Publikasi')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->visible(fn () => Auth::user()->hasRole('super_admin'))
                    ->toggleable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('document_year')
                    ->label('Tahun')
                    ->options(fn () => Document::distinct()
                        ->orderBy('document_year', 'desc')
                        ->pluck('document_year', 'document_year')
                        ->toArray())
                    ->multiple(),

                Tables\Filters\SelectFilter::make('type_id')
                    ->label('Jenis Dokumen')
                    ->relationship('documentType', 'type_name')
                    ->multiple()
                    ->preload(),

                Tables\Filters\SelectFilter::make('status_id')
                    ->label('Status Hukum')
                    ->relationship('documentStatus', 'status_name')
                    ->multiple()
                    ->preload(),

                Tables\Filters\SelectFilter::make('heading_id')
                    ->label('Tajuk Entri')
                    ->relationship('mainEntryHeading', 'heading_name')
                    ->multiple()
                    ->preload(),

                Tables\Filters\SelectFilter::make('language_id')
                    ->label('Bahasa')
                    ->relationship('language', 'name')
                    ->multiple()
                    ->preload(),

                Tables\Filters\Filter::make('issuance_date')
                    ->form([
                        Forms\Components\DatePicker::make('issued_from')
                            ->label('Ditetapkan Dari'),
                        Forms\Components\DatePicker::make('issued_until')
                            ->label('Ditetapkan Sampai'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['issued_from'], fn($q, $date) => $q->whereDate('issuance_date', '>=', $date))
                            ->when($data['issued_until'], fn($q, $date) => $q->whereDate('issuance_date', '<=', $date));
                    }),

                Tables\Filters\SelectFilter::make('create_by')
                    ->label('Dibuat Oleh')
                    ->options(fn () => \App\Models\Team::pluck('name', 'id')->toArray())
                    ->multiple(),

                Tables\Filters\TernaryFilter::make('publish')
                    ->label('Status Publikasi')
                    ->placeholder('Semua Status')
                    ->trueLabel('Dipublikasikan')
                    ->falseLabel('Belum Dipublikasikan')
                    ->visible(fn () => Auth::user()->hasRole('super_admin')),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Action::make('preview')
                        ->label('Pratinjau PDF')
                        ->icon('heroicon-o-eye')
                        ->color('info')
                        ->modalHeading(fn ($record) => "Pratinjau: {$record->title}")
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup')
                        ->modalWidth('7xl')
                        ->hidden(fn ($record) => blank($record->file_path))
                        ->modalContent(fn ($record) => view('pdf-preview-modal', [
                            'url' => Storage::url($record->file_path),
                            'filename' => basename($record->file_path)
                        ])),
                
                Action::make('download')
                    ->label('Unduh PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->hidden(fn ($record) => blank($record->file_path))
                    ->action(fn ($record) => response()->download(
                        storage_path('app/public/' . $record->file_path),
                        basename($record->file_path)
                    )),
                
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->tooltip('Edit dokumen')
                    ->modalWidth('7xl'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->tooltip('Hapus dokumen')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Penghapusan')
                    ->modalDescription('Apakah Anda yakin ingin menghapus dokumen ini? File PDF yang terkait juga akan dihapus secara permanen.')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->action(function ($record) {
                        if ($record->file_path) {
                            Storage::disk('public')->delete($record->file_path);
                        }
                        if ($record->abstract) {
                            Storage::disk('public')->delete($record->abstract);
                        }
                        $record->delete();
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Dokumen berhasil dihapus')
                            ->success()
                            ->send();
                    }),
                ])
                ->label('Aksi')
                ->icon('heroicon-m-ellipsis-vertical')
                ->size('sm')
                ->color('gray')
                ->button(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih')
                        ->color('danger')
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->modalHeading('Konfirmasi Penghapusan Massal')
                        ->modalDescription('Apakah Anda yakin ingin menghapus semua dokumen terpilih? Semua file PDF terkait juga akan dihapus secara permanen.')
                        ->modalSubmitActionLabel('Ya, Hapus Semua')
                        ->modalCancelActionLabel('Batal')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                if ($record->file_path) {
                                    Storage::disk('public')->delete($record->file_path);
                                }
                                if ($record->abstract) {
                                    Storage::disk('public')->delete($record->abstract);
                                }
                            });
                            $records->delete();
                            \Filament\Notifications\Notification::make()
                                ->title('Dokumen terpilih berhasil dihapus')
                                ->success()
                                ->send();
                        }),
                    
                    Tables\Actions\BulkAction::make('togglePublish')
                        ->label('Toggle Publikasi')
                        ->icon('heroicon-o-eye')
                        ->color('info')
                        ->visible(fn () => Auth::user()->hasRole('super_admin'))
                        ->requiresConfirmation()
                        ->modalHeading('Ubah Status Publikasi')
                        ->modalDescription('Apakah Anda yakin ingin mengubah status publikasi dokumen terpilih?')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['publish' => !$record->publish]);
                            });
                            
                            \Filament\Notifications\Notification::make()
                                ->title('Status publikasi berhasil diperbarui')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('document_year', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->poll('30s');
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
            'index' => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit' => Pages\EditDocument::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function getNavigationBadge(): ?string
    {
        $total = static::getModel()::count();
        $published = static::getModel()::where('publish', true)->count();
        
        return "{$published}/{$total}";
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
}
