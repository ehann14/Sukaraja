<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Ganti password akun admin yang sedang login.
 */
class AkunController extends Controller
{
    public const MIN_PANJANG = 12;

    /** Kata yang tidak boleh ada di password (mudah ditebak untuk website ini). */
    private const KATA_LEMAH = ['password', 'sandi', 'admin', 'sukaraja', 'kelurahan', 'qwerty', '123456', 'abcdef'];

    public function edit(): View
    {
        return view('admin.akun.password', ['minPanjang' => self::MIN_PANJANG]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'password_lama' => ['required', 'string', 'current_password'],
            'password' => [
                'required', 'string', 'confirmed', 'max:100', 'different:password_lama',
                function (string $atribut, mixed $nilai, \Closure $gagal) use ($user): void {
                    foreach ($this->pelanggaran((string) $nilai, (string) $user->username) as $pesan) {
                        $gagal($pesan);
                    }
                },
            ],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru tidak boleh sama dengan password lama.',
            'password.max' => 'Password maksimal 100 karakter.',
        ]);

        // Cast "hashed" pada model User yang meng-hash password-nya.
        $user->forceFill([
            'password' => $request->input('password'),
            'remember_token' => Str::random(60),
        ])->save();

        // Keluarkan perangkat/browser lain yang masih memakai password lama.
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->getAuthIdentifier())
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        $request->session()->regenerate();

        return redirect()->route('admin.akun.password.edit')
            ->with('status', 'Password berhasil diganti. Perangkat lain otomatis dikeluarkan.');
    }

    /** @return list<string> */
    private function pelanggaran(string $sandi, string $username): array
    {
        $pesan = [];

        if (mb_strlen($sandi) < self::MIN_PANJANG) {
            $pesan[] = 'Password minimal '.self::MIN_PANJANG.' karakter.';
        }

        if (! preg_match('/\p{Ll}/u', $sandi) || ! preg_match('/\p{Lu}/u', $sandi)) {
            $pesan[] = 'Password harus mengandung huruf besar dan huruf kecil.';
        }

        if (! preg_match('/\d/', $sandi)) {
            $pesan[] = 'Password harus mengandung angka.';
        }

        if (! preg_match('/[^\p{L}\d]/u', $sandi)) {
            $pesan[] = 'Password harus mengandung simbol, misalnya ! @ # $ % &.';
        }

        $kecil = mb_strtolower($sandi);

        if (mb_strlen($username) >= 3 && str_contains($kecil, mb_strtolower($username))) {
            $pesan[] = 'Password tidak boleh mengandung username.';
        }

        foreach (self::KATA_LEMAH as $kata) {
            if (str_contains($kecil, $kata)) {
                $pesan[] = 'Password terlalu mudah ditebak (mengandung kata umum seperti "'.$kata.'").';
                break;
            }
        }

        return $pesan;
    }
}