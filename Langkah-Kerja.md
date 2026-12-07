# PROJECT: KELURAHAN SUKARAJA — MIGRASI DESAIN KE LARAVEL + BACKEND ADMIN

Repo: https://github.com/ehann14/Sukaraja
Referensi desain: folder `konsep sukaraja/` (7 halaman HTML + Style.css + Layout.js + foto hero; foto hero kini `public/images/hero.jpg`)

Stack (sudah ada di repo): Laravel 13, PHP 8.3, Blade, Vite, Tailwind 4, Pest 4, SQLite (dev).
Tambahan: Filament 5 untuk panel admin (butuh Livewire 4; verifikasi instalasi di Milestone 5).
Produksi: MySQL jika hosting mendukung.

Tujuan:

* Tampilan website publik **identik** dengan folder konsep
* Semua data milik kelurahan berasal dari database, tidak ada data hardcode di Blade/JS
* Ada backend + login admin: pegawai kelurahan bisa memperbarui data website (layanan, data RW, kinerja, struktur perangkat, profil, kontak, popup) dan mengelola pengajuan serta pesan masuk tanpa menyentuh kode (syarat dari client)

---

# RUANG LINGKUP

**Tidak ada** di proyek ini:

* Berita / pengumuman / kegiatan sebagai konten website. Semuanya dipublikasikan lewat Instagram, jadi halaman Informasi hanya mengarahkan warga ke kanal resmi (Instagram, Facebook, WhatsApp, Pelayanan)
* Daftar berita, halaman detail berita, kategori, pagination berita, draft/terbit
* Grid Instagram dan "berita terbaru" di Beranda
* Upload gambar dan rich text editor (tidak ada konten yang membutuhkannya)

**Tetap ada:**

* Popup pengumuman Beranda (satu teks singkat, bisa diaktifkan/dinonaktifkan di admin)
* Teks tetap halaman (judul hero, kalimat pengantar) boleh ditulis di Blade. Yang wajib dari database: data milik kelurahan yang bisa berubah (layanan, RW, kinerja, perangkat, profil, kontak, popup)

---

# STATUS SAAT INI (hasil pemeriksaan kode di repo)

| Milestone | Status | Catatan |
|---|---|---|
| 0 Setup & repo | Sebagian | README sudah bersih dari konflik, `.env` sudah di-ignore. Masih ada temuan T1 |
| 1 Layout & asset | Selesai | `layouts/app.blade.php`, `app.css`, `app.js`, `hero.jpg` sudah ada |
| 2 Route & halaman statis | Sebagian | 6 dari 7 halaman ada. `/kontak` masih memakai `pages.placeholder` |
| 3 Beranda (tampilan) | Selesai | Data masih sementara di `BerandaController` |
| 4 s/d 12 | Belum | Seeder masih bawaan Laravel, belum ada migration selain bawaan |

Temuan yang harus dibereskan (kerjakan di milestone yang tertulis):

