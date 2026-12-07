@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Tentang Kami</span>
      <h1>Profil Kelurahan Sukaraja</h1>
      <p>Mengenal wilayah, visi misi, dan perangkat kelurahan yang melayani warga.</p>
    </div>
  </section>

  <section>
    <div class="container two-col">
      <div class="reveal">
        <h2>Sekilas Kelurahan</h2>
        <p class="sub" style="max-width:none">{{ $sekilas }}</p>
      </div>
      <div class="card reveal">
        <h3>Data Wilayah</h3>
        <ul class="facts">
          @foreach ($wilayah as $label => $nilai)
            <li><span>{{ $label }}</span>{{ $nilai }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  <section class="perf">
    <div class="container">
      <span class="eyebrow reveal">Arah Kebijakan</span>
      <h2 class="reveal">Visi &amp; Misi</h2>
      <div class="grid two">
        <div class="card reveal">
          <h3>Visi</h3>
          <p>{{ $visi }}</p>
        </div>
        <div class="card reveal">
          <h3>Misi</h3>
          <ul class="facts">
            @foreach ($misi as $butir)
              <li>{{ $butir }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <span class="eyebrow reveal">Perangkat</span>
      <h2 class="reveal">Struktur Organisasi</h2>
      <div class="grid">
        @forelse ($perangkat as $p)
          @include('pages.partials.kartu-perangkat', ['p' => $p, 'reveal' => true])
        @empty
          <p class="sub">Struktur organisasi belum diisi.</p>
        @endforelse
      </div>
    </div>
  </section>
@endsection