# 🏥 Proyek Komunitas COVID-19 (Komintas C19)

Dokumentasi lengkap setup dan penggunaan Proyek Komunitas COVID-19 berbasis Laravel.

---

## 📋 Daftar Isi yang Telah Dibuat

### 1. **Database Migrations** (6 file)
✅ Sudah dibuat di folder `database/migrations/`

- `2024_01_01_000001_create_anggota_table.php` - Tabel anggota/member
- `2024_01_01_000002_create_laporan_kasus_table.php` - Tabel laporan kasus COVID-19
- `2024_01_01_000003_create_jadwal_vaksinasi_table.php` - Tabel jadwal vaksinasi
- `2024_01_01_000004_create_forum_diskusi_table.php` - Tabel forum diskusi
- `2024_01_01_000005_create_komentar_forum_table.php` - Tabel komentar di forum
- `2024_01_01_000006_create_berita_update_table.php` - Tabel berita dan update

### 2. **Models** (6 file)
✅ Sudah dibuat di folder `app/Models/`

- `Anggota.php` - Model untuk anggota komunitas
- `LaporanKasus.php` - Model untuk laporan kasus
- `JadwalVaksinasi.php` - Model untuk jadwal vaksinasi
- `ForumDiskusi.php` - Model untuk forum diskusi
- `KomentarForum.php` - Model untuk komentar forum
- `BeritaUpdate.php` - Model untuk berita dan update

### 3. **API Controllers** (6 file)
✅ Sudah dibuat di folder `app/Http/Controllers/Api/`

- `AnggotaController.php` - API CRUD untuk anggota
- `LaporanKasusController.php` - API CRUD untuk laporan kasus
- `JadwalVaksinasiController.php` - API CRUD untuk jadwal vaksinasi
- `ForumDiskusiController.php` - API untuk forum diskusi
- `KomentarForumController.php` - API untuk komentar forum
- `BeritaUpdateController.php` - API untuk berita dan update

### 4. **Web Controllers** (7 file)
✅ Sudah dibuat di folder `app/Http/Controllers/`

- `DashboardController.php` - Dashboard utama
- `AnggotaWebController.php` - Web interface CRUD anggota
- `LaporanKasusWebController.php` - Web interface CRUD laporan kasus
- `JadwalVaksinasiWebController.php` - Web interface CRUD jadwal vaksinasi
- `ForumDiskusiWebController.php` - Web interface forum diskusi
- `BeritaUpdateWebController.php` - Web interface berita dan update

### 5. **Routes**
✅ Sudah dikonfigurasi di `routes/api.php` dan `routes/web.php`

**API Routes (v1):**
```
GET    /api/v1/berita-update
GET    /api/v1/forum-diskusi
POST   /api/v1/anggota
GET    /api/v1/laporan-kasus
POST   /api/v1/jadwal-vaksinasi
... dan lainnya
```

**Web Routes:**
```
GET    /dashboard
GET    /anggota
POST   /anggota
GET    /forum-diskusi
GET    /berita
... dan lainnya
```

### 6. **Views (Blade Templates)** - Mulai Dibuat
✅ Sudah dibuat di folder `resources/views/`

**Sudah Siap:**
- `dashboard/index.blade.php` - Dashboard utama
- `anggota/index.blade.php` - Daftar anggota
- `anggota/create.blade.php` - Form tambah anggota
- `anggota/show.blade.php` - Detail anggota
- `anggota/edit.blade.php` - Form edit anggota
- `berita-update/index.blade.php` - Daftar berita
- `forum-diskusi/index.blade.php` - Daftar forum diskusi

**Masih Perlu Dibuat:**
- Folder untuk laporan-kasus, jadwal-vaksinasi, dan views lainnya

---

## ⚙️ Setup & Running Project

### 1. **Install Dependencies**
```bash
composer install
npm install
```

### 2. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

### 3. **Setup Database**
```bash
# Update .env dengan database Anda
# DB_HOST=localhost
# DB_DATABASE=nama_database
# DB_USERNAME=root
# DB_PASSWORD=

php artisan migrate
```

