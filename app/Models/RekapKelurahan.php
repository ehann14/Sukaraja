<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['periode', 'sumber', 'wni', 'wna'])]
class RekapKelurahan extends Model
{
    protected $table = 'rekap_kelurahans';

    protected function casts(): array
    {
        return [
            'wni' => 'integer',
            'wna' => 'integer',
        ];
    }
}