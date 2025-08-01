# Sistem Tracking Statistik Dokumen

## Overview
Sistem ini mengimplementasikan tracking otomatis untuk statistik view dan download dokumen dengan aman dari race condition.

## Fitur Utama

### 1. View Tracking
- **Otomatis**: View count bertambah setiap kali halaman dokumen dibuka
- **Anti-Duplikasi**: Menggunakan cache untuk mencegah multiple increment dari session yang sama
- **Aman**: Menggunakan database transaction untuk mencegah race condition

### 2. Download Tracking
- **Manual Trigger**: Download count bertambah ketika tombol download diklik
- **Real-time Update**: Counter diupdate secara real-time di UI
- **Aman**: Menggunakan database transaction

## Komponen yang Dibuat

### 1. DocumentStatisticsService
**File**: `app/Services/Document/DocumentStatisticsService.php`

Service class yang menangani semua operasi statistik:
- `incrementView()`: Menambah view count dengan cache protection
- `incrementDownload()`: Menambah download count
- `getStatistics()`: Mendapatkan statistik dokumen
- `resetViewCache()`: Reset cache untuk testing

### 2. TrackDocumentViews Middleware
**File**: `app/Http/Middleware/TrackDocumentViews.php`

Middleware yang otomatis menambah view count ketika halaman dokumen diakses.

### 3. Updated DocumentShow Component
**File**: `app/Livewire/Pages/Document/DocumentShow.php`

Komponen Livewire yang diupdate untuk:
- Menggunakan DocumentStatisticsService
- Menampilkan statistik real-time
- Menangani download dengan tracking

### 4. ResetDocumentViewCache Command
**File**: `app/Console/Commands/ResetDocumentViewCache.php`

Command untuk maintenance dan testing:
```bash
# Reset cache untuk semua dokumen
php artisan document:reset-view-cache

# Reset cache untuk dokumen tertentu
php artisan document:reset-view-cache 123
```

## Cara Kerja

### View Tracking
1. User mengakses halaman dokumen
2. Middleware `TrackDocumentViews` terpanggil
3. Service mengecek cache untuk mencegah duplikasi
4. Jika belum ada cache, increment view count dengan transaction
5. Cache disimpan untuk 1 jam

### Download Tracking
1. User klik tombol download
2. Livewire event `downloadDocument()` terpanggil
3. Service increment download count dengan transaction
4. JavaScript trigger download file
5. UI diupdate secara real-time

## Keamanan

### Race Condition Protection
- Menggunakan database transaction untuk semua operasi increment
- Cache-based protection untuk view tracking
- Atomic operations untuk download tracking

### Session Management
- Cache key menggunakan session ID untuk isolasi user
- Cache expired setelah 1 jam untuk view tracking
- Tidak ada cache untuk download tracking (setiap klik dihitung)

## Monitoring

### Logging
Semua operasi statistik di-log untuk monitoring:
- Success: `Log::info()`
- Error: `Log::error()`

### Cache Management
- Cache key pattern: `document_view_{document_id}_{session_id}`
- TTL: 1 jam untuk view tracking
- Command tersedia untuk reset cache

## Testing

### Manual Testing
1. Buka halaman dokumen → view count bertambah
2. Refresh halaman → view count tidak bertambah (cache protection)
3. Klik download → download count bertambah
4. Buka di browser lain → view count bertambah lagi

### Command Testing
```bash
# Reset cache untuk testing
php artisan document:reset-view-cache

# Cek log untuk monitoring
tail -f storage/logs/laravel.log
```

## Troubleshooting

### View Count Tidak Bertambah
1. Cek apakah middleware terdaftar di `bootstrap/app.php`
2. Cek apakah route menggunakan middleware
3. Cek log untuk error messages
4. Reset cache dengan command

### Download Count Tidak Bertambah
1. Cek apakah JavaScript event listener terpasang
2. Cek browser console untuk error
3. Cek log untuk error messages
4. Pastikan file path valid

### Performance Issues
1. Monitor database query performance
2. Cek cache hit rate
3. Pertimbangkan menggunakan Redis untuk cache
4. Monitor log untuk slow queries

## Future Enhancements

1. **Analytics Dashboard**: UI untuk melihat statistik
2. **Export Reports**: Export statistik ke Excel/PDF
3. **Advanced Filtering**: Filter berdasarkan periode, kategori, dll
4. **Real-time Charts**: Live charts untuk statistik
5. **Email Notifications**: Notifikasi untuk milestone statistik 