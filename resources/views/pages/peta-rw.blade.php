@extends('layouts.app')

@section('title', 'Peta RW')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Peta Wilayah</span>
      <h1>Peta &amp; Daftar RW</h1>
      <p>Lihat lokasi kelurahan dan pilih RW untuk melihat informasinya.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <iframe class="map reveal" loading="lazy" title="Peta Kelurahan Sukaraja" src="https://www.google.com/maps?q=Kelurahan+Sukaraja+Cicendo+Bandung&amp;output=embed"></iframe>

      <h2 style="margin-top:48px" class="reveal">Daftar RW</h2>
      <div class="grid four" id="rw" style="margin-top:20px">
        @foreach ($rw as $item)
          <div class="card rw reveal" data-i="{{ $item['nomor'] }}">
            <b>RW {{ $item['label'] }}</b>
            <p>Klik untuk detail</p>
            <template>
              <h3>RW {{ $item['label'] }}</h3>
              @if ($item['foto'])
                <img src="{{ $item['foto'] }}" alt="Foto Ketua RW {{ $item['label'] }}" style="width:88px;height:88px;border-radius:50%;object-fit:cover;margin:4px 0 12px">
              @endif
              <ul class="facts">
                <li><span>Ketua RW</span>{{ $item['ketua'] }}</li>
                <li><span>Jumlah RT</span>{{ $item['jumlah_rt'] }}</li>
                <li><span>Jumlah Penduduk</span>{{ $item['jumlah_penduduk'] }}</li>
                <li><span>Kontak</span>{{ $item['kontak'] }}</li>
              </ul>
            </template>
          </div>
        @endforeach
      </div>
      <div class="detail" id="det" style="display:none"></div>
    </div>
  </section>
@endsection