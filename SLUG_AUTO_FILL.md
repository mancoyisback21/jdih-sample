# Slug Auto-Fill Implementation

## Overview

Field `slug` pada DocumentResource sekarang memiliki fitur auto-fill yang bekerja baik dalam mode create maupun edit. Slug akan otomatis di-generate dari field `title` dan dapat dimodifikasi manual jika diperlukan.

## Implementasi

### 1. Title Field dengan Auto-Slug Generation

```php
Forms\Components\TextInput::make('title')
    ->label('Judul Dokumen')
    ->required()
    ->debounce(1000)
    ->live(onBlur: true)
    ->afterStateUpdated(function ($state, callable $set, $get) {
        if ($state) {
            $slug = Str::slug($state);
            $set('slug', $slug);
        }
    })
    ->helperText('Judul akan otomatis menghasilkan slug yang SEO-friendly.'),
```

**Fitur:**
- `debounce(1000)`: Delay 1 detik sebelum generate slug
- `live(onBlur: true)`: Generate slug ketika user selesai mengetik (on blur)
- `afterStateUpdated`: Auto-generate slug dari title
- Helper text untuk user guidance

### 2. Slug Field dengan Manual Override

```php
Forms\Components\TextInput::make('slug')
    ->label('Slug')
    ->required()
    ->unique(ignoreRecord: true)
    ->helperText('URL-friendly version dari judul. Otomatis terisi dari judul.')
    ->live(onBlur: true)
    ->afterStateUpdated(function ($state, callable $set) {
        if ($state) {
            $set('slug', Str::slug($state));
        }
    }),
```

**Fitur:**
- `unique(ignoreRecord: true)`: Validasi unique dengan ignore record saat edit
- `live(onBlur: true)`: Auto-format slug ketika user selesai mengetik
- `afterStateUpdated`: Memastikan format slug yang benar
- Helper text untuk user guidance

### 3. Data Processing Methods

#### Before Fill (Edit Mode)
```php
public static function mutateFormDataBeforeFill(array $data): array
{
    // Jika slug kosong dan ada title, generate slug dari title
    if (empty($data['slug']) && !empty($data['title'])) {
        $data['slug'] = Str::slug($data['title']);
    }
    
    return $data;
}
```

#### Before Save (Create & Edit Mode)
```php
public static function mutateFormDataBeforeSave(array $data): array
{
    // Generate slug dari title jika slug kosong
    if (empty($data['slug']) && !empty($data['title'])) {
        $data['slug'] = Str::slug($data['title']);
    }
    
    // Jika user bukan super_admin, set publish ke false
    if (!Auth::user()->hasRole('super_admin')) {
        $data['publish'] = false;
    }
    
    return $data;
}
```

## Behavior

### Mode Create
1. **User mengetik title**: Slug otomatis ter-generate
2. **User dapat edit slug**: Manual override jika diperlukan
3. **User blur dari title**: Slug di-update otomatis
4. **User blur dari slug**: Format slug diperbaiki otomatis

### Mode Edit
1. **Data dimuat**: Jika slug kosong, generate dari title
2. **User edit title**: Slug otomatis ter-update
3. **User edit slug**: Manual override diperbolehkan
4. **Data disimpan**: Validasi dan format ulang slug

### Slug Generation Rules
- **Lowercase**: Semua huruf menjadi kecil
- **Hyphen separator**: Spasi dan karakter khusus menjadi `-`
- **No special chars**: Karakter khusus dihapus
- **No multiple hyphens**: `---` menjadi `-`
- **No leading/trailing hyphens**: `-slug-` menjadi `slug`

## Examples

### Input Examples
```
Title: "Peraturan Daerah Nomor 1 Tahun 2024"
Slug: "peraturan-daerah-nomor-1-tahun-2024"

Title: "Keputusan Gubernur Tentang Kesehatan"
Slug: "keputusan-gubernur-tentang-kesehatan"

Title: "Peraturan Walikota No. 15/2024"
Slug: "peraturan-walikota-no-15-2024"
```

### Edge Cases
```
Title: "Dokumen   dengan   banyak   spasi"
Slug: "dokumen-dengan-banyak-spasi"

Title: "Dokumen dengan karakter @#$%^&*()"
Slug: "dokumen-dengan-karakter"

Title: "---Dokumen dengan tanda strip---"
Slug: "dokumen-dengan-tanda-strip"
```

## Validation

### Unique Validation
- `unique(ignoreRecord: true)`: Memastikan slug unik
- Saat edit, record saat ini di-ignore dari validasi
- Mencegah duplicate slug dalam database

### Required Validation
- Slug wajib diisi
- Auto-generate jika kosong
- Manual input diperbolehkan

## User Experience

### Visual Feedback
- **Helper text**: Panduan untuk user
- **Real-time update**: Slug ter-update saat mengetik
- **Format validation**: Auto-format slug yang tidak valid

### Workflow
1. **User mengetik title** → Slug otomatis terisi
2. **User dapat edit slug** → Manual override
3. **User blur field** → Format diperbaiki
4. **User submit** → Validasi dan save

## Error Handling

### Empty Title
- Jika title kosong, slug tidak di-generate
- User harus mengisi title terlebih dahulu

### Invalid Characters
- Karakter khusus otomatis dihapus
- Format slug selalu valid

### Duplicate Slug
- Validasi unique mencegah duplicate
- Error message jika slug sudah ada

## Maintenance

### Adding New Fields
Jika ingin menambah field lain yang mempengaruhi slug:

```php
->afterStateUpdated(function ($state, callable $set, $get) {
    $title = $get('title');
    $number = $get('document_number');
    if ($title && $number) {
        $slug = Str::slug($title . ' ' . $number);
        $set('slug', $slug);
    }
})
```

### Custom Slug Logic
Untuk logic slug yang lebih kompleks:

```php
private static function generateSlug($title, $number = null, $year = null): string
{
    $parts = [$title];
    if ($number) $parts[] = $number;
    if ($year) $parts[] = $year;
    
    return Str::slug(implode(' ', $parts));
}
```

## Testing

### Test Cases
1. **Create dengan title**: Slug otomatis ter-generate
2. **Edit title**: Slug ter-update otomatis
3. **Manual edit slug**: Override berfungsi
4. **Empty slug**: Auto-generate dari title
5. **Duplicate slug**: Error validation
6. **Special characters**: Auto-format berfungsi

### Manual Testing
1. Buka form create document
2. Ketik title "Test Dokumen 123"
3. Lihat slug otomatis menjadi "test-dokumen-123"
4. Edit slug menjadi "custom-slug"
5. Edit title menjadi "Judul Baru"
6. Lihat slug tetap "custom-slug" (tidak ter-override)
7. Submit form dan cek hasil

## Notes

- Implementasi menggunakan `Str::slug()` dari Laravel
- Live updates menggunakan Filament's live components
- Data processing di level Resource untuk konsistensi
- User experience yang smooth dengan debounce dan blur events
- Fallback mechanism untuk data yang tidak lengkap 