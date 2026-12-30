@extends('layouts.app')

@section('title', 'Peta RW')

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    #areaPeta{scroll-margin-top:84px;margin-top:8px}
    .peta-bar{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
    .peta-aksi{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
    .peta-aksi .chip{font-family:inherit}
    .chip-cek{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:999px;border:1px solid var(--border);background:#fff;font-size:.9rem;font-weight:600;color:#334155;cursor:pointer}
    .chip-cek input{accent-color:var(--primary);width:16px;height:16px}
    #peta{height:520px;border-radius:16px;border:1px solid var(--border);position:relative;z-index:0;margin-top:16px}
    .rw-label{background:rgba(255,255,255,.92);border:0;box-shadow:0 2px 8px rgba(15,23,42,.25);font-weight:700;color:#1e3a8a;padding:2px 8px}
    .rw-label::before{display:none}
    .rw-label.on{background:#1e3a8a;color:#fff;font-size:1rem;padding:4px 12px}
    .tetangga{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:14px;font-size:.92rem;color:var(--muted)}
    .tetangga .chip{font-family:inherit}
    .lokasi-bar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:14px}
    .lokasi-bar .chip{font-family:inherit;display:inline-flex;align-items:center;gap:8px}
    .titik{width:12px;height:12px;border-radius:50%;display:inline-block}
    .pin-kelurahan{background:#1d4ed8;--w:#1d4ed8}
    .pin-puskesmas{background:#059669;--w:#059669}
    .penanda{position:relative;width:48px;height:56px;filter:drop-shadow(0 4px 6px rgba(15,23,42,.35));transition:transform .15s}
    .penanda:hover{transform:translateY(-3px)}
    .penanda-bulat{position:relative;z-index:1;box-sizing:border-box;width:48px;height:48px;border-radius:50%;background:#fff;border:3px solid var(--w);display:flex;align-items:center;justify-content:center}
    .penanda-bulat img{width:34px;height:34px;max-width:none}
    .penanda-bulat svg{width:32px;height:32px}
    .penanda::after{content:"";position:absolute;left:50%;bottom:0;transform:translateX(-50%);border:8px solid transparent;border-top:12px solid var(--w);border-bottom:0}
    .penanda-nama{position:absolute;top:60px;left:50%;transform:translateX(-50%);white-space:nowrap;background:var(--w);color:#fff;font-size:11px;font-weight:700;line-height:1;padding:5px 9px;border-radius:999px;border:2px solid #fff;box-shadow:0 2px 6px rgba(15,23,42,.3)}
    .peta-wadah{position:relative;margin-top:16px}
    .peta-wadah #peta{margin-top:0}
    .info-tempat{position:absolute;z-index:1;top:12px;bottom:12px;left:58px;width:320px;overflow-y:auto;background:#fff;border-radius:14px;box-shadow:0 10px 30px rgba(15,23,42,.3);color:#334155;font-size:.9rem}
    .info-tempat[hidden]{display:none}
    .info-kepala{height:110px;background:var(--w) center/cover no-repeat}
    .info-tutup{position:absolute;top:10px;right:10px;width:32px;height:32px;border:0;border-radius:50%;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.25);font-size:20px;line-height:1;cursor:pointer}
    .info-isi{padding:14px 16px 16px}
    .info-isi h3{margin:0 0 2px;font-size:1.15rem;color:#0f172a}
    .info-status{font-weight:700;margin:6px 0 12px}
    .info-status.buka{color:#047857}
    .info-status.tutup{color:#b91c1c}
    .info-aksi{display:flex;gap:8px;flex-wrap:wrap;padding-bottom:12px;border-bottom:1px solid #e2e8f0}
    .info-aksi a,.info-aksi button{font:inherit;font-weight:600;font-size:.85rem;padding:8px 14px;border-radius:999px;border:1px solid #cbd5e1;background:#fff;color:#1d4ed8;text-decoration:none;cursor:pointer}
    .info-aksi a.utama{background:#1d4ed8;border-color:#1d4ed8;color:#fff}
    .info-baris{padding:10px 0;border-bottom:1px solid #f1f5f9}
    .info-baris small{display:block;color:#64748b;font-weight:700;margin-bottom:2px}
    .info-jam{display:flex;justify-content:space-between}
    .info-jam.ini{font-weight:700;color:#0f172a}
    @media(max-width:720px){
      #peta{height:460px}
      .info-tempat{top:auto;left:8px;right:8px;bottom:8px;width:auto;max-height:62%}
      .info-kepala{height:56px}
    }
  </style>
@endpush

@section('content')
  @php
    // Kantor kelurahan memakai jam layanan website bila 'jam' dikosongkan
    $jamKantor = [];
    foreach (config('kelurahan.jam_layanan', []) as $j) {
        foreach ($j['hari'] as $h) {
            if ($j['buka'] && $j['tutup']) {
                $jamKantor[$h] = [$j['buka'], $j['tutup']];
            }
        }
    }
    // Nomor kelurahan diambil dari tautan WhatsApp yang diisi admin (tabel `tautans`)
    $waUrl = \App\Models\Tautan::urlJenis('whatsapp');
    $waNomor = preg_match('~wa\.me/(\d+)~', (string) $waUrl, $cocok) ? preg_replace('/^62/', '0', $cocok[1]) : null;

    $lokasiPenting = collect(config('kelurahan.lokasi_penting', []))->map(fn ($t) => array_merge($t, [
        'jam' => $t['jam'] ?? $jamKantor,
        'foto' => empty($t['foto']) ? null : asset($t['foto']),
    ], $t['jenis'] === 'kelurahan' ? [
        'telepon' => $waNomor,
        'whatsapp' => $waNomor ? $waUrl : null,
    ] : []))->values();
  @endphp

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Peta Wilayah</span>
      <h1>Peta &amp; Daftar RW</h1>
      <p>Lihat seluruh wilayah Kelurahan Sukaraja, lalu pilih RW untuk melihat letak pastinya dan batasnya dengan RW lain.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div id="areaPeta">
        <div class="peta-bar">
          <div>
            <h2 class="reveal">Peta Wilayah Kelurahan Sukaraja</h2>
            <p class="note2" id="infoPeta" style="margin-top:6px">Memuat peta…</p>
          </div>
          <div class="peta-aksi">
            <button type="button" class="chip" id="btnSemua">Lihat Semua Wilayah</button>
            <label class="chip-cek"><input type="checkbox" id="cbLain" checked> Tampilkan RW lain</label>
          </div>
        </div>

        <div class="lokasi-bar" id="lokasiBar"></div>

        <div class="peta-wadah">
          <div id="peta" role="region" aria-label="Peta batas wilayah RW, kantor kelurahan, dan puskesmas"></div>
          <aside class="info-tempat" id="infoTempat" aria-live="polite" hidden></aside>
        </div>
        <div class="tetangga" id="tetangga" style="display:none"></div>
      </div>

      <div class="detail" id="det" style="display:none"></div>

      <h2 class="reveal" style="margin-top:40px">Daftar RW</h2>
      <p class="note2" style="margin-top:6px">Klik salah satu RW (di daftar atau langsung di peta) untuk memperbesar wilayahnya dan melihat RW yang berbatasan.</p>
      <div class="grid four" id="rw" style="margin-top:20px">
        @foreach ($rw as $item)
          <div class="card rw reveal" data-i="{{ $item['nomor'] }}">
            <b>RW {{ $item['label'] }}</b>
            <p>Klik untuk detail</p>
            <template>
              <h3>RW {{ $item['label'] }}</h3>
              @if ($item['foto'])
                <img src="{{ $item['foto'] }}" alt="Foto Ketua RW {{ $item['label'] }}" style="width:88px;height:88px;border-radius:50%;object-fit:cover;margin:4px 0 12px">
              @endif
              <ul class="facts">
                <li><span>Ketua RW</span>{{ $item['ketua'] }}</li>
                <li><span>Jumlah RT</span>{{ $item['jumlah_rt'] }}</li>
                <li><span>Jumlah KK</span>{{ $item['jumlah_kk'] }}</li>
                <li><span>Jumlah Penduduk</span>{{ $item['jumlah_penduduk'] }}</li>
                <li><span>Penduduk Tidak Tetap</span>{{ $item['tidak_tetap'] }}</li>
                <li><span>Kontak</span>{{ $item['kontak'] }}</li>
              </ul>
            </template>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  (() => {
    const wadah = document.getElementById('peta');
    const area = document.getElementById('areaPeta');
    const info = document.getElementById('infoPeta');
    const boxTetangga = document.getElementById('tetangga');
    const btnSemua = document.getElementById('btnSemua');
    const cbLain = document.getElementById('cbLain');
    const panel = document.getElementById('det');
    if (!wadah) return;

    if (!window.L) {
      wadah.innerHTML = '<p class="note2" style="padding:24px">Peta tidak dapat dimuat. Periksa koneksi internet Anda.</p>';
      info.textContent = '';
      return;
    }

    // Batas wilayah per RW: { "1": { label: "01", titik: [[lat, lng], ...] | null }, ... }
    const data = @json($rw->mapWithKeys(fn ($i) => [$i['nomor'] => ['label' => $i['label'], 'titik' => $i['batas']]]));
    const warna = ['#1d4ed8', '#dc2626', '#16a34a', '#d97706', '#7c3aed', '#0891b2', '#db2777', '#65a30d', '#ea580c', '#475569'];
    // Kantor kelurahan dan puskesmas, diatur di config/kelurahan.php
    const lokasi = @json($lokasiPenting);
    const pusat = [-6.8934, 107.5640]; // sekitar Kelurahan Sukaraja, Cicendo
    const warnaRw = (n) => warna[(n - 1) % warna.length];
    const label = (n) => 'RW ' + data[n].label;

    // RW yang garis batasnya sudah digambar admin
    const bergaris = Object.keys(data).map(Number).filter((n) => data[n].titik && data[n].titik.length >= 3);
    const belumDigambar = Object.keys(data).length - bergaris.length;

    const peta = L.map(wadah, { scrollWheelZoom: true }).setView(pusat, 15);
    const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(peta);
    const satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles &copy; Esri' });
    L.control.layers({ 'Peta': osm, 'Satelit': satelit }, null, { position: 'topright' }).addTo(peta);

    // ---- Satu poligon per RW, dibuat sekali lalu ditampilkan/disembunyikan ----
    const lapisan = {};
    bergaris.forEach((n) => {
      const w = warnaRw(n);
      const l = L.polygon(data[n].titik, { color: w, fillColor: w });
      l.bindTooltip(label(n), { permanent: true, direction: 'center', className: 'rw-label' });
      l.on('click', () => {
        const kartu = document.querySelector('.rw[data-i="' + n + '"]');
        if (kartu) kartu.click(); else fokus(n);
      });
      lapisan[n] = l;
    });

    const semuaGrup = L.featureGroup(Object.values(lapisan));

    // ---- Penanda kantor kelurahan & puskesmas (selalu tampil) ----
    const ikon = {
      // Lambang Kota Bandung untuk kantor kelurahan
      kelurahan: '<img src="' + @json(asset('images/favicon.png')) + '" alt="">',
      // Gedung layanan kesehatan dengan tanda plus
      puskesmas: '<svg viewBox="0 0 32 32" aria-hidden="true">'
        + '<path d="M3 14L16 4l13 10z" fill="#047857"/>'
        + '<rect x="6" y="13" width="20" height="15" rx="1.5" fill="#10b981"/>'
        + '<path d="M13.8 15.5h4.4v3.3h3.3v4.4h-3.3v3.3h-4.4v-3.3h-3.3v-4.4h3.3z" fill="#fff"/>'
        + '<path d="M3 28h26" stroke="#047857" stroke-width="2" stroke-linecap="round"/>'
        + '</svg>',
    };
    const namaPendek = { kelurahan: 'Kantor Kelurahan', puskesmas: 'Puskesmas' };
    const boxLokasi = document.getElementById('lokasiBar');

    lokasi.forEach((t) => {
      const posisi = [t.lat, t.lng];
      const penanda = L.marker(posisi, {
        title: t.nama,
        alt: t.nama,
        zIndexOffset: 1000,
        icon: L.divIcon({
          className: '',
          html: '<div class="penanda pin-' + t.jenis + '" style="background:none">'
            + '<div class="penanda-bulat">' + ikon[t.jenis] + '</div></div>'
            + '<span class="penanda-nama pin-' + t.jenis + '">' + namaPendek[t.jenis] + '</span>',
          iconSize: [48, 56],
          iconAnchor: [24, 56],
          popupAnchor: [0, -54],
        }),
      }).addTo(peta);

      penanda.on('click', () => bukaTempat(t));

      const tombol = document.createElement('button');
      tombol.type = 'button';
      tombol.className = 'chip';
      const titik = document.createElement('i');
      titik.className = 'titik pin-' + t.jenis;
      tombol.append(titik, t.nama);
      tombol.addEventListener('click', () => bukaTempat(t));
      boxLokasi.appendChild(tombol);
    });

    // ---- Panel detail tempat (mirip Google Maps) ----
    const panelTempat = document.getElementById('infoTempat');
    const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    L.DomEvent.disableScrollPropagation(panelTempat);

    function buat(tag, kelas, teks) {
      const el = document.createElement(tag);
      if (kelas) el.className = kelas;
      if (teks) el.textContent = teks;
      return el;
    }

    // Hari dan jam sekarang menurut waktu Bandung (WIB), bukan waktu perangkat
    function sekarangWib() {
      const d = new Date(Date.now() + 7 * 3600 * 1000);
      const dua = (n) => String(n).padStart(2, '0');
      return { hari: d.getUTCDay(), jam: dua(d.getUTCHours()) + ':' + dua(d.getUTCMinutes()) };
    }

    function tutupTempat() {
      panelTempat.hidden = true;
    }

    function tautan(teks, href, kelas) {
      const a = buat('a', kelas, teks);
      a.href = href;
      if (href.startsWith('http')) {
        a.target = '_blank';
        a.rel = 'noopener';
      }
      return a;
    }

    function baris(judul, teks) {
      const el = buat('div', 'info-baris');
      el.append(buat('small', '', judul), buat('div', '', teks));
      return el;
    }

    function isiPanel(t) {
      panelTempat.innerHTML = '';
      panelTempat.className = 'info-tempat pin-' + t.jenis;
      panelTempat.style.background = '#fff';

      const kepala = buat('div', 'info-kepala');
      if (t.foto) kepala.style.backgroundImage = 'url("' + t.foto + '")';

      const tutup = buat('button', 'info-tutup', '×');
      tutup.type = 'button';
      tutup.setAttribute('aria-label', 'Tutup detail');
      tutup.addEventListener('click', tutupTempat);

      const isi = buat('div', 'info-isi');
      const kini = sekarangWib();
      const hariIni = t.jam[kini.hari];
      const buka = hariIni && kini.jam >= hariIni[0] && kini.jam < hariIni[1];
      const status = buat('div', 'info-status ' + (buka ? 'buka' : 'tutup'),
        buka ? 'Buka · tutup pukul ' + hariIni[1] : 'Tutup sekarang');

      const tujuan = encodeURIComponent(t.nama + ', ' + t.alamat);
      const id = encodeURIComponent(t.place_id || '');
      const aksi = buat('div', 'info-aksi');
      aksi.append(
        tautan('Rute', 'https://www.google.com/maps/dir/?api=1&destination=' + tujuan + '&destination_place_id=' + id, 'utama'),
        tautan('Buka di Google Maps', 'https://www.google.com/maps/search/?api=1&query=' + tujuan + '&query_place_id=' + id),
      );
      if (t.whatsapp) aksi.append(tautan('WhatsApp', t.whatsapp));
      else if (t.telepon) aksi.append(tautan('Telepon', 'tel:' + t.telepon.replace(/[^0-9+]/g, '')));

      const salin = buat('button', '', 'Salin alamat');
      salin.type = 'button';
      salin.addEventListener('click', () => {
        const gagal = () => { salin.textContent = 'Gagal menyalin'; };
        if (!navigator.clipboard) return gagal();
        navigator.clipboard.writeText(t.alamat).then(() => { salin.textContent = 'Tersalin'; }, gagal);
      });
      aksi.append(salin);

      const jam = buat('div', 'info-baris');
      jam.append(buat('small', '', 'Jam layanan'));
      [1, 2, 3, 4, 5, 6, 0].forEach((h) => {
        const r = buat('div', 'info-jam' + (h === kini.hari ? ' ini' : ''));
        r.append(buat('span', '', namaHari[h]), buat('span', '', t.jam[h] ? t.jam[h][0] + ' – ' + t.jam[h][1] : 'Tutup'));
        jam.append(r);
      });

      isi.append(buat('h3', '', t.nama), status, aksi, baris('Alamat', t.alamat));
      if (t.telepon) isi.append(baris(t.whatsapp ? 'WhatsApp' : 'Telepon', t.telepon));
      isi.append(jam);
      panelTempat.append(kepala, tutup, isi);
      panelTempat.scrollTop = 0;
    }

    function bukaTempat(t) {
      isiPanel(t);
      panelTempat.hidden = false;

      // Geser pusat peta supaya penanda tidak tertutup panel
      const zoom = 18;
      const titik = peta.project([t.lat, t.lng], zoom);
      const hp = window.matchMedia('(max-width:720px)').matches;
      const geser = hp ? L.point(0, panelTempat.offsetHeight / 2) : L.point(-(panelTempat.offsetWidth + 58) / 2, 0);
      peta.flyTo(peta.unproject(titik.add(geser), zoom), zoom, { duration: 1 });
    }

    // ---- Deteksi RW yang berbatasan (jarak antar garis <= toleransi meter) ----
    const TOLERANSI = 20;
    const cacheTetangga = {};

    function keMeter(p, lat0, lng0) {
      return [(p[1] - lng0) * 111320 * Math.cos(lat0 * Math.PI / 180), (p[0] - lat0) * 111320];
    }

    function jarakKeSegmen(p, a, b) {
      const dx = b[0] - a[0], dy = b[1] - a[1];
      const kuadrat = dx * dx + dy * dy;
      let t = kuadrat === 0 ? 0 : ((p[0] - a[0]) * dx + (p[1] - a[1]) * dy) / kuadrat;
      t = Math.max(0, Math.min(1, t));
      return Math.hypot(p[0] - (a[0] + t * dx), p[1] - (a[1] + t * dy));
    }

    function adaYangDekat(titikA, titikB, lat0, lng0) {
      const b = titikB.map((p) => keMeter(p, lat0, lng0));
      for (const pa of titikA) {
        const p = keMeter(pa, lat0, lng0);
        for (let i = 0; i < b.length; i++) {
          if (jarakKeSegmen(p, b[i], b[(i + 1) % b.length]) <= TOLERANSI) return true;
        }
      }
      return false;
    }

    function berbatasan(a, b) {
      const ba = lapisan[a].getBounds(), bb = lapisan[b].getBounds();
      // saring cepat: kotak pembatas (diperlebar sedikit) harus bersinggungan
      const d = (TOLERANSI + 5) / 111320; // meter -> derajat
      const lebar = L.latLngBounds([ba.getSouth() - d, ba.getWest() - d], [ba.getNorth() + d, ba.getEast() + d]);
      if (!lebar.intersects(bb)) return false;

      const lat0 = ba.getCenter().lat, lng0 = ba.getCenter().lng;
      return adaYangDekat(data[a].titik, data[b].titik, lat0, lng0) || adaYangDekat(data[b].titik, data[a].titik, lat0, lng0);
    }

    function tetanggaDari(n) {
      if (!cacheTetangga[n]) cacheTetangga[n] = bergaris.filter((m) => m !== n && berbatasan(n, m));
      return cacheTetangga[n];
    }

    // ---- Tampilan ----
    let terpilih = null; // nomor RW yang sedang difokuskan, null = tampilan seluruh wilayah

    function gaya(mode) {
      return {
        semua: { weight: 3, opacity: 1, fillOpacity: 0.25, dashArray: null },
        terpilih: { weight: 5, opacity: 1, fillOpacity: 0.3, dashArray: null },
        tetangga: { weight: 3, opacity: 1, fillOpacity: 0.14, dashArray: '6 6' },
        lain: { weight: 2, opacity: 0.45, fillOpacity: 0.05, dashArray: '2 6' },
      }[mode];
    }

    function gambarUlang() {
      const tetangga = terpilih === null ? [] : tetanggaDari(terpilih);

      bergaris.forEach((n) => {
        const l = lapisan[n];
        const mode = terpilih === null ? 'semua' : n === terpilih ? 'terpilih' : tetangga.includes(n) ? 'tetangga' : 'lain';
        const tampil = terpilih === null || n === terpilih || cbLain.checked;

        if (tampil && !peta.hasLayer(l)) l.addTo(peta);
        if (!tampil && peta.hasLayer(l)) l.remove();
        if (!tampil) return;

        l.setStyle(gaya(mode));
        if (mode === 'terpilih') l.bringToFront();
        l.getTooltip()?.getElement()?.classList.toggle('on', mode === 'terpilih');
      });
    }

    function tandaiKartu(n) {
      document.querySelectorAll('.rw').forEach((k) => k.classList.toggle('on', n !== null && Number(k.dataset.i) === n));
    }

    function tampilkanTetangga(n) {
      const daftar = tetanggaDari(n);
      boxTetangga.innerHTML = '';
      boxTetangga.style.display = 'flex';

      const judul = document.createElement('span');
      judul.textContent = daftar.length ? label(n) + ' berbatasan dengan:' : label(n) + ' tidak berbatasan langsung dengan RW lain yang sudah digambar.';
      boxTetangga.appendChild(judul);

      daftar.forEach((m) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'chip';
        b.textContent = label(m);
        b.addEventListener('click', () => {
          const kartu = document.querySelector('.rw[data-i="' + m + '"]');
          if (kartu) kartu.click(); else fokus(m);
        });
        boxTetangga.appendChild(b);
      });
    }

    function lihatSemua(animasi, bersihkanKartu = true) {
      terpilih = null;
      cbLain.checked = true;
      gambarUlang();
      boxTetangga.style.display = 'none';
      if (bersihkanKartu) {
        tandaiKartu(null);
        panel.style.display = 'none';
      }

      tutupTempat();

      if (bergaris.length) {
        // Batas tampilan mencakup semua RW dan kedua penanda
        const batas = semuaGrup.getBounds();
        lokasi.forEach((t) => batas.extend([t.lat, t.lng]));
        batas.extend(batas.pad(0.08));
        if (animasi) peta.flyToBounds(batas, { duration: 0.8 }); else peta.fitBounds(batas);
        info.textContent = 'Menampilkan ' + bergaris.length + ' RW di wilayah Sukaraja'
          + (belumDigambar ? ' (' + belumDigambar + ' RW belum digambar batasnya)' : '')
          + '. Klik salah satu wilayah di peta atau pilih RW di daftar untuk melihat letaknya.';
      } else {
        if (lokasi.length) peta.fitBounds(lokasi.map((t) => [t.lat, t.lng]), { padding: [60, 60] });
        else peta.setView(pusat, 15);
        info.textContent = 'Garis batas wilayah RW belum digambar oleh admin.';
      }
    }

    function fokus(n) {
      if (!data[n]) return;

      if (!lapisan[n]) {
        lihatSemua(true, false); // kartu & panel detail dibiarkan, hanya peta kembali ke semua wilayah
        info.textContent = 'Garis batas wilayah ' + label(n) + ' belum digambar oleh admin.';
        return;
      }

      tutupTempat();
      terpilih = n;
      gambarUlang();
      tandaiKartu(n);
      tampilkanTetangga(n);
      peta.flyToBounds(lapisan[n].getBounds().pad(0.4), { duration: 0.8, maxZoom: 18 });
      info.textContent = 'Menampilkan ' + label(n) + '. RW lain tetap terlihat agar letak dan perbatasannya jelas.';
    }

    // ---- Interaksi ----
    document.querySelectorAll('.rw').forEach((kartu) => {
      kartu.addEventListener('click', () => {
        fokus(Number(kartu.dataset.i));

        // Naik ke peta bila bagian atasnya belum terlihat di layar.
        const r = area.getBoundingClientRect();
        if (r.top < 70 || r.top > window.innerHeight * 0.6) {
          area.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });

    btnSemua.addEventListener('click', () => lihatSemua(true));
    cbLain.addEventListener('change', gambarUlang);

    // Awal: tampilkan seluruh wilayah Sukaraja lebih dulu.
    lihatSemua(false);
  })();
</script>
@endpush