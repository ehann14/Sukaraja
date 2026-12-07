@extends('admin.layouts.admin')

@section('title', $item->exists ? 'Edit Data RW' : 'Tambah Data RW')

@section('content')
  <div class="head">
    <h1>{{ $item->exists ? 'Edit Data RW '.sprintf('%02d', $item->nomor) : 'Tambah Data RW' }}</h1>
    <a href="{{ route('admin.data.index') }}" class="btn sec">← Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ $item->exists ? route('admin.data.update', $item) : route('admin.data.store') }}">
      @csrf
      @if ($item->exists)
        @method('PUT')
      @endif

      <div class="field" style="max-width:200px">
        <label for="nomor">Nomor RW</label>
        <input type="number" id="nomor" name="nomor" value="{{ old('nomor', $item->nomor) }}" min="1" max="99" required>
        @error('nomor')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="grid3">
        <div class="field">
          <label for="laki_laki">Laki-laki</label>
          <input type="number" id="laki_laki" name="laki_laki" value="{{ old('laki_laki', $item->laki_laki) }}" min="0" required>
          @error('laki_laki')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="perempuan">Perempuan</label>
          <input type="number" id="perempuan" name="perempuan" value="{{ old('perempuan', $item->perempuan) }}" min="0" required>
          @error('perempuan')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="kk">Jumlah KK</label>
          <input type="number" id="kk" name="kk" value="{{ old('kk', $item->kk) }}" min="0" required>
          @error('kk')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <p class="hint" style="margin-bottom:12px">Total penduduk dihitung otomatis dari laki-laki + perempuan.</p>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.data.index') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>
@endsection
