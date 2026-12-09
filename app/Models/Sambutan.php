<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'isi', 'nama', 'jabatan', 'foto', 'aktif'])]
class Sambutan extends Model
{
    protected $table = 'sambutans';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    /** Sambutan hanya satu baris. Bila belum ada, kembalikan objek kosong berisi nilai awal. */
    public static function tunggal(): self
    {
        return static::query()->first() ?? new static([
            'judul' => 'Sambutan Lurah Sukaraja',
            'jabatan' => 'Lurah Sukaraja',
            'isi' => '',
            'aktif' => true,
        ]);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }

    /**
     * Isi sambutan dipecah menjadi paragraf (dipisah baris kosong).
     *
     * @return array<int, string>
     */
    public function paragraf(): array
    {
        $bagian = preg_split('/\R{2,}/', trim((string) $this->isi)) ?: [];

        return array_values(array_filter(array_map(
            fn (string $p) => trim(preg_replace('/\s*\R\s*/', ' ', $p) ?? $p),
            $bagian
        )));
    }
}