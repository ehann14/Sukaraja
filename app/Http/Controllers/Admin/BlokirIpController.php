<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlokirIp;
use App\Models\Kunjungan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * Daftar IP yang diblokir karena gagal login admin.
 * Hanya admin yang sudah login yang bisa membuka blokir.
 */
class BlokirIpController extends Controller
{
    public function index(Request $request): View
    {
        if (! Schema::hasTable('blokir_ips')) {
            return view('admin.blokir-ip.index', ['siap' => false]);
        }

        $daftar = BlokirIp::query()
            ->orderByDesc('diblokir')
            ->orderByDesc('gagal_terakhir_pada')
            ->paginate(25);

        return view('admin.blokir-ip.index', [
            'siap' => true,
            'daftar' => $daftar,
            'diblokir' => BlokirIp::where('diblokir', true)->count(),
            'maks' => BlokirIp::MAKS_GAGAL,
            'ipSaya' => $request->ip(),
            'zona' => Kunjungan::ZONA,
        ]);
    }

    /** Buka blokir (atau hapus hitungan gagal) sebuah IP. */
    public function destroy(BlokirIp $blokirIp): RedirectResponse
    {
        $ip = $blokirIp->ip;
        $blokirIp->delete();

        return redirect()->route('admin.blokir-ip.index')
            ->with('status', 'IP '.$ip.' berhasil dibuka blokirnya.');
    }
}