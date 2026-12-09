@extends('layouts.app')

@section('title', 'Informasi')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Informasi</span>
      <h1>Informasi &amp; Kanal Resmi</h1>
      <p>Masuk ke layanan digital kelurahan dan ikuti kabar terbaru, pengumuman, serta kegiatan Kelurahan Sukaraja melalui kanal resmi kami.</p>
    </div>
  </section>

  @if ($layananDigital->isNotEmpty())
    <section class="info-sec">
      <div class="container">
        <span class="eyebrow">Layanan Digital</span>
        <h2>Akses layanan online kelurahan</h2>
        <p class="sub">Pilih layanan di bawah ini untuk langsung masuk ke aplikasinya.</p>

        <div class="info-grid">
          @foreach ($layananDigital as $tautan)
            <a href="{{ $tautan->url }}" class="info-card feature reveal" target="_blank" rel="noopener">
              @if ($tautan->logo_url)
                <span class="info-ico has-logo"><img src="{{ $tautan->logo_url }}" alt="Logo {{ $tautan->judul }}" loading="lazy"></span>
              @else
                <span class="info-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $tautan->ikon !!}</svg></span>
              @endif
              <h3>{{ $tautan->judul }}</h3>
              @if ($tautan->deskripsi)
                <p>{{ $tautan->deskripsi }}</p>
              @endif
              <span class="info-url">{{ $tautan->tampil_url }}</span>
              <span class="info-go">{{ $tautan->tombol }} <i aria-hidden="true">&rarr;</i></span>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <section class="info-sec">
    <div class="container">
      <span class="eyebrow">Kanal Resmi</span>
      <h2>Ikuti dan hubungi kami</h2>
      <p class="sub">Berita, pengumuman, dan kegiatan dibagikan lewat kanal berikut.</p>

      <div class="info-grid">
        @foreach ($kanal as $tautan)
          <a href="{{ $tautan->url }}" class="info-card reveal" target="_blank" rel="noopener">
            @if ($tautan->logo_url)
              <span class="info-ico has-logo"><img src="{{ $tautan->logo_url }}" alt="Logo {{ $tautan->judul }}" loading="lazy"></span>
            @else
              <span class="info-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $tautan->ikon !!}</svg></span>
            @endif
            <h3>{{ $tautan->judul }}</h3>
            @if ($tautan->deskripsi)
              <p>{{ $tautan->deskripsi }}</p>
            @endif
            <span class="info-go">{{ $tautan->tombol }} <i aria-hidden="true">&rarr;</i></span>
          </a>
        @endforeach

        <a href="{{ route('pelayanan') }}" class="info-card reveal">
          <span class="info-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg></span>
          <h3>Pelayanan</h3>
          <p>Lihat jenis layanan administrasi beserta persyaratannya sebelum datang ke kantor kelurahan.</p>
          <span class="info-go">Lihat Pelayanan <i aria-hidden="true">&rarr;</i></span>
        </a>
      </div>
    </div>
  </section>
@endsection