@extends('layouts.app')

@section('title', 'Pelayanan')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Pelayanan</span>
      <h1>Daftar Pelayanan</h1>
      <p>Persyaratan, estimasi waktu, dan biaya setiap layanan administrasi.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <form method="GET" action="{{ route('pelayanan') }}" role="search">
        @if ($aktif !== 'Semua')
          <input type="hidden" name="kategori" value="{{ $aktif }}">
        @endif
        <input class="search" id="q" name="q" value="{{ $q }}" placeholder="Cari layanan..." autocomplete="off">
      </form>

      <div class="tabs" id="tabs">
        @foreach ($kategori as $nama)
          <a href="{{ route('pelayanan', array_filter(['kategori' => $nama === 'Semua' ? null : $nama, 'q' => $q])) }}" @class(['chip', 'on' => $nama === $aktif])>{{ $nama }}</a>
        @endforeach
      </div>

      <div class="svc-grid" id="list">
        @forelse ($layanan as $item)
          <article class="card svc-card reveal" id="{{ $item['slug'] }}">
            <div class="top"><h3>{{ $item['nama'] }}</h3><span class="tag free">{{ $item['biaya'] }}</span></div>
            <p class="meta">⏱ {{ $item['estimasi'] }} · {{ $item['kategori'] }}</p>
            <p class="desc">{{ $item['deskripsi'] }}</p>
            <b>Persyaratan:</b>
            <ul>
              @foreach ($item['persyaratan'] as $syarat)
                <li>{{ $syarat }}</li>
              @endforeach
            </ul>
          </article>
        @empty
          <p class="sub svc-empty" style="margin-top:24px">Layanan tidak ditemukan.</p>
        @endforelse
      </div>

      <p class="note2">Persyaratan adalah contoh umum. Sesuaikan dengan ketentuan resmi.</p>
    </div>
  </section>
@endsection