@extends('admin.layouts.admin')

@section('title', 'Pengurus RT/RW')

@section('content')
  <div class="head">
    <h1>Pengurus RT &amp; RW</h1>
    <a href="{{ route('admin.pengurus.rt.create') }}" class="btn">+ Tambah RT</a>
  </div>

  <input type="search" class="search" data-filter=".rwbox" placeholder="Cari nama, RW, atau RT" aria-label="Cari nama, RW, atau RT">

  @forelse ($rw as $item)
    <div class="rwbox">
      <div class="top">
        <div class="person">
          @if ($item->foto_url)
            <img class="foto" src="{{ $item->foto_url }}" alt="Foto Ketua RW {{ sprintf('%02d', $item->nomor) }}">
          @else
            <span class="foto ph">{{ sprintf('%02d', $item->nomor) }}</span>
          @endif
          <div>
            <h2>RW {{ sprintf('%02d', $item->nomor) }}</h2>
            <span class="muted">
              Ketua: <b style="display:inline">{{ $item->nama_ketua ?: 'belum diisi' }}</b>
              · Kontak: {{ $item->kontak ?: 'belum diisi' }}
            </span>
          </div>
        </div>
        <a href="{{ route('admin.pengurus.rw.edit', $item) }}" class="btn sm sec">Edit Ketua RW</a>
      </div>

      @forelse ($item->rts as $rt)
        <div class="row">
          <div class="person">
            @if ($rt->foto_url)
              <img class="foto" src="{{ $rt->foto_url }}" alt="Foto Ketua RT {{ sprintf('%02d', $rt->nomor) }}">
            @else
              <span class="foto ph">{{ sprintf('%02d', $rt->nomor) }}</span>
            @endif
            <div>
              <b>RT {{ sprintf('%02d', $rt->nomor) }}</b>
              <span class="muted">{{ $rt->nama_ketua ?: 'Nama belum diisi' }} · {{ $rt->kontak ?: 'Kontak belum diisi' }}</span>
            </div>
          </div>
          <div class="act">
            <a href="{{ route('admin.pengurus.rt.edit', $rt) }}" class="btn sm sec">Edit</a>
            <form method="POST" action="{{ route('admin.pengurus.rt.destroy', $rt) }}" data-confirm="Hapus data RT {{ sprintf('%02d', $rt->nomor) }} dari RW {{ sprintf('%02d', $item->nomor) }}?">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn sm red">Hapus</button>
            </form>
          </div>
        </div>
      @empty
        <div class="row"><span class="muted">Belum ada data RT di RW ini.</span>
          <a href="{{ route('admin.pengurus.rt.create', ['rw' => $item->id]) }}" class="btn sm sec">+ Tambah RT</a>
        </div>
      @endforelse
    </div>
  @empty
    <div class="card muted">Belum ada data RW. Tambahkan RW terlebih dahulu di menu Data.</div>
  @endforelse
@endsection
