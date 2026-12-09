@extends('admin.layouts.admin')

@section('title', $item->exists ? 'Edit Tautan' : 'Tambah Tautan')

@section('content')
  <div class="head">
    <h1>{{ $item->exists ? 'Edit: '.$item->judul : 'Tambah Tautan' }}</h1>
    <a href="{{ route('admin.tautan.index') }}" class="btn sec">&larr; Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ $item->exists ? route('admin.tautan.update', $item) : route('admin.tautan.store') }}">
      @csrf
      @if ($item->exists)
        @method('PUT')
      @endif

      <div class="grid2">
        <div class="field">
          <label for="judul">Nama Tautan</label>
          <input type="text" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" maxlength="100" required placeholder="Contoh: Prima Sukaraja">
          @error('judul')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="jenis">Jenis</label>
          <select id="jenis" name="jenis" required>
            @foreach (\App\Models\Tautan::JENIS as $kode => $info)
              <option value="{{ $kode }}" @selected(old('jenis', $item->jenis) === $kode)>{{ $info['label'] }}</option>
            @endforeach
          </select>
          @error('jenis')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="field">
        <label for="url">Alamat Tujuan</label>
        <input type="text" id="url" name="url" value="{{ old('url', $item->url) }}" maxlength="500" required autocomplete="off">
        <div class="hint" id="bantuanUrl"></div>
        @error('url')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="deskripsi">Deskripsi Singkat</label>
        <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $item->deskripsi) }}" maxlength="255" placeholder="Satu kalimat yang menjelaskan tautan ini">
        @error('deskripsi')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="grid2">
        <div class="field">
          <label for="teks_tombol">Tulisan Tombol</label>
          <input type="text" id="teks_tombol" name="teks_tombol" value="{{ old('teks_tombol', $item->teks_tombol) }}" maxlength="40" placeholder="Contoh: Buka Prima Sukaraja">
          <div class="hint">Kosongkan untuk memakai tulisan bawaan sesuai jenis.</div>
          @error('teks_tombol')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="urutan">Urutan</label>
          <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $item->urutan) }}" min="1" max="99" required>
          <div class="hint">Angka kecil tampil lebih dulu.</div>
          @error('urutan')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="field">
        <label class="chk" for="aktif"><input type="checkbox" id="aktif" name="aktif" value="1" @checked(session()->hasOldInput() ? old('aktif') : ($item->aktif ?? true))> Tampilkan di website</label>
      </div>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.tautan.index') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>

  <script>
    const jenisInfo = @json(collect(\App\Models\Tautan::JENIS)->map(fn ($j) => ['bantuan' => $j['bantuan'], 'contoh' => $j['contoh']]));
    const selJenis = document.getElementById('jenis');
    const inputUrl = document.getElementById('url');
    const bantuan = document.getElementById('bantuanUrl');
    function segarkanBantuan() {
      const info = jenisInfo[selJenis.value];
      bantuan.textContent = info.bantuan;
      inputUrl.placeholder = info.contoh;
    }
    selJenis.addEventListener('change', segarkanBantuan);
    segarkanBantuan();
  </script>
@endsection