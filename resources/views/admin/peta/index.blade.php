@extends('admin.layouts.admin')

@section('title', 'Peta Wilayah RW')

@section('content')
  <div class="head">
    <h1>Peta Wilayah RW</h1>
    <a href="{{ route('peta-rw') }}" target="_blank" rel="noopener" class="btn sec">Lihat di website</a>
  </div>

  <p class="hint" style="margin-bottom:14px">Klik <b>Atur Batas</b> pada sebuah RW untuk menggambar atau mengubah garis batas wilayahnya. Tidak perlu mengisi data kependudukan dulu. Peta di bawah menampilkan semua batas yang sudah digambar.</p>

  <div class="card" style="padding:0;overflow:hidden;margin-bottom:22px">
    <div id="petaSemua" style="height:380px;position:relative;z-index:0"></div>
  </div>

  <div class="rwbox">
    @forelse ($rw as $item)
      <div class="row">
        <div class="person">
          <div>
            <b>RW {{ sprintf('%02d', $item->nomor) }}</b>
            <span class="muted">{{ $item->batas_wilayah ? count($item->batas_wilayah).' titik batas' : 'Belum ada garis batas' }}</span>
          </div>
        </div>
        <div class="act">
          <span class="badge" style="{{ $item->batas_wilayah ? '' : 'background:#fef3c7;color:#b45309' }}">{{ $item->batas_wilayah ? 'Sudah digambar' : 'Belum digambar' }}</span>
          <a href="{{ route('admin.peta.edit', $item) }}" class="btn sm">Atur Batas</a>
        </div>
      </div>
    @empty
      <div class="row"><span class="muted">Belum ada RW. Tambahkan di bawah.</span></div>
    @endforelse
  </div>

  <div class="card form-card" style="margin-top:22px;max-width:420px">
    <h3 style="margin-bottom:10px">Tambah RW Baru</h3>
    <form method="POST" action="{{ route('admin.peta.store') }}">
      @csrf
      <div class="field">
        <label for="nomor_baru">Nomor RW</label>
        <input type="number" id="nomor_baru" name="nomor" value="{{ old('nomor') }}" min="1" max="99" required>
        @error('nomor')<div class="error">{{ $message }}</div>@enderror
      </div>
      <button type="submit" class="btn sm">Tambah &amp; Gambar Batas</button>
    </form>
  </div>

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    (() => {
      const wadah = document.getElementById('petaSemua');
      if (!wadah) return;
      if (!window.L) {
        wadah.innerHTML = '<p class="muted" style="padding:24px">Peta tidak dapat dimuat. Periksa koneksi internet.</p>';
        return;
      }

      const batas = @json($batas);
      const warna = ['#1d4ed8', '#dc2626', '#16a34a', '#d97706', '#7c3aed', '#0891b2', '#db2777', '#65a30d', '#ea580c', '#475569'];
      const peta = L.map(wadah).setView([-6.9024, 107.5744], 15);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(peta);

      const semua = L.featureGroup();
      batas.forEach((x) => {
        const w = warna[(x.nomor - 1) % warna.length];
        L.polygon(x.titik, { color: w, weight: 3, fillColor: w, fillOpacity: 0.2 })
          .bindTooltip('RW ' + String(x.nomor).padStart(2, '0'), { permanent: true, direction: 'center' })
          .addTo(semua);
      });
      semua.addTo(peta);
      if (batas.length) peta.fitBounds(semua.getBounds().pad(0.1));
    })();
  </script>
@endsection