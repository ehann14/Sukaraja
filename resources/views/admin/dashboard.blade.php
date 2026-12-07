@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
  <div class="head">
    <div>
      <h1>Halo, {{ auth()->user()->name }}</h1>
      <p class="muted">Ringkasan data Kelurahan Sukaraja.</p>
    </div>
    <a href="{{ route('admin.layanan.create') }}" class="btn">Tambah layanan</a>
  </div>

  <div class="stats">
    <div class="stat hero"><span>Total penduduk</span><b>{{ number_format($total, 0, ',', '.') }}</b></div>
    <div class="stat"><span>Kepala keluarga</span><b>{{ number_format($kk, 0, ',', '.') }}</b></div>
    <div class="stat"><span>RW / RT</span><b>{{ $rw->count() }} / {{ $jumlahRt }}</b></div>
    <div class="stat"><span>Jenis layanan</span><b>{{ $jumlahLayanan }}</b></div>
  </div>

  <div class="dash">
    <div class="card">
      <h2>Penduduk per RW</h2>
      <div class="bars">
        @forelse ($rw as $item)
          <div class="col" title="RW {{ sprintf('%02d', $item->nomor) }}: {{ $item->laki_laki }} laki-laki, {{ $item->perempuan }} perempuan">
            <div class="pair">
              <i style="height:{{ $item->laki_laki / $maks * 100 }}%"></i>
              <i style="height:{{ $item->perempuan / $maks * 100 }}%"></i>
            </div>
            RW {{ sprintf('%02d', $item->nomor) }}
          </div>
        @empty
          <p class="muted">Belum ada data RW. Tambahkan di menu Data.</p>
        @endforelse
      </div>
      <div class="legend"><span><i></i>Laki-laki</span><span><i></i>Perempuan</span></div>
    </div>
    <div class="card">
      <h2>Komposisi</h2>
      @if ($total)
        <div class="donut" style="--p:{{ $laki / $total * 100 }}"><b>{{ round($laki / $total * 100) }}%</b></div>
        <div class="legend"><span><i></i>Laki-laki {{ number_format($laki, 0, ',', '.') }}</span><span><i></i>Perempuan {{ number_format($perempuan, 0, ',', '.') }}</span></div>
      @else
        <p class="muted">Belum ada data penduduk.</p>
      @endif
    </div>
  </div>

  <div class="dash">
    <div class="card">
      <h2>Kelengkapan data pengurus</h2>
      @foreach ($kelengkapan as $label => [$isi, $semua])
        <div class="meter">
          <div><span>{{ $label }}</span><b>{{ $isi }} dari {{ $semua }}</b></div>
          <progress value="{{ $isi }}" max="{{ max(1, $semua) }}"></progress>
        </div>
      @endforeach
    </div>
    <div class="card">
      <h2>Aksi cepat</h2>
      <div class="quick">
        <a href="{{ route('admin.data.create') }}">Tambah RW</a>
        <a href="{{ route('admin.pengurus.rt.create') }}">Tambah RT</a>
        <a href="{{ route('admin.perangkat.create') }}">Tambah jabatan</a>
        <a href="{{ route('beranda') }}" target="_blank" rel="noopener">Lihat website</a>
      </div>
    </div>
  </div>
@endsection
