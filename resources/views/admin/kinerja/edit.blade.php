@extends('admin.layouts.admin')

@section('title', 'Performa Layanan')

@section('content')
  <div class="head">
    <h1>Performa Layanan</h1>
    <a href="{{ route('beranda') }}#bars" target="_blank" rel="noopener" class="btn sec">Lihat di Beranda</a>
  </div>

  <div class="card form-card">
    <p class="hint" style="margin-bottom:18px">Atur indikator pada bagian <b>Keseluruhan Performa</b> di Beranda. Nilai berupa persen (0&ndash;100) dan tampil sebagai bar. Maksimal {{ $maks }} indikator.</p>

    <form method="POST" action="{{ route('admin.kinerja.update') }}">
      @csrf
      @method('PUT')

      @error('baris')<div class="error" style="margin-bottom:12px">{{ $message }}</div>@enderror

      <div id="daftarBaris">
        @php
          $awal = old('baris') !== null
              ? collect(old('baris'))->values()->map(fn ($b) => ['id' => $b['id'] ?? '', 'label' => $b['label'] ?? '', 'nilai' => $b['nilai'] ?? 0])->all()
              : $baris->map(fn ($b) => ['id' => $b->id, 'label' => $b->label, 'nilai' => $b->nilai])->all();
        @endphp

        @foreach ($awal as $i => $b)
          <div class="baris" data-baris style="display:grid;grid-template-columns:1fr 130px auto;gap:12px;align-items:start;margin-bottom:14px">
            <div>
              <input type="hidden" name="baris[{{ $i }}][id]" value="{{ $b['id'] }}">
              <label>Nama Indikator</label>
              <input type="text" name="baris[{{ $i }}][label]" value="{{ $b['label'] }}" maxlength="60" required>
              @error("baris.$i.label")<div class="error">{{ $message }}</div>@enderror
            </div>
            <div>
              <label>Nilai (%)</label>
              <input type="number" name="baris[{{ $i }}][nilai]" value="{{ $b['nilai'] }}" min="0" max="100" step="1" required>
              @error("baris.$i.nilai")<div class="error">{{ $message }}</div>@enderror
            </div>
            <div>
              <label>&nbsp;</label>
              <button type="button" class="btn sec" data-hapus>Hapus</button>
            </div>
          </div>
        @endforeach
      </div>

      <div style="margin:6px 0 22px">
        <button type="button" class="btn sec" id="tambahBaris">+ Tambah Indikator</button>
      </div>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.dashboard') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>

  <template id="tplBaris">
    <div class="baris" data-baris style="display:grid;grid-template-columns:1fr 130px auto;gap:12px;align-items:start;margin-bottom:14px">
      <div>
        <input type="hidden" name="baris[__I__][id]" value="">
        <label>Nama Indikator</label>
        <input type="text" name="baris[__I__][label]" value="" maxlength="60" required>
      </div>
      <div>
        <label>Nilai (%)</label>
        <input type="number" name="baris[__I__][nilai]" value="0" min="0" max="100" step="1" required>
      </div>
      <div>
        <label>&nbsp;</label>
        <button type="button" class="btn sec" data-hapus>Hapus</button>
      </div>
    </div>
  </template>

  <script>
    (() => {
      const maks = {{ $maks }};
      const daftar = document.getElementById('daftarBaris');
      const tombolTambah = document.getElementById('tambahBaris');
      const tpl = document.getElementById('tplBaris').innerHTML;
      let indeks = daftar.querySelectorAll('[data-baris]').length + 100;

      const segarkan = () => {
        tombolTambah.disabled = daftar.querySelectorAll('[data-baris]').length >= maks;
      };

      tombolTambah.addEventListener('click', () => {
        if (daftar.querySelectorAll('[data-baris]').length >= maks) return;
        daftar.insertAdjacentHTML('beforeend', tpl.replaceAll('__I__', indeks++));
        daftar.lastElementChild.querySelector('input[type=text]').focus();
        segarkan();
      });

      daftar.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-hapus]');
        if (!tombol) return;
        if (daftar.querySelectorAll('[data-baris]').length <= 1) {
          alert('Minimal harus ada satu indikator.');
          return;
        }
        tombol.closest('[data-baris]').remove();
        segarkan();
      });

      segarkan();
    })();
  </script>
@endsection