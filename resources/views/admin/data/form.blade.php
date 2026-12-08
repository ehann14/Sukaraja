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

      <p class="hint" style="margin-bottom:12px">Total penduduk dihitung otomatis dari laki-laki + perempuan. Jumlah RT dihitung dari data RT di menu Pengurus.</p>

      <h3 style="margin:18px 0 10px">Jumlah Menurut Agama</h3>
      <div class="grid3">
        <div class="field">
          <label for="islam">Islam</label>
          <input type="number" id="islam" name="islam" value="{{ old('islam', $item->islam) }}" min="0" required>
          @error('islam')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="kristen">Kristen</label>
          <input type="number" id="kristen" name="kristen" value="{{ old('kristen', $item->kristen) }}" min="0" required>
          @error('kristen')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="katolik">Katolik</label>
          <input type="number" id="katolik" name="katolik" value="{{ old('katolik', $item->katolik) }}" min="0" required>
          @error('katolik')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="hindu">Hindu</label>
          <input type="number" id="hindu" name="hindu" value="{{ old('hindu', $item->hindu) }}" min="0" required>
          @error('hindu')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="budha">Budha</label>
          <input type="number" id="budha" name="budha" value="{{ old('budha', $item->budha) }}" min="0" required>
          @error('budha')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="kepercayaan">Kepercayaan</label>
          <input type="number" id="kepercayaan" name="kepercayaan" value="{{ old('kepercayaan', $item->kepercayaan) }}" min="0" required>
          @error('kepercayaan')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="konghucu">Konghucu</label>
          <input type="number" id="konghucu" name="konghucu" value="{{ old('konghucu', $item->konghucu) }}" min="0" required>
          @error('konghucu')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <h3 style="margin:18px 0 10px">Penduduk Tidak Tetap</h3>
      <div class="grid3">
        <div class="field">
          <label for="tidak_tetap_laki_laki">Laki-laki</label>
          <input type="number" id="tidak_tetap_laki_laki" name="tidak_tetap_laki_laki" value="{{ old('tidak_tetap_laki_laki', $item->tidak_tetap_laki_laki) }}" min="0" required>
          @error('tidak_tetap_laki_laki')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="tidak_tetap_perempuan">Perempuan</label>
          <input type="number" id="tidak_tetap_perempuan" name="tidak_tetap_perempuan" value="{{ old('tidak_tetap_perempuan', $item->tidak_tetap_perempuan) }}" min="0" required>
          @error('tidak_tetap_perempuan')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="field">
        <label>Batas Wilayah di Peta</label>
        <div id="petaAdmin" style="height:420px;border-radius:12px;border:1px solid var(--line);position:relative;z-index:0"></div>
        <div class="hint" style="margin-top:8px">Klik peta untuk menambah titik batas secara berurutan mengelilingi wilayah RW (minimal 3 titik). Seret titik untuk menggeser, klik kanan titik untuk menghapusnya. Garis abu-abu adalah batas RW lain sebagai acuan.</div>
        <div class="act" style="margin-top:10px;flex-wrap:wrap">
          <button type="button" class="btn sm sec" id="btnUndo">Urungkan titik terakhir</button>
          <button type="button" class="btn sm red" id="btnReset">Hapus semua titik</button>
          <span class="muted" id="infoTitik"></span>
        </div>
        <input type="hidden" name="batas_wilayah" id="batas_wilayah" value="{{ old('batas_wilayah', $item->batas_wilayah ? json_encode($item->batas_wilayah) : '') }}">
        @error('batas_wilayah')<div class="error">{{ $message }}</div>@enderror

        <details style="margin-top:12px">
          <summary style="cursor:pointer;font-weight:600">Atau tempel GeoJSON (mis. dari geojson.io)</summary>
          <textarea id="geojsonTempel" rows="5" style="width:100%;margin-top:8px;padding:10px;border:1px solid var(--line);border-radius:10px;font:inherit" placeholder='{"type":"Polygon","coordinates":[[[107.57,-6.90],...]]}'></textarea>
          <button type="button" class="btn sm" id="btnGeojson" style="margin-top:8px">Terapkan GeoJSON</button>
        </details>
      </div>

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.data.index') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    .titik-batas{width:14px;height:14px;border-radius:50%;background:#1d4ed8;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.45);cursor:grab}
  </style>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    (() => {
      const wadah = document.getElementById('petaAdmin');
      const simpan = document.getElementById('batas_wilayah');
      const info = document.getElementById('infoTitik');
      if (!wadah || !simpan) return;
      if (!window.L) {
        wadah.innerHTML = '<p class="muted" style="padding:24px">Peta tidak dapat dimuat. Periksa koneksi internet.</p>';
        return;
      }

      const lainnya = @json($lainnya ?? []);
      const pusat = [-6.9024, 107.5744]; // sekitar Kelurahan Sukaraja, Cicendo
      let titik = [];
      try { titik = JSON.parse(simpan.value || '[]') || []; } catch (e) { titik = []; }

      const peta = L.map(wadah).setView(pusat, 16);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(peta);

      // RW lain (abu-abu) sebagai acuan
      lainnya.forEach((x) => {
        L.polygon(x.titik, { color: '#94a3b8', weight: 2, dashArray: '5 5', fillOpacity: 0.08, interactive: false })
          .bindTooltip('RW ' + String(x.nomor).padStart(2, '0'), { permanent: true, direction: 'center' })
          .addTo(peta);
      });

      const poligon = L.polygon([], { color: '#1d4ed8', weight: 3, fillOpacity: 0.2 }).addTo(peta);
      let penanda = [];

      function perbarui() {
        poligon.setLatLngs(titik);
        simpan.value = titik.length ? JSON.stringify(titik.map((p) => [+p[0].toFixed(6), +p[1].toFixed(6)])) : '';
        info.textContent = titik.length + ' titik' + (titik.length > 0 && titik.length < 3 ? ' (minimal 3)' : '');
      }

      function gambarPenanda() {
        penanda.forEach((m) => m.remove());
        penanda = titik.map((p, i) => {
          const m = L.marker(p, {
            draggable: true,
            icon: L.divIcon({ className: '', html: '<div class="titik-batas"></div>', iconSize: [14, 14], iconAnchor: [7, 7] }),
          }).addTo(peta);
          m.on('drag', (e) => { titik[i] = [e.latlng.lat, e.latlng.lng]; perbarui(); });
          m.on('contextmenu', () => { titik.splice(i, 1); gambarPenanda(); perbarui(); });
          return m;
        });
      }

      function muatSemua(fit) {
        gambarPenanda();
        perbarui();
        if (fit && titik.length > 1) peta.fitBounds(poligon.getBounds().pad(0.2));
      }

      peta.on('click', (e) => {
        titik.push([e.latlng.lat, e.latlng.lng]);
        muatSemua(false);
      });

      document.getElementById('btnUndo').addEventListener('click', () => { titik.pop(); muatSemua(false); });
      document.getElementById('btnReset').addEventListener('click', () => { titik = []; muatSemua(false); });

      // Tempel GeoJSON -> ambil cincin terluar polygon pertama
      document.getElementById('btnGeojson').addEventListener('click', () => {
        try {
          let g = JSON.parse(document.getElementById('geojsonTempel').value);
          if (g.type === 'FeatureCollection') g = g.features[0];
          if (g.type === 'Feature') g = g.geometry;
          const cincin = g.type === 'Polygon' ? g.coordinates[0] : g.type === 'MultiPolygon' ? g.coordinates[0][0] : null;
          if (!cincin) throw new Error('bukan polygon');
          const hasil = cincin.map((c) => [c[1], c[0]]); // GeoJSON [lng, lat] -> [lat, lng]
          const a = hasil[0], z = hasil[hasil.length - 1];
          if (hasil.length > 1 && a[0] === z[0] && a[1] === z[1]) hasil.pop();
          titik = hasil;
          muatSemua(true);
        } catch (e) {
          alert('GeoJSON tidak valid. Pastikan berisi bentuk Polygon.');
        }
      });

      muatSemua(true);
    })();
  </script>
@endsection