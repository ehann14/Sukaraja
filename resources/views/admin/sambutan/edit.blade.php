@extends('admin.layouts.admin')

@section('title', 'Sambutan Lurah')

@section('content')
  <div class="head">
    <h1>Sambutan Lurah</h1>
    <a href="{{ route('beranda') }}#sambutan" target="_blank" rel="noopener" class="btn sec">Lihat di Beranda</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ route('admin.sambutan.update') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="field">
        <label class="chk" for="aktif"><input type="checkbox" id="aktif" name="aktif" value="1" @checked(session()->hasOldInput() ? old('aktif') : ($item->aktif ?? true))> Tampilkan sambutan di Beranda</label>
        <div class="hint">Hilangkan centang bila sambutan sedang tidak ingin ditampilkan.</div>
      </div>

      <div class="field">
        <label for="judul">Judul Sambutan</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" maxlength="150" required>
        @error('judul')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="isi">Teks Sambutan</label>
        <textarea id="isi" name="isi" class="tall" maxlength="3000" required data-hitung="#hitungIsi">{{ old('isi', $item->isi) }}</textarea>
        <div class="hint">Pisahkan paragraf dengan satu baris kosong. <span id="hitungIsi">0</span>/3000 karakter.</div>
        @error('isi')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="grid2">
        <div class="field">
          <label for="nama">Nama Lurah</label>
          <input type="text" id="nama" name="nama" value="{{ old('nama', $item->nama) }}" maxlength="100" placeholder="{{ $lurah?->nama ?: 'Nama lengkap beserta gelar' }}">
          <div class="hint">Kosongkan untuk memakai nama Lurah dari menu Struktur Organisasi{{ $lurah?->nama ? ' ('.$lurah->nama.')' : '' }}.</div>
          @error('nama')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="jabatan">Jabatan</label>
          <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $item->jabatan) }}" maxlength="100" required>
          @error('jabatan')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="field">
        <label for="foto">Foto Lurah</label>
        <div class="fotoedit">
          @if ($item->foto_url)
            <img class="foto lg" src="{{ $item->foto_url }}" alt="Foto saat ini">
          @elseif ($lurah?->foto_url)
            <img class="foto lg" src="{{ $lurah->foto_url }}" alt="Foto dari Struktur Organisasi">
          @else
            <span class="foto lg ph">Foto</span>
          @endif
          <div>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
            <div class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB. Foto berorientasi tegak (potret, rasio 4:5) paling bagus.</div>
            @if (! $item->foto_url && $lurah?->foto_url)
              <div class="hint">Saat ini memakai foto Lurah dari Struktur Organisasi. Unggah foto baru untuk menggantinya di sini.</div>
            @endif
            @if ($item->foto_url)
              <label class="chk"><input type="checkbox" name="hapus_foto" value="1" @checked(old('hapus_foto'))> Hapus foto saat ini</label>
            @endif
            @error('foto')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.dashboard') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>

  <script>
    document.querySelectorAll('[data-hitung]').forEach((el) => {
      const out = document.querySelector(el.dataset.hitung);
      const hitung = () => { out.textContent = el.value.length; };
      el.addEventListener('input', hitung);
      hitung();
    });
  </script>
@endsection