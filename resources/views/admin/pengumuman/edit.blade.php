@extends('admin.layouts.admin')

@section('title', 'Pengumuman')

@section('content')
  <div class="head">
    <h1>Pengumuman</h1>
    <a href="{{ route('beranda') }}?lihat-pengumuman=1" target="_blank" rel="noopener" class="btn sec">Lihat di Beranda</a>
  </div>

  <div class="card form-card">
    <p class="muted" style="margin-bottom:16px">
      Status: <b>{{ $item->exists ? $item->statusTeks() : 'Belum dibuat' }}</b>.
      Pengumuman muncul sebagai popup saat warga membuka Beranda (sekali per kunjungan).
    </p>

    <form method="POST" action="{{ route('admin.pengumuman.update') }}">
      @csrf
      @method('PUT')

      <div class="field">
        <label class="chk" for="aktif"><input type="checkbox" id="aktif" name="aktif" value="1" @checked(session()->hasOldInput() ? old('aktif') : ($item->aktif ?? false))> Tampilkan pengumuman di Beranda</label>
        <div class="hint">Hilangkan centang untuk mematikan popup tanpa menghapus isinya.</div>
      </div>

      <div class="field">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" maxlength="120" placeholder="Contoh: Layanan Tutup Sementara" required>
        @error('judul')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="isi">Isi Pengumuman</label>
        <textarea id="isi" name="isi" maxlength="600" required data-hitung="#hitungIsi" placeholder="Contoh: Pelayanan kelurahan libur pada Jumat, 25 Desember 2026. Layanan kembali normal hari Senin.">{{ old('isi', $item->isi) }}</textarea>
        <div class="hint">Tulis singkat dan jelas. <span id="hitungIsi">0</span>/600 karakter.</div>
        @error('isi')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="grid2">
        <div class="field">
          <label for="mulai">Tampil mulai tanggal (opsional)</label>
          <input type="date" id="mulai" name="mulai" value="{{ old('mulai', $item->mulai?->format('Y-m-d')) }}">
          <div class="hint">Kosong = langsung tampil.</div>
          @error('mulai')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="selesai">Tampil sampai tanggal (opsional)</label>
          <input type="date" id="selesai" name="selesai" value="{{ old('selesai', $item->selesai?->format('Y-m-d')) }}">
          <div class="hint">Kosong = tampil terus sampai dimatikan. Setelah tanggal ini popup hilang otomatis.</div>
          @error('selesai')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="grid2">
        <div class="field">
          <label for="teks_tombol">Teks tombol (opsional)</label>
          <input type="text" id="teks_tombol" name="teks_tombol" value="{{ old('teks_tombol', $item->teks_tombol) }}" maxlength="40" placeholder="Contoh: Lihat Pelayanan">
          @error('teks_tombol')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="url_tombol">Alamat tombol (opsional)</label>
          <input type="text" id="url_tombol" name="url_tombol" value="{{ old('url_tombol', $item->url_tombol) }}" maxlength="255" placeholder="/pelayanan atau https://...">
          <div class="hint">Halaman di website ini ditulis seperti <code>/pelayanan</code>, <code>/informasi</code>, <code>/peta-rw</code>. Tautan luar ditulis lengkap.</div>
          @error('url_tombol')<div class="error">{{ $message }}</div>@enderror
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