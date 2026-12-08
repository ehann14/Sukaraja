<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rw;
use Illuminate\Contracts\View\View;

/**
 * Halaman ringkasan peta wilayah: status garis batas tiap RW
 * dan pintasan ke form untuk menggambar / mengubahnya.
 */
class PetaController extends Controller
{
    public function index(): View
    {
        $rw = Rw::orderBy('nomor')->get();

        return view('admin.peta.index', [
            'rw' => $rw,
            'batas' => $rw
                ->filter(fn (Rw $x) => ! empty($x->batas_wilayah))
                ->map(fn (Rw $x) => ['nomor' => $x->nomor, 'titik' => $x->batas_wilayah])
                ->values(),
        ]);
    }
}