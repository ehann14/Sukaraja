@extends('admin.layouts.admin')

@section('title', $item->exists ? 'Edit Perangkat' : 'Tambah Perangkat')

@section('content')
  <div class="head">
    <h1>{{ $item->exists ? 'Edit: '.$item->jabatan : 'Tambah Jabatan' }}</h1>
    <a href="{{ route('admin.perangkat.index') }}" class="btn sec">← Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ $item->exists ? route('admin.perangkat.update', $item) : route('admin.perangkat.store') }}" enctype="multipart/form-data">
      @csrf
      @if ($item->exists)
        @method('PUT')
      @endif

      <div class="field">
        <label for="jabatan">Nama Jabatan</label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $item->jabatan) }}" maxlength="100" required placeholder="Contoh: Kasi Pemerintahan">
        @error('jabatan')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="grid2">
        <div class="field">
          <label for="tingkat">Posisi di Bagan</label>
          <select id="tingkat" name="tingkat" required>
            @foreach (\App\Models\Perangkat::TINGKAT as $nilai => $label)
              <option value="{{ $nilai }}" @selected((int) old('tingkat', $item->tingkat) === $nilai)>{{ $label }}</option>
            @endforeach
          </select>
          @error('tingkat')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="urutan">Urutan</label>
          <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $item->urutan) }}" min="1" max="99" required>
          <div class="hint">Angka kecil tampil lebih dulu pada posisi yang sama.</div>
          @error('urutan')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="grid2">
        <div class="field">
          <label for="nama">Nama Pejabat</label>
          <input type="text" id="nama" name="nama" value="{{ old('nama', $item->nama) }}" maxlength="100">
          @error('nama')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="kontak">Kontak (No. HP / WhatsApp)</label>
          <input type="text" id="kontak" name="kontak" value="{{ old('kontak', $item->kontak) }}" maxlength="20" placeholder="08xxxxxxxxxx">
          @error('kontak')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="field">
        <label for="foto">Foto</label>
        <div class="fotoedit">
          @if ($item->foto_url)
            <img class="foto lg" src="{{ $item->foto_url }}" alt="Foto saat ini">
          @else
            <span class="foto lg ph">Foto</span>
          @endif
          <div>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
            <div class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB. Foto wajah dengan rasio persegi paling bagus.</div>
            @if ($item->foto_url)
              <label class="chk"><input type="checkbox" name="hapus_foto" value="1" @checked(old('hapus_foto'))> Hapus foto saat ini</label>
            @endif
            @error('foto')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.perangkat.index') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>
@endsection
