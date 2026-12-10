<?php

namespace App\Http\Middleware;

use App\Models\Kunjungan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencatat kunjungan ke halaman publik (dipasang di route website, bukan admin).
 * Pencatatan dilakukan di terminate(), yaitu SETELAH respons terkirim,
 * sehingga tidak memperlambat halaman.
 */
class CatatKunjungan
{
    private const BOT = '/bot|crawl|spider|slurp|facebookexternalhit|preview|monitor|uptime|curl|wget|python|httpclient|headless|lighthouse/i';

    public function handle(Request $request, Closure $next): Response
    {
        // Admin yang sedang login tidak dihitung sebagai pengunjung.
        $request->attributes->set('kunjungan.abaikan', Auth::check());

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if ($request->attributes->get('kunjungan.abaikan')
            || ! $request->isMethod('GET')
            || $request->ajax()
            || $response->getStatusCode() !== 200) {
            return;
        }

        $agen = (string) $request->userAgent();

        if ($agen === '' || preg_match(self::BOT, $agen)) {
            return;
        }

        $tujuan = strtolower((string) ($request->header('Purpose') ?: $request->header('Sec-Purpose')));

        if (str_contains($tujuan, 'prefetch')) {
            return;
        }

        $tanggal = now(Kunjungan::ZONA)->toDateString();
        $halaman = $request->route()?->getName() ?? $request->path();

        // Pengunjung = hash harian (IP + browser + tanggal + kunci aplikasi).
        // Berganti tiap hari sehingga tidak bisa dipakai melacak orang antar hari.
        rescue(fn () => Kunjungan::create([
            'tanggal' => $tanggal,
            'halaman' => mb_substr($halaman, 0, 60),
            'visitor' => hash_hmac('sha256', $request->ip().'|'.$agen.'|'.$tanggal, (string) config('app.key')),
            'perangkat' => $this->perangkat($agen),
        ]), null, false);

        $this->bersihkanOtomatis($tanggal);
    }

    /**
     * Hapus data lama secara otomatis, maksimal SEKALI per hari
     * (dipicu pengunjung pertama hari itu, tanpa perlu cron).
     */
    private function bersihkanOtomatis(string $tanggal): void
    {
        rescue(function () use ($tanggal): void {
            if (Cache::add('kunjungan.bersih.'.$tanggal, true, now()->addDay())) {
                Kunjungan::hapusLebihDari(Kunjungan::SIMPAN_OTOMATIS);
            }
        }, null, false);
    }

    private function perangkat(string $agen): string
    {
        if (preg_match('/ipad|tablet/i', $agen)) {
            return 'tablet';
        }

        if (preg_match('/mobi|android|iphone|ipod/i', $agen)) {
            return 'mobile';
        }

        return 'desktop';
    }
}