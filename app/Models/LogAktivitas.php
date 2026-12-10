<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'nama', 'aksi', 'modul', 'target', 'deskripsi', 'ip'])]
class LogAktivitas extends Model
{
    public const UPDATED_AT = null;

    /** Pilihan aksi untuk filter di halaman log. */
    public const AKSI = ['Masuk', 'Gagal masuk', 'Keluar', 'Tambah', 'Ubah', 'Hapus'];

    protected $table = 'log_aktivitas';

    /**
     * Catat satu aktivitas. Tidak pernah melempar error: kalau tabel belum
     * dimigrasi atau gagal menulis, website tetap berjalan normal.
     */
    public static function catat(
        string $aksi,
        string $modul,
        string $deskripsi,
        ?string $target = null,
        ?Authenticatable $user = null,
        ?string $nama = null,
    ): void {
        rescue(fn () => static::create([
            'user_id' => $user?->getAuthIdentifier(),
            'nama' => Str::limit((string) ($nama ?? $user?->name ?? 'Sistem'), 100, ''),
            'aksi' => $aksi,
            'modul' => Str::limit($modul, 60, ''),
            'target' => $target !== null ? Str::limit($target, 100, '') : null,
            'deskripsi' => Str::limit($deskripsi, 255, ''),
            'ip' => request()->ip(),
        ]), null, false);
    }
}