<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

#[Fillable(['judul', 'jenis', 'url', 'deskripsi', 'teks_tombol', 'logo', 'urutan', 'aktif'])]
class Tautan extends Model
{
    protected $table = 'tautans';

    /**
     * Jenis tautan. `ikon` = isi <svg> bergaya garis (viewBox 24x24).
     * `layanan` tampil sebagai kartu besar "Layanan Digital" (Prima Sukaraja, Smartkan, dst.);
     * jenis lain tampil di bagian "Kanal Resmi".
     */
    public const JENIS = [
        'layanan' => [
            'label' => 'Layanan Digital (Prima Sukaraja, Smartkan, dll.)',
            'singkat' => 'Layanan Digital',
            'bantuan' => 'Alamat lengkap aplikasi/website, mis. https://namasitus.go.id',
            'contoh' => 'https://namasitus.go.id',
            'tombol' => 'Buka Layanan',
            'ikon' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 12h8M12 8l4 4-4 4"/>',
        ],
        'instagram' => [
            'label' => 'Instagram',
            'singkat' => 'Instagram',
            'bantuan' => 'Cukup tulis username (mis. kelurahansukaraja) atau tempel tautan profil.',
            'contoh' => 'kelurahansukaraja',
            'tombol' => 'Buka Instagram',
            'ikon' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
        ],
        'whatsapp' => [
            'label' => 'WhatsApp',
            'singkat' => 'WhatsApp',
            'bantuan' => 'Cukup tulis nomor (mis. 0812xxxxxxxx). Otomatis dijadikan tautan wa.me.',
            'contoh' => '0812xxxxxxxx',
            'tombol' => 'Hubungi Kami',
            'ikon' => '<path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20.5l1.7-5.4A8.4 8.4 0 1 1 21 11.5z"/><path d="M9 9.5c.4 2 2.5 4.1 4.5 4.5l1.3-1.2-2-1-.8.7c-.8-.4-1.5-1.1-1.9-1.9l.7-.8-1-2z"/>',
        ],
        'facebook' => [
            'label' => 'Facebook',
            'singkat' => 'Facebook',
            'bantuan' => 'Cukup tulis nama halaman (mis. kelurahansukaraja) atau tempel tautan halaman.',
            'contoh' => 'kelurahansukaraja',
            'tombol' => 'Buka Facebook',
            'ikon' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        ],
        'lainnya' => [
            'label' => 'Tautan lainnya',
            'singkat' => 'Tautan',
            'bantuan' => 'Alamat lengkap tujuan, mis. https://youtube.com/@kelurahan',
            'contoh' => 'https://',
            'tombol' => 'Buka Tautan',
            'ikon' => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>',
        ],
    ];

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

    public function getIkonAttribute(): string
    {
        return (self::JENIS[$this->jenis] ?? self::JENIS['lainnya'])['ikon'];
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset($this->logo) : null;
    }

    public function getLabelJenisAttribute(): string
    {
        return (self::JENIS[$this->jenis] ?? self::JENIS['lainnya'])['singkat'];
    }

    public function getTombolAttribute(): string
    {
        return $this->teks_tombol ?: (self::JENIS[$this->jenis] ?? self::JENIS['lainnya'])['tombol'];
    }

    /** Alamat ringkas untuk ditampilkan (tanpa https:// dan www.). */
    public function getTampilUrlAttribute(): string
    {
        return rtrim(preg_replace('~^https?://(www\.)?~i', '', $this->url) ?? $this->url, '/');
    }

    /* ----------------------------- Normalisasi ----------------------------- */

    /**
     * Ubah isian admin menjadi URL lengkap:
     * - WhatsApp : nomor (0812..., +62 812...) => https://wa.me/62812...
     * - Instagram/Facebook : username (atau @username) => https://instagram.com/username
     * - lainnya  : tambahkan https:// bila belum ada.
     */
    public static function normalisasiUrl(string $jenis, string $input): string
    {
        $input = trim($input);

        if ($jenis === 'whatsapp' && preg_match('/^[\d+\s().-]+$/', $input)) {
            $angka = preg_replace('/\D/', '', $input) ?? '';
            if (str_starts_with($angka, '0')) {
                $angka = '62'.substr($angka, 1);
            }

            return 'https://wa.me/'.$angka;
        }

        if (in_array($jenis, ['instagram', 'facebook'], true) && preg_match('/^@?[A-Za-z0-9._-]+$/', $input)) {
            $host = $jenis === 'instagram' ? 'instagram.com' : 'facebook.com';

            return 'https://'.$host.'/'.ltrim($input, '@');
        }

        return preg_match('~^https?://~i', $input) ? $input : 'https://'.$input;
    }

    /* ------------------- Pembaca untuk halaman publik ------------------- */

    private static ?Collection $cacheAktif = null;

    /** Semua tautan aktif (satu query per request). Aman bila tabel belum dimigrasi. */
    public static function semuaAktif(): Collection
    {
        return self::$cacheAktif ??= rescue(
            fn () => static::query()->aktif()->urut()->get(),
            collect(),
            false
        );
    }

    /** URL tautan aktif pertama untuk jenis tertentu (null bila tidak ada). */
    public static function urlJenis(string $jenis): ?string
    {
        return self::semuaAktif()->firstWhere('jenis', $jenis)?->url;
    }

    /**
     * Tautan WhatsApp. Bila $teks diisi, pesan awal ikut dikirim (khusus tautan wa.me/nomor).
     * Cadangan: nomor di config/kelurahan.php bila admin belum mengisi.
     */
    public static function waLink(?string $teks = null): string
    {
        $url = self::urlJenis('whatsapp')
            ?? 'https://wa.me/'.preg_replace('/\D/', '', (string) config('kelurahan.whatsapp'));

        if ($teks === null || ! preg_match('~^https://wa\.me/\d+~', $url)) {
            return $url;
        }

        return $url.(str_contains($url, '?') ? '&' : '?').'text='.rawurlencode($teks);
    }

    /**
     * Tautan media sosial untuk footer.
     *
     * @return array<int, array{label: string, url: string}>
     */
    public static function sosial(): array
    {
        $kel = config('kelurahan');

        $instagram = self::urlJenis('instagram')
            ?? (! empty($kel['instagram']) ? 'https://instagram.com/'.$kel['instagram'] : null);
        $facebook = self::urlJenis('facebook')
            ?? (! empty($kel['facebook']) ? 'https://facebook.com/'.$kel['facebook'] : null);

        return array_values(array_filter([
            $instagram ? ['label' => 'Instagram', 'url' => $instagram] : null,
            $facebook ? ['label' => 'Facebook', 'url' => $facebook] : null,
        ]));
    }
}