```text
T1  .env.example memakai DB_CONNECTION=mysql, padahal README dan rencana ini memakai SQLite untuk dev.
    `composer setup` menjalankan migrate, jadi gagal di laptop tanpa MySQL.
    Perbaiki di M0: file .env.example → DB_CONNECTION=sqlite (hapus DB_HOST/PORT/USERNAME/PASSWORD),
    APP_LOCALE=id, APP_FAKER_LOCALE=id_ID. Di composer.json script `setup`, tambahkan langkah
    membuat database/database.sqlite jika belum ada.
T2  public/favicon.ico berukuran 0 byte dan public/robots.txt masih bawaan → M11
T3  composer.json: script `post-update-cmd` memanggil `boost:update`, padahal laravel/boost hanya
    dev dependency. Jangan jalankan `composer update` di server → M12
T4  Footer di resources/views/layouts/app.blade.php menampilkan tautan Facebook walau kosong
    (jadi https://facebook.com/). Sembunyikan jika kosong, seperti di InformasiController → M4
T5  resources/views/pages/beranda.blade.php: catatan "Nama pemohon ditampilkan tersensor" bertentangan
    dengan aturan M9 (tidak menampilkan data pribadi sama sekali). Hapus kalimatnya → M9
T6  resources/js/app.js: fungsi formCekPengajuan masih stub (hanya menampilkan "belum terhubung").
    Ganti dengan form POST sungguhan dan hapus stub → M9
T7  config/kelurahan.php bersifat sementara. Hapus di M4; layout membaca dari View Composer,
    bukan dari @php config() di dalam Blade → M4
T8  README.md masih menyebut berita (Fitur, Panel admin, Mengisi data awal, Aturan kode, Progres).
    Perbarui sesuai dokumen ini → M0
T9  Folder `konsep sukaraja/` tidak ada di repo. Simpan di tempat yang bisa diakses seluruh tim
    (mis. branch terpisah atau Drive), karena halaman Kontak dan pemeriksaan "identik" membutuhkannya → M0
T10 Milestone 10 dan 12 sebelumnya tidak punya penanggung jawab. Sudah ditetapkan di PEMBAGIAN TIM
```

---

# URUTAN MILESTONE

```text
0   Setup & repo
1   Layout & asset
2   Route & halaman statis
3   Beranda (tampilan)
4   Database
5   Backend & panel admin
6   Informasi, Tentang & struktur perangkat (dinamis)
7   Pelayanan (dinamis)
8   Data kelurahan, peta RW & kinerja (dinamis)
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

* Perbaiki temuan T1 dan T8, siapkan T9
* Pastikan `.env` tidak ter-commit (cek: `git ls-files | grep "^\.env"` hanya boleh menampilkan `.env.example`)
* Di GitHub: aktifkan proteksi branch `main` (wajib Pull Request + 1 approval)
* Aturan Git: tidak commit langsung ke `main`, satu tugas satu branch, wajib Pull Request + 1 review

Jalankan di laptop masing-masing:

```text
composer setup
npm run dev
php artisan serve
```

Selesai jika: semua anggota tim bisa membuka `localhost:8000` dan `php artisan test` lulus.

---

# MILESTONE 1 — LAYOUT & ASSET (SELESAI)

Hasil yang sudah ada:

```text
resources/views/layouts/app.blade.php
resources/css/app.css
resources/js/app.js
public/images/hero.jpg
```

* Layout Blade berisi header, footer, tombol WhatsApp, `@yield('content')` (pengganti `Layout.js`)
* Menu aktif memakai `request()->routeIs()`, bukan JavaScript
* `Style.css` dipindah ke `app.css` sebagai CSS biasa (JANGAN ditulis ulang ke Tailwind)
* JS umum di `app.js`: menu mobile, header scroll, reveal, count-up, bar animasi

Sisa pekerjaan (dikerjakan di milestone lain): footer dan tombol WhatsApp membaca data dari database (M4, lihat T4 dan T7).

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

Status: semua sudah ada kecuali `/kontak` (masih `Route::view(... 'pages.placeholder' ...)` di `routes/web.php`).

Kerjakan:

* Buat halaman Kontak sesuai desain konsep: `resources/views/pages/kontak.blade.php` + `app/Http/Controllers/KontakController.php` (method `index`), ganti `Route::view` di `routes/web.php`
* Form belum aktif (tampilan saja, aktif di M10), tetapi sudah memuat field: nama, telepon, jenis pesan, pesan, dan satu field honeypot tersembunyi

Selesai jika: ke-7 halaman terbuka dari Laravel dan semua link menu berfungsi.

---

# MILESTONE 3 — BERANDA (SELESAI)

Isi Beranda saat ini:

* Hero + tombol aksi
* Popup pengumuman
* Statistik penduduk (count-up): Penduduk, Kepala Keluarga, RW, RT
* Struktur pegawai (Lurah, Sekretaris, 4 Kepala Seksi)
* Bar kinerja (animasi persen): Pelayanan, Pemerintahan, Sosial, Ekonomi, Pembangunan
* Form Cek Pengajuan (tampilan saja, aktif di Milestone 9)

Tidak ada berita terbaru, kartu layanan unggulan, maupun grid Instagram di Beranda.

Data di `BerandaController` masih sementara (nilai 0). Penyambungan ke database dilakukan di M6 (struktur pegawai), M8 (statistik dan kinerja), dan M9 (cek pengajuan).

---

# MILESTONE 4 — DATABASE

Buat migration (migration baru, jangan mengubah migration bawaan), model, dan seeder:

```text
users        : bawaan Laravel + kolom `role` (admin / editor) + `must_change_password` (boolean)
layanans     : id, slug (unique), nama, kategori, estimasi, biaya (default "Gratis"), deskripsi,
               persyaratan (json), urutan, aktif (boolean)
