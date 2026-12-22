@php
    $kel = config('kelurahan');

    // Tautan WhatsApp, Instagram, dan Facebook dikelola dari admin (menu "Tautan & Kanal").
    $waLink = \App\Models\Tautan::waLink();
    $sosial = \App\Models\Tautan::sosial();

    // Footer Beranda di desain berbeda dari halaman dalam (teks dan tautan cepat).
    $isBeranda = request()->routeIs('beranda');

    // Satu daftar menu untuk header dan footer (pengganti array PAGES di Layout.js).
    $menu = [
        ['label' => 'Beranda', 'route' => 'beranda', 'aktif' => 'beranda'],
        ['label' => 'Tentang', 'route' => 'tentang', 'aktif' => 'tentang'],
        ['label' => 'Informasi', 'route' => 'informasi', 'aktif' => 'informasi'],
        ['label' => 'Data', 'route' => 'data-kelurahan', 'aktif' => 'data-kelurahan'],
        ['label' => 'Peta RW', 'route' => 'peta-rw', 'aktif' => 'peta-rw'],
        ['label' => 'Pelayanan', 'route' => 'pelayanan', 'aktif' => 'pelayanan*'],
    ];

    $tautanCepat = $isBeranda
        ? [
            ['label' => 'Pelayanan', 'url' => route('pelayanan')],
            ['label' => 'Jam & Lokasi', 'url' => route('beranda').'#lokasi'],
            ['label' => 'Peta RW', 'url' => route('peta-rw')],
        ]
        : collect(array_slice($menu, 1))->map(fn ($item) => ['label' => $item['label'], 'url' => route($item['route'])])->all();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@hasSection('title')@yield('title') | {{ $kel['nama'] }}@else{{ $kel['nama'] }} | Portal Pelayanan Digital @endif</title>
<meta name="description" content="@yield('description', 'Website resmi Kelurahan Sukaraja, Kecamatan Cicendo, Kota Bandung. Menyediakan informasi pelayanan publik, pengumuman, program pembangunan, data kelurahan, administrasi kependudukan, serta kegiatan masyarakat untuk mewujudkan Sukaraja UNGGUL dan Bandung UTAMA.')">
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
@if (request()->routeIs('beranda'))
<link rel="preload" as="image" href="{{ asset('images/hero.jpg') }}" fetchpriority="high">
@endif
@if (\Illuminate\Support\Facades\Vite::isRunningHot())
@vite(['resources/css/app.css', 'resources/js/app.js'])
@else
<style>{!! \Illuminate\Support\Facades\Vite::content('resources/css/app.css') !!}</style>
@vite('resources/js/app.js')
@endif
<noscript><style>.reveal{opacity:1;transform:none}</style></noscript>
@stack('head')
</head>
<body data-halaman="@yield('halaman')">

@include('partials.pembuka')
@include('partials.loading')

<header>
  <div class="container nav">
    <a href="{{ route('beranda') }}" class="brand">
      <img src="{{ asset('images/logo.png') }}" alt="{{ $kel['nama'] }}" class="brand-logo" width="150" height="43">
      <span class="brand-sub">Portal Pelayanan<br>Digital</span>
    </a>
    <nav id="nav" aria-label="Menu utama">
      <ul>
        @foreach ($menu as $item)
          <li><a href="{{ route($item['route']) }}" @class(['active' => request()->routeIs($item['aktif'])]) @if (request()->routeIs($item['aktif'])) aria-current="page" @endif>{{ $item['label'] }}</a></li>
        @endforeach
      </ul>
    </nav>
    {{-- Tombol "Cek Pengajuan" disembunyikan sementara (fitur belum aktif). --}}
    <div class="nav-cta"><a href="{{ route('beranda') }}#lokasi" class="btn btn-primary">Jam &amp; Lokasi</a></div>
    <button class="menu-btn" id="menuBtn" type="button" aria-label="Menu" aria-controls="nav" aria-expanded="false">☰</button>
  </div>
</header>

<main>
@yield('content')
</main>

