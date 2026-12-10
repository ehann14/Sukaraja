<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

#[Fillable(['pertanyaan', 'jawaban', 'urutan', 'aktif'])]
class Faq extends Model
{
    protected $table = 'faqs';

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    /** FAQ aktif untuk halaman publik. Aman bila tabel belum dimigrasi. */
    public static function semuaAktif(): Collection
    {
        return rescue(fn () => static::query()->aktif()->urut()->get(), collect(), false);
    }

    /**
     * Jawaban dipecah menjadi paragraf (dipisah baris kosong).
     *
     * @return array<int, string>
     */
    public function paragraf(): array
    {
        $bagian = preg_split('/\R{2,}/', trim((string) $this->jawaban)) ?: [];

        return array_values(array_filter(array_map(
            fn (string $p) => trim(preg_replace('/\s*\R\s*/', ' ', $p) ?? $p),
            $bagian
        )));
    }
}