<?php

namespace App\Models;

use App\Support\FotoPengurus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['jabatan', 'tingkat', 'urutan', 'nama', 'kontak', 'foto'])]
class Perangkat extends Model
{
    protected $table = 'perangkats';

    /** Posisi jabatan di bagan struktur organisasi. */
    public const TINGKAT = [
        1 => 'Lurah (puncak bagan)',
        2 => 'Sekretaris Lurah (di bawah Lurah)',
        3 => 'Kepala Seksi (baris di bawah Sekretaris)',
        4 => 'Staf Pelaksana (di bawah Kepala Seksi, urutan sama dengan seksinya)',
        5 => 'Bendahara (di samping Sekretaris)',
    ];

    /** Label singkat per tingkat. */
    public const LABEL = [
        1 => 'Lurah',
        2 => 'Sekretaris',
        3 => 'Kepala Seksi',
        4 => 'Staf Pelaksana',
        5 => 'Bendahara',
    ];

    protected function casts(): array
    {
        return [
            'tingkat' => 'integer',
            'urutan' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(fn (Perangkat $p) => FotoPengurus::hapus($p->foto));
    }

    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderBy('tingkat')->orderBy('urutan')->orderBy('id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }

    public function getInisialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->nama ?: $this->jabatan, 0, 1));
    }
}