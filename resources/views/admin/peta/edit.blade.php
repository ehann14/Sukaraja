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

        <div class="act" style="margin-bottom:10px;flex-wrap:wrap;gap:14px">
          <label style="display:inline-flex;align-items:center;gap:6px;font-weight:600;cursor:pointer">
            <input type="checkbox" id="cbLain" checked> Tampilkan RW lain
          </label>
          <label style="display:inline-flex;align-items:center;gap:6px;font-weight:600;cursor:pointer">
            <input type="checkbox" id="cbSnap" checked> Tempel otomatis ke titik RW lain
          </label>
          <label style="display:inline-flex;align-items:center;gap:6px;font-weight:600;cursor:pointer">
            <input type="checkbox" id="cbIsi" checked> Isi warna wilayah
          </label>
        </div>

        <div id="lompatRw" class="act" style="margin-bottom:10px;flex-wrap:wrap;display:none">
          <span class="muted">Lihat posisi RW lain:</span>
        </div>

        <div id="petaAdmin" style="height:520px;border-radius:12px;border:1px solid var(--line);position:relative;z-index:0"></div>
        <div class="hint" style="margin-top:8px">Klik peta untuk menambah titik batas secara berurutan mengelilingi wilayah RW (minimal 3 titik). Setiap titik diberi nomor sesuai urutan klik. Seret titik biru untuk menggeser. Untuk menghapus satu titik saja (misalnya titik 5 tanpa menghapus titik 6 dan seterusnya), klik titik itu sampai berwarna hitam berlingkar kuning lalu tekan <b>Hapus titik terpilih</b> (atau tombol Delete di keyboard, atau klik kanan titiknya). Garis berwarna dengan label RW adalah batas RW lain (warnanya sama dengan di peta RW website), titik putih kecil di garisnya adalah titik batas RW tersebut, dan RW yang sedang Anda edit digambar paling tebal. Saat <b>Tempel otomatis</b> aktif, titik yang Anda klik atau seret di dekat titik RW lain akan menempel persis di titik itu, sehingga perbatasan antar-RW tidak bergeser atau berlubang. Gunakan tombol <b>Satelit</b> di pojok kanan atas peta untuk melihat posisi sebenarnya.</div>
        <div class="act" style="margin-top:10px;flex-wrap:wrap">
          <button type="button" class="btn sm sec" id="btnFokus">Pusatkan ke RW ini</button>
          <button type="button" class="btn sm red" id="btnHapusPilih" disabled>Hapus titik terpilih</button>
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
    .titik-batas{width:22px;height:22px;border-radius:50%;background:#1d4ed8;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.45);cursor:grab;color:#fff;font-size:11px;font-weight:700;line-height:18px;text-align:center}
    .titik-batas.pilih{background:#0f172a !important;transform:scale(1.25);box-shadow:0 0 0 3px #facc15}
    #btnHapusPilih:disabled{opacity:.45;cursor:not-allowed}
    .label-lain{background:rgba(255,255,255,.92);border:0;box-shadow:0 2px 8px rgba(15,23,42,.25);font-weight:700;color:#1e3a8a;padding:2px 8px}
    .label-lain::before{display:none}
  </style>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    (() => {
      const wadah = document.getElementById('petaAdmin');
      const simpan = document.getElementById('batas_wilayah');
      const info = document.getElementById('infoTitik');
      const cbLain = document.getElementById('cbLain');
      const cbSnap = document.getElementById('cbSnap');
      const cbIsi = document.getElementById('cbIsi');
      const boxLompat = document.getElementById('lompatRw');
      const btnHapusPilih = document.getElementById('btnHapusPilih');
      if (!wadah || !simpan) return;
      if (!window.L) {
        wadah.innerHTML = '<p class="muted" style="padding:24px">Peta tidak dapat dimuat. Periksa koneksi internet.</p>';
        return;
      }

      const lainnya = @json($lainnya ?? []);
      const warna = ['#1d4ed8', '#dc2626', '#16a34a', '#d97706', '#7c3aed', '#0891b2', '#db2777', '#65a30d', '#ea580c', '#475569'];
      const pusat = [-6.9024, 107.5744]; // sekitar Kelurahan Sukaraja, Cicendo
      const nomorSaya = @json($item->nomor);
      const warnaRw = (n) => warna[(n - 1) % warna.length];
      const nomorRw = (n) => 'RW ' + String(n).padStart(2, '0');
      let titik = [];
      try { titik = JSON.parse(simpan.value || '[]') || []; } catch (e) { titik = []; }

      // preferCanvas: garis digambar di <canvas>, supaya tidak terkena aturan global `svg{...}` di admin.css
      const peta = L.map(wadah, { preferCanvas: true }).setView(pusat, 16);
      const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(peta);
      const satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles &copy; Esri' });
      L.control.layers({ 'Peta': osm, 'Satelit': satelit }, null, { position: 'topright' }).addTo(peta);

      // ---- RW lain sebagai acuan (tidak menangkap klik, jadi tetap bisa dijadikan patokan menggambar) ----
      const acuan = L.featureGroup();
      const poligonLain = {};
      const garisLain = []; // poligon RW lain, dipakai untuk menyalakan/mematikan isi warna
      const titikLain = []; // semua titik batas RW lain, dipakai untuk snap

      lainnya.forEach((x) => {
        const w = warnaRw(x.nomor);
        const grup = L.featureGroup();

        // Sama seperti peta RW di website: garis solid berwarna per RW.
        const garis = L.polygon(x.titik, { color: w, weight: 3, opacity: 1, fillColor: w, fillOpacity: 0.2, interactive: false })
          .bindTooltip(nomorRw(x.nomor), { permanent: true, direction: 'center', className: 'label-lain' })
          .addTo(grup);
        garisLain.push(garis);

        x.titik.forEach((p) => {
          titikLain.push(p);
          L.circleMarker(p, { radius: 3, color: w, weight: 1, fillColor: '#fff', fillOpacity: 1, interactive: false }).addTo(grup);
        });

        poligonLain[x.nomor] = grup;
        grup.addTo(acuan);
      });
      acuan.addTo(peta);

      // Tombol lompat ke RW lain
      if (lainnya.length) {
        boxLompat.style.display = 'flex';
        lainnya.forEach((x) => {
          const b = document.createElement('button');
          b.type = 'button';
          b.className = 'btn sm sec';
          b.textContent = nomorRw(x.nomor);
          b.addEventListener('click', () => {
            if (!peta.hasLayer(acuan)) { cbLain.checked = true; acuan.addTo(peta); }
            peta.flyToBounds(poligonLain[x.nomor].getBounds().pad(0.4), { duration: 0.7, maxZoom: 18 });
          });
          boxLompat.appendChild(b);
        });
      }

      cbLain.addEventListener('change', () => {
        if (cbLain.checked) acuan.addTo(peta); else acuan.remove();
      });

      // ---- Snap ke titik RW lain bila jaraknya dekat di layar (<= 14 px) ----
      function tempel(latlng) {
        if (!cbSnap.checked || !titikLain.length) return latlng;
        const p = peta.latLngToContainerPoint(latlng);
        let terdekat = null;
        let jarak = 14;
        titikLain.forEach((t) => {
          const d = p.distanceTo(peta.latLngToContainerPoint(t));
          if (d < jarak) { jarak = d; terdekat = t; }
        });
        return terdekat ? L.latLng(terdekat[0], terdekat[1]) : latlng;
      }

      // ---- Poligon RW yang sedang diedit ----
      const warnaSaya = warnaRw(nomorSaya);
      const poligon = L.polygon([], { color: warnaSaya, weight: 5, opacity: 1, fillColor: warnaSaya, fillOpacity: 0.3 }).addTo(peta);

      // Isi warna wilayah dinyalakan/dimatikan (berguna saat melihat peta satelit)
      function aturIsi() {
        garisLain.forEach((g) => g.setStyle({ fillOpacity: cbIsi.checked ? 0.2 : 0 }));
        poligon.setStyle({ fillOpacity: cbIsi.checked ? 0.3 : 0.05 });
      }
      cbIsi.addEventListener('change', aturIsi);
      let penanda = [];
      let terpilih = null; // indeks titik yang sedang dipilih untuk dihapus

      function pilih(i) {
        terpilih = i;
        penanda.forEach((m, j) => m.getElement()?.querySelector('.titik-batas')?.classList.toggle('pilih', j === i));
        btnHapusPilih.disabled = i === null;
        btnHapusPilih.textContent = i === null ? 'Hapus titik terpilih' : 'Hapus titik ' + (i + 1);
      }

      function hapusTerpilih() {
        if (terpilih === null || terpilih >= titik.length) return;
        titik.splice(terpilih, 1);
        muatSemua(false);
      }

      function perbarui() {
        poligon.setLatLngs(titik);
        poligon.bringToFront();
        simpan.value = titik.length ? JSON.stringify(titik.map((p) => [+p[0].toFixed(6), +p[1].toFixed(6)])) : '';
        info.textContent = titik.length + ' titik' + (titik.length > 0 && titik.length < 3 ? ' (minimal 3)' : '');
      }

      function gambarPenanda() {
        penanda.forEach((m) => m.remove());
        penanda = titik.map((p, i) => {
          const m = L.marker(p, {
            draggable: true,
            icon: L.divIcon({ className: '', html: '<div class="titik-batas" style="background:' + warnaSaya + '">' + (i + 1) + '</div>', iconSize: [22, 22], iconAnchor: [11, 11] }),
          }).addTo(peta);
          m.on('drag', (e) => {
            const s = tempel(e.latlng);
            titik[i] = [s.lat, s.lng];
            perbarui();
          });
          m.on('dragend', () => { m.setLatLng(titik[i]); }); // letakkan titik tepat di posisi tempel
          m.on('click', () => pilih(terpilih === i ? null : i)); // klik titik = pilih, klik lagi = batal pilih
          m.on('contextmenu', () => { terpilih = i; hapusTerpilih(); });
          return m;
        });
      }

      function muatSemua(fit) {
        terpilih = null;
        gambarPenanda();
        pilih(null);
        perbarui();
        if (fit && titik.length > 1) peta.fitBounds(poligon.getBounds().pad(0.2));
      }

      peta.on('click', (e) => {
        const s = tempel(e.latlng);
        titik.push([s.lat, s.lng]);
        muatSemua(false);
      });

      btnHapusPilih.addEventListener('click', hapusTerpilih);
      document.addEventListener('keydown', (e) => {
        if (e.key !== 'Delete' && e.key !== 'Backspace') return;
        if (/^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName) || terpilih === null) return;
        e.preventDefault();
        hapusTerpilih();
      });

      document.getElementById('btnUndo').addEventListener('click', () => { titik.pop(); muatSemua(false); });
      document.getElementById('btnReset').addEventListener('click', () => { titik = []; muatSemua(false); });
      document.getElementById('btnFokus').addEventListener('click', () => {
        if (titik.length > 1) peta.flyToBounds(poligon.getBounds().pad(0.2), { duration: 0.6 });
      });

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

      // RW ini belum punya garis: arahkan peta ke kumpulan RW lain supaya mulai menggambar dari dekat perbatasan.
      if (titik.length < 2 && lainnya.length) peta.fitBounds(acuan.getBounds().pad(0.1));
    })();
  </script>
@endsection