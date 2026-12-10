<?php

/*
 * Data kontak sementara.
 *
 * Milestone 4 memindahkan semua nilai ini ke tabel `pengaturans`
 * (diubah lewat panel admin). Sampai saat itu, ubah lewat .env.
 */

return [
    'nama' => env('KELURAHAN_NAMA', 'Kelurahan Sukaraja'),
    'whatsapp' => env('KELURAHAN_WHATSAPP', '628xxxxxxxxxx'),
    'telepon' => env('KELURAHAN_TELEPON', '08xxxxxxxxxx'),
    'telepon_kantor' => env('KELURAHAN_TELEPON_KANTOR', '(022) xxxxxxx'),
    'email' => env('KELURAHAN_EMAIL', 'layanan@sukaraja.go.id'),
    'alamat' => env('KELURAHAN_ALAMAT', 'Kelurahan Sukaraja, Kecamatan Cicendo, Kota Bandung'),

    /*
     * Lokasi kantor untuk peta dan tombol "Petunjuk arah".
     * - Paling akurat: isi KELURAHAN_LAT dan KELURAHAN_LNG di .env (klik kanan lokasi kantor di Google Maps, salin koordinatnya).
     * - Bila koordinat kosong, peta mencari memakai teks KELURAHAN_MAPS_QUERY.
     */
    'lat' => env('KELURAHAN_LAT'),
    'lng' => env('KELURAHAN_LNG'),
    'maps_query' => env('KELURAHAN_MAPS_QUERY', 'Kantor Kelurahan Sukaraja, Cicendo, Bandung'),

    /*
     * Jam layanan. Ubah langsung di sini bila jam kantor berubah.
     * hari   : 1 = Senin ... 6 = Sabtu, 0 = Minggu
     * buka / tutup : format 24 jam "HH:MM"; isi null untuk hari libur.
     * istirahat    : teks bebas (opsional), hanya sebagai keterangan.
     */
    'jam_layanan' => [
        ['label' => 'Senin – Kamis', 'hari' => [1, 2, 3, 4], 'buka' => '08:00', 'tutup' => '15:30', 'istirahat' => '12:00 – 13:00'],
        ['label' => 'Jumat', 'hari' => [5], 'buka' => '08:00', 'tutup' => '15:30', 'istirahat' => '11:30 – 13:00'],
        ['label' => 'Sabtu – Minggu', 'hari' => [6, 0], 'buka' => null, 'tutup' => null, 'istirahat' => null],
    ],
    'instagram' => env('KELURAHAN_INSTAGRAM', 'username_instagram'),
    'facebook' => env('KELURAHAN_FACEBOOK', ''),
];