@extends('layouts.app')

@section('halaman', 'beranda')

@section('content')
  <section class="hero" style="--hero-img: url('{{ asset('images/hero.jpg') }}')">
    <div class="container">
      <span class="eyebrow">Portal Resmi Kelurahan</span>
      <h1>Selamat datang di Kelurahan Sukaraja</h1>
      <p>Akses informasi kelurahan, layanan administrasi, peta wilayah, dan kanal pengaduan warga dalam satu portal modern.</p>
      <div class="actions">
        <a href="{{ route('pelayanan') }}" class="btn btn-light">Lihat Pelayanan</a>
        {{-- Tombol Cek Pengajuan disembunyikan sementara.
        <a href="{{ route('beranda') }}#cek" class="btn btn-outline">Cek Pengajuan</a> --}}
        <a href="{{ route('beranda') }}#lokasi" class="btn btn-outline">Jam &amp; Lokasi</a>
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

  @if ($sambutan && count($sambutan->paragraf()) > 0)
    @php
      $namaLurah = $sambutan->nama ?: $lurah?->nama;
      $fotoLurah = $sambutan->foto_url ?: $lurah?->foto_url;
    @endphp
    <section class="sambutan" id="sambutan" aria-labelledby="sbJudul">
      <div class="container sb-wrap">
        <div class="sb-foto reveal left">
          @if ($fotoLurah)
            <img src="{{ $fotoLurah }}" alt="Foto {{ $sambutan->jabatan }}{{ $namaLurah ? ' '.$namaLurah : '' }}" loading="lazy">
          @else
            <span class="sb-ph" aria-hidden="true">{{ mb_strtoupper(mb_substr($namaLurah ?: $sambutan->jabatan, 0, 1)) }}</span>
          @endif
        </div>
        <div class="sb-isi">
          <span class="eyebrow">Sambutan Lurah</span>
          <h2 id="sbJudul">{{ $sambutan->judul }}</h2>
          @foreach ($sambutan->paragraf() as $paragraf)
            <p>{{ $paragraf }}</p>
          @endforeach
          <div class="sb-ttd">
            @if ($namaLurah)
              <b>{{ $namaLurah }}</b>
            @endif
            <span>{{ $sambutan->jabatan }}</span>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($layananUtama->isNotEmpty())
  <section class="lu" id="layanan-utama" aria-labelledby="luJudul">
    <div class="container">
      <div class="lu-head">
        <div>
          <span class="eyebrow">Layanan Utama</span>
          <h2 id="luJudul">Layanan utama untuk warga Sukaraja.</h2>
          <p class="sub">Geser ke samping untuk melihat layanan unggulan, atau buka daftar lengkap beserta persyaratannya.</p>
        </div>
        <div class="lu-ctrl" role="group" aria-label="Kontrol slider layanan">
          <button type="button" class="lu-btn" id="luPrev" aria-label="Layanan sebelumnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>
          <button type="button" class="lu-btn" id="luPause" aria-label="Jeda geser otomatis" aria-pressed="false"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg></button>
          <button type="button" class="lu-btn" id="luNext" aria-label="Layanan berikutnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
        </div>
      </div>

      <div class="lu-track" id="luTrack" tabindex="0" role="region" aria-roledescription="carousel" aria-label="Layanan utama kelurahan">
        @foreach ($layananUtama as $i => $item)
          <a href="{{ route('pelayanan') }}#{{ $item['slug'] }}" class="lu-card" style="--i:{{ $i }}" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} dari {{ $layananUtama->count() }}">
            <div class="lu-top">
              <span class="lu-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['ikon'] !!}</svg></span>
              <span class="lu-no" aria-hidden="true">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h3>{{ $item['nama'] }}</h3>
            <p class="lu-kat">{{ $item['kategori'] }}</p>
            <div class="lu-tags">
              <span @class(['tag', 'free' => $item['gratis']])>{{ $item['biaya'] }}</span>
              <span class="tag">{{ $item['estimasi'] }}</span>
            </div>
            <span class="lu-link">{{ $item['jumlah_syarat'] }} persyaratan &middot; Lihat detail <i aria-hidden="true">&rarr;</i></span>
          </a>
        @endforeach
      </div>

      <div class="lu-dots" id="luDots" aria-hidden="true"></div>

      <div class="center"><a href="{{ route('pelayanan') }}" class="btn btn-primary">Lihat Semua Layanan</a></div>
    </div>
  </section>
  @endif

  <section id="struktur">
    <div class="container">
      <span class="eyebrow">Struktur Pegawai</span>
      <h2>Kenali perangkat kelurahan yang melayani Anda.</h2>
      <p class="sub">Struktur organisasi Kelurahan Sukaraja, mulai dari Lurah, Sekretaris, Bendahara, Kepala Seksi, hingga staf pelaksana (selengkapnya di halaman Tentang).</p>
      @include('pages.partials.bagan-organisasi', ['perangkat' => $perangkat])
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

  {{-- Bagian Cek Pengajuan disembunyikan sementara. Aktifkan lagi saat fitur pengajuan selesai:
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
  --}}

  @include('pages.partials.lokasi-kantor')
@endsection

@push('head')
<noscript><style>.lu-card{opacity:1;transform:none}</style></noscript>
@endpush

@push('scripts')
@if ($pengumuman)
<div class="overlay" id="popupPengumuman" role="dialog" aria-modal="true" aria-labelledby="pengumumanJudul" data-versi="{{ $pengumuman->updated_at?->timestamp }}">
  <div class="modal">
    <span class="eyebrow">Pengumuman</span>
    <h2 id="pengumumanJudul">{{ $pengumuman->judul }}</h2>
    <p>{!! nl2br(e($pengumuman->isi)) !!}</p>
    <div class="actions">
      @if ($pengumuman->url_tombol_lengkap)
        <a href="{{ $pengumuman->url_tombol_lengkap }}" class="btn btn-primary" @if (! str_starts_with($pengumuman->url_tombol_lengkap, '/')) target="_blank" rel="noopener" @endif>{{ $pengumuman->teks_tombol ?: 'Selengkapnya' }}</a>
      @endif
      <button class="close" id="tutupPengumuman" type="button">Tutup</button>
    </div>
  </div>
</div>
<script>
(() => {
  const popup = document.getElementById('popupPengumuman');
  if (!popup) return;

  // Tampil sekali per kunjungan (per tab). Pengumuman yang diubah admin tampil lagi.
  // Tambahkan ?lihat-pengumuman=1 di alamat Beranda untuk pratinjau tanpa batas itu.
  const kunci = 'sukaraja.pengumuman.' + popup.dataset.versi;
  const pratinjau = new URLSearchParams(location.search).has('lihat-pengumuman');
  let sudah = false;
  try { sudah = sessionStorage.getItem(kunci) === '1'; } catch (e) {}
  if (sudah && !pratinjau) return;

  const tutup = () => {
    popup.classList.remove('show');
    try { sessionStorage.setItem(kunci, '1'); } catch (e) {}
  };

  setTimeout(() => popup.classList.add('show'), 600);
  document.getElementById('tutupPengumuman').addEventListener('click', tutup);
  popup.addEventListener('click', (e) => { if (e.target === popup) tutup(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutup(); });
})();
</script>
@endif
@endpush