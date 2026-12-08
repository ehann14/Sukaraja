<?php

namespace App\Models;

use App\Support\FotoPengurus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nomor', 'laki_laki', 'perempuan', 'kk', 'nama_ketua', 'kontak', 'foto', 'batas_wilayah'])]
class Rw extends Model
{
    protected $table = 'rws';

    protected function casts(): array
    {
        return [
            'nomor' => 'integer',
            'laki_laki' => 'integer',
            'perempuan' => 'integer',
            'kk' => 'integer',
            // Daftar titik batas wilayah: [[lat, lng], [lat, lng], ...]
            'batas_wilayah' => 'array',
        ];
    }

    protected static function booted(): void
    {
        // Baris RT ikut terhapus lewat foreign key cascade, tapi file fotonya harus dibersihkan manual.
        static::deleting(function (Rw $rw) {
            FotoPengurus::hapus($rw->foto);
            $rw->rts->each(fn (Rt $rt) => FotoPengurus::hapus($rt->foto));
        });
    }

    public function rts(): HasMany
    {
        return $this->hasMany(Rt::class)->orderBy('nomor');
    }

    public function getTotalAttribute(): int
    {
        return $this->laki_laki + $this->perempuan;
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }
}