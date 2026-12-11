<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['label', 'nilai', 'urutan'])]
class Kinerja extends Model
{
    protected $table = 'kinerjas';

    protected function casts(): array
    {
        return [
            'nilai' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }
}