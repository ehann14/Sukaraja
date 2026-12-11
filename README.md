# Website Kelurahan Sukaraja

Website resmi **Kelurahan Sukaraja**, Kecamatan Cicendo, Kota Bandung: portal informasi dan pelayanan publik, lengkap dengan panel admin agar pegawai kelurahan bisa memperbarui data tanpa menyentuh kode.

> **Status:** dalam pengembangan. Desain dimigrasikan dari prototipe HTML statis ke Laravel. Lihat [Status fitur](#status-fitur).

## Fitur

**Website publik**

* **Beranda**: hero, Statistik Penduduk (dihitung otomatis dari data RW), sambutan Lurah, slider 7 layanan unggulan, struktur pegawai, Keseluruhan Performa, jam dan lokasi kantor, serta popup pengumuman
* **Tentang**: profil dan bagan struktur organisasi kelurahan
* **Informasi**: tautan dan kanal resmi (Prima Sukaraja, Smartkan, Instagram, WhatsApp, dan lainnya)
* **Pelayanan**: daftar layanan, persyaratan, pencarian, filter kategori, dan FAQ
* **Data Kelurahan**: jumlah penduduk, KK, agama, dan penduduk tidak tetap per RW, ditambah daftar pengurus RT/RW
* **Peta RW**: peta batas wilayah tiap RW

**Panel admin** (`/admin/login`)

Menu dikelompokkan sesuai halaman website yang dikelolanya:

| Grup menu | Isi |
|---|---|
| Dashboard | Ringkasan data |
| Beranda | Sambutan Lurah, **Performa Layanan** (bar Keseluruhan Performa), Pengumuman (popup) |
| Tentang | Struktur Organisasi |
| Informasi | Tautan & Kanal |
| Data & Peta RW | Data Kelurahan (per RW), Pengurus RT/RW, Peta Wilayah RW |
| Pelayanan | Daftar Pelayanan, FAQ |
| Pemantauan | Statistik Kunjungan, Log Aktivitas |

Kemudahan di panel admin:

* Sidebar bisa disembunyikan penuh lewat tombol ☰ di top bar. Pilihannya diingat di browser.
* Tiap grup menu bisa dilipat dengan mengklik judul grupnya (BERANDA, TENTANG, dan seterusnya). Grup yang berisi halaman aktif selalu terbuka.
* Setiap tambah, ubah, dan hapus data otomatis tercatat di **Log Aktivitas**.
* Kunjungan website dicatat (tanpa bot dan tanpa admin yang sedang login) dan bisa dilihat di **Statistik Kunjungan**.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | Blade, CSS, JavaScript (Vite, Tailwind CSS 4) |
| Panel admin | Panel buatan sendiri (controller, Blade, `public/css/admin.css`, `public/js/admin.js`) |
| Database | MySQL / MariaDB (`kelurahan_db`) |
| Testing | Pest |
| Kode rapi | Laravel Pint |

## Prasyarat

Pastikan sudah terpasang:

* **PHP 8.3 atau lebih baru** (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
* **Composer 2**
* **MySQL atau MariaDB**
* **Node.js** (versi LTS terbaru) dan npm
* **Git**

Pengguna Windows: paling mudah memakai [Laragon](https://laragon.org) atau XAMPP, yang sudah membawa PHP, MySQL, dan phpMyAdmin.

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/ehann14/Sukaraja.git
cd Sukaraja

# 2. Salin pengaturan lalu isi koneksi database di .env
cp .env.example .env
```

Buat database kosong bernama `kelurahan_db` (lewat phpMyAdmin atau `CREATE DATABASE kelurahan_db;`). Pengaturan bawaan di `.env.example`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kelurahan_db
DB_USERNAME=root
DB_PASSWORD=
```

Lalu:

```bash
# 3. Install dependensi, generate key, migrasi, dan build asset
composer setup
```

Jalankan dua perintah ini di **dua terminal terpisah**:

```bash
# Terminal 1: compile CSS/JS
npm run dev

# Terminal 2: jalankan server
php artisan serve
```

Buka **http://localhost:8000**. Jika halaman muncul, instalasi berhasil.

### Mengisi data awal

```bash
php artisan db:seed
```

Seeder mengisi daftar layanan, struktur organisasi, dan rekap kependudukan awal. Data RW, RT, dan angka penduduk selanjutnya diisi dan diperbarui lewat panel admin.

Alternatif: impor file `kelurahan_db.sql` (hasil ekspor phpMyAdmin) ke database `kelurahan_db` bila ingin memakai data yang sudah terisi.

> `php artisan migrate:fresh --seed` **menghapus seluruh isi database**. Jangan dijalankan di server produksi.

### Akun admin

Login memakai **username** dan password di **http://localhost:8000/admin/login**. Tidak ada tombol login di website publik, admin masuk lewat alamat tersebut.

Buat akun admin lewat tinker:

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'Administrator',
    'username' => 'admin',
    'email' => 'admin@sukaraja.local',
    'password' => bcrypt('ganti-dengan-password-kuat'),
]);
```

> Tabel `users` harus punya kolom `username` (sudah ada di `kelurahan_db.sql`). Jangan pernah meng-commit file `.env`, dan jangan memakai password contoh di server produksi.

## Perintah yang sering dipakai

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server lokal |
| `npm run dev` | Compile asset sambil mengembangkan |
| `npm run build` | Compile asset untuk produksi |
| `php artisan migrate` | Menjalankan migrasi database |
| `php artisan db:seed` | Mengisi data awal (layanan, struktur organisasi, rekap) |
| `php artisan optimize:clear` | Membersihkan cache config, route, dan view |
| `php artisan test` | Menjalankan semua tes |
| `./vendor/bin/pint` | Merapikan gaya kode PHP |

## Struktur folder

```text
app/
├── Http/Controllers/        Controller halaman publik (Beranda, Tentang, Informasi, ...)
├── Http/Controllers/Admin/  Controller panel admin (Sambutan, Kinerja, Rw, Layanan, ...)
├── Http/Middleware/         CatatKunjungan, CatatAktivitasAdmin
├── Models/                  Model Eloquent (Rw, Rt, Layanan, Kinerja, Sambutan, ...)
└── Support/                 Helper (foto pengurus, batas wilayah peta, perkecil gambar)
database/
├── migrations/              Struktur tabel
└── seeders/                 Data awal
resources/
├── views/
│   ├── layouts/             Layout website publik
│   ├── pages/               Halaman publik (beranda, tentang, pelayanan, ...)
│   └── admin/               Halaman panel admin (layouts, dashboard, kinerja, ...)
├── css/app.css              Gaya website publik
└── js/app.js                JavaScript website publik
public/
├── css/admin.css            Gaya panel admin
├── js/admin.js              JavaScript panel admin (sidebar, konfirmasi hapus, dll.)
└── uploads/pengurus/        Foto Lurah, perangkat, dan pengurus RT/RW
routes/web.php               Daftar route (publik dan admin)
tests/                       Tes Pest
```

Foto yang diunggah admin disimpan langsung di `public/uploads/pengurus`, jadi **tidak perlu** `php artisan storage:link`.

## Mengubah data di Beranda

| Bagian di Beranda | Diubah lewat |
|---|---|
| Statistik Penduduk (Penduduk, KK, RW, RT) | Otomatis dari menu **Data Kelurahan** dan **Pengurus RT/RW** |
| Sambutan Lurah | **Beranda → Sambutan Lurah** |
| Keseluruhan Performa (bar persen) | **Beranda → Performa Layanan** (nama indikator dan nilai 0 sampai 100, maksimal 8) |
| Popup pengumuman | **Beranda → Pengumuman** |
| Struktur pegawai | **Tentang → Struktur Organisasi** |
| 7 layanan unggulan | Daftar slug di `BerandaController::LAYANAN_UTAMA` |

## Aturan kerja tim

### Git

* **Jangan commit langsung ke `main`.**
* Satu tugas = satu branch. Contoh nama: `fitur/halaman-tentang`, `perbaikan/menu-mobile`.
* Mulai dari `main` yang terbaru:
  ```bash
  git checkout main
  git pull
  git checkout -b fitur/nama-tugas
  ```
* Commit kecil dan sering, dengan pesan yang jelas (misalnya `tambah halaman Performa Layanan`).
* Buat Pull Request. Harus ada minimal 1 review sebelum digabung ke `main`.
* Satu file dikerjakan satu orang pada satu waktu. Terutama `layouts/app.blade.php`, `admin/layouts/admin.blade.php`, `routes/web.php`, dan `resources/css/app.css`. Kabari di grup sebelum mengubahnya.

### Kode

* **Jangan hardcode data milik kelurahan** (layanan, RW, statistik, kinerja, perangkat, kontak) di Blade atau JS. Data berasal dari database dan diubah lewat panel admin. Teks tetap halaman (judul hero, kalimat pengantar) boleh ditulis di Blade.
* Angka total penduduk, KK, RW, dan RT **selalu dihitung** dari tabel `rws` dan `rts`, tidak diketik manual.
* Gunakan `route()` dan `asset()`, jangan menulis URL secara manual.
* Semua input form divalidasi di server (`$request->validate()` atau FormRequest).
* Jangan taruh query database di file Blade, lakukan di controller.
* Menu panel admin ditambah di array `$menu` pada `resources/views/admin/layouts/admin.blade.php`. Daftarkan juga nama modulnya di `CatatAktivitasAdmin::MODUL` agar tercatat rapi di Log Aktivitas.
* Nama file aset (gambar, dll.) memakai huruf kecil semua.
* Jalankan `./vendor/bin/pint` dan `php artisan test` sebelum membuat Pull Request.

## Status fitur

| Bagian | Status |
|---|---|
| Layout, route, dan halaman publik (Beranda, Tentang, Informasi, Pelayanan, Data Kelurahan, Peta RW) | Selesai |
| Statistik Penduduk di Beranda (dari data RW) | Selesai |
| Keseluruhan Performa di Beranda (diedit dari admin) | Selesai |
| Login dan panel admin (menu, sidebar bisa disembunyikan dan dilipat) | Selesai |
| Kelola layanan, FAQ, data RW, pengurus RT/RW, peta wilayah | Selesai |
| Kelola sambutan, pengumuman, struktur organisasi, tautan | Selesai |
| Statistik kunjungan dan log aktivitas | Selesai |
| Cek Pengajuan (status surat dengan nomor pengajuan) | Belum, bagiannya disembunyikan sementara di Beranda |
| Tes otomatis (Pest) | Belum, baru tes contoh bawaan |
| Deploy ke server | Belum |

## Deploy (ringkas)

Pengaturan minimal untuk produksi:

```env
APP_ENV=production
APP_DEBUG=false
```

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Pastikan folder `public/uploads` dapat ditulis oleh web server. Sebelum rilis, ganti password admin awal dan pastikan backup database berjalan. Jangan pernah menjalankan `migrate:fresh` di produksi.

## Masalah umum

| Masalah | Solusi |
|---|---|
| Tampilan tanpa CSS | Pastikan `npm run dev` sedang berjalan, atau jalankan `npm run build` |
| Error `No application encryption key` | Jalankan `php artisan key:generate` |
| Error database / tabel tidak ada | Pastikan database `kelurahan_db` sudah dibuat dan `.env` benar, lalu jalankan `php artisan migrate` |
| Menu admin baru tidak muncul / error `Route not defined` | Jalankan `php artisan optimize:clear` |
| Beranda menampilkan angka 0 | Data RW belum diisi. Isi lewat menu **Data Kelurahan** di admin |
| Bar Keseluruhan Performa kosong | Jalankan `php artisan migrate` agar tabel `kinerjas` terbentuk, lalu isi di menu **Performa Layanan** |
| Perubahan CSS/JS admin tidak terlihat | Tekan **Ctrl + F5** (cache browser) |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear` |
| Login admin gagal | Login memakai **username**, bukan email. Pastikan akunnya sudah dibuat dan kolom `username` ada di tabel `users` |
| `composer setup` gagal | Cek versi PHP (`php -v`), harus 8.3 atau lebih baru, dan pastikan MySQL sudah berjalan |

## Tim

Dikembangkan oleh tim 4 orang.
Fabian Naufal Raffasha
Muhamad Ferhan Pratama Sodikin
Puspa Anjani
Shalma Noor Alifa

## Lisensi

Tentukan lisensi sesuai kesepakatan dengan pihak kelurahan.