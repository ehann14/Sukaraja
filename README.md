# Website Kelurahan Sukaraja

Website resmi **Kelurahan Sukaraja**, Kecamatan Cicendo, Kota Bandung: portal informasi dan pelayanan publik, lengkap dengan panel admin untuk mengelola berita dan data.

> **Status:** dalam pengembangan. Desain dimigrasikan dari prototipe HTML statis (`konsep sukaraja/`) ke Laravel. Lihat [Progres](#progres).

## Fitur

**Website publik**

* Beranda: hero, statistik, layanan unggulan, berita terbaru, popup pengumuman
* Informasi: berita, pengumuman, dan kegiatan (filter kategori dan halaman detail)
* Pelayanan: daftar layanan, persyaratan, pencarian, dan filter kategori
* Data Kelurahan dan Peta RW
* Cek Pengajuan: warga memeriksa status dengan nomor pengajuan
* Kontak: form pesan yang tersimpan di database
* Tentang

**Panel admin** (`/admin`)

* Login dengan peran `admin` dan `editor`
* Kelola berita (draft/terbit, upload gambar)
* Kelola layanan, data RW, statistik, dan pengaturan kontak
* Kelola status pengajuan dan baca pesan masuk

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | Blade, CSS, JavaScript (Vite) |
| Panel admin | Filament 5 |
| Database | SQLite (pengembangan), MySQL (produksi) |
| Testing | Pest |
| Kode rapi | Laravel Pint |

## Prasyarat

Pastikan sudah terpasang:

* **PHP 8.3 atau lebih baru** (dengan ekstensi `sqlite`, `mbstring`, `openssl`, `fileinfo`)
* **Composer 2**
* **Node.js** (versi LTS terbaru) dan npm
* **Git**

Pengguna Windows: paling mudah memakai [Laragon](https://laragon.org), yang sudah membawa PHP, Composer, dan Node.js.

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/ehann14/Sukaraja.git
cd Sukaraja

# 2. Install dependensi, buat .env, generate key, jalankan migrasi
composer setup
```

Setelah itu jalankan dua perintah ini di **dua terminal terpisah**:

```bash
# Terminal 1: compile CSS/JS
npm run dev

# Terminal 2: jalankan server
php artisan serve
```

Buka **http://localhost:8000**. Jika halaman muncul, instalasi berhasil.

### Mengisi data awal

Setelah database dan seeder tersedia (Milestone 4):

```bash
php artisan migrate:fresh --seed
```

Perintah ini **menghapus seluruh isi database** lalu mengisinya dengan data contoh (berita, layanan, data RW, dan pengaturan). Jangan dijalankan di server produksi.

### Akun admin

Akun admin awal dibuat oleh seeder dari nilai di file `.env`:

```env
ADMIN_EMAIL=admin@contoh.test
ADMIN_PASSWORD=ganti-dengan-password-kuat
```

Login di **http://localhost:8000/admin**.

> Jangan pernah meng-commit file `.env`, dan jangan memakai password contoh di server produksi.

## Perintah yang sering dipakai

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server lokal |
| `npm run dev` | Compile asset sambil mengembangkan |
| `npm run build` | Compile asset untuk produksi |
| `php artisan migrate` | Menjalankan migrasi database |
| `php artisan migrate:fresh --seed` | Reset database dan isi ulang data contoh |
| `php artisan test` | Menjalankan semua tes |
| `./vendor/bin/pint` | Merapikan gaya kode PHP |
| `php artisan storage:link` | Menghubungkan folder upload ke `public` |

## Struktur folder

```text
app/
├── Filament/Resources/     Resource panel admin
├── Http/Controllers/       Controller halaman publik
├── Http/Requests/          Validasi form
├── Models/                 Model Eloquent
└── Services/               Logika bisnis
database/
├── migrations/             Struktur tabel
└── seeders/                Data awal
resources/
├── views/                  Template Blade (layouts, components, pages)
├── css/app.css             Gaya website
└── js/app.js               JavaScript website
routes/web.php              Daftar route
tests/                      Tes Pest
```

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
* Commit kecil dan sering, dengan pesan yang jelas (misalnya `tambah halaman Tentang`).
* Buat Pull Request. Harus ada minimal 1 review sebelum digabung ke `main`.
* Satu file dikerjakan satu orang pada satu waktu. Terutama `layouts/app.blade.php`, `routes/web.php`, dan `resources/css/app.css`. Kabari di grup sebelum mengubahnya.

### Kode

* **Jangan hardcode data** (berita, layanan, RW, statistik, kontak) di Blade atau JS. Semua data berasal dari database dan diubah lewat panel admin.
* Kontak (WhatsApp, telepon, alamat, Instagram) dibaca dari tabel `pengaturans`.
* Gunakan `route()` dan `asset()`, jangan menulis URL secara manual.
* Semua input form divalidasi di server (FormRequest).
* Jangan taruh query database di file Blade.
* Nama file aset (gambar, dll.) memakai huruf kecil semua.
* Jalankan `./vendor/bin/pint` dan `php artisan test` sebelum membuat Pull Request.

## Progres

- [ ] **0.** Setup dan repo
- [ ] **1.** Layout dan asset
- [ ] **2.** Route dan halaman statis
- [ ] **3.** Beranda
- [ ] **4.** Database
- [ ] **5.** Backend dan panel admin
- [ ] **6.** Informasi / berita (dinamis)
- [ ] **7.** Pelayanan (dinamis)
- [ ] **8.** Data kelurahan dan statistik (dinamis)
- [ ] **9.** Cek pengajuan
- [ ] **10.** Form kontak
- [ ] **11.** Polish dan testing
- [ ] **12.** Deploy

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
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Sebelum rilis, ganti password admin awal dan pastikan backup database berjalan.

## Masalah umum

| Masalah | Solusi |
|---|---|
| Tampilan tanpa CSS | Pastikan `npm run dev` sedang berjalan, atau jalankan `npm run build` |
| Error `No application encryption key` | Jalankan `php artisan key:generate` |
| Error database / tabel tidak ada | Jalankan `php artisan migrate` |
| Gambar upload tidak tampil | Jalankan `php artisan storage:link` |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear` |
| `composer setup` gagal | Cek versi PHP (`php -v`), harus 8.3 atau lebih baru |

## Tim

Dikembangkan oleh tim 4 orang. Tambahkan nama anggota di sini.

## Lisensi

Tentukan lisensi sesuai kesepakatan dengan pihak kelurahan.