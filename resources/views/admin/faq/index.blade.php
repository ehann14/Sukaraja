@extends('admin.layouts.admin')

@section('title', 'FAQ')

@section('content')
  <div class="head">
    <h1>FAQ (Pertanyaan Umum)</h1>
    <div class="act">
      <a href="{{ route('pelayanan') }}#faq" target="_blank" rel="noopener" class="btn sec">Lihat di Pelayanan</a>
      <a href="{{ route('admin.faq.create') }}" class="btn">+ Tambah Pertanyaan</a>
    </div>
  </div>

  <p class="muted" style="margin-bottom:16px">
    Tulis pertanyaan yang sering ditanyakan warga beserta jawabannya. Yang berstatus aktif tampil di halaman Pelayanan,
    diurutkan menurut nomor urut. Bila tidak ada yang aktif, bagian FAQ otomatis disembunyikan.
  </p>

  <input type="search" class="search" data-filter=".rwbox .row" placeholder="Cari pertanyaan" aria-label="Cari pertanyaan">

  <div class="rwbox">
    @forelse ($daftar as $item)
      <div class="row">
        <div class="person">
          <div>
            <b>{{ $item->urutan }}. {{ $item->pertanyaan }}</b>
            <span class="muted url">{{ \Illuminate\Support\Str::limit($item->jawaban, 110) }}</span>
          </div>
        </div>
        <div class="act">
          <span @class(['badge', 'on' => $item->aktif, 'off' => ! $item->aktif])>{{ $item->aktif ? 'Aktif' : 'Disembunyikan' }}</span>
          <form method="POST" action="{{ route('admin.faq.toggle', $item) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn sm sec">{{ $item->aktif ? 'Sembunyikan' : 'Tampilkan' }}</button>
          </form>
          <a href="{{ route('admin.faq.edit', $item) }}" class="btn sm sec">Edit</a>
          <form method="POST" action="{{ route('admin.faq.destroy', $item) }}" data-confirm="Hapus pertanyaan ini?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn sm red">Hapus</button>
          </form>
        </div>
      </div>
    @empty
      <div class="row"><span class="muted">Belum ada pertanyaan. Klik "Tambah Pertanyaan".</span></div>
    @endforelse
  </div>
@endsection