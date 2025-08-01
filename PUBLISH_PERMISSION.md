# Publish Permission Implementation

## Overview

Field `publish` pada DocumentResource sekarang hanya bisa diakses dan diubah oleh user dengan role `super_admin`.

## Implementasi

### 1. Form Field Visibility
Field `publish` di form hanya terlihat oleh super admin:

```php
Forms\Components\Toggle::make('publish')
    ->label('Publish/No Publish')
    ->default(false)
    ->visible(fn () => Auth::user()->hasRole('super_admin'))
    ->hidden(fn () => !Auth::user()->hasRole('super_admin')),
```

### 2. Table Column Visibility
Kolom `publish` di tabel hanya terlihat oleh super admin:

```php
Tables\Columns\IconColumn::make('publish')
    ->label('Publish')
    ->boolean()
    ->visible(fn () => Auth::user()->hasRole('super_admin'))
    ->hidden(fn () => !Auth::user()->hasRole('super_admin')),
```

### 3. Filter Visibility
Filter `publish` hanya terlihat oleh super admin:

```php
Tables\Filters\Filter::make('publish')
    ->label('Publish')
    ->toggle()
    ->visible(fn () => Auth::user()->hasRole('super_admin'))
    ->hidden(fn () => !Auth::user()->hasRole('super_admin')),
```

### 4. Data Protection
Method `mutateFormDataBeforeSave()` memastikan field `publish` selalu `false` untuk user non-super_admin:

```php
public static function mutateFormDataBeforeSave(array $data): array
{
    // Jika user bukan super_admin, set publish ke false
    if (!Auth::user()->hasRole('super_admin')) {
        $data['publish'] = false;
    }
    
    return $data;
}
```

### 5. Access Control Methods
Method untuk mengontrol akses ke resource:

```php
public static function canCreate(): bool
{
    return Auth::user()->hasRole(['super_admin', 'admin']);
}

public static function canEdit($record): bool
{
    return Auth::user()->hasRole(['super_admin', 'admin']);
}

public static function canDelete($record): bool
{
    return Auth::user()->hasRole(['super_admin', 'admin']);
}

public static function canViewAny(): bool
{
    return Auth::user()->hasRole(['super_admin', 'admin']);
}

public static function canView($record): bool
{
    return Auth::user()->hasRole(['super_admin', 'admin']);
}
```

## Behavior

### Untuk Super Admin
- ✅ Dapat melihat field `publish` di form
- ✅ Dapat mengubah nilai `publish` (true/false)
- ✅ Dapat melihat kolom `publish` di tabel
- ✅ Dapat menggunakan filter `publish`
- ✅ Dapat mengakses semua fitur DocumentResource

### Untuk Admin (Non-Super Admin)
- ❌ Tidak dapat melihat field `publish` di form
- ❌ Tidak dapat mengubah nilai `publish`
- ❌ Tidak dapat melihat kolom `publish` di tabel
- ❌ Tidak dapat menggunakan filter `publish`
- ✅ Dapat mengakses fitur lain DocumentResource
- 🔒 Field `publish` otomatis diset ke `false` saat menyimpan

### Untuk User Lain
- ❌ Tidak dapat mengakses DocumentResource sama sekali

## Security Features

1. **UI Level Protection**: Field tidak terlihat di interface
2. **Data Level Protection**: Data dipaksa ke `false` untuk non-super_admin
3. **Access Level Protection**: Method permission untuk mengontrol akses
4. **Role-based Visibility**: Semua komponen terkait publish hanya untuk super_admin

## Testing

Untuk test implementasi ini:

1. **Login sebagai super_admin**:
   - Field publish terlihat di form
   - Kolom publish terlihat di tabel
   - Filter publish tersedia
   - Dapat mengubah nilai publish

2. **Login sebagai admin**:
   - Field publish tidak terlihat di form
   - Kolom publish tidak terlihat di tabel
   - Filter publish tidak tersedia
   - Nilai publish otomatis false saat save

3. **Login sebagai user biasa**:
   - Tidak dapat mengakses DocumentResource

## Maintenance

Jika perlu mengubah permission di masa depan:

1. **Tambah role baru**: Update semua method `hasRole()`
2. **Ubah logic**: Update method `mutateFormDataBeforeSave()`
3. **Test**: Pastikan semua scenario berfungsi dengan benar

## Notes

- Implementasi ini menggunakan Spatie Laravel Permission
- Semua permission check menggunakan `hasRole()` method
- Fallback value untuk non-super_admin adalah `false`
- Tidak ada breaking changes untuk existing functionality 