rws          : id, nomor (unique), ketua, jumlah_rt, laki_laki, perempuan, kk, kontak
kinerjas     : id, label, nilai (0-100), urutan
perangkats   : id, jabatan, nama (nullable), ikon, tingkat (lurah / sekretaris / kasi), urutan
pengajuans   : id, nomor (unique), layanan_id, status (Diterima/Diproses/Selesai/Ditolak), catatan
pesans       : id, nama, telepon (nullable), tipe, pesan, dibaca (boolean, default false)
pengaturans  : id, kunci (unique), nilai (text, nullable)
```

Catatan desain:

* **Tidak ada tabel berita dan tidak ada tabel statistik.** Angka Penduduk, Kepala Keluarga, RW, dan RT di Beranda maupun Data Kelurahan dihitung otomatis dari tabel `rws` (penduduk = jumlah laki-laki + perempuan, KK = jumlah `kk`, RW = jumlah baris, RT = jumlah `jumlah_rt`). Satu sumber data, tidak ada tempat input kedua yang bisa saling bertentangan
* Total per RW dan total keseluruhan TIDAK disimpan, selalu dihitung
* Kategori layanan (Kependudukan, Surat Keterangan) didefinisikan di satu tempat (konstanta di model `Layanan`), dipakai oleh form admin dan filter halaman publik
* Isi `pengaturans` (kunci → nilai):

```text
nama_kelurahan, whatsapp, telepon, telepon_kantor, email, alamat, instagram, facebook
popup_aktif, popup_judul, popup_isi
tentang_sekilas, tentang_visi, tentang_misi (json daftar), tentang_luas_wilayah,
tentang_kecamatan, tentang_kota, tentang_provinsi
```

Seeder memakai data yang sekarang ada di controller (salinan dari konsep):

* 6 layanan dari `LayananController::daftarLayanan()` (Kartu Keluarga, KTP Pemula, Pindah Keluar, Akta Kematian, Akta Kematian Lebih 40 Hari, Keterangan Usaha/SKU)
* 8 RW (nomor 1 s/d 8, angka 0 sama seperti konsep; data resmi diisi lewat admin)
* 5 baris kinerja dari `BerandaController` (nilai 0)
* 6 jabatan perangkat dari `BerandaController` dan `TentangController` (nama dikosongkan)
* Pengaturan awal dari `config/kelurahan.php` dan teks popup dari `beranda.blade.php`; profil dan visi misi dari `TentangController`
* 1 akun admin awal: email dan password dari `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`), BUKAN hardcode di kode. Seeder berhenti dengan pesan jelas jika kosong. `must_change_password = true`
* Hapus akun `test@example.com` bawaan di `database/seeders/DatabaseSeeder.php`

Sekaligus kerjakan (supaya perubahan di admin langsung terbaca di semua halaman):

* Buat `app/Services/Pengaturan.php` (baca/tulis pengaturan, satu pintu; cache ditambahkan di M11)
* Daftarkan View Composer di `app/Providers/AppServiceProvider.php` yang membagikan `$kel` ke layout. Layout tidak lagi memakai `@php config('kelurahan')`
* Hapus `config/kelurahan.php` dan semua pemakaiannya (T7)
* Sembunyikan tautan Facebook di footer jika kosong (T4)

Selesai jika: `php artisan migrate:fresh --seed` berhasil tanpa error, dan footer serta tombol WhatsApp tampil dari database.

---

# MILESTONE 5 — BACKEND & PANEL ADMIN

Tujuan: pegawai kelurahan bisa login, lalu memperbarui seluruh data website
TANPA menyentuh kode. Perubahan di admin harus langsung tampil di halaman publik.

Teknologi:

* Filament 5 (panel admin siap pakai; membutuhkan Livewire 4)
* Verifikasi dulu: `composer require filament/filament:"^5.0"` berhasil tanpa konflik dengan Laravel 13 + PHP 8.3
* Jika gagal: fallback Laravel Breeze + CRUD Blade manual
* CSS panel admin terpisah dari CSS website publik (jangan dicampur). Filament memakai asetnya sendiri, `app.css` publik tidak disentuh

Gunakan:

```text
GET  /admin/login
POST /admin/logout
/admin                  → dashboard
/admin/layanans
/admin/rws
/admin/perangkats
/admin/kinerjas
/admin/pengajuans
/admin/pesans
/admin/pengaturan       → satu halaman dengan tab: Kontak & Media Sosial, Popup Pengumuman, Profil Kelurahan
/admin/users            → hanya admin
```

## 5.1 Login & keamanan

* Login admin dengan email + password
* Semua halaman `/admin` hanya bisa diakses setelah login
* Peran: `admin` (akses penuh, kelola user) dan `editor` (hanya data/konten)
* Hanya admin yang bisa menambah/menghapus user. Admin tidak bisa menghapus akunnya sendiri atau admin terakhir
* Rate limit login (bawaan Filament; verifikasi aktif), logout otomatis jika tidak aktif (`SESSION_LIFETIME=30`)
* Paksa ganti password awal saat login pertama: middleware `app/Http/Middleware/WajibGantiPassword.php` yang mengarahkan ke halaman ganti password selama `must_change_password = true`
* Password baru minimal 10 karakter

## 5.2 Kelola Layanan

* Tabel daftar: nama, kategori, estimasi, biaya, aktif; ada pencarian dan filter kategori
* Form tambah/edit: nama, slug (otomatis dari nama saat dibuat, tidak berubah saat nama diedit supaya link `#slug` lama tidak mati), kategori (pilihan dari konstanta), estimasi, biaya, deskripsi, persyaratan (bisa tambah/hapus baris), urutan, aktif
* Layanan nonaktif tidak tampil di halaman publik
* Hapus dengan konfirmasi

