# 🚀 Quick Start Guide - Komintas C19 Project

## Langkah-Langkah Instalasi Cepat

### 1️⃣ Persiapan Database
```bash
php artisan migrate
```

### 2️⃣ Jalankan Development Server
```bash
php artisan serve
```

### 3️⃣ Akses Aplikasi
- **URL:** http://localhost:8000
- **Dashboard:** http://localhost:8000/dashboard
- **API Base:** http://localhost:8000/api/v1

---

## 📱 Endpoint API yang Siap Digunakan

### Anggota
```
GET    /api/v1/anggota                    - Daftar semua anggota
POST   /api/v1/anggota                    - Buat anggota baru
GET    /api/v1/anggota/{id}               - Detail anggota
PUT    /api/v1/anggota/{id}               - Update anggota
DELETE /api/v1/anggota/{id}               - Hapus anggota
```

### Laporan Kasus
```
GET    /api/v1/laporan-kasus              - Daftar laporan
POST   /api/v1/laporan-kasus              - Buat laporan
GET    /api/v1/laporan-kasus/{id}         - Detail laporan
PUT    /api/v1/laporan-kasus/{id}         - Update laporan
DELETE /api/v1/laporan-kasus/{id}         - Hapus laporan
GET    /api/v1/laporan-kasus/anggota/{id} - Laporan per anggota
```

### Jadwal Vaksinasi
```
GET    /api/v1/jadwal-vaksinasi           - Daftar jadwal
POST   /api/v1/jadwal-vaksinasi           - Buat jadwal
GET    /api/v1/jadwal-vaksinasi/{id}      - Detail jadwal
PUT    /api/v1/jadwal-vaksinasi/{id}      - Update jadwal
DELETE /api/v1/jadwal-vaksinasi/{id}      - Hapus jadwal
```

### Forum Diskusi
```
GET    /api/v1/forum-diskusi              - Daftar forum
POST   /api/v1/forum-diskusi              - Buat forum
GET    /api/v1/forum-diskusi/{id}         - Detail forum
PUT    /api/v1/forum-diskusi/{id}         - Update forum
DELETE /api/v1/forum-diskusi/{id}         - Hapus forum
POST   /api/v1/forum-diskusi/{id}/like    - Like forum
```

### Berita Update
```
GET    /api/v1/berita-update              - Daftar berita
POST   /api/v1/berita-update              - Buat berita
GET    /api/v1/berita-update/{id}         - Detail berita
PUT    /api/v1/berita-update/{id}         - Update berita
DELETE /api/v1/berita-update/{id}         - Hapus berita
```

---

## 🎨 Web Routes yang Sudah Ready

### Public Routes
```
GET  /                    - Homepage
GET  /dashboard          - Dashboard (Login Required)
GET  /berita            - Daftar berita
GET  /forum             - Daftar forum diskusi
```

### Anggota Management
```
GET    /anggota          - Daftar anggota
POST   /anggota          - Simpan anggota
GET    /anggota/create   - Form tambah
GET    /anggota/{id}     - Detail anggota
PUT    /anggota/{id}     - Update anggota
DELETE /anggota/{id}     - Hapus anggota
```

### Laporan Kasus
```
GET    /laporan-kasus          - Daftar laporan
POST   /laporan-kasus          - Simpan laporan
GET    /laporan-kasus/create   - Form tambah
GET    /laporan-kasus/{id}     - Detail laporan
```

### Jadwal Vaksinasi
```
GET    /jadwal-vaksinasi          - Daftar jadwal
POST   /jadwal-vaksinasi          - Simpan jadwal
GET    /jadwal-vaksinasi/create   - Form tambah
```

### Forum Diskusi
```
GET    /forum-diskusi          - Daftar forum
POST   /forum-diskusi          - Buat forum
GET    /forum-diskusi/create   - Form buat
GET    /forum-diskusi/{id}     - Detail forum
```

---

## 📊 Contoh Request API dengan cURL

### Menambah Anggota Baru
```bash
curl -X POST http://localhost:8000/api/v1/anggota \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "John Doe",
    "email": "john@example.com",
    "no_hp": "081234567890",
    "alamat": "Jl. Merdeka No. 1",
    "tanggal_lahir": "1990-01-15"
  }'
```

### Mendapatkan Daftar Anggota
```bash
curl http://localhost:8000/api/v1/anggota
```

### Membuat Laporan Kasus
```bash
curl -X POST http://localhost:8000/api/v1/laporan-kasus \
  -H "Content-Type: application/json" \
  -d '{
    "anggota_id": 1,
    "tanggal_laporan": "2024-01-15",
    "tipe_kasus": "positif",
    "gejala": "Demam tinggi, batuk",
    "lokasi_tes": "Rumah Sakit Umum"
  }'
```

---

## 📝 File-File Penting yang Sudah Dibuat

### Models (6)
- ✅ Anggota.php
- ✅ LaporanKasus.php
- ✅ JadwalVaksinasi.php
- ✅ ForumDiskusi.php
- ✅ KomentarForum.php
- ✅ BeritaUpdate.php

### Migrations (6)
- ✅ create_anggota_table
- ✅ create_laporan_kasus_table
- ✅ create_jadwal_vaksinasi_table
- ✅ create_forum_diskusi_table
- ✅ create_komentar_forum_table
- ✅ create_berita_update_table

### API Controllers (6)
- ✅ AnggotaController
- ✅ LaporanKasusController
- ✅ JadwalVaksinasiController
- ✅ ForumDiskusiController
- ✅ KomentarForumController
- ✅ BeritaUpdateController

### Web Controllers (7)
- ✅ DashboardController
- ✅ AnggotaWebController
- ✅ LaporanKasusWebController
- ✅ JadwalVaksinasiWebController
- ✅ ForumDiskusiWebController
- ✅ BeritaUpdateWebController

### Views (10+)
- ✅ dashboard/index
- ✅ anggota/index, create, edit, show
- ✅ laporan-kasus/index, create
- ✅ forum-diskusi/index, create, show
- ✅ berita-update/index

---

## ⚙️ Konfigurasi Lanjutan

### Installing Authentication (Optional)
```bash
composer require laravel/breeze --dev
php artisan breeze:install
npm install
npm run dev
php artisan migrate
```

### Setup Mail (Optional)
Edit `.env`:
```
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

---

## 🐛 Troubleshooting

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Migration not found
```bash
php artisan migrate:fresh
```

### Error: Storage permission denied
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### Clear all caches
```bash
php artisan optimize:clear
```

---

## 📚 Dokumentasi Lengkap
Lihat file `SETUP_KOMINTAS_C19.md` untuk dokumentasi lengkap

---

## 💡 Tips Pengembangan

1. **Test API** gunakan Postman atau Insomnia
2. **Database** gunakan phpMyAdmin atau MySQL Workbench
3. **Debug** enable debug mode di `.env`: `APP_DEBUG=true`
4. **Logs** cek di `storage/logs/laravel.log`

---

**Happy Coding! 🎉**
