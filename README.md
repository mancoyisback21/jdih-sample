<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development/)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# JDIH Kemenkes - CMS Sample

## Sistem Dinamis Tanpa Seeder

Sistem ini **100% dinamis** dan tidak menggunakan seeder untuk data konten. Semua data dikelola melalui admin panel Filament.

### 🎯 **Fitur Utama**

- **Hero Component Dinamis** - Terhubung dengan Slider Resource
- **Content Management** - Semua konten dikelola via admin panel
- **Real-time Updates** - Perubahan langsung terlihat tanpa restart
- **User-Friendly** - Non-developer bisa mengelola konten
- **No Static Data** - Tidak ada data hardcoded atau seeder

### 📋 **Struktur Data Dinamis**

#### **Slider (Hero Component)**
- `title_part_1` - Bagian pertama judul (warna default)
- `title_part_2` - Bagian kedua judul (warna accent #03A791)
- `description` - Deskripsi slider
- `image_url` - Path gambar slider (storage/public/sliders/)
- `button_label_1/2` - Label tombol
- `button_link_1/2` - Link tombol
- `order` - Urutan tampilan
- `status` - Active/Inactive

#### **Documents**
- Peraturan, putusan, dan dokumen hukum
- Dikelola melalui DocumentResource
- Upload file PDF dan thumbnail
- Kategorisasi dengan themes dan labels

#### **News**
- Berita dan artikel hukum
- Dikelola melalui NewsResource
- Upload thumbnail dan konten
- Kategorisasi dengan categories dan tags

### 🚀 **Cara Menggunakan**

#### **1. Setup Awal**
```bash
# Install dependencies
composer install
npm install

# Setup database
php artisan migrate

# Create storage link
php artisan storage:link

# Run master data seeder (hanya untuk data referensi)
php artisan db:seed
```

#### **2. Akses Admin Panel**
- URL: `/admin`
- Login dengan kredensial admin
- Menu: Content Management

#### **3. Mengelola Hero Slider**
1. **Content Management** → **Sliders**
2. **Create Slider** untuk menambah slider baru
3. **Upload gambar** dan isi semua field
4. **Set status** ke 'active' untuk menampilkan

#### **4. Mengelola Documents**
1. **Content Management** → **Documents**
2. **Create Document** untuk menambah dokumen
3. **Upload file PDF** dan thumbnail
4. **Set categories** dan labels

#### **5. Mengelola News**
1. **Content Management** → **News**
2. **Create News** untuk menambah berita
3. **Upload thumbnail** dan isi konten
4. **Set categories** dan tags

### 🛠️ **Komponen Terkait**

#### **Hero Component**
- **Model:** `App\Models\Slider`
- **Resource:** `App\Filament\Resources\SliderResource`
- **Component:** `App\Livewire\Components\Layout\Hero`
- **View:** `resources/views/livewire/components/layout/hero.blade.php`

#### **Document System**
- **Model:** `App\Models\Document`
- **Resource:** `App\Filament\Resources\DocumentResource`
- **Controller:** `App\Http\Controllers\DocumentController`

#### **News System**
- **Model:** `App\Models\News`
- **Resource:** `App\Filament\Resources\NewsResource`
- **Views:** `resources/views/livewire/pages/news/`

### ✅ **Keuntungan Sistem Dinamis**

- **🎯 Real-time Updates** - Perubahan langsung terlihat
- **👥 User-Friendly** - Non-developer bisa mengelola
- **🔄 No Restart** - Tidak perlu restart aplikasi
- **📊 Easy Management** - Interface yang intuitif
- **🛡️ Data Safety** - Backup dan restore mudah
- **📈 Scalable** - Mudah ditambah fitur baru

### 🔧 **Master Data Seeder**

Hanya `DocumentMasterDataSeeder` yang dijalankan untuk membuat:
- Document Types (Peraturan Daerah, Peraturan Gubernur, dll)
- Document Statuses (Draft, Published, Archived)
- Main Entry Headings (Pemerintah Provinsi, DPRD)
- Themes (Pendidikan, Kesehatan, Infrastruktur)
- Labels (Penting, Urgent, Draft)

**Data ini hanya referensi dan tidak berisi konten aktual.**

### 📝 **Catatan Penting**

- **Tidak ada data konten statis** - Semua konten dikelola via admin
- **Tidak perlu menjalankan seeder konten** - Data dibuat manual
- **Hero akan menampilkan fallback** jika tidak ada slider aktif
- **Documents dan News kosong** sampai ditambahkan via admin panel

### 🎨 **Customization**

Untuk menambah fitur baru:
1. Buat migration untuk tabel baru
2. Buat model dengan fillable fields
3. Buat Filament Resource untuk admin panel
4. Buat Livewire component untuk frontend
5. Integrasikan ke layout yang sesuai

Sistem ini dirancang untuk mudah dikustomisasi dan dikembangkan sesuai kebutuhan!
