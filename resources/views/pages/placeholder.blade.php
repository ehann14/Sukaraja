@extends('layouts.app')

@section('title', $judul)

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Kelurahan Sukaraja</span>
      <h1>{{ $judul }}</h1>
      <p>Halaman ini masih kerangka. Isinya dibuat di milestone berikutnya.</p>
    </div>
  </section>

  {{-- Uji komponen layout (angka, bar, reveal). Hapus setelah Milestone 3. --}}
  <section>
    <div class="container">
      <div class="grid four">
        <div class="card stat reveal"><b data-target="12500">0</b><span>Penduduk</span></div>
        <div class="card stat reveal"><b data-target="3800">0</b><span>Kepala Keluarga</span></div>
        <div class="card stat reveal"><b data-target="9">0</b><span>RW</span></div>
        <div class="card stat reveal"><b data-target="38">0</b><span>RT</span></div>
      </div>
      <div class="bar reveal" style="margin-top:32px;max-width:560px">
        <div class="row"><b>Contoh bar</b><span>0%</span></div>
        <div class="track"><div class="fill" data-value="85"></div></div>
      </div>
    </div>
  </section>
@endsection