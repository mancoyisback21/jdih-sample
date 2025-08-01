# Content Management Guide

## Panduan Lengkap Mengelola Konten JDIH Kemenkes

### 🎯 **Overview**

Sistem JDIH Kemenkes menggunakan **Filament Admin Panel** untuk mengelola semua konten secara dinamis. Tidak ada data statis atau hardcoded - semuanya dikelola melalui interface yang user-friendly.

### 📋 **Menu Content Management**

#### **1. Sliders (Hero Component)**
**Lokasi:** Content Management → Sliders

**Fungsi:** Mengelola slider di halaman utama (hero section)

**Field yang Diisi:**
- **Title Part 1:** Bagian pertama judul (warna default)
- **Title Part 2:** Bagian kedua judul (warna accent #03A791)
- **Description:** Deskripsi slider (maksimal 500 karakter)
- **Image:** Upload gambar slider (format: JPG, PNG, WebP)
- **Button 1 Label:** Label tombol pertama (opsional)
- **Button 1 Link:** URL tombol pertama (opsional)
- **Button 2 Label:** Label tombol kedua (opsional)
- **Button 2 Link:** URL tombol kedua (opsional)
- **Order:** Urutan tampilan (angka kecil = tampil duluan)
- **Status:** Active/Inactive

**Tips:**
- Upload gambar dengan rasio 16:9 atau 4:3 untuk hasil terbaik
- Gunakan order 1, 2, 3 untuk mengatur urutan
- Set status 'Active' untuk menampilkan slider

#### **2. Documents**
**Lokasi:** Content Management → Documents

**Fungsi:** Mengelola dokumen hukum (peraturan, putusan, dll)

**Field yang Diisi:**
- **Title:** Judul dokumen
- **Document Number:** Nomor dokumen
- **Document Year:** Tahun dokumen
- **Description:** Deskripsi dokumen
- **Issuance Date:** Tanggal penerbitan
- **Announcement Date:** Tanggal pengumuman
- **Type:** Jenis dokumen (Peraturan Daerah, Peraturan Gubernur, dll)
- **Status:** Status dokumen (Draft, Published, Archived)
- **Heading:** Heading utama (Pemerintah Provinsi, DPRD, dll)
- **Has Consolidation:** Apakah ada konsolidasi
- **Has Translation:** Apakah ada terjemahan
- **Thumbnail:** Upload thumbnail dokumen
- **Preview:** Upload file preview (PDF)
- **File:** Upload file dokumen utama (PDF)
- **Themes:** Pilih tema terkait
- **Labels:** Pilih label dokumen

#### **3. News**
**Lokasi:** Content Management → News

**Fungsi:** Mengelola berita dan artikel hukum

**Field yang Diisi:**
- **User:** Penulis berita
- **Title:** Judul berita
- **Slug:** URL slug (otomatis dari judul)
- **Content:** Konten berita (rich text editor)
- **Thumbnail:** Upload thumbnail berita
- **Published At:** Tanggal publikasi
- **Meta Description:** Deskripsi untuk SEO
- **Status:** Published/Draft
- **Categories:** Pilih kategori berita
- **Tags:** Pilih tag berita

#### **4. Categories**
**Lokasi:** Content Management → Categories

**Fungsi:** Mengelola kategori untuk berita

**Field yang Diisi:**
- **Name:** Nama kategori
- **Slug:** URL slug (otomatis dari nama)
- **Description:** Deskripsi kategori

#### **5. Tags**
**Lokasi:** Content Management → Tags

**Fungsi:** Mengelola tag untuk berita

**Field yang Diisi:**
- **Name:** Nama tag
- **Slug:** URL slug (otomatis dari nama)

### 🎨 **Master Data (Referensi)**

#### **Document Types**
- Peraturan Daerah
- Peraturan Gubernur
- Keputusan Gubernur
- Peraturan Walikota
- Keputusan Walikota

#### **Document Statuses**
- Draft (Dokumen dalam tahap penyusunan)
- Published (Dokumen telah dipublikasikan)
- Archived (Dokumen telah diarsipkan)

#### **Main Entry Headings**
- Pemerintah Provinsi
- Dewan Perwakilan Rakyat Daerah
- Pemerintah Kabupaten
- Pemerintah Kota

#### **Themes**
- Pendidikan
- Kesehatan
- Infrastruktur
- Ekonomi
- Sosial

#### **Labels**
- Penting
- Urgent
- Draft
- Konsolidasi
- Terjemahan

### 🚀 **Workflow Content Management**

#### **1. Setup Awal**
```bash
# Pastikan storage link sudah dibuat
php artisan storage:link

# Pastikan folder upload sudah ada
mkdir -p storage/app/public/sliders
mkdir -p storage/app/public/documents
mkdir -p storage/app/public/news
```

#### **2. Menambah Slider Baru**
1. Login ke admin panel (`/admin`)
2. Menu: Content Management → Sliders
3. Klik "Create Slider"
4. Upload gambar (disarankan 1200x600px)
5. Isi title part 1 & 2
6. Tulis description yang menarik
7. Tambah button jika diperlukan
8. Set order (1 untuk slider pertama)
9. Set status ke "Active"
10. Klik "Create"

#### **3. Menambah Dokumen Baru**
1. Menu: Content Management → Documents
2. Klik "Create Document"
3. Upload file PDF dokumen
4. Upload thumbnail (disarankan 300x400px)
5. Isi semua field yang diperlukan
6. Pilih type, status, dan heading
7. Pilih themes dan labels
8. Klik "Create"

#### **4. Menambah Berita Baru**
1. Menu: Content Management → News
2. Klik "Create News"
3. Upload thumbnail (disarankan 800x400px)
4. Tulis judul dan konten
5. Pilih kategori dan tags
6. Set tanggal publikasi
7. Set status ke "Published"
8. Klik "Create"

### 📱 **Responsive Design**

Semua konten yang diupload akan otomatis responsive:
- **Images:** Diresize otomatis untuk mobile
- **PDFs:** Dapat dibuka di semua device
- **Content:** Menyesuaikan dengan ukuran layar

### 🔍 **SEO Optimization**

#### **Meta Tags**
- Set meta description untuk setiap berita
- Gunakan slug yang SEO-friendly
- Optimasi gambar dengan alt text

#### **URL Structure**
- `/documents` - Halaman dokumen
- `/documents/{id}` - Detail dokumen
- `/news` - Halaman berita
- `/news/{slug}` - Detail berita

### 🛡️ **Data Safety**

#### **Backup**
- Database: Backup regular via admin panel
- Files: Backup folder `storage/app/public/`
- Images: Backup folder `storage/app/public/sliders/`

#### **Version Control**
- Setiap perubahan tersimpan di database
- Soft delete untuk data yang dihapus
- Audit trail untuk tracking perubahan

### 🎯 **Best Practices**

#### **Images**
- Gunakan format WebP untuk performa terbaik
- Compress gambar sebelum upload
- Gunakan rasio yang konsisten

#### **Content**
- Tulis description yang menarik
- Gunakan keywords yang relevan
- Update konten secara regular

#### **Organization**
- Gunakan categories dan tags dengan konsisten
- Set order yang logis untuk slider
- Archive dokumen lama

### 📞 **Support**

Jika ada masalah dengan content management:
1. Cek file permissions di storage
2. Pastikan storage link sudah dibuat
3. Cek ukuran file upload (max 10MB)
4. Restart server jika diperlukan

---

**Sistem ini dirancang untuk mudah digunakan oleh non-technical users!** 🚀 