### 4. **Run Development Server**
```bash
php artisan serve
# Buka: http://localhost:8000
```

### 5. **Build Assets**
```bash
npm run dev   # Development
npm run build # Production
```

---

## 📊 Struktur Database

### Tabel `anggota`
```
id, nama, email, no_hp, alamat, tanggal_lahir,
status_vaksin (belum/dosis1/dosis2/dosis3/lengkap),
status_kesehatan (sehat/sakit/isolasi/pulih),
terdaftar_pada, updated_at, deleted_at
```

### Tabel `laporan_kasus`
```
id, anggota_id, tanggal_laporan,
tipe_kasus (positif/suspect/kontak_erat/negatif),
gejala, lokasi_tes, tanggal_tes, tanggal_sembuh, catatan,
created_at, updated_at, deleted_at
```

### Tabel `jadwal_vaksinasi`
```
id, anggota_id, dosis (dosis1/dosis2/dosis3/booster),
tanggal_jadwal, lokasi_vaksin, jenis_vaksin,
status (terjadwal/selesai/dibatalkan),
tanggal_selesai, petugas_vaksin, catatan,
created_at, updated_at, deleted_at
```

### Tabel `forum_diskusi`
```
id, anggota_id, judul, konten,
kategori (umum/kesehatan/vaksinasi/pencegahan),
views, likes, created_at, updated_at, deleted_at
```

### Tabel `komentar_forum`
```
id, forum_diskusi_id, anggota_id, konten, likes,
created_at, updated_at, deleted_at
```

### Tabel `berita_update`
```
id, judul, konten, penulis,
kategori (update/edukasi/pemberitahuan/tips),
gambar, views, dipublikasikan, tanggal_publikasi,
created_at, updated_at, deleted_at
```

---

## 🔌 API Endpoints

### Authentication
- POST `/api/v1/login` - Login
- POST `/api/v1/logout` - Logout

### Anggota (Public & Auth)
- GET `/api/v1/anggota` - Daftar anggota
- POST `/api/v1/anggota` - Buat anggota (Auth)
- GET `/api/v1/anggota/{id}` - Detail anggota
- PUT `/api/v1/anggota/{id}` - Update anggota (Auth)
- DELETE `/api/v1/anggota/{id}` - Hapus anggota (Auth)

### Laporan Kasus (Auth)
- GET `/api/v1/laporan-kasus` - Daftar laporan
- POST `/api/v1/laporan-kasus` - Buat laporan
- GET `/api/v1/laporan-kasus/{id}` - Detail laporan
- PUT `/api/v1/laporan-kasus/{id}` - Update laporan
- DELETE `/api/v1/laporan-kasus/{id}` - Hapus laporan
- GET `/api/v1/laporan-kasus/anggota/{anggota_id}` - Laporan per anggota

### Jadwal Vaksinasi (Auth)
- GET `/api/v1/jadwal-vaksinasi` - Daftar jadwal
- POST `/api/v1/jadwal-vaksinasi` - Buat jadwal
- GET `/api/v1/jadwal-vaksinasi/{id}` - Detail jadwal
- PUT `/api/v1/jadwal-vaksinasi/{id}` - Update jadwal
- DELETE `/api/v1/jadwal-vaksinasi/{id}` - Hapus jadwal
- GET `/api/v1/jadwal-vaksinasi/anggota/{anggota_id}` - Jadwal per anggota

### Forum Diskusi (Public & Auth)
- GET `/api/v1/forum-diskusi` - Daftar forum
- GET `/api/v1/forum-diskusi/{id}` - Detail forum
- GET `/api/v1/forum-diskusi/kategori/{kategori}` - Forum per kategori
- POST `/api/v1/forum-diskusi` - Buat forum (Auth)
- PUT `/api/v1/forum-diskusi/{id}` - Update forum (Auth)
- DELETE `/api/v1/forum-diskusi/{id}` - Hapus forum (Auth)
- POST `/api/v1/forum-diskusi/{id}/like` - Like forum (Auth)

