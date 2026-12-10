<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'isi', 'teks_tombol', 'url_tombol', 'mulai', 'selesai', 'aktif'])]
class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'mulai' => 'date',
            'selesai' => 'date',
        ];
    }

    /** Pengumuman hanya satu baris. Bila belum ada, kembalikan objek kosong berisi nilai awal. */
    public static function tunggal(): self
    {
        return static::query()->first() ?? new static([
            'judul' => '',
            'isi' => '',
            'aktif' => false,
        ]);
    }

    /** Tampil di Beranda bila aktif, berisi teks, dan hari ini berada dalam rentang tanggal (bila diisi). */
    public function sedangTampil(): bool
    {
        if (! $this->aktif || trim((string) $this->judul) === '' || trim((string) $this->isi) === '') {
            return false;
        }

        $hariIni = now()->startOfDay();

        if ($this->mulai && $hariIni->lt($this->mulai->startOfDay())) {
            return false;
        }

        if ($this->selesai && $hariIni->gt($this->selesai->startOfDay())) {
            return false;
        }

        return true;
    }

    /** Keterangan status untuk admin. */
    public function statusTeks(): string
    {
        if (! $this->aktif) {
            return 'Dimatikan';
        }

        $hariIni = now()->startOfDay();

        if ($this->mulai && $hariIni->lt($this->mulai->startOfDay())) {
            return 'Terjadwal, mulai tampil '.$this->mulai->locale('id')->translatedFormat('j F Y');
        }

        if ($this->selesai && $hariIni->gt($this->selesai->startOfDay())) {
            return 'Sudah berakhir pada '.$this->selesai->locale('id')->translatedFormat('j F Y');
        }

        return 'Sedang tampil di Beranda';
    }

    /** Alamat tombol: alamat internal ("/pelayanan") dibiarkan, alamat luar dipastikan berawalan https://. */
    public function getUrlTombolLengkapAttribute(): ?string
    {
        $url = trim((string) $this->url_tombol);

        if ($url === '') {
            return null;
        }

        if (str_starts_with($url, '/') || preg_match('~^https?://~i', $url)) {
            return $url;
        }

        return 'https://'.$url;
    }
}