## 5.3 Kelola Data Kelurahan

* Data RW: nomor, ketua, jumlah RT, laki-laki, perempuan, jumlah KK, kontak. Kolom total penduduk hanya tampil (dihitung otomatis)
* Perangkat kelurahan: jabatan, nama pejabat, ikon, tingkat, urutan
* Kinerja: nilai persen (0 s/d 100) untuk tiap bar di Beranda
* Pengaturan, tab Kontak & Media Sosial: nomor WhatsApp, telepon, telepon kantor, alamat, email, Instagram, Facebook (menggantikan semua placeholder `08xxxxxxxxxx`, `username_instagram`, `wa.me/628xxxxxxxxxx`)
* Pengaturan, tab Popup Pengumuman: aktif/nonaktif, judul, isi (teks biasa)
* Pengaturan, tab Profil Kelurahan: sekilas, visi, misi (daftar, bisa tambah/hapus baris), luas wilayah, kecamatan, kota, provinsi
* Angka Penduduk/KK/RW/RT tidak diinput di mana pun selain data RW

## 5.4 Kelola Pengajuan & Pesan

* Pengajuan: tambah nomor pengajuan baru, pilih layanan, ubah status (Diterima / Diproses / Selesai / Ditolak) + catatan. Tersedia tombol "Buat nomor" yang menghasilkan nomor acak (tidak berurutan, supaya tidak mudah ditebak orang lain)
* Pesan dari form Kontak: lihat daftar, buka detail, tandai sudah dibaca
* Badge jumlah pesan belum dibaca di menu

