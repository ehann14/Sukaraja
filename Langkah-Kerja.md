# PROJECT: KELURAHAN SUKARAJA — MIGRASI DESAIN KE LARAVEL + BACKEND ADMIN

Repo: https://github.com/ehann14/Sukaraja
Referensi desain: folder `konsep sukaraja/` (7 halaman HTML + Style.css + Layout.js + berita.js + 1.jpeg)

Stack (sudah ada di repo): Laravel 13, PHP 8.3, Blade, Vite, Tailwind 4, Pest, SQLite (dev).
Tambahan: Filament 5 untuk panel admin (verifikasi instalasi di Milestone 5).

Tujuan:

* Tampilan website publik **identik** dengan folder konsep
* Semua data berasal dari database, tidak ada data hardcode di Blade/JS
* Ada backend + login admin: pegawai kelurahan bisa menambah/mengubah/menghapus berita dan memperbarui data website tanpa menyentuh kode (syarat dari client)

---

# URUTAN MILESTONE

```text
0   Setup & repo
1   Layout & asset
2   Route & halaman statis
3   Beranda (tampilan)
4   Database
5   Backend & panel admin
6   Informasi / berita (dinamis)
7   Pelayanan (dinamis)
8   Data kelurahan & statistik (dinamis)
9   Cek pengajuan
10  Form kontak
11  Polish + testing
12  Deploy
```

Panel admin dikerjakan SEBELUM halaman publik dibuat dinamis, supaya
data bisa langsung diisi lewat admin dan halaman publik dibangun di atas data yang bisa diedit.

---

# MILESTONE 0 — SETUP & REPO

Kerjakan:

* Hapus sisa konflik merge di `README.md` (`<<<<<<< HEAD`, `=======`, `>>>>>>>`)
* Tulis README: cara install dan menjalankan proyek
* Pastikan `.env` tidak ter-commit
* Aturan Git: tidak commit langsung ke `main`, satu tugas satu branch, wajib Pull Request + 1 review

Jalankan di laptop masing-masing:

```text
composer setup
npm run dev
php artisan serve
```

Selesai jika: semua anggota tim bisa membuka `localhost:8000`.

---

# MILESTONE 1 — LAYOUT & ASSET

Gunakan:

```text
resources/views/layouts/app.blade.php
resources/css/app.css
resources/js/app.js
public/images/hero.jpg
```

Buat:

* Layout Blade berisi header, footer, tombol WhatsApp, `@yield('content')` (pengganti `Layout.js`)
* Menu aktif memakai `request()->routeIs()`, bukan JavaScript
* Pindahkan `Style.css` ke `app.css` sebagai CSS biasa (JANGAN ditulis ulang ke Tailwind)
* Gabungkan CSS inline `Index.html` (hero dengan foto) ke `app.css`
* Pindahkan JS umum ke `app.js`: menu mobile, header scroll, reveal, count-up, bar animasi
* Semua nama file aset huruf kecil

Selesai jika: layout tampil sama dengan header/footer di konsep, termasuk di HP.

---

# MILESTONE 2 — ROUTE & HALAMAN STATIS

Gunakan:

```text
GET /                 → beranda
GET /tentang
GET /informasi
GET /data-kelurahan
GET /peta-rw
GET /pelayanan
GET /kontak
```

Buat (salin isi `<body>` tiap halaman ke Blade, bungkus `@extends('layouts.app')`):

* Tentang
* Peta RW (iframe peta)
* Kontak (tampilan dulu)
* Data Kelurahan (tampilan dulu)

Selesai jika: ke-7 halaman terbuka dari Laravel dan semua link menu berfungsi.

---

# MILESTONE 3 — BERANDA

Buat:

* Hero + tombol aksi
* Popup pengumuman
* Statistik (count-up)
* Kartu layanan unggulan
* Bar kinerja (animasi persen)
* Berita terbaru (3 teratas)
* Grid Instagram
* Form Cek Pengajuan (tampilan saja, aktif di Milestone 9)

Selesai jika: beranda sama persis dengan `Index.html`.

---

# MILESTONE 4 — DATABASE

Buat migration, model, dan seeder:

