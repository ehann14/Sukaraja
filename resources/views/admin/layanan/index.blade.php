@extends('admin.layouts.admin')

@section('title', 'Pelayanan')

@section('content')
  <div class="head">
    <h1>Pelayanan</h1>
    <a href="{{ route('admin.layanan.create') }}" class="btn">+ Tambah Layanan</a>
  </div>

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
                <form method="POST" action="{{ route('admin.layanan.destroy', $item) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus layanan '.$item->nama.'?') }})">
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