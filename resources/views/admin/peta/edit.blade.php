@extends('admin.layouts.admin')

@section('title', 'Atur Batas RW '.sprintf('%02d', $item->nomor))

@section('content')
  <div class="head">
    <h1>Atur Batas RW {{ sprintf('%02d', $item->nomor) }}</h1>
    <a href="{{ route('admin.peta.index') }}" class="btn sec">← Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ route('admin.peta.update', $item) }}">
      @csrf
      @method('PUT')

      <div class="field">
        <label>Batas Wilayah di Peta</label>
        <div id="petaAdmin" style="height:480px;border-radius:12px;border:1px solid var(--line);position:relative;z-index:0"></div>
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
        <button type="submit" class="btn">Simpan Batas</button>
        <a href="{{ route('admin.peta.index') }}" class="btn sec">Batal</a>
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
      const acuan = L.featureGroup();
      lainnya.forEach((x) => {
        L.polygon(x.titik, { color: '#94a3b8', weight: 2, dashArray: '5 5', fillOpacity: 0.08, interactive: false })
          .bindTooltip('RW ' + String(x.nomor).padStart(2, '0'), { permanent: true, direction: 'center' })
          .addTo(acuan);
      });
      acuan.addTo(peta);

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