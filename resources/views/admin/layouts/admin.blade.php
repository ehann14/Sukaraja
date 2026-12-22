<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title') | Admin Kelurahan Sukaraja</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@stack('head')
</head>
<body>

@include('partials.loading')
@php
  // Menu dikelompokkan sesuai halaman website yang dikelolanya.
  // Format item: [route, pola route aktif, label, ikon]
  $menu = [
    ['judul' => null, 'item' => [
      ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z'],
    ]],
    ['judul' => 'Beranda', 'item' => [
      ['admin.sambutan.edit', 'admin.sambutan.*', 'Sambutan Lurah', 'M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2zM8 9h8M8 13h5'],
      ['admin.kinerja.edit', 'admin.kinerja.*', 'Performa Layanan', 'M3 3v18h18M7 15l4-4 3 3 5-6'],
      ['admin.pengumuman.edit', 'admin.pengumuman.*', 'Pengumuman', 'M3 11v2a1 1 0 001 1h3l5 4V6L7 10H4a1 1 0 00-1 1zM16 8a5 5 0 010 8M19 5a9 9 0 010 14'],
    ]],
    ['judul' => 'Tentang', 'item' => [
      ['admin.perangkat.index', 'admin.perangkat.*', 'Struktur Organisasi', 'M9 3h6v5H9zM2 16h6v5H2zM16 16h6v5h-6zM12 8v4M5 16v-4h14v4'],
    ]],
    ['judul' => 'Informasi', 'item' => [
      ['admin.tautan.index', 'admin.tautan.*', 'Tautan & Kanal', 'M10 13a5 5 0 007.5.5l3-3a5 5 0 00-7-7l-1.7 1.7M14 11a5 5 0 00-7.5-.5l-3 3a5 5 0 007 7l1.7-1.7'],
    ]],
    ['judul' => 'Data & Peta RW', 'item' => [
      ['admin.data.index', 'admin.data.*', 'Data Kelurahan', 'M4 20V10M10 20V4M16 20v-7M22 20H2'],
      ['admin.pengurus.index', 'admin.pengurus.*', 'Pengurus RT/RW', 'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21a7 7 0 0114 0M17 4a4 4 0 010 7M18 15a6 6 0 014 6'],
      ['admin.peta.index', 'admin.peta.*', 'Peta Wilayah RW', 'M12 21s-7-6.2-7-11a7 7 0 0114 0c0 4.8-7 11-7 11zM12 12a2 2 0 100-4 2 2 0 000 4z'],
    ]],
    ['judul' => 'Pelayanan', 'item' => [
      ['admin.layanan.index', 'admin.layanan.*', 'Daftar Pelayanan', 'M6 2h9l5 5v15H6zM14 2v6h6M9 13h7M9 17h7'],
      ['admin.faq.index', 'admin.faq.*', 'FAQ', 'M12 22a10 10 0 100-20 10 10 0 000 20zM9.1 9a3 3 0 015.8 1c0 2-3 3-3 3M12 17h.01'],
    ]],
    ['judul' => 'Pemantauan', 'item' => [
      ['admin.statistik.index', 'admin.statistik.*', 'Statistik Kunjungan', 'M3 3v18h18M7 15l4-4 3 3 5-6'],
      ['admin.log.index', 'admin.log.*', 'Log Aktivitas', 'M12 8v4l3 2M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8M3 3v5h5'],
      ['admin.blokir-ip.index', 'admin.blokir-ip.*', 'IP Diblokir', 'M12 2l8 3v6c0 5-3.5 9.5-8 11-4.5-1.5-8-6-8-11V5zM9 12l2 2 4-4'],
    ]],
    ['judul' => 'Akun', 'item' => [
      ['admin.akun.password.edit', 'admin.akun.*', 'Ganti Password', 'M5 11h14v10H5zM8 11V7a4 4 0 018 0v4'],
    ]],
  ];
@endphp
<aside class="side">
  <div class="brand">
    <a href="{{ route('admin.dashboard') }}" class="brand-card" title="Kelurahan Sukaraja">
      <img src="{{ asset('images/logo.png') }}" alt="Kelurahan Sukaraja" class="brand-full">
      <img src="{{ asset('images/favicon.png') }}" alt="" class="brand-mini" aria-hidden="true">
    </a>
  </div>
  <nav>
    @foreach ($menu as $grup)
      @if ($grup['judul'])
        {{-- Grup bisa dilipat. Grup yang berisi halaman aktif selalu terbuka. --}}
        <div class="grup" data-grup="{{ \Illuminate\Support\Str::slug($grup['judul']) }}" data-aktif="{{ collect($grup['item'])->contains(fn ($it) => request()->routeIs($it[1])) ? '1' : '0' }}">
          <button type="button" class="grp" aria-expanded="true">
            <span>{{ $grup['judul'] }}</span>
            <svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
          </button>
          <div class="grp-items">
            @foreach ($grup['item'] as [$route, $pola, $label, $ikon])
              <a href="{{ route($route) }}" title="{{ $label }}" @class(['on' => request()->routeIs($pola)])>
                <svg viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg><span>{{ $label }}</span>
              </a>
            @endforeach
          </div>
        </div>
      @else
        @foreach ($grup['item'] as [$route, $pola, $label, $ikon])
          <a href="{{ route($route) }}" title="{{ $label }}" @class(['on' => request()->routeIs($pola)])>
            <svg viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg><span>{{ $label }}</span>
          </a>
        @endforeach
      @endif
    @endforeach
  </nav>
  <form method="POST" action="{{ route('admin.logout') }}">
    @csrf
    <button type="submit" class="out" title="Keluar"><svg viewBox="0 0 24 24"><path d="M9 21H4V3h5M16 17l5-5-5-5M21 12H9"/></svg><span>Keluar</span></button>
  </form>
</aside>

<div class="main">
  <header class="top-bar">
    <button type="button" id="menu" class="icon-btn" aria-label="Buka atau lipat menu"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
    <span class="muted">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
    <span class="sp"></span>
    <a href="{{ route('beranda') }}" target="_blank" rel="noopener" class="btn sm sec">Lihat website</a>
    <div class="who"><i>{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</i></div>
  </header>
  <main class="wrap">
    @if (session('status'))
      <div class="alert" role="status">{{ session('status') }}</div>
    @endif
    @yield('content')
  </main>
</div>

<dialog id="confirm">
  <form method="dialog">
    <h2>Konfirmasi hapus</h2>
    <p></p>
    <div class="form-act">
      <button class="btn sec" value="batal">Batal</button>
      <button class="btn red" value="ya">Hapus</button>
    </div>
  </form>
</dialog>
<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>