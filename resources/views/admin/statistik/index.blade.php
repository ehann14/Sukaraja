@extends('admin.layouts.admin')

@section('title', 'Statistik Kunjungan')

@push('head')
<style>
.rentang{display:flex;gap:6px;flex-wrap:wrap}
.rentang a{padding:7px 14px;border-radius:99px;border:1px solid var(--line);background:#fff;font-size:.84rem;font-weight:700}
.rentang a:hover{border-color:var(--blue)}
.rentang a.on{background:var(--blue);border-color:var(--blue);color:#fff}
.stat small{display:block;color:var(--mut);font-size:.8rem}
.stat.hero small{color:#bfdbfe}
.bars .col{min-width:30px}
.hapus{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
</style>
@endpush

@section('content')
  <div class="head">
    <div>
      <h1>Statistik Kunjungan</h1>
      <p class="muted">Kunjungan ke halaman publik website kelurahan.</p>
    </div>
    @if ($siap)
      <nav class="rentang" aria-label="Rentang waktu">
        @foreach ($rentang as $r)
          <a href="{{ route('admin.statistik.index', ['hari' => $r]) }}" @class(['on' => $hari === $r])>{{ $r }} hari</a>
        @endforeach
      </nav>
    @endif
  </div>

  @if (! $siap)
    <div class="card">
      <h2>Tabel statistik belum dibuat</h2>
      <p class="muted" style="margin-top:8px">Jalankan perintah berikut di terminal proyek, lalu muat ulang halaman ini:</p>
      <p style="margin-top:10px"><code>php artisan migrate</code></p>
    </div>
  @else
    <div class="stats">
      <div class="stat hero">
        <span>Dilihat hari ini</span>
        <b>{{ number_format($hariIni['tayangan'], 0, ',', '.') }}</b>
        <small>{{ number_format($hariIni['pengunjung'], 0, ',', '.') }} pengunjung</small>
      </div>
      <div class="stat">
        <span>7 hari terakhir</span>
        <b>{{ number_format($tujuhHari['tayangan'], 0, ',', '.') }}</b>
        <small>{{ number_format($tujuhHari['pengunjung'], 0, ',', '.') }} pengunjung</small>
      </div>
      <div class="stat">
        <span>{{ $hari }} hari terakhir</span>
        <b>{{ number_format($periode['tayangan'], 0, ',', '.') }}</b>
        <small>{{ number_format($periode['pengunjung'], 0, ',', '.') }} pengunjung</small>
      </div>
      <div class="stat">
        <span>Rata-rata per hari</span>
        <b>{{ number_format($periode['tayangan'] / max(1, $hari), 1, ',', '.') }}</b>
        <small>halaman dilihat</small>
      </div>
    </div>

    <div class="dash">
      <div class="card">
        <h2>Kunjungan {{ $hari }} hari terakhir</h2>
        <div class="bars">
          @foreach ($seri as $t)
            <div class="col" title="{{ $t['panjang'] }}: {{ $t['tayangan'] }} dilihat, {{ $t['pengunjung'] }} pengunjung">
              <div class="pair">
                <i style="height:{{ $t['tayangan'] / $maks * 100 }}%"></i>
                <i style="height:{{ $t['pengunjung'] / $maks * 100 }}%"></i>
              </div>
              {{ $t['label'] }}
            </div>
          @endforeach
        </div>
        <div class="legend"><span><i></i>Halaman dilihat</span><span><i></i>Pengunjung</span></div>
      </div>

      <div class="card">
        <h2>Perangkat</h2>
        @forelse ($perangkat as $item)
          <div class="meter">
            <div><span>{{ $item['label'] }}</span><b>{{ number_format($item['jumlah'], 0, ',', '.') }} ({{ $item['persen'] }}%)</b></div>
            <progress value="{{ $item['persen'] }}" max="100"></progress>
          </div>
        @empty
          <p class="muted" style="margin-top:12px">Belum ada data.</p>
        @endforelse
      </div>
    </div>

    <div class="dash">
      <div class="card">
        <h2>Halaman terpopuler</h2>
        @forelse ($halaman as $item)
          <div class="meter">
            <div><span>{{ $item['label'] }}</span><b>{{ number_format($item['jumlah'], 0, ',', '.') }} ({{ $item['persen'] }}%)</b></div>
            <progress value="{{ $item['persen'] }}" max="100"></progress>
          </div>
        @empty
          <p class="muted" style="margin-top:12px">Belum ada kunjungan yang tercatat. Data muncul setelah website publik dibuka oleh pengunjung.</p>
        @endforelse
      </div>

      <div class="card">
        <h2>Catatan</h2>
        <ul class="muted" style="margin:12px 0 0 18px;display:grid;gap:8px">
          <li>"Pengunjung" dihitung per hari: satu orang dihitung sekali per hari.</li>
          <li>Kunjungan admin yang sedang login dan bot mesin pencari tidak dihitung.</li>
          <li>Alamat IP tidak disimpan, hanya kode acak harian.</li>
          @if ($sejak)
            <li>Pencatatan dimulai {{ \Illuminate\Support\Carbon::parse($sejak)->locale('id')->translatedFormat('d F Y') }}.</li>
          @endif
        </ul>

        <h2 style="margin-top:22px">Hapus data lama</h2>
        <p class="muted" style="margin-top:6px">
          Menghapus data yang lebih lama dari pilihan Anda. Data di dalam rentang tersebut tetap aman.
          Data lebih dari {{ $otomatis }} hari juga dihapus otomatis setiap hari.
        </p>
        <div class="hapus">
          @foreach ($pilihanHapus as $p)
            <form method="POST" action="{{ route('admin.statistik.bersihkan') }}" data-confirm="Hapus data kunjungan yang lebih dari {{ $p }} hari?">
              @csrf
              @method('DELETE')
              <input type="hidden" name="hari" value="{{ $p }}">
              <button type="submit" class="btn sm red">&gt; {{ $p }} hari</button>
            </form>
          @endforeach
        </div>
      </div>
    </div>
  @endif
@endsection