```text
users        : bawaan Laravel + kolom `role` (admin / editor)
beritas      : id, slug (unique), kategori, tanggal, judul, ringkasan, isi, gambar, status (draft/terbit)
layanans     : id, slug (unique), nama, kategori, estimasi, deskripsi, persyaratan (json)
rws          : id, nomor, laki_laki, perempuan
statistiks   : id, kunci (unique), label, nilai, tipe (angka/persen), urutan
pengajuans   : id, nomor (unique), layanan_id, status, catatan
pesans       : id, nama, telepon, tipe, pesan, dibaca
pengaturans  : id, kunci (unique), nilai
```

Seeder wajib memakai data asli dari folder konsep:

* 6 berita dari `berita.js`
* 6 layanan dari array `S` di `pelayanan.html`
* Data penduduk per RW dari `data-kelurahan.html`
* Angka statistik dan persentase kinerja dari `Index.html`
* Pengaturan: nomor WA, telepon, alamat, email, Instagram, Facebook, teks popup pengumuman
* 1 akun admin awal (email dan password dari `.env`, BUKAN hardcode di kode)

Selesai jika: `php artisan migrate:fresh --seed` berhasil tanpa error.

---

# MILESTONE 5 — BACKEND & PANEL ADMIN

Tujuan: pegawai kelurahan bisa login, lalu menambah/mengubah/menghapus
berita dan seluruh data website TANPA menyentuh kode.
Perubahan di admin harus langsung tampil di halaman publik.

Teknologi:

* Filament 5 (panel admin siap pakai, kompatibel dengan Laravel 13 + PHP 8.3)
* Verifikasi dulu: `composer require filament/filament` berhasil tanpa konflik
* Jika gagal: fallback Laravel Breeze + CRUD Blade manual
* CSS panel admin terpisah dari CSS website publik (jangan dicampur)

Gunakan:

```text
GET  /admin/login
POST /admin/logout
/admin                  → dashboard
/admin/beritas
/admin/layanans
/admin/rws
/admin/statistiks
/admin/pengajuans
/admin/pesans
/admin/pengaturan
/admin/users
```

## 5.1 Login & keamanan

* Login admin dengan email + password
* Semua halaman `/admin` hanya bisa diakses setelah login
* Peran: `admin` (akses penuh, kelola user) dan `editor` (hanya konten)
* Hanya admin yang bisa menambah/menghapus user
* Rate limit login, logout otomatis jika tidak aktif
* Paksa ganti password awal saat login pertama

## 5.2 Kelola Berita / Pengumuman / Kegiatan

* Tabel daftar: judul, kategori, tanggal, status; ada pencarian dan filter kategori
* Form tambah/edit: judul, slug (otomatis dari judul), kategori
  (Berita / Pengumuman / Kegiatan), tanggal, ringkasan, isi (rich text), gambar
* Upload gambar: validasi tipe (jpg/png/webp) dan ukuran maksimal, nama file diacak
* Status: Draft / Terbit (draft TIDAK tampil di website publik)
* Hapus dengan konfirmasi
* Hasil: berita yang diterbitkan langsung muncul di Beranda dan halaman Informasi

## 5.3 Kelola Data

* Layanan: nama, kategori, estimasi waktu, deskripsi, daftar persyaratan (bisa tambah/hapus baris)
* Data RW: nomor RW, jumlah laki-laki, jumlah perempuan (total dihitung otomatis)
* Statistik Beranda: angka yang tampil di kotak statistik
* Kinerja: nilai persen pada bar "kinerja" di Beranda
* Popup pengumuman Beranda: aktif/nonaktif, judul, isi
* Pengaturan umum: nomor WhatsApp, telepon, alamat, email, Instagram, Facebook
  (menggantikan semua placeholder `08xxxxxxxxxx`, `username_instagram`, `wa.me/628xxxxxxxxxx`)
* (Opsional, tanyakan ke client) Isi halaman Tentang: visi, misi, profil

## 5.4 Kelola Pengajuan & Pesan

* Pengajuan: tambah nomor pengajuan baru, pilih layanan, ubah status
  (Diterima / Diproses / Selesai / Ditolak) + catatan
* Pesan dari form Kontak: lihat daftar, buka detail, tandai sudah dibaca
* Badge jumlah pesan belum dibaca di menu

