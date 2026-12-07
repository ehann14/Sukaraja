<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'nama', 'kategori', 'estimasi', 'biaya', 'deskripsi', 'persyaratan'])]
class Layanan extends Model
{
    public const KATEGORI = ['Kependudukan', 'Surat Keterangan'];

    /**
     * Persyaratan disimpan sebagai teks, satu persyaratan per baris.
     *
     * @return array<int, string>
     */
    public function daftarPersyaratan(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/', (string) $this->persyaratan) ?: [])
        ));
    }
}