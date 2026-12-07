<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Perangkat;
use App\Models\Rt;
use App\Models\Rw;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $rw = Rw::orderBy('nomor')->get();
        $rt = Rt::get();
        $perangkat = Perangkat::get();

        $laki = (int) $rw->sum('laki_laki');
        $perempuan = (int) $rw->sum('perempuan');

        return view('admin.dashboard', [
            'rw' => $rw,
            'laki' => $laki,
            'perempuan' => $perempuan,
            'total' => $laki + $perempuan,
            'kk' => (int) $rw->sum('kk'),
            'jumlahRt' => $rt->count(),
            'jumlahLayanan' => Layanan::count(),
            'maks' => max(1, (int) $rw->max('laki_laki'), (int) $rw->max('perempuan')),
            'kelengkapan' => [
                'Nama Ketua RW' => [$rw->filter(fn ($x) => filled($x->nama_ketua))->count(), $rw->count()],
                'Nama Ketua RT' => [$rt->filter(fn ($x) => filled($x->nama_ketua))->count(), $rt->count()],
                'Nama perangkat kelurahan' => [$perangkat->filter(fn ($x) => filled($x->nama))->count(), $perangkat->count()],
            ],
        ]);
    }
}
