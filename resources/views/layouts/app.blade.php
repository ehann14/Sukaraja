@php
    $kel = config('kelurahan');
    $waLink = 'https://wa.me/'.preg_replace('/[\s+\-().]/', '', $kel['whatsapp']);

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
        ['label' => 'Kontak', 'route' => 'kontak', 'aktif' => 'kontak'],
    ];

    $tautanCepat = $isBeranda
        ? [
            ['label' => 'Pelayanan', 'url' => route('pelayanan')],
            ['label' => 'Cek Pengajuan', 'url' => route('beranda').'#cek'],
            ['label' => 'Pengaduan', 'url' => route('kontak')],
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
<link rel="icon" href="{{ asset('favicon.ico') }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<noscript><style>.reveal{opacity:1;transform:none}</style></noscript>
@stack('head')
</head>
<body data-halaman="@yield('halaman')">

<header>
  <div class="container nav">
    <a href="{{ route('beranda') }}" class="brand">
      <span class="logo">K</span>
      <span>{{ $kel['nama'] }}<small>Portal Pelayanan Digital</small></span>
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
        <div class="social">
          <a href="https://instagram.com/{{ $kel['instagram'] }}" target="_blank" rel="noopener">Instagram</a>
          <a href="https://facebook.com/{{ $kel['facebook'] }}" target="_blank" rel="noopener">Facebook</a>
        </div>
      </div>
      <div>
        <h3>Hubungi Kami</h3>
        <ul>
          <li>📱 {{ $kel['telepon'] }}</li>
          <li>📍 {{ $kel['alamat'] }}</li>
          <li>☎️ {{ $kel['telepon_kantor'] }}</li>
          <li>✉️ {{ $kel['email'] }}</li>
        </ul>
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

<a class="wa" href="{{ $waLink }}" target="_blank" rel="noopener" title="Hubungi kami via WhatsApp">💬 Hubungi Kami</a>

@stack('scripts')
</body>
</html>