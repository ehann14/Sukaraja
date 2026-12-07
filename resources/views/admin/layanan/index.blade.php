@extends('admin.layouts.admin')

@section('title', 'Pelayanan')

@section('content')
  <div class="head">
    <h1>Pelayanan</h1>
    <a href="{{ route('admin.layanan.create') }}" class="btn">+ Tambah Layanan</a>
  </div>

  <div class="stats">
    <div class="stat hero"><span>Total layanan</span><b>{{ $layanan->count() }}</b></div>
    @foreach ($layanan->countBy('kategori') as $nama => $banyak)
      <div class="stat"><span>{{ $nama }}</span><b>{{ $banyak }}</b></div>
    @endforeach
  </div>

  <input type="search" class="search" data-filter="tbody tr" placeholder="Cari layanan" aria-label="Cari layanan">

  <div class="card tbl">
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Estimasi</th>
          <th>Biaya</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($layanan as $item)
          <tr>
            <td>
              <b>{{ $item->nama }}</b>
              <div class="muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}</div>
            </td>
            <td><span class="badge">{{ $item->kategori }}</span></td>
            <td>{{ $item->estimasi }}</td>
            <td>{{ $item->biaya }}</td>
            <td>
              <div class="act">
                <a href="{{ route('admin.layanan.edit', $item) }}" class="btn sm sec">Edit</a>
                <form method="POST" action="{{ route('admin.layanan.destroy', $item) }}" data-confirm="{{ 'Hapus layanan '.$item->nama.'?' }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn sm red">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted">Belum ada layanan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
