<?php

namespace App\Models;

use App\Support\FotoPengurus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['rw_id', 'nomor', 'nama_ketua', 'kontak', 'foto'])]
class Rt extends Model
{
    protected $table = 'rts';

    protected function casts(): array
    {
        return [
            'rw_id' => 'integer',
            'nomor' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(fn (Rt $rt) => FotoPengurus::hapus($rt->foto));
    }

    public function rw(): BelongsTo
    {
        return $this->belongsTo(Rw::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }
}