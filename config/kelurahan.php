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
     * Lokasi penting yang diberi penanda di halaman Peta RW.
     * Koordinat diambil dari Google Maps. Bila penanda kurang pas: klik kanan titik
     * yang benar di Google Maps, salin koordinatnya, lalu ganti lat dan lng di sini.
     *
     * place_id : ID tempat di Google Maps, agar tombol Rute membuka tempat yang tepat.
     * jam      : hari (0 = Minggu, 1 = Senin ... 6 = Sabtu) => [buka, tutup].
     *            Isi null untuk memakai 'jam_layanan' di bawah.
     * foto     : opsional, contoh 'images/puskesmas.jpg' (simpan di folder public).
     */
    'lokasi_penting' => [
        [
            'jenis' => 'kelurahan',
            'nama' => 'Kantor Kelurahan Sukaraja',
            'alamat' => 'Jl. Jend. H. Amir Machmud No.210, Sukaraja, Cicendo, Kota Bandung 40175',
            'lat' => -6.8943776,
            'lng' => 107.5594850,
            'place_id' => 'ChIJAWfRf87laC4RZNrJglLvAwM',
            // Nomor diambil dari tautan WhatsApp di database (tabel `tautans`)
            'telepon' => null,
            'jam' => null,
            'foto' => null,
        ],
        [
            'jenis' => 'puskesmas',
            'nama' => 'Puskesmas Sukaraja',
            'alamat' => 'Jl. Mega Raya No.51, Sukaraja, Cicendo, Kota Bandung 40175',
            'lat' => -6.8924554,
            'lng' => 107.5684228,
            'place_id' => 'ChIJvWkqYPnlaC4RYMsQB_yChkY',
            'telepon' => '0895-2400-0437',
            'jam' => [
                1 => ['08:00', '12:00'],
                2 => ['08:00', '12:00'],
                3 => ['08:00', '12:00'],
                4 => ['08:00', '12:00'],
                5 => ['08:00', '11:00'],
                6 => ['08:00', '11:00'],
            ],
            'foto' => null,
        ],
    ],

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