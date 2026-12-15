<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlokirIp;
use App\Models\LogAktivitas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse|Response
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $ip = (string) $request->ip();

        if (! Auth::attempt($kredensial, $request->boolean('ingat'))) {
            // Hitung gagal login per IP. Gagal 3 kali berturut-turut => IP diblokir.
            $rec = rescue(fn () => BlokirIp::catatGagal($ip, $kredensial['username']), null, false);

            if ($rec?->diblokir) {
                LogAktivitas::catat(
                    'Gagal masuk',
                    'Akun Admin',
                    'IP '.$ip.' diblokir otomatis setelah '.BlokirIp::MAKS_GAGAL.' kali gagal masuk.',
                    null,
                    null,
                    $kredensial['username'],
                );

                return response()->view('admin.diblokir', ['ip' => $ip], 403);
            }

            $pesan = 'Username atau password salah.';

            if ($rec !== null) {
                $sisa = max(0, BlokirIp::MAKS_GAGAL - $rec->percobaan);
                $pesan .= ' Sisa percobaan: '.$sisa.' kali sebelum IP Anda diblokir.';
            }

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => $pesan]);
        }

        BlokirIp::reset($ip);

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}