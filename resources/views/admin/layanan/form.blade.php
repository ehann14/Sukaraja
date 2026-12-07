@extends('admin.layouts.admin')

@section('title', $item->exists ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
  <div class="head">
    <h1>{{ $item->exists ? 'Edit Layanan' : 'Tambah Layanan' }}</h1>
    <a href="{{ route('admin.layanan.index') }}" class="btn sec">← Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ $item->exists ? route('admin.layanan.update', $item) : route('admin.layanan.store') }}">
      @csrf
      @if ($item->exists)
        @method('PUT')
      @endif

      <div class="field">
        <label for="nama">Nama Layanan</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $item->nama) }}" maxlength="255" required>
        @error('nama')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="grid3">
        <div class="field">
          <label for="kategori">Kategori</label>
          <select id="kategori" name="kategori" required>
            @foreach ($kategori as $nama)
              <option value="{{ $nama }}" @selected(old('kategori', $item->kategori) === $nama)>{{ $nama }}</option>
            @endforeach
          </select>
          @error('kategori')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="estimasi">Estimasi Waktu</label>
          <input type="text" id="estimasi" name="estimasi" value="{{ old('estimasi', $item->estimasi) }}" maxlength="100" placeholder="1 hari kerja" required>
          @error('estimasi')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="biaya">Biaya</label>
          <input type="text" id="biaya" name="biaya" value="{{ old('biaya', $item->biaya) }}" maxlength="100" placeholder="Gratis" required>
          @error('biaya')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" maxlength="1000" required>{{ old('deskripsi', $item->deskripsi) }}</textarea>
        @error('deskripsi')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="persyaratan">Persyaratan</label>
        <textarea id="persyaratan" name="persyaratan" maxlength="3000" required>{{ old('persyaratan', $item->persyaratan) }}</textarea>
        <div class="hint">Tulis satu persyaratan per baris.</div>
        @error('persyaratan')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.layanan.index') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>
@endsection
