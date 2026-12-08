<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rw;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RwController extends Controller
{
    /** Kolom angka rekap kependudukan per RW. */
    private const ANGKA = [
        'laki_laki', 'perempuan', 'kk',
        'islam', 'kristen', 'katolik', 'hindu', 'budha', 'kepercayaan', 'konghucu',
        'tidak_tetap_laki_laki', 'tidak_tetap_perempuan',
    ];

    public function index(): View
    {
        $rw = Rw::withCount('rts')->orderBy('nomor')->get();

        return view('admin.data.index', [
            'rw' => $rw,
            'jumlah' => [
                'laki_laki' => $rw->sum('laki_laki'),
                'perempuan' => $rw->sum('perempuan'),
                'kk' => $rw->sum('kk'),
                'rt' => $rw->sum('rts_count'),
                'tidak_tetap' => $rw->sum('tidak_tetap_laki_laki') + $rw->sum('tidak_tetap_perempuan'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.data.form', [
            'item' => new Rw(array_fill_keys(self::ANGKA, 0)),
            'lainnya' => $this->batasRwLain(null),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Rw::create($this->validasi($request));

        return redirect()->route('admin.data.index')->with('status', 'Data RW berhasil ditambahkan.');
    }

    public function edit(Rw $rw): View
    {
        return view('admin.data.form', [
            'item' => $rw,
            'lainnya' => $this->batasRwLain($rw),
        ]);
    }

    public function update(Request $request, Rw $rw): RedirectResponse
    {
        $rw->update($this->validasi($request, $rw));

        return redirect()->route('admin.data.index')->with('status', 'Data RW berhasil diperbarui.');
    }

    public function destroy(Rw $rw): RedirectResponse
    {
        $rw->delete();

        return redirect()->route('admin.data.index')->with('status', 'Data RW berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function validasi(Request $request, ?Rw $rw = null): array
    {
        $aturan = [
            'nomor' => ['required', 'integer', 'min:1', 'max:99', Rule::unique('rws', 'nomor')->ignore($rw?->id)],
            'batas_wilayah' => ['nullable', 'string', 'max:500000'],
        ];

        foreach (self::ANGKA as $kolom) {
            $aturan[$kolom] = ['required', 'integer', 'min:0', 'max:9999999'];
        }

        $data = $request->validate($aturan);

        $data['batas_wilayah'] = $this->normalisasiBatas($data['batas_wilayah'] ?? null);

        return $data;
    }

    /**
     * Batas wilayah RW lain, ditampilkan abu-abu di peta admin sebagai acuan
     * supaya garis antar-RW bisa dibuat saling bersebelahan.
     *
     * @return array<int, array{nomor:int, titik:array}>
     */
    private function batasRwLain(?Rw $rw): array
    {
        return Rw::whereNotNull('batas_wilayah')
            ->when($rw?->id, fn ($q, $id) => $q->where('id', '!=', $id))
            ->orderBy('nomor')
            ->get(['id', 'nomor', 'batas_wilayah'])
            ->map(fn (Rw $x) => ['nomor' => $x->nomor, 'titik' => $x->batas_wilayah])
            ->values()
            ->all();
    }

    /**
     * Terima JSON [[lat, lng], ...] atau GeoJSON (Polygon / MultiPolygon /
     * Feature / FeatureCollection), kembalikan [[lat, lng], ...] yang sudah
     * dicek, atau null bila kosong.
     *
     * @return array<int, array{0: float, 1: float}>|null
     */
    private function normalisasiBatas(?string $mentah): ?array
    {
        $mentah = trim((string) $mentah);
        if ($mentah === '') {
            return null;
        }

        $salah = fn (string $pesan) => ValidationException::withMessages(['batas_wilayah' => $pesan]);

        $data = json_decode($mentah, true);
        if (! is_array($data)) {
            throw $salah('Format batas wilayah tidak valid.');
        }

        $geojson = isset($data['type']);
        $cincin = $geojson ? $this->cincinGeojson($data) : $data;
        if (! is_array($cincin)) {
            throw $salah('GeoJSON harus berisi bentuk Polygon.');
        }

        $titik = [];
        foreach ($cincin as $p) {
            if (! is_array($p) || count($p) < 2 || ! is_numeric($p[0]) || ! is_numeric($p[1])) {
                throw $salah('Titik batas wilayah tidak valid.');
            }

            // GeoJSON menulis [longitude, latitude]; kita simpan [latitude, longitude].
            [$lat, $lng] = $geojson ? [(float) $p[1], (float) $p[0]] : [(float) $p[0], (float) $p[1]];

            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                throw $salah('Koordinat di luar jangkauan peta.');
            }

            $titik[] = [round($lat, 6), round($lng, 6)];
        }

        // Titik penutup (sama dengan titik pertama) tidak perlu disimpan.
        if (count($titik) > 1 && $titik[0] === $titik[count($titik) - 1]) {
            array_pop($titik);
        }

        if (count($titik) < 3) {
            throw $salah('Batas wilayah minimal terdiri dari 3 titik.');
        }

        if (count($titik) > 5000) {
            throw $salah('Titik batas wilayah terlalu banyak (maksimal 5000).');
        }

        return $titik;
    }

    /** Ambil cincin terluar polygon pertama dari GeoJSON. */
    private function cincinGeojson(array $g): ?array
    {
        if (($g['type'] ?? null) === 'FeatureCollection') {
            $g = $g['features'][0] ?? [];
        }

        if (($g['type'] ?? null) === 'Feature') {
            $g = $g['geometry'] ?? [];
        }

        return match ($g['type'] ?? null) {
            'Polygon' => $g['coordinates'][0] ?? null,
            'MultiPolygon' => $g['coordinates'][0][0] ?? null,
            default => null,
        };
    }
}