@extends('admin.layouts.admin')

@section('title', 'IP Diblokir')

@push('head')
<style>
.badge.blk{background:#fdeae6;color:#a8321a}
.badge.pantau{background:#fef3c7;color:#92400e}
.waktu{white-space:nowrap}
.halaman{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:18px}
</style>
@endpush

@section('content')
  <div class="head">
    <div>
      <h1>IP Diblokir</h1>
      <p class="muted">
        IP otomatis diblokir setelah {{ $maks ?? 3 }} kali gagal masuk admin berturut-turut.
        Hanya admin yang bisa membuka blokir.
      </p>
    </div>
  </div>

  @if (! $siap)
    <div class="card">
      <h2>Tabel blokir belum dibuat</h2>
      <p class="muted" style="margin-top:8px">Jalankan perintah berikut di terminal proyek, lalu muat ulang halaman ini:</p>
      <p style="margin-top:10px"><code>php artisan migrate</code></p>
    </div>
  @else
    <p class="muted" style="margin-bottom:14px">
      {{ number_format($diblokir, 0, ',', '.') }} IP sedang diblokir · IP Anda saat ini: {{ $ipSaya }}
    </p>

    <div class="card tbl">
      <table>
        <thead>
          <tr>
            <th>IP</th>
            <th>Status</th>
            <th>Gagal masuk</th>
            <th>Username dicoba</th>
            <th>Gagal terakhir (WIB)</th>
            <th>Diblokir pada (WIB)</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($daftar as $item)
            <tr>
              <td>{{ $item->ip }}</td>
              <td>
                @if ($item->diblokir)
                  <span class="badge blk">Diblokir</span>
                @else
                  <span class="badge pantau">Dipantau</span>
                @endif
              </td>
              <td>{{ $item->percobaan }} / {{ $maks }}</td>
              <td>{{ $item->username_terakhir ?? '-' }}</td>
              <td class="waktu">{{ $item->gagal_terakhir_pada?->timezone($zona)->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</td>
              <td class="waktu">{{ $item->diblokir_pada?->timezone($zona)->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</td>
              <td>
                <form method="POST" action="{{ route('admin.blokir-ip.destroy', $item) }}" data-confirm="{{ $item->diblokir ? 'Buka blokir IP '.$item->ip.'?' : 'Hapus hitungan gagal IP '.$item->ip.'?' }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn sm red">{{ $item->diblokir ? 'Buka blokir' : 'Reset' }}</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="muted">Belum ada IP yang diblokir atau dipantau.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($daftar->hasPages())
      <div class="halaman">
        <span class="muted">Halaman {{ $daftar->currentPage() }} dari {{ $daftar->lastPage() }} · {{ number_format($daftar->total(), 0, ',', '.') }} IP</span>
        <div class="act">
          @if ($daftar->onFirstPage())
            <span class="btn sm sec" aria-disabled="true" style="opacity:.5">&laquo; Sebelumnya</span>
          @else
            <a href="{{ $daftar->previousPageUrl() }}" class="btn sm sec">&laquo; Sebelumnya</a>
          @endif
          @if ($daftar->hasMorePages())
            <a href="{{ $daftar->nextPageUrl() }}" class="btn sm sec">Berikutnya &raquo;</a>
          @else
            <span class="btn sm sec" aria-disabled="true" style="opacity:.5">Berikutnya &raquo;</span>
          @endif
        </div>
      </div>
    @endif
  @endif
@endsection