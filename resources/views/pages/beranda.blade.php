@extends('layouts.app')

@section('halaman', 'beranda')

@section('content')
  <section class="hero" style="--hero-img: url('{{ asset('images/hero.jpg') }}')">
    <div class="container">
      <span class="eyebrow">Portal Resmi Kelurahan</span>
      <h1>Selamat datang di Kelurahan Sukaraja</h1>
      <p>Akses informasi kelurahan, layanan administrasi, cek pengajuan surat, peta wilayah, dan kanal pengaduan warga dalam satu portal modern.</p>
      <div class="actions">
        <a href="{{ route('pelayanan') }}" class="btn btn-light">Lihat Pelayanan</a>
        <a href="{{ route('beranda') }}#cek" class="btn btn-outline">Cek Pengajuan</a>
      </div>
    </div>
  </section>

  <section class="stats">
    <div class="container">
      <div class="box">
        <h3>Statistik Penduduk</h3>
        @foreach ($statistik as $item)
          <div class="stat"><b data-target="{{ $item['nilai'] }}">0</b><span>{{ $item['label'] }}</span></div>
        @endforeach
      </div>
    </div>
  </section>

  <section id="struktur">
    <div class="container">
      <span class="eyebrow">Struktur Pegawai</span>
      <h2>Kenali perangkat kelurahan yang melayani Anda.</h2>
      <p class="sub">Struktur organisasi Kelurahan Sukaraja, mulai dari Lurah, Sekretaris, Kepala Seksi, hingga staf pelaksana (selengkapnya di halaman Tentang).</p>
      <div class="org-tree">
        @if ($pimpinan->isNotEmpty())
          <div class="org-level">
            @foreach ($pimpinan as $p)
              <div class="org-item">@include('pages.partials.kartu-perangkat', ['p' => $p])</div>
            @endforeach
          </div>
        @endif
        @if ($sekretariat->isNotEmpty())
          <div class="org-level">
            @foreach ($sekretariat as $p)
              <div class="org-item">@include('pages.partials.kartu-perangkat', ['p' => $p])</div>
            @endforeach
          </div>
        @endif
        @if ($kepalaSeksi->isNotEmpty())
          <div class="org-level branch">
            @foreach ($kepalaSeksi as $p)
              <div class="org-item">@include('pages.partials.kartu-perangkat', ['p' => $p])</div>
            @endforeach
          </div>
        @endif
      </div>
      <div class="center"><a href="{{ route('tentang') }}" class="btn btn-primary">Lihat Profil Lengkap</a></div>
    </div>
  </section>

  <section class="perf">
    <div class="container perf-wrap">
      <div>
        <span class="eyebrow">Tingkat Layanan</span>
        <h2>Keseluruhan Performa</h2>
        <p class="sub">Pantau performa pelayanan kelurahan langsung dari portal warga.</p>
        <div class="actions">
          <a href="{{ route('data-kelurahan') }}" class="btn btn-primary">Data Kelurahan</a>
          <a href="{{ route('informasi') }}" class="btn" style="border-color:var(--primary);color:var(--primary)">Informasi</a>
        </div>
      </div>
      <div id="bars">
        @foreach ($kinerja as $item)
          <div class="bar"><div class="row"><b>{{ $item['label'] }}</b><span>0%</span></div><div class="track"><div class="fill" data-value="{{ $item['nilai'] }}"></div></div></div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="cek" id="cek">
    <div class="container">
      <span class="eyebrow">Cek Pengajuan</span>
      <h2>Pantau status surat dengan nomor pengajuan.</h2>
      <form id="cekForm">
        <input type="text" id="nomor" placeholder="Masukkan nomor pengajuan" required>
        <button type="submit" class="btn btn-light">Cek Status</button>
      </form>
      <p class="note">Nama pemohon ditampilkan tersensor untuk privasi warga.</p>
      <div id="hasil"></div>
    </div>
  </section>
@endsection

@push('scripts')
<div class="overlay" id="popup">
  <div class="modal">
    <span class="eyebrow">Pengumuman</span>
    <h2>Halo, Warga Sukaraja!</h2>
    <p>Selamat datang di portal resmi Kelurahan Sukaraja. Kami siap membantu Anda mengurus layanan administrasi dengan mudah, cepat, dan transparan. Mari bersama mewujudkan Sukaraja UNGGUL untuk Bandung UTAMA.</p>
    <div class="actions">
      <a href="{{ route('pelayanan') }}" class="btn btn-primary">Lihat Pelayanan</a>
      <button class="close" id="closePopup" type="button">Tutup</button>
    </div>
  </div>
</div>
@endpush