## 5.5 Dashboard admin

* Kartu: jumlah layanan aktif, total penduduk, pesan belum dibaca, pengajuan diproses
* Daftar 5 pesan terbaru

## 5.6 Aturan wajib

* Semua input divalidasi di server
* Semua output website memakai `{{ }}` (otomatis di-escape). Dilarang memakai `{!! !!}` untuk data dari database (cegah XSS)
* Jangan ada fitur yang tampil bisa diklik tapi tidak tersimpan ke database
* Setiap perubahan data di admin harus terbaca oleh halaman publik
* Tidak ada upload file, jadi `storage:link` tidak diperlukan kecuali nanti ada fitur foto

Selesai jika:

* Admin bisa login dan dipaksa mengganti password awal
* Edit nomor WA di Pengaturan → tombol WhatsApp di semua halaman ikut berubah
* Ubah data RW → tabel di Data Kelurahan, daftar di Peta RW, dan statistik di Beranda ikut berubah
* Ubah visi atau misi → halaman Tentang ikut berubah
* Nonaktifkan popup → popup hilang dari Beranda
* Akun `editor` tidak bisa membuka menu Users
* Akun tanpa login tidak bisa membuka `/admin`

---

# MILESTONE 6 — INFORMASI, TENTANG & STRUKTUR PERANGKAT (HALAMAN PUBLIK)

Gunakan:

```text
GET /informasi
GET /tentang
GET /
```

Buat:

* **Informasi** (`InformasiController`): halaman kanal resmi, bukan daftar berita. Kartu: Instagram, Facebook (hanya tampil jika diisi), WhatsApp, Pelayanan. URL Instagram/Facebook/WhatsApp dibangun dari tabel `pengaturans`. Tautan keluar memakai `target="_blank" rel="noopener"`
* Tidak ada route `/informasi/{slug}`, tidak ada filter kategori, tidak ada pagination
* **Tentang** (`TentangController`): sekilas, data wilayah, visi, misi dari `pengaturan`. "Jumlah RW / RT" dihitung dari tabel `rws`. Struktur organisasi dari tabel `perangkats`
* **Beranda**: bagian Struktur Pegawai membaca tabel `perangkats` (Lurah, Sekretaris, Kepala Seksi dikelompokkan per `tingkat`)
* Hapus semua teks sementara: `(Sesuaikan teks profil ini.)`, `(Sesuaikan dengan visi resmi.)`, `(isi nama pejabat)`, `(isi) ha`
* Jika nama pejabat belum diisi, tampilkan jabatan saja

Selesai jika: mengubah profil, visi, misi, atau nama pejabat di admin langsung terlihat di Tentang dan Beranda.

---

# MILESTONE 7 — PELAYANAN (HALAMAN PUBLIK)

Gunakan:

```text
GET /pelayanan?kategori=Kependudukan&q=kartu
GET /pelayanan#{slug}
```

Buat:

* Daftar layanan aktif dari tabel `layanans`, diurutkan menurut `urutan`
* Hapus array sementara `daftarLayanan()` di `app/Http/Controllers/LayananController.php`
* Pencarian pada nama layanan (karakter `%` dan `_` pada kata kunci di-escape)
* Filter kategori dari konstanta di model `Layanan`; kategori tidak dikenal dianggap "Semua"
* Estimasi, biaya, deskripsi, dan persyaratan per layanan
* Sorot kartu sesuai `#slug` (sudah ada di `app.js`)
* Empty state: "Layanan tidak ditemukan."
* Query berada di controller/Service, bukan di Blade

Selesai jika: layanan baru di admin muncul di halaman Pelayanan, layanan nonaktif hilang, dan link `/pelayanan#slug` menyorot kartu yang benar.

---

# MILESTONE 8 — DATA KELURAHAN, PETA RW & KINERJA (HALAMAN PUBLIK)

