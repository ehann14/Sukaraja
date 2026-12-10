@extends('admin.layouts.admin')

@section('title', 'Log Aktivitas')

@push('head')
<style>
.filter{display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;margin-bottom:18px}
.filter>div{flex:1;min-width:150px}
.filter .act{flex:none}
.badge.aksi-tambah{background:#e3f5e9;color:#14622f}
.badge.aksi-ubah{background:#e0f2fe;color:#075985}
.badge.aksi-hapus{background:#fdeae6;color:#a8321a}
.badge.aksi-masuk,.badge.aksi-keluar{background:#ede9fe;color:#5b21b6}
.badge.aksi-gagal-masuk{background:#fef3c7;color:#92400e}
.waktu{white-space:nowrap}
.halaman{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:18px}
</style>
@endpush

@section('content')
  <div class="head">
    <div>
      <h1>Log Aktivitas</h1>
      <p class="muted">Riwayat perubahan data dan akses masuk panel admin.</p>
    </div>
    @if ($siap)
      <form method="POST" action="{{ route('admin.log.bersihkan') }}" data-confirm="Hapus log yang lebih dari {{ $simpanHari }} hari?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn sm red">Bersihkan log &gt; {{ $simpanHari }} hari</button>
      </form>
    @endif
  </div>

  @if (! $siap)
    <div class="card">
      <h2>Tabel log belum dibuat</h2>
      <p class="muted" style="margin-top:8px">Jalankan perintah berikut di terminal proyek, lalu muat ulang halaman ini:</p>
      <p style="margin-top:10px"><code>php artisan migrate</code></p>
    </div>
  @else
    <form method="GET" action="{{ route('admin.log.index') }}" class="filter">
      <div>
        <label for="q">Cari</label>
        <input type="search" id="q" name="q" value="{{ $filter['cari'] }}" placeholder="Nama admin atau keterangan">
      </div>
      <div>
        <label for="aksi">Aksi</label>
        <select id="aksi" name="aksi">
          <option value="">Semua aksi</option>
          @foreach ($daftarAksi as $a)
            <option value="{{ $a }}" @selected($filter['aksi'] === $a)>{{ $a }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="modul">Menu</label>
        <select id="modul" name="modul">
          <option value="">Semua menu</option>
          @foreach ($daftarModul as $m)
            <option value="{{ $m }}" @selected($filter['modul'] === $m)>{{ $m }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="{{ $filter['tanggal'] }}">
      </div>
      <div class="act">
        <button type="submit" class="btn">Terapkan</button>
        <a href="{{ route('admin.log.index') }}" class="btn sec">Reset</a>
      </div>
    </form>

    <div class="card tbl">
      <table>
        <thead>
          <tr>
            <th>Waktu (WIB)</th>
            <th>Admin</th>
            <th>Aksi</th>
            <th>Menu</th>
            <th>Keterangan</th>
            <th>IP</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($log as $item)
            <tr>
              <td class="waktu">{{ $item->created_at?->timezone($zona)->locale('id')->translatedFormat('d M Y, H:i') }}</td>
              <td>{{ $item->nama }}</td>
              <td><span class="badge aksi-{{ \Illuminate\Support\Str::slug($item->aksi) }}">{{ $item->aksi }}</span></td>
              <td>{{ $item->modul }}</td>
              <td>
                {{ $item->deskripsi }}
                @if ($item->target)
                  <span class="muted" style="display:block">{{ $item->target }}</span>
                @endif
              </td>
              <td class="muted">{{ $item->ip }}</td>
            </tr>
          @empty
            <tr><td colspan="6" class="muted">Belum ada aktivitas yang cocok.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($log->hasPages())
      <div class="halaman">
        <span class="muted">Halaman {{ $log->currentPage() }} dari {{ $log->lastPage() }} · {{ number_format($log->total(), 0, ',', '.') }} catatan</span>
        <div class="act">
          @if ($log->onFirstPage())
            <span class="btn sm sec" aria-disabled="true" style="opacity:.5">&laquo; Sebelumnya</span>
          @else
            <a href="{{ $log->previousPageUrl() }}" class="btn sm sec">&laquo; Sebelumnya</a>
          @endif
          @if ($log->hasMorePages())
            <a href="{{ $log->nextPageUrl() }}" class="btn sm sec">Berikutnya &raquo;</a>
          @else
            <span class="btn sm sec" aria-disabled="true" style="opacity:.5">Berikutnya &raquo;</span>
          @endif
        </div>
      </div>
    @endif
  @endif
@endsection