### Komentar Forum (Public & Auth)
- GET `/api/v1/komentar-forum` - Daftar komentar
- POST `/api/v1/komentar-forum` - Buat komentar (Auth)
- GET `/api/v1/komentar-forum/{id}` - Detail komentar
- PUT `/api/v1/komentar-forum/{id}` - Update komentar (Auth)
- DELETE `/api/v1/komentar-forum/{id}` - Hapus komentar (Auth)
- POST `/api/v1/komentar-forum/{id}/like` - Like komentar (Auth)
- GET `/api/v1/forum-diskusi/{forum_diskusi_id}/komentar` - Komentar per forum

### Berita & Update (Public & Auth)
- GET `/api/v1/berita-update` - Daftar berita
- GET `/api/v1/berita-update/{id}` - Detail berita
- GET `/api/v1/berita-update/kategori/{kategori}` - Berita per kategori
- POST `/api/v1/berita-update` - Buat berita (Auth)
- PUT `/api/v1/berita-update/{id}` - Update berita (Auth)
- DELETE `/api/v1/berita-update/{id}` - Hapus berita (Auth)

---

## 🚀 Fitur Utama

### ✅ Sudah Diimplementasi:
1. **CRUD Anggota** - Manajemen data member komunitas
2. **CRUD Laporan Kasus** - Tracking kasus COVID-19
3. **CRUD Jadwal Vaksinasi** - Jadwal dan tracking vaksinasi
4. **Forum Diskusi** - Tempat berbincang member
5. **Komentar Forum** - Reply di forum diskusi
6. **Berita & Update** - Publikasi berita penting
7. **API RESTful** - Untuk integrasi mobile/apps
8. **Web Interface** - Dashboard dan management panel
9. **Soft Deletes** - Data tidak benar-benar dihapus
10. **Pagination** - Untuk data banyak

### 🔄 Relasi Database yang Sudah Setup:
- Anggota ↔ Laporan Kasus (1 ke Many)
- Anggota ↔ Jadwal Vaksinasi (1 ke Many)
- Anggota ↔ Forum Diskusi (1 ke Many)
- Anggota ↔ Komentar Forum (1 ke Many)
- Forum Diskusi ↔ Komentar Forum (1 ke Many)

---

## 📄 Sumber Daya Tambahan

### Dokumentasi View yang Perlu Dibuat:
- `laporan-kasus/index.blade.php` - Daftar laporan kasus
- `laporan-kasus/create.blade.php` - Form buat laporan
- `laporan-kasus/show.blade.php` - Detail laporan
- `laporan-kasus/edit.blade.php` - Form edit laporan

- `jadwal-vaksinasi/index.blade.php` - Daftar jadwal
- `jadwal-vaksinasi/create.blade.php` - Form buat jadwal
- `jadwal-vaksinasi/show.blade.php` - Detail jadwal
- `jadwal-vaksinasi/edit.blade.php` - Form edit jadwal

- `forum-diskusi/create.blade.php` - Form buat diskusi
- `forum-diskusi/show.blade.php` - Detail diskusi + komentar
- `forum-diskusi/edit.blade.php` - Form edit diskusi

- `berita-update/create.blade.php` - Form buat berita
- `berita-update/show.blade.php` - Detail berita
- `berita-update/edit.blade.php` - Form edit berita

- `layouts/app.blade.php` - Layout utama (jika belum ada)

---

## 🛠️ Pengembangan Lanjutan Opsional

1. **Authentication** - Login/Register (gunakan Laravel Breeze atau Jetstream)
2. **Notifications** - Email/SMS notifikasi vaksinasi
3. **Charts & Analytics** - Dashboard analytics COVID-19
4. **Export** - Export laporan ke Excel/PDF
5. **Search & Filter** - Pencarian lanjutan
6. **Roles & Permission** - Admin, Moderator, User
7. **Image Compression** - Compress gambar berita
8. **Queue Jobs** - Background processing

---

## ❓ Bantuan & Troubleshooting

### Error "Class not found"
```bash
composer dump-autoload
```

### Migration Error
```bash
php artisan migrate:fresh --seed
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

**Dibuat dengan ❤️ untuk Komunitas COVID-19**
