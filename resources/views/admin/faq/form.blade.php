@extends('admin.layouts.admin')

@section('title', $item->exists ? 'Edit Pertanyaan' : 'Tambah Pertanyaan')

@section('content')
  <div class="head">
    <h1>{{ $item->exists ? 'Edit Pertanyaan' : 'Tambah Pertanyaan' }}</h1>
    <a href="{{ route('admin.faq.index') }}" class="btn sec">&larr; Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ $item->exists ? route('admin.faq.update', $item) : route('admin.faq.store') }}">
      @csrf
      @if ($item->exists)
        @method('PUT')
      @endif

      <div class="field">
        <label for="pertanyaan">Pertanyaan</label>
        <input type="text" id="pertanyaan" name="pertanyaan" value="{{ old('pertanyaan', $item->pertanyaan) }}" maxlength="200" required placeholder="Contoh: Berapa lama surat domisili jadi?">
        @error('pertanyaan')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="jawaban">Jawaban</label>
        <textarea id="jawaban" name="jawaban" maxlength="1500" required data-hitung="#hitungJawaban" placeholder="Tulis jawaban yang singkat dan jelas.">{{ old('jawaban', $item->jawaban) }}</textarea>
        <div class="hint">Pisahkan paragraf dengan satu baris kosong. <span id="hitungJawaban">0</span>/1500 karakter.</div>
        @error('jawaban')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="grid2">
        <div class="field">
          <label for="urutan">Nomor urut</label>
          <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $item->urutan) }}" min="1" max="999" required>
          <div class="hint">Angka kecil tampil lebih dulu.</div>
          @error('urutan')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label class="chk" for="aktif" style="margin-top:30px"><input type="checkbox" id="aktif" name="aktif" value="1" @checked(session()->hasOldInput() ? old('aktif') : ($item->aktif ?? true))> Tampilkan di halaman Pelayanan</label>
        </div>
      </div>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.faq.index') }}" class="btn sec">Batal</a>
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