<footer>
  <div class="container">
    <div class="f-grid">
      <div>
        <h3>{{ $kel['nama'] }}</h3>
        @if ($isBeranda)
          <p>Website resmi Kelurahan Sukaraja, Kecamatan Cicendo, Kota Bandung. Menyediakan informasi pelayanan publik, pengumuman, program pembangunan, data kelurahan, administrasi kependudukan, serta kegiatan masyarakat untuk mewujudkan Sukaraja UNGGUL dan Bandung UTAMA.</p>
        @else
          <p>Website resmi Kelurahan Sukaraja, Kecamatan Cicendo, Kota Bandung. Informasi pelayanan publik, pengumuman, dan data kelurahan untuk masyarakat.</p>
        @endif
        @if (count($sosial) > 0)
          <div class="social">
            @foreach ($sosial as $item)
              <a href="{{ $item['url'] }}" target="_blank" rel="noopener">{{ $item['label'] }}</a>
            @endforeach
          </div>
        @endif
      </div>
      <div>
        <h3>Tautan Cepat</h3>
        <ul>
          @foreach ($tautanCepat as $tautan)
            <li><a href="{{ $tautan['url'] }}">{{ $tautan['label'] }}</a></li>
          @endforeach
        </ul>
      </div>
    </div>
    <div class="copy">© {{ date('Y') }} {{ $kel['nama'] }}. Semua hak dilindungi.</div>
  </div>
</footer>

<div class="lainnya" id="lainnya">
  <a class="lainnya-item" href="https://primasukaraja.kelurahansukaraja.id/" target="_blank" rel="noopener" title="Prima Sukaraja" aria-label="Prima Sukaraja"><img src="{{ asset('images/prima.png') }}" alt=""></a>
  <a class="lainnya-item" href="https://smartkang.kelurahansukaraja.id/home" target="_blank" rel="noopener" title="Smartkang" aria-label="Smartkang"><img src="{{ asset('images/smartkang.png') }}" alt=""></a>
  <a class="lainnya-item" href="https://www.instagram.com/bdg.sukaraja/" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram"><img src="{{ asset('images/insta.png') }}" alt=""></a>
  <a class="lainnya-item lainnya-wa" href="{{ $waLink }}" target="_blank" rel="noopener" title="Hubungi kami via WhatsApp" aria-label="WhatsApp"><svg viewBox="0 0 32 32" width="22" height="22" fill="#fff" aria-hidden="true"><path d="M16.003 3C8.82 3 3 8.82 3 16c0 2.29.6 4.52 1.74 6.49L3 29l6.68-1.72A12.94 12.94 0 0 0 16 29c7.18 0 13-5.82 13-13S23.18 3 16.003 3zm0 23.7c-1.95 0-3.86-.53-5.53-1.52l-.4-.24-3.96 1.02 1.06-3.86-.26-.4A10.7 10.7 0 0 1 5.3 16c0-5.9 4.8-10.7 10.7-10.7S26.7 10.1 26.7 16s-4.8 10.7-10.7 10.7zm5.87-8c-.32-.16-1.9-.94-2.2-1.04-.3-.1-.5-.16-.72.16-.22.32-.83 1.04-1.02 1.26-.19.22-.38.24-.7.08-.32-.16-1.36-.5-2.59-1.6-.96-.85-1.6-1.9-1.79-2.22-.19-.32-.02-.5.14-.66.14-.14.32-.38.48-.57.16-.19.22-.32.32-.54.11-.22.05-.4-.03-.56-.08-.16-.72-1.74-.99-2.38-.26-.62-.52-.54-.72-.55h-.62c-.22 0-.56.08-.86.4-.3.32-1.12 1.1-1.12 2.68s1.15 3.11 1.31 3.32c.16.22 2.26 3.45 5.47 4.84.76.33 1.36.53 1.82.68.77.24 1.46.21 2.01.13.61-.09 1.9-.78 2.16-1.53.27-.75.27-1.39.19-1.52-.08-.13-.3-.21-.62-.37z"/></svg></a>
  <button class="lainnya-toggle" type="button" title="Lainnya" aria-label="Lainnya" aria-expanded="false"><span></span><span></span><span></span></button>
</div>

<script>
(() => {
  const box = document.getElementById('lainnya');
  const btn = box.querySelector('.lainnya-toggle');
  const set = (open) => {
    box.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open);
  };
  btn.addEventListener('click', () => set(!box.classList.contains('open')));
  document.addEventListener('click', (e) => { if (!box.contains(e.target)) set(false); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
  box.querySelectorAll('.lainnya-item').forEach((a) => a.addEventListener('click', () => set(false)));
})();
</script>

@stack('scripts')
</body>
</html>