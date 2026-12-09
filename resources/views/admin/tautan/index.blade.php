@extends('admin.layouts.admin')

@section('title', 'Tautan & Kanal')

@section('content')
  <div class="head">
    <h1>Tautan &amp; Kanal Resmi</h1>
    <div class="act">
      <a href="{{ route('informasi') }}" target="_blank" rel="noopener" class="btn sec">Lihat halaman Informasi</a>
      <a href="{{ route('admin.tautan.create') }}" class="btn">+ Tambah Tautan</a>
    </div>
  </div>

  <p class="muted" style="margin-bottom:16px">
    Atur tautan Prima Sukaraja, Smartkan, Instagram, WhatsApp, dan lainnya di sini. Tautan aktif tampil di halaman Informasi;
    Instagram, Facebook, dan WhatsApp juga dipakai di footer serta tombol WhatsApp website.
  </p>

  <input type="search" class="search" data-filter=".rwbox .row" placeholder="Cari tautan" aria-label="Cari tautan">

  <div class="rwbox">
    @forelse ($daftar as $item)
      <div class="row">
        <div class="person">
          @if ($item->logo_url)
            <span class="linkicon logo"><img src="{{ $item->logo_url }}" alt="Logo {{ $item->judul }}"></span>
          @else
            <span class="linkicon"><svg viewBox="0 0 24 24">{!! $item->ikon !!}</svg></span>
          @endif
          <div>
            <b>{{ $item->judul }}</b>
            <span class="muted url">{{ $item->tampil_url }}</span>
          </div>
        </div>
        <div class="act">
          <span class="badge">{{ $item->label_jenis }}</span>
          <span @class(['badge', 'on' => $item->aktif, 'off' => ! $item->aktif])>{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</span>
          <form method="POST" action="{{ route('admin.tautan.toggle', $item) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn sm sec">{{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
          </form>
          <a href="{{ route('admin.tautan.edit', $item) }}" class="btn sm sec">Edit</a>
          <form method="POST" action="{{ route('admin.tautan.destroy', $item) }}" data-confirm="Hapus tautan {{ $item->judul }}?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn sm red">Hapus</button>
          </form>
        </div>
      </div>
    @empty
      <div class="row"><span class="muted">Belum ada tautan. Klik "Tambah Tautan".</span></div>
    @endforelse
  </div>
@endsection