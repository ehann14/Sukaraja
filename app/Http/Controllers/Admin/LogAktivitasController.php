<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\LogAktivitas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

/**
 * Riwayat aktivitas admin (dicatat oleh middleware CatatAktivitasAdmin dan event login/logout).
 */
class LogAktivitasController extends Controller
{
    private const SIMPAN_HARI = 90;

    public function index(Request $request): View
    {
        if (! Schema::hasTable('log_aktivitas')) {
            return view('admin.log.index', ['siap' => false]);
        }

        $aksi = (string) $request->query('aksi', '');
        $modul = (string) $request->query('modul', '');
        $cari = trim((string) $request->query('q', ''));
        $tanggal = (string) $request->query('tanggal', '');

        // Tanggal dibaca dalam WIB, sedangkan created_at tersimpan dalam UTC.
        $rentang = null;

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggal, $m) === 1 && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            $awal = Carbon::create((int) $m[1], (int) $m[2], (int) $m[3], 0, 0, 0, Kunjungan::ZONA);
            $rentang = [$awal->copy()->utc(), $awal->copy()->endOfDay()->utc()];
        }

        $log = LogAktivitas::query()
            ->when(in_array($aksi, LogAktivitas::AKSI, true), fn ($q) => $q->where('aksi', $aksi))
            ->when($modul !== '', fn ($q) => $q->where('modul', $modul))
            ->when($cari !== '', function ($q) use ($cari) {
                $like = '%'.addcslashes($cari, '%_\\').'%';

                $q->where(fn ($w) => $w
                    ->where('nama', 'like', $like)
                    ->orWhere('deskripsi', 'like', $like)
                    ->orWhere('target', 'like', $like));
            })
            ->when($rentang !== null, fn ($q) => $q->whereBetween('created_at', $rentang))
            ->latest('created_at')
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.log.index', [
            'siap' => true,
            'log' => $log,
            'daftarAksi' => LogAktivitas::AKSI,
            'daftarModul' => LogAktivitas::query()->distinct()->orderBy('modul')->pluck('modul'),
            'filter' => compact('aksi', 'modul', 'cari', 'tanggal'),
            'simpanHari' => self::SIMPAN_HARI,
            'zona' => Kunjungan::ZONA,
        ]);
    }

    /** Hapus log yang sudah lebih lama dari batas simpan. */
    public function bersihkan(): RedirectResponse
    {
        $jumlah = LogAktivitas::where('created_at', '<', now()->subDays(self::SIMPAN_HARI))->delete();

        return redirect()->route('admin.log.index')
            ->with('status', number_format($jumlah, 0, ',', '.').' log lebih dari '.self::SIMPAN_HARI.' hari dihapus.');
    }
}