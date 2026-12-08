@extends('admin.layouts.admin')

@section('title', 'Struktur Organisasi')

@section('content')
  <div class="head">
    <h1>Struktur Organisasi Kelurahan</h1>
    <div class="act">
      <a href="{{ route('admin.perangkat.create', ['tingkat' => 4]) }}" class="btn sec">+ Tambah Staf</a>
      <a href="{{ route('admin.perangkat.create') }}" class="btn">+ Tambah Jabatan</a>
    </div>
  </div>

  <input type="search" class="search" data-filter=".rwbox .row" placeholder="Cari jabatan atau nama" aria-label="Cari jabatan atau nama">

  <div class="rwbox">
    @forelse ($perangkat as $item)
      <div class="row">
        <div class="person">
          @if ($item->foto_url)
            <img class="foto" src="{{ $item->foto_url }}" alt="Foto {{ $item->jabatan }}">
          @else
            <span class="foto ph">{{ $item->inisial }}</span>
          @endif
          <div>
            <b>{{ $item->jabatan }}</b>
            <span class="muted">{{ $item->nama ?: 'Nama belum diisi' }} · {{ $item->kontak ?: 'Kontak belum diisi' }}</span>
          </div>
        </div>
        <div class="act">
          <span class="badge">{{ \App\Models\Perangkat::LABEL[$item->tingkat] ?? 'Lainnya' }}</span>
          <a href="{{ route('admin.perangkat.edit', $item) }}" class="btn sm sec">Edit</a>
          <form method="POST" action="{{ route('admin.perangkat.destroy', $item) }}" data-confirm="Hapus jabatan {{ $item->jabatan }}?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn sm red">Hapus</button>
          </form>
        </div>
      </div>
    @empty
      <div class="row"><span class="muted">Belum ada data struktur organisasi.</span></div>
    @endforelse
  </div>
@endsection