Buat `app/Services/DataKelurahan.php` sebagai satu-satunya tempat menghitung angka penduduk, lalu pakai di semua halaman:

* **Data Kelurahan**: ringkasan (Penduduk, Kepala Keluarga, RW, Laki-laki), tabel penduduk per RW dari tabel `rws`, baris total, komposisi laki-laki/perempuan. Total dihitung otomatis (jangan diketik manual). Pembulatan persen komposisi harus berjumlah 100% (perempuan = 100 dikurangi laki-laki) dan aman saat total 0
* **Beranda**: statistik (Penduduk, Kepala Keluarga, RW, RT) dari service yang sama; bar kinerja dari tabel `kinerjas`
* **Peta RW**: daftar RW dengan ketua, jumlah RT, jumlah penduduk (dihitung), dan kontak dari tabel `rws`. Iframe peta tetap
* **Tentang**: Jumlah RW / RT dari service yang sama
* Hapus catatan sementara "Semua angka masih 0..." di `resources/views/pages/data-kelurahan.blade.php` setelah data resmi terisi
* Isi data resmi lewat admin (bukan lewat edit kode atau seeder)

Selesai jika: mengubah satu RW di admin mengubah angka yang benar di keempat halaman di atas.

---

# MILESTONE 9 — CEK PENGAJUAN

Gunakan:

```text
POST /cek-pengajuan
```

Buat:

* Form di Beranda (`#cek`) menjadi form POST sungguhan dengan `@csrf`, bekerja dengan maupun tanpa JavaScript. Hapus stub di `resources/js/app.js` (T6)
* `app/Http/Requests/CekPengajuanRequest.php`: nomor wajib, maksimal 50 karakter, di-trim dan diseragamkan huruf besar
* Input nomor → cari di tabel `pengajuans` (diisi dan diubah statusnya oleh admin)
* Tampilkan HANYA: nomor, layanan, status, catatan
* JANGAN tampilkan data pribadi pemohon. Hapus kalimat "Nama pemohon ditampilkan tersensor" di Beranda (T5)
* Rate limit (maks 10 percobaan/menit per IP) dengan pesan ramah saat terkena limit
* Pesan jika nomor tidak ditemukan (satu pesan umum, tidak membedakan alasan)
* Metode POST supaya nomor tidak tersimpan di URL atau log akses

---

# MILESTONE 10 — FORM KONTAK

Gunakan:

```text
GET  /kontak
POST /kontak
```

Buat:

* Validasi di `app/Http/Requests/KontakRequest.php`: nama wajib (maks 100), telepon opsional dengan format valid, jenis pesan harus salah satu pilihan (mis. Pengaduan, Pertanyaan, Saran; konfirmasi ke client), pesan wajib (min 10, maks 2000 karakter)
* Simpan ke tabel `pesans` dengan `dibaca = false` (terbaca di admin)
* Pesan sukses setelah kirim
* Proteksi spam: rate limit (mis. 5 kiriman per 10 menit per IP) + honeypot
* Tombol WhatsApp tetap ada sebagai alternatif
* Link footer "Pengaduan" mengarah ke halaman ini

---

# MILESTONE 11 — POLISH + TESTING

Periksa:

* Semua placeholder sudah diganti. Cari dengan:

```text
grep -rnE "\(isi|\(Sesuaikan|xxxx|username_instagram" app resources config database
```

  Daftar yang harus hilang: `08xxxxxxxxxx`, `628xxxxxxxxxx`, `(022) xxxxxxx`, `username_instagram`, `Jl. (isi alamat)`, `(isi nama pejabat)`, `(isi nama)`, `(isi)`, `(Sesuaikan ...)`. Periksa juga email bawaan `layanan@sukaraja.go.id` (apakah alamat resmi)
