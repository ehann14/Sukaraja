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
    'alamat' => env('KELURAHAN_ALAMAT', 'Jl. (isi alamat), Kota Bandung'),
    'instagram' => env('KELURAHAN_INSTAGRAM', 'username_instagram'),
    'facebook' => env('KELURAHAN_FACEBOOK', ''),
];