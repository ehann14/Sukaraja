@extends('layouts.app')

@section('title', 'Informasi')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Informasi</span>
      <h1>Informasi &amp; Kanal Resmi</h1>
      <p>Ikuti kabar terbaru, pengumuman, dan kegiatan Kelurahan Sukaraja melalui kanal resmi kami.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="grid two" style="margin-top:0">
        @foreach ($kanal as $item)
          <article class="card reveal">
            <div class="avatar">{{ $item['ikon'] }}</div>
            <h3>{{ $item['judul'] }}</h3>
            <p>{{ $item['teks'] }}</p>
            <a href="{{ $item['url'] }}" class="btn btn-primary" style="margin-top:16px;align-self:flex-start" @if (str_starts_with($item['url'], 'http') && ! str_starts_with($item['url'], url('/'))) target="_blank" rel="noopener" @endif>{{ $item['tombol'] }}</a>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endsection