* Loading, error, dan empty state
* Validasi form
* Responsive: mobile, tablet, desktop
* Autentikasi dan otorisasi admin (editor tidak bisa membuka menu user)
* Halaman 404, 429, dan 500 dengan tampilan sesuai desain: `resources/views/errors/404.blade.php`, `429.blade.php`, `500.blade.php`
* Ejaan dan konten (termasuk catatan "Persyaratan adalah contoh umum..." di halaman Pelayanan: ubah sesuai ketentuan resmi)
* Uji coba panel admin oleh calon pengguna sebenarnya (pegawai kelurahan)

Buat tes Pest (di `tests/Feature/`):

* Setiap halaman publik mengembalikan status 200; route tidak dikenal mengembalikan 404
* Informasi: tautan kanal dibangun dari pengaturan, Facebook tersembunyi jika kosong
* Pelayanan: filter kategori, pencarian, empty state, layanan nonaktif tidak tampil
* Data Kelurahan: total dihitung benar, aman saat semua angka 0
* Popup: tampil saat aktif, tidak tampil saat nonaktif
* Cek Pengajuan: nomor valid, tidak valid, rate limit, tidak ada data pribadi di respons
* Form Kontak: validasi, penyimpanan, honeypot, rate limit
* Route `/admin` ditolak jika belum login
* Peran editor tidak bisa mengelola user
* Perubahan pengaturan di admin langsung terbaca halaman publik (cache terhapus)

Optimalkan:

* Kompres/ubah ukuran foto hero (`public/images/hero.jpg`, ±168 KB)
* Eager loading (cegah N+1 query)
* Cache untuk pengaturan, kinerja, dan hitungan RW lewat `app/Services/Pengaturan.php` dan `app/Services/DataKelurahan.php`. Cache dibersihkan otomatis saat data diubah di admin (Observer pada model terkait)
* Komponen Blade dipakai ulang (hero halaman, kartu, bar) di `resources/views/components/`

SEO:

* title dan meta description per halaman (`@section('title')` dan `@section('description')` sudah tersedia di layout)
* Favicon sungguhan (T2)
* `public/robots.txt`: `Disallow: /admin` + baris `Sitemap:`
* Sitemap statis berisi 7 URL (tidak ada halaman dinamis)

---

# MILESTONE 12 — DEPLOY

Kerjakan:

* `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` memakai https, `APP_LOCALE=id`, `SESSION_SECURE_COOKIE=true`, `SESSION_LIFETIME=30`
* Database produksi (MySQL jika hosting mendukung)
* Document root hosting diarahkan ke folder `public/`
* `composer install --no-dev --optimize-autoloader` (JANGAN `composer update` di server, lihat T3)
* `npm run build` (jika server tidak punya Node, build di laptop lalu upload `public/build`, karena folder itu di-ignore Git)
* `php artisan migrate --force`
* Jalankan seeder SEKALI di database kosong: `php artisan db:seed --force`. JANGAN pernah `migrate:fresh` di produksi
* `php artisan config:cache && php artisan route:cache && php artisan view:cache`
* Pastikan folder `storage` dan `bootstrap/cache` bisa ditulis web server
* Ganti password admin awal dengan password kuat, hapus `ADMIN_PASSWORD` dari `.env` setelah akun dibuat, backup database terjadwal
* Uji seluruh alur di server: login admin, ganti password, ubah data, cek tampil di publik, kirim pesan Kontak, cek pengajuan

---

# STRUKTUR PROJECT

Gunakan (✔ = sudah ada di repo):