## 5.5 Dashboard admin

* Kartu: jumlah berita, layanan, pesan belum dibaca, pengajuan diproses
* Daftar 5 pesan terbaru

## 5.6 Aturan wajib

* Semua input divalidasi di server
* Isi berita dibersihkan (cegah XSS)
* File upload disimpan di `storage`, jalankan `php artisan storage:link`
* Jangan ada fitur yang tampil bisa diklik tapi tidak tersimpan ke database
* Setiap perubahan data di admin harus terbaca oleh halaman publik

Selesai jika:

* Admin bisa login
* Tambah berita di admin → muncul di Beranda dan Informasi
* Edit nomor WA di Pengaturan → tombol WhatsApp di semua halaman ikut berubah
* Ubah data RW → tabel di Data Kelurahan ikut berubah
* Akun tanpa login tidak bisa membuka `/admin`

---

# MILESTONE 6 — INFORMASI / BERITA (HALAMAN PUBLIK)

Gunakan:

```text
GET /informasi?kategori=Berita
GET /informasi/{slug}
```

Buat:

* Daftar berita berstatus Terbit dari database (data dikelola di admin)
* Filter kategori: Semua, Berita, Pengumuman, Kegiatan
* Pagination
* Halaman detail berita (link "Baca selengkapnya" tidak boleh lagi `href="#"`)
* Berita terbaru di Beranda dari database
* Draft tidak boleh tampil, slug tidak ditemukan → halaman 404

---

# MILESTONE 7 — PELAYANAN (HALAMAN PUBLIK)

Gunakan:

```text
GET /pelayanan?kategori=Kependudukan&q=kartu
GET /pelayanan#{slug}
```

Buat:

* Daftar layanan dari database (data dikelola di admin)
* Pencarian
* Filter kategori
* Persyaratan per layanan
* Empty state: "Layanan tidak ditemukan."

---

# MILESTONE 8 — DATA KELURAHAN & STATISTIK (HALAMAN PUBLIK)

Buat:

* Tabel penduduk per RW dari tabel `rws`
* Total dihitung otomatis (jangan diketik manual)
* Statistik dan kinerja Beranda dari tabel `statistiks`
* Peta RW memakai data RW

---

# MILESTONE 9 — CEK PENGAJUAN

Gunakan:

```text
POST /cek-pengajuan
```

Buat:

* Input nomor → cari di tabel `pengajuans` (diisi dan diubah statusnya oleh admin)
* Tampilkan HANYA: nomor, layanan, status, catatan
* JANGAN tampilkan data pribadi pemohon
* Rate limit (maks 10 percobaan/menit per IP)
* Pesan jika nomor tidak ditemukan

---

# MILESTONE 10 — FORM KONTAK

Gunakan:

```text
POST /kontak
```

Buat:

* Validasi (nama dan pesan wajib, telepon format valid)
* Simpan ke tabel `pesans` (terbaca di admin)
* Pesan sukses setelah kirim
* Proteksi spam (rate limit + honeypot)
* Tombol WhatsApp tetap ada sebagai alternatif

---

# MILESTONE 11 — POLISH + TESTING

Periksa:

* Semua placeholder sudah diganti (`08xxxxxxxxxx`, `username_instagram`, `wa.me/628xxxxxxxxxx`, "Jl. (isi alamat)")
* Loading, error, dan empty state
* Validasi form
* Responsive: mobile, tablet, desktop
* Autentikasi dan otorisasi admin (editor tidak bisa membuka menu user)
* Halaman 404 dan 500 dengan tampilan sesuai desain
* Ejaan dan konten
* Uji coba panel admin oleh calon pengguna sebenarnya (pegawai kelurahan)

Buat tes Pest:

* Setiap halaman publik mengembalikan status 200
* Berita draft tidak tampil di publik, berita terbit tampil
* Cek Pengajuan: nomor valid, tidak valid, rate limit
* Form Kontak: validasi dan penyimpanan
* Route `/admin` ditolak jika belum login
* Peran editor tidak bisa mengelola user

Optimalkan:

