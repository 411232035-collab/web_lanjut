# 📊 Panduan Lengkap Dashboard Komunitas C19

## 🎯 Ringkasan

Dashboard Komunitas C19 adalah aplikasi web modern berbasis Laravel yang dirancang untuk memantau dan mengelola data kesehatan komunitas COVID-19 secara efektif. Dashboard ini menyediakan antarmuka yang menarik, responsif, dan user-friendly dengan UI/UX yang dirancang profesional.

---

## ✨ Fitur Utama

### 1. **Dashboard (Halaman Utama)**
- **Statistik Real-time**: Menampilkan total anggota, kasus aktif, program vaksinasi, dan forum diskusi
- **Status Kesehatan**: Visualisasi persentase anggota sehat, sakit, dan dalam pemulihan
- **Status Kasus**: Overview kasus aktif, sembuh, dan meninggal
- **Status Vaksinasi**: Monitoring program vaksinasi (selesai, berjalan, terjadwal)
- **Grafik 7 Hari Terakhir**: 
  - Laporan kasus per hari
  - Program vaksinasi per hari
- **Data Terbaru**:
  - Jadwal vaksinasi mendatang
  - Laporan kasus terbaru
  - Forum diskusi terbaru
  - Berita dan update terbaru

### 2. **Laporan Kasus COVID-19**
- **Daftar Kasus**: Tampilan tabel semua laporan kasus dengan filter dan pencarian
- **Statistik**: Total kasus, kasus aktif, sembuh, dan meninggal
- **Form Pelaporan Lengkap**:
  - Data anggota
  - Tanggal dan status laporan
  - Gejala dan deskripsi kondisi
  - Riwayat tes/pemeriksaan
  - Tanggal gejala dan pemulihan
  - Catatan tambahan
- **Manajemen**: Edit, lihat detail, dan hapus laporan
- **Filter**: Berdasarkan nama anggota dan status kasus

### 3. **Program Vaksinasi**
- **Daftar Jadwal**: Tampilan komprehensif semua jadwal vaksinasi
- **Statistik Vaksinasi**: 
  - Total jadwal
  - Sudah dilaksanakan
  - Sedang berjalan
  - Pembatalan
- **Form Penjadwalan Lengkap**:
  - Informasi jadwal (lokasi, alamat, tanggal, jam)
  - Informasi vaksin (jenis, kuota peserta)
  - Informasi petugas kesehatan
  - Status dan catatan
- **Detail Jadwal**: Lokasi, waktu, jenis vaksin, kuota, petugas kesehatan
- **Manajemen**: Edit, lihat detail, dan hapus jadwal
- **Filter**: Berdasarkan lokasi dan status

### 4. **Forum Diskusi**
- **Diskusi Komunitas**: Platform berbagi pengalaman anggota komunitas
- **Browsing**: Lihat semua topik diskusi dengan kategori
- **Interaksi**: 
  - View count (jumlah pembaca)
  - Comment count (jumlah komentar)
  - Like count (jumlah penyuka)
- **Manajemen**: Buat, edit, dan hapus diskusi
- **Pencarian**: Cari berdasarkan judul atau topik

### 5. **Berita & Update**
- **Grid Card**: Tampilan modern berita dalam bentuk kartu
- **Konten Lengkap**: Judul, deskripsi, gambar, kategori, dan tanggal publikasi
- **Fitur**: 
  - Gambar thumbnail
  - Preview konten
  - Kategori berita
  - Tanggal publikasi
- **Manajemen**: Buat, edit, dan hapus berita
- **Pencarian**: Cari berita berdasarkan judul

---

## 🎨 Desain & UI/UX

