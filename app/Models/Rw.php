<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nomor', 'laki_laki', 'perempuan', 'kk'])]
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
        ];
    }

    public function getTotalAttribute(): int
    {
        return $this->laki_laki + $this->perempuan;
    }
}