```text
app/
├── Filament/
│   ├── Pages/              (Pengaturan)
│   ├── Resources/          (Layanan, Rw, Perangkat, Kinerja, Pengajuan, Pesan, User)
│   └── Widgets/            (kartu dashboard, pesan terbaru)
├── Http/
│   ├── Controllers/
│   │   ├── BerandaController.php          ✔
│   │   ├── TentangController.php          ✔
│   │   ├── InformasiController.php        ✔
│   │   ├── DataKelurahanController.php    ✔
│   │   ├── PetaRwController.php           ✔
│   │   ├── LayananController.php          ✔
│   │   ├── PengajuanController.php
│   │   └── KontakController.php
│   ├── Middleware/         (WajibGantiPassword)
│   └── Requests/           (CekPengajuanRequest, KontakRequest)
├── Models/                 (User ✔, Layanan, Rw, Perangkat, Kinerja, Pengajuan, Pesan, Pengaturan)
├── Observers/              (pembersih cache)
├── Providers/              (AppServiceProvider: View Composer)
└── Services/               (Pengaturan, DataKelurahan)
resources/
├── views/
│   ├── layouts/            ✔
│   ├── components/
│   ├── errors/
│   └── pages/              ✔
├── css/                    ✔
└── js/                     ✔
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

* Jangan hardcode data layanan, RW, kinerja, perangkat, profil, atau kontak di Blade/JS
* Semua kontak (WA, telepon, alamat, IG, FB) dan teks popup dibaca dari tabel `pengaturans`
* Angka penduduk, KK, RW, dan RT hanya dihitung dari tabel `rws`, tidak pernah diketik manual di tempat lain
* Jangan hardcode URL, gunakan `route()` dan `asset()`
* Konfigurasi sensitif (termasuk akun admin awal) hanya di `.env`
* Semua input form wajib divalidasi di server (FormRequest)
* Data hanya diubah lewat panel admin, bukan lewat edit kode

---

# PEMBAGIAN TIM

```text
Dev 1     : Milestone 0, 4, 5 (login, peran, keamanan, resource Pengajuan dan User), 9, 12 + review semua PR
Dev 2     : Milestone 1 dan 3 (sudah selesai), 5 (resource Layanan, Perangkat, Kinerja, halaman Pengaturan), 7
Pemula 1  : Milestone 8 (isi data lewat admin dan cek tampil di publik), 11 (ganti placeholder, QA, catat bagian admin yang membingungkan)
Pemula 2  : Milestone 2 (halaman Kontak), 5 (resource Data RW dan Pesan, dibimbing Dev 1), 6 (bersama Dev 2), 10 (dibimbing Dev 1)
```

Aturan kerja:

* Satu file, satu orang pada satu waktu (terutama `resources/views/layouts/app.blade.php`, `routes/web.php`, `resources/css/app.css`)
* Buntu lebih dari 30 menit → tanya pasangan
* Commit kecil dan sering dengan pesan jelas

---

# HAL YANG PERLU DIKONFIRMASI KE CLIENT

* Siapa saja yang akan mengelola website (menentukan peran admin dan editor, jumlah akun)
* Apakah berita/pengumuman memang cukup lewat Instagram (akun Instagram resmi apa, Facebook ada atau tidak)
* Apakah popup pengumuman Beranda dipertahankan, dan siapa yang menulis isinya
* Data resmi yang harus disiapkan kelurahan: profil, visi, misi, luas wilayah, nama pejabat, data tiap RW (ketua, jumlah RT, penduduk laki-laki/perempuan, KK, kontak), kontak resmi (WA, telepon, alamat, email), daftar layanan beserta persyaratan, estimasi, dan biaya yang resmi
* Apakah Cek Pengajuan akan dipakai, siapa yang memasukkan nomor pengajuan ke sistem, format nomornya, dan apakah cukup tanpa nama pemohon (rencana ini tidak menampilkan nama sama sekali)
* Pilihan jenis pesan di form Kontak (Pengaduan, Pertanyaan, Saran), siapa yang membaca pesan masuk, dan apakah perlu notifikasi (WA/email)
* Hosting yang dipakai (mendukung MySQL dan PHP 8.3?), domain, dan deadline

---

# FINAL USER FLOW

Admin:

```text
Login
 ↓
Ganti password awal
 ↓
Perbarui data (layanan, RW, kinerja, perangkat, profil, kontak, popup)
 ↓
Halaman publik langsung menampilkan data terbaru
 ↓
Update status Pengajuan + baca pesan masuk
```

Warga:

```text
Buka Beranda
 ↓
Lihat statistik, struktur pegawai, dan kinerja
 ↓
Buka Informasi → ikuti Instagram / hubungi via WhatsApp untuk kabar terbaru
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