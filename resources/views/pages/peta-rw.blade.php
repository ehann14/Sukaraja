@extends('layouts.app')

@section('title', 'Peta RW')

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    #peta{height:440px;border-radius:16px;border:1px solid var(--border);position:relative;z-index:0;margin-top:28px}
    .rw-label{background:rgba(255,255,255,.92);border:0;box-shadow:0 2px 8px rgba(15,23,42,.25);font-weight:700;color:#1e3a8a}
    .rw-label::before{display:none}
    @media(max-width:720px){#peta{height:340px}}
  </style>
@endpush

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Peta Wilayah</span>
      <h1>Peta &amp; Daftar RW</h1>
      <p>Pilih RW untuk melihat garis batas wilayah dan informasinya.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <h2 class="reveal">Daftar RW</h2>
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

      <div id="peta" role="region" aria-label="Peta batas wilayah RW"></div>
      <p class="note2" id="infoPeta">Pilih salah satu RW di atas untuk menampilkan garis batas wilayahnya di peta.</p>

      <div class="detail" id="det" style="display:none"></div>
    </div>
  </section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  (() => {
    const wadah = document.getElementById('peta');
    const info = document.getElementById('infoPeta');
    if (!wadah) return;

    if (!window.L) {
      wadah.innerHTML = '<p class="note2" style="padding:24px">Peta tidak dapat dimuat. Periksa koneksi internet Anda.</p>';
      return;
    }

    // Batas wilayah per RW: { "1": { label: "01", titik: [[lat, lng], ...] | null }, ... }
    const data = @json($rw->mapWithKeys(fn ($i) => [$i['nomor'] => ['label' => $i['label'], 'titik' => $i['batas']]]));
    const warna = ['#1d4ed8', '#dc2626', '#16a34a', '#d97706', '#7c3aed', '#0891b2', '#db2777', '#65a30d', '#ea580c', '#475569'];
    const pusat = [-6.9024, 107.5744]; // sekitar Kelurahan Sukaraja, Cicendo

    const peta = L.map(wadah, { scrollWheelZoom: false }).setView(pusat, 15);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(peta);

    let garis = null; // garis RW yang sedang tampil

    function tampilkan(nomor) {
      if (garis) { garis.remove(); garis = null; }

      const d = data[nomor];
      if (!d) return;

      if (!d.titik || d.titik.length < 3) {
        info.textContent = 'Garis batas wilayah RW ' + d.label + ' belum digambar oleh admin.';
        return;
      }

      const w = warna[(nomor - 1) % warna.length];
      garis = L.polygon(d.titik, { color: w, weight: 4, fillColor: w, fillOpacity: 0.22 }).addTo(peta);
      garis.bindTooltip('RW ' + d.label, { permanent: true, direction: 'center', className: 'rw-label' });
      peta.flyToBounds(garis.getBounds(), { padding: [30, 30], duration: 0.8 });
      info.textContent = 'Garis batas wilayah RW ' + d.label + '.';
    }

    document.querySelectorAll('.rw').forEach((kartu) => {
      kartu.addEventListener('click', () => {
        tampilkan(kartu.dataset.i);

        // Bila peta belum terlihat di layar, gulir ke peta.
        const r = wadah.getBoundingClientRect();
        if (r.top < 70 || r.bottom > window.innerHeight) {
          wadah.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      });
    });
  })();
</script>
@endpush