* Kompres foto (`1.jpeg` ±168 KB)
* Eager loading (cegah N+1 query)
* Cache untuk pengaturan dan statistik (cache dibersihkan saat data diubah di admin)
* Komponen Blade dipakai ulang

SEO: title, meta description, favicon, `robots.txt`, sitemap.

---

# MILESTONE 12 — DEPLOY

Kerjakan:

* `.env` produksi: `APP_DEBUG=false`, `APP_ENV=production`
* Database produksi (MySQL jika hosting mendukung)
* `npm run build`
* `php artisan migrate --force`
* `php artisan storage:link`
* Ganti password admin awal dengan password kuat, backup database terjadwal
* Uji seluruh alur di server, termasuk login admin dan upload gambar

---

# STRUKTUR PROJECT

Gunakan:

```text
app/
├── Filament/
│   └── Resources/          (Berita, Layanan, Rw, Statistik, Pengajuan, Pesan, User)
├── Http/
│   ├── Controllers/
│   │   ├── BerandaController.php
│   │   ├── BeritaController.php
│   │   ├── LayananController.php
│   │   ├── DataKelurahanController.php
│   │   ├── PengajuanController.php
│   │   └── KontakController.php
│   └── Requests/
├── Models/
└── Services/
resources/
├── views/
│   ├── layouts/
│   ├── components/
│   └── pages/
├── css/
└── js/
database/
├── migrations/
├── seeders/
└── factories/
tests/
```

Logika bisnis berada di Controller/Service/Model.
Jangan menaruh query database langsung di file Blade.

---

# ATURAN DATA

* Jangan hardcode data berita, layanan, RW, statistik, atau kontak di Blade/JS
* Semua kontak (WA, telepon, alamat, IG) dibaca dari tabel `pengaturans`
* Jangan hardcode URL, gunakan `route()` dan `asset()`
* Konfigurasi sensitif (termasuk akun admin awal) hanya di `.env`
* Semua input form wajib divalidasi di server (FormRequest)
* Data hanya diubah lewat panel admin, bukan lewat edit kode

---

# PEMBAGIAN TIM

```text
Dev 1     : Milestone 0, 4, 5 (login, peran, keamanan, resource Berita), 9 + review semua PR
Dev 2     : Milestone 1, 3, 5 (resource Layanan, Statistik, Pengaturan), 7
Pemula 1  : Milestone 8 (isi data lewat admin), 11 (ganti placeholder, QA, catat bagian admin yang membingungkan)
Pemula 2  : Milestone 2 (Tentang, Peta RW, Kontak), 5 (resource Data RW dan Pesan, dibimbing Dev 1), 6 (bersama Dev 2)
```

Aturan kerja:

* Satu file, satu orang pada satu waktu (terutama `layouts/app.blade.php`, `routes/web.php`, `app.css`)
* Buntu lebih dari 30 menit → tanya pasangan
* Commit kecil dan sering dengan pesan jelas

---

# HAL YANG PERLU DIKONFIRMASI KE CLIENT

* Siapa saja yang akan mengelola website (menentukan peran admin dan editor)
* Apakah halaman Tentang (visi dan misi) juga harus bisa diedit
* Apakah Cek Pengajuan akan dipakai, dan siapa yang memasukkan nomor pengajuan ke sistem
* Hosting yang dipakai dan deadline

---

# FINAL USER FLOW

Admin:

```text
Login
 ↓
Tambah Berita (status Terbit)
 ↓
Berita muncul di Beranda dan Informasi
 ↓
Ubah data (layanan, RW, statistik, kontak)
 ↓
Halaman publik langsung menampilkan data terbaru
 ↓
Update status Pengajuan + baca pesan masuk
```

Warga:

```text
Buka Beranda
 ↓
Lihat Berita / Pengumuman terbaru
 ↓
Buka Pelayanan
 ↓
Cari layanan + baca persyaratan
 ↓
Ajukan di kantor / hubungi via WA atau form Kontak
 ↓
Cek Pengajuan dengan nomor
 ↓
Lihat status
```

Prioritaskan tampilan yang identik dengan desain, data yang benar-benar dari database yang bisa diedit lewat admin, dan kode yang mudah dirawat tim.

Jangan membuat fitur dummy yang terlihat bekerja tetapi tidak terhubung ke database.