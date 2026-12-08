@extends('admin.layouts.admin')

@section('title', 'Data Kelurahan')

@section('content')
  <div class="head">
    <h1>Data Kelurahan (per RW)</h1>
    <a href="{{ route('admin.data.create') }}" class="btn">+ Tambah RW</a>
  </div>

  <div class="stats">
    <div class="stat hero"><span>Total penduduk</span><b>{{ number_format($jumlah['laki_laki'] + $jumlah['perempuan'], 0, ',', '.') }}</b></div>
    <div class="stat"><span>Laki-laki</span><b>{{ number_format($jumlah['laki_laki'], 0, ',', '.') }}</b></div>
    <div class="stat"><span>Perempuan</span><b>{{ number_format($jumlah['perempuan'], 0, ',', '.') }}</b></div>
    <div class="stat"><span>Kepala keluarga</span><b>{{ number_format($jumlah['kk'], 0, ',', '.') }}</b></div>
    <div class="stat"><span>Jumlah RT</span><b>{{ number_format($jumlah['rt'], 0, ',', '.') }}</b></div>
    <div class="stat"><span>Penduduk tidak tetap</span><b>{{ number_format($jumlah['tidak_tetap'], 0, ',', '.') }}</b></div>
  </div>

  <input type="search" class="search" data-filter="tbody tr" placeholder="Cari RW" aria-label="Cari RW">

  <div class="card tbl">
    <table>
      <thead>
        <tr>
          <th>RW</th>
          <th class="num">RT</th>
          <th class="num">Laki-laki</th>
          <th class="num">Perempuan</th>
          <th class="num">Jumlah KK</th>
          <th class="num">Total</th>
          <th class="num">Tidak Tetap</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($rw as $item)
          <tr>
            <td><b>RW {{ sprintf('%02d', $item->nomor) }}</b></td>
            <td class="num">{{ number_format($item->rts_count, 0, ',', '.') }}</td>
            <td class="num">{{ number_format($item->laki_laki, 0, ',', '.') }}</td>
            <td class="num">{{ number_format($item->perempuan, 0, ',', '.') }}</td>
            <td class="num">{{ number_format($item->kk, 0, ',', '.') }}</td>
            <td class="num">{{ number_format($item->total, 0, ',', '.') }}</td>
            <td class="num">{{ number_format($item->tidak_tetap, 0, ',', '.') }}</td>
            <td>
              <div class="act">
                <a href="{{ route('admin.data.edit', $item) }}" class="btn sm sec">Edit</a>
                <form method="POST" action="{{ route('admin.data.destroy', $item) }}" data-confirm="Hapus data RW {{ sprintf('%02d', $item->nomor) }}?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn sm red">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="muted">Belum ada data RW.</td></tr>
        @endforelse
      </tbody>
      @if ($rw->isNotEmpty())
        <tfoot>
          <tr>
            <td>Total</td>
            <td class="num">{{ number_format($jumlah['rt'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($jumlah['laki_laki'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($jumlah['perempuan'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($jumlah['kk'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($jumlah['laki_laki'] + $jumlah['perempuan'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($jumlah['tidak_tetap'], 0, ',', '.') }}</td>
            <td></td>
          </tr>
        </tfoot>
      @endif
    </table>
  </div>
@endsection