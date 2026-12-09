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
            ['label' => 'Cek Pengajuan', 'url' => route('beranda').'#cek'],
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
@vite(['resources/css/app.css', 'resources/js/app.js'])
<noscript><style>.reveal{opacity:1;transform:none}</style></noscript>
@stack('head')
</head>
<body data-halaman="@yield('halaman')">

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
    <div class="nav-cta"><a href="{{ route('beranda') }}#cek" class="btn btn-primary">Cek Pengajuan</a></div>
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
  <a class="lainnya-item" href="https://primasukaraja.kelurahansukaraja.id/register" target="_blank" rel="noopener" title="Prima Sukaraja" aria-label="Prima Sukaraja"><img src="{{ asset('images/prima.png') }}" alt=""></a>
  <a class="lainnya-item" href="https://smartkang.kelurahansukaraja.id/home" target="_blank" rel="noopener" title="Smartkang" aria-label="Smartkang"><img src="{{ asset('images/smartkang.png') }}" alt=""></a>
  <a class="lainnya-item" href="https://www.instagram.com/bdg.sukaraja/" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram"><img src="{{ asset('images/insta.png') }}" alt=""></a>
  <button class="lainnya-toggle" type="button" title="Lainnya" aria-label="Lainnya" aria-expanded="false"><span></span><span></span><span></span></button>
</div>

<a class="wa" href="{{ $waLink }}" target="_blank" rel="noopener" title="Hubungi kami via WhatsApp">💬 Hubungi Kami</a>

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