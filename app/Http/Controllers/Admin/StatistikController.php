<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * Statistik kunjungan website publik (dicatat oleh middleware CatatKunjungan).
 */
class StatistikController extends Controller
{
    private const RENTANG = [7, 14, 30, 90];

    private const PERANGKAT = ['desktop' => 'Komputer', 'mobile' => 'HP', 'tablet' => 'Tablet'];

    public function index(Request $request): View
    {
        $hari = (int) $request->query('hari', 14);
        $hari = in_array($hari, self::RENTANG, true) ? $hari : 14;

        if (! Schema::hasTable('kunjungans')) {
            return view('admin.statistik.index', ['siap' => false, 'hari' => $hari, 'rentang' => self::RENTANG]);
        }

        $hariIni = now(Kunjungan::ZONA)->startOfDay();
        $mulai = $hariIni->copy()->subDays($hari - 1);

        $perHari = Kunjungan::query()
            ->where('tanggal', '>=', $mulai->toDateString())
            ->selectRaw('tanggal, COUNT(*) AS tayangan, COUNT(DISTINCT visitor) AS pengunjung')
            ->groupBy('tanggal')
            ->get()
            ->keyBy(fn ($baris) => $baris->tanggal->toDateString());

        $seri = [];

        for ($i = 0; $i < $hari; $i++) {
            $tgl = $mulai->copy()->addDays($i);
            $baris = $perHari->get($tgl->toDateString());

            $seri[] = [
                'label' => $tgl->format('d/m'),
                'panjang' => $tgl->locale('id')->translatedFormat('l, d F Y'),
                'tayangan' => (int) ($baris->tayangan ?? 0),
                'pengunjung' => (int) ($baris->pengunjung ?? 0),
            ];
        }

        $seriKolom = collect($seri);
        $tujuhHari = $seriKolom->slice(-7);
        $totalTayangan = (int) $seriKolom->sum('tayangan');

        return view('admin.statistik.index', [
            'siap' => true,
            'hari' => $hari,
            'rentang' => self::RENTANG,
            'seri' => $seri,
            'maks' => max(1, (int) $seriKolom->max('tayangan')),
            'hariIni' => $seriKolom->last(),
            'tujuhHari' => [
                'tayangan' => (int) $tujuhHari->sum('tayangan'),
                'pengunjung' => (int) $tujuhHari->sum('pengunjung'),
            ],
            'periode' => [
                'tayangan' => $totalTayangan,
                'pengunjung' => (int) $seriKolom->sum('pengunjung'),
            ],
            'halaman' => $this->peringkat('halaman', $mulai->toDateString(), $totalTayangan, fn (string $k) => Kunjungan::labelHalaman($k), 10),
            'perangkat' => $this->peringkat('perangkat', $mulai->toDateString(), $totalTayangan, fn (string $k) => self::PERANGKAT[$k] ?? $k, 3),
            'sejak' => Kunjungan::min('tanggal'),
            'pilihanHapus' => Kunjungan::PILIHAN_HAPUS,
            'otomatis' => Kunjungan::SIMPAN_OTOMATIS,
        ]);
    }

    /** Hapus manual data kunjungan yang lebih lama dari 7 / 30 / 90 / 180 hari. */
    public function bersihkan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hari' => ['required', 'integer', 'in:'.implode(',', Kunjungan::PILIHAN_HAPUS)],
        ]);

        $hari = (int) $data['hari'];
        $jumlah = Kunjungan::hapusLebihDari($hari);

        return redirect()->route('admin.statistik.index')
            ->with('status', number_format($jumlah, 0, ',', '.').' data kunjungan lebih dari '.$hari.' hari dihapus.');
    }

    /**
     * Peringkat berdasarkan satu kolom (halaman / perangkat) sejak tanggal tertentu.
     *
     * @return array<int, array{label: string, jumlah: int, persen: int}>
     */
    private function peringkat(string $kolom, string $mulai, int $total, callable $label, int $batas): array
    {
        return Kunjungan::query()
            ->where('tanggal', '>=', $mulai)
            ->selectRaw($kolom.' AS kunci, COUNT(*) AS jumlah')
            ->groupBy($kolom)
            ->orderByDesc('jumlah')
            ->limit($batas)
            ->get()
            ->map(fn ($baris) => [
                'label' => $label((string) $baris->kunci),
                'jumlah' => (int) $baris->jumlah,
                'persen' => $total > 0 ? (int) round($baris->jumlah / $total * 100) : 0,
            ])
            ->all();
    }
}