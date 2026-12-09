<?php

namespace App\Http\Controllers;

use App\Models\Tautan;
use Illuminate\Contracts\View\View;

class InformasiController extends Controller
{
    /**
     * Halaman Informasi: tempat masuk ke layanan digital (Prima Sukaraja, Smartkan, dst.)
     * dan kanal resmi (Instagram, WhatsApp, dst.). Semua tautan dikelola dari panel admin,
     * menu "Tautan & Kanal", jadi tidak perlu mengedit kode.
     */
    public function index(): View
    {
        $semua = Tautan::semuaAktif();

        return view('pages.informasi', [
            'layananDigital' => $semua->where('jenis', 'layanan')->values(),
            'kanal' => $semua->where('jenis', '!=', 'layanan')->values(),
        ]);
    }
}