### Palet Warna
- **Utama**: 
  - Blue (#3B82F6) - Untuk elemen umum
  - Red (#DC2626) - Untuk laporan kasus (warning)
  - Green (#16A34A) - Untuk program vaksinasi (positif)
  - Purple (#7C3AED) - Untuk forum diskusi
  - Yellow/Orange (#F59E0B) - Untuk berita & update

### Komponen UI
- **Header Gradient**: Gradien warna untuk setiap halaman dengan tema berbeda
- **Statistics Cards**: Kartu statistik dengan border warna dan icon
- **Action Buttons**: Tombol aksi dengan hover effects dan ikon
- **Tables**: Tabel responsif dengan styling modern
- **Forms**: Form dengan input validation dan error messages
- **Progress Bars**: Visual bar untuk persentase status kesehatan
- **Status Badges**: Badge untuk status berbeda (aktif, selesai, dll)

### Responsive Design
- **Desktop**: Layout penuh dengan sidebar dan konten
- **Tablet**: Adaptif dengan grid 2-3 kolom
- **Mobile**: Single column dengan navigasi optimized

---

## 🚀 Cara Menggunakan

### Navigasi Dashboard

#### 1. **Dashboard Utama** 
Akses: `/dashboard`

```
Lihat semua statistik dan ringkasan data komunitas dalam satu halaman
```

#### 2. **Laporan Kasus**
Akses: `/laporan-kasus`

**Membuat Laporan Baru:**
1. Klik tombol "+ Lapor Kasus Baru"
2. Pilih anggota yang melapor
3. Isi informasi kasus (gejala, status, riwayat tes)
4. Klik "Simpan Laporan Kasus"

**Melihat Detail Kasus:**
1. Klik icon 👁️ "Lihat" pada baris kasus
2. Lihat informasi lengkap kasus

**Edit Kasus:**
1. Klik icon ✏️ "Edit" pada baris kasus
2. Ubah informasi yang diperlukan
3. Klik "Simpan"

**Hapus Kasus:**
1. Klik icon 🗑️ "Hapus" pada baris kasus
2. Konfirmasi penghapusan

#### 3. **Program Vaksinasi**
Akses: `/jadwal-vaksinasi`

**Membuat Jadwal Vaksinasi:**
1. Klik tombol "+ Jadwalkan Vaksinasi"
2. Isi informasi jadwal:
   - Lokasi dan alamat
   - Tanggal dan waktu
   - Jenis vaksin
   - Kuota peserta
   - Petugas kesehatan
3. Klik "Simpan Jadwal Vaksinasi"

**Filter Jadwal:**
- Cari berdasarkan lokasi atau anggota
- Filter berdasarkan status (Berjalan, Selesai, Dibatalkan)

#### 4. **Forum Diskusi**
Akses: `/forum-diskusi`

**Membuat Topik Diskusi:**
1. Klik tombol "+ Buat Diskusi"
2. Isi judul dan konten diskusi
3. Pilih kategori diskusi
4. Klik "Simpan Diskusi"

**Berpartisipasi:**
- Lihat jumlah views, comments, dan likes
- Klik "Baca Lengkap" untuk melihat diskusi dan memberikan komentar

#### 5. **Berita & Update**
Akses: `/berita-update`

**Membuat Berita:**
1. Klik tombol "+ Buat Berita"
2. Isi judul berita
3. Tulis konten/deskripsi
4. Upload gambar (opsional)
5. Pilih kategori
6. Klik "Simpan Berita"

**Melihat Berita:**
- Klik "Baca Lengkap" untuk membaca berita lengkap
- Lihat gambar, kategori, dan tanggal publikasi

---

## 📊 Statistik & Analitik

### Data yang Ditampilkan

#### Laporan Kasus
```
Total Kasus = Jumlah semua laporan kasus
Kasus Aktif = Status 'aktif'
Kasus Sembuh = Status 'sembuh'
Kasus Meninggal = Status 'meninggal'
```

#### Status Kesehatan Anggota
```
Sehat = Anggota dengan status kesehatan 'sehat'
Sakit = Anggota dengan status kesehatan 'sakit'
Dalam Pemulihan = Anggota dengan status kesehatan 'recovery'
```

#### Program Vaksinasi
```
Total Jadwal = Semua jadwal vaksinasi
Selesai = Status 'selesai'
Berjalan = Status 'berjalan'
Terjadwal = Belum dimulai
```

#### Grafik 7 Hari Terakhir
- **Laporan Kasus**: Jumlah kasus baru per hari
- **Vaksinasi**: Jumlah jadwal vaksinasi per hari

---

## 🛠️ Fitur Teknis

### Database
Aplikasi menggunakan 6 tabel utama:
1. **anggota** - Data anggota komunitas
2. **laporan_kasus** - Laporan kasus COVID-19
3. **jadwal_vaksinasi** - Jadwal program vaksinasi
4. **forum_diskusi** - Topik diskusi komunitas
5. **komentar_forum** - Komentar pada diskusi
6. **berita_update** - Berita dan update terbaru

### API Endpoints (RESTful)
```
GET    /api/v1/anggota                   - Daftar anggota
POST   /api/v1/anggota                   - Buat anggota
GET    /api/v1/laporan-kasus             - Daftar kasus
POST   /api/v1/laporan-kasus             - Buat laporan
GET    /api/v1/jadwal-vaksinasi          - Daftar jadwal
POST   /api/v1/jadwal-vaksinasi          - Buat jadwal
GET    /api/v1/forum-diskusi             - Daftar diskusi
POST   /api/v1/forum-diskusi             - Buat diskusi
GET    /api/v1/berita-update             - Daftar berita
POST   /api/v1/berita-update             - Buat berita
```

### Teknologi Stack
- **Backend**: Laravel 8/9/10
- **Frontend**: Blade Templates
- **Styling**: Tailwind CSS
- **Database**: MySQL/MariaDB
- **Build Tool**: Vite/Webpack

---

## 📋 Checklist Setup

- [x] Dashboard dengan statistik lengkap
- [x] Laporan Kasus dengan CRUD lengkap
- [x] Program Vaksinasi dengan manajemen lengkap
- [x] Forum Diskusi dengan fitur diskusi
- [x] Berita & Update dengan manajemen konten
- [x] UI/UX modern dengan Tailwind CSS
- [x] Form validation dan error handling
- [x] Responsive design untuk semua device
- [x] Filter dan pencarian
- [x] Pagination untuk data besar
- [x] Status badges dan visual indicators
- [x] Grafik statistik 7 hari terakhir

---

## 🔐 Keamanan

- Form CSRF protection (@csrf pada setiap form)
- Method spoofing untuk DELETE dan PUT (@method('DELETE'))
- Input validation pada setiap form
- Error messages yang informatif
- Pagination untuk mencegah loading data berlebihan

---

## 📱 Browser Compatibility

Dashboard ini kompatibel dengan:
- ✅ Chrome/Edge (versi terbaru)
- ✅ Firefox (versi terbaru)
- ✅ Safari (versi terbaru)
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)

---

## 💡 Tips Penggunaan

1. **Update Data Teratur**: Perbarui laporan kasus dan jadwal vaksinasi secara berkala
2. **Gunakan Filter**: Manfaatkan filter untuk mencari data spesifik dengan cepat
3. **Monitor Statistik**: Pantau statistik di dashboard untuk melihat trend
4. **Komunikasi**: Gunakan forum diskusi untuk komunikasi antar anggota
5. **Informasi Terpercaya**: Pastikan berita dan update selalu akurat dan terpercaya

---

## 📞 Dukungan

Untuk pertanyaan atau masalah teknis, silakan hubungi:
- Email: admin@komunitasc19.com
- WhatsApp: +62 8xx xxxx xxxx
- Dokumentasi: Lihat file SETUP_KOMINTAS_C19.md

---

## 📄 Lisensi

Dashboard Komunitas C19 adalah proyek open-source dengan lisensi MIT.

---

**Terakhir Diupdate**: April 2026
**Versi**: 1.0.0

Selamat menggunakan Dashboard Komunitas C19! 🎉
