@php
    /*
     * Jam layanan, alamat, dan peta lokasi kantor.
     * Data diatur di config/kelurahan.php (alamat, koordinat, jam_layanan) atau lewat .env.
     */
    $kel = config('kelurahan');
    $jam = $kel['jam_layanan'] ?? [];

    $adaKoordinat = is_numeric($kel['lat'] ?? null) && is_numeric($kel['lng'] ?? null);
    $tujuan = $adaKoordinat ? $kel['lat'].','.$kel['lng'] : ($kel['maps_query'] ?? $kel['nama']);

    $petaEmbed = 'https://www.google.com/maps?q='.rawurlencode($tujuan).'&z=17&hl=id&output=embed';
    $urlPetunjuk = 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($tujuan);
    $urlPeta = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($tujuan);

    // Nomor telepon hanya ditampilkan bila sudah diisi (bukan placeholder "xxxx").
    $teleponKantor = ! empty($kel['telepon_kantor']) && ! str_contains(strtolower($kel['telepon_kantor']), 'x') ? $kel['telepon_kantor'] : null;
@endphp

@push('head')
<style>
.lok{background:var(--bg)}
.lok-grid{display:grid;grid-template-columns:1fr 1.25fr;gap:24px;margin-top:28px;align-items:stretch}
.lok-info{gap:18px}
.lok-info h3{font-size:1.05rem;margin:0 0 8px}
.lok-alamat{color:var(--text);font-size:.97rem;line-height:1.55}
.lok-kontak{color:var(--muted);font-size:.92rem;margin-top:6px}
.lok-kontak a{color:var(--primary);font-weight:600}
.lok-status{display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;font-size:.85rem;font-weight:600;background:#f1f5f9;color:var(--muted);margin-bottom:12px}
.lok-status::before{content:"";width:8px;height:8px;border-radius:50%;background:currentColor}
.lok-status[hidden]{display:none}
.lok-status.buka{background:#dcfce7;color:#15803d}
.lok-status.tutup{background:#fee2e2;color:#b91c1c}
.lok-jam{list-style:none;margin:0;padding:0}
.lok-jam li{display:flex;justify-content:space-between;gap:12px;padding:10px 12px;border-bottom:1px solid var(--border);font-size:.93rem;border-radius:8px}
.lok-jam li:last-child{border-bottom:0}
.lok-jam li span:first-child{color:var(--muted)}
.lok-jam li b{text-align:right}
.lok-jam li small{display:block;font-weight:400;color:var(--muted);font-size:.78rem}
.lok-jam li.libur b{color:var(--muted);font-weight:500}
.lok-jam li.hari-ini{background:#eff6ff;border-color:transparent}
.lok-jam li.hari-ini span:first-child{color:var(--primary);font-weight:600}
.lok-aksi{display:flex;gap:10px;flex-wrap:wrap}
.lok-aksi .btn-outline-biru{border-color:var(--primary);color:var(--primary);background:#fff}
.lok-aksi .btn-outline-biru:hover{background:#eff6ff}
.lok-peta{border-radius:16px;overflow:hidden;border:1px solid var(--border);min-height:380px;background:#e2e8f0}
.lok-peta iframe{display:block;width:100%;height:100%;min-height:380px;border:0}
@media(max-width:900px){.lok-grid{grid-template-columns:1fr}.lok-peta,.lok-peta iframe{min-height:320px}}
</style>
@endpush

<section class="lok" id="lokasi" aria-labelledby="lokJudul">
  <div class="container">
    <span class="eyebrow">Jam &amp; Lokasi</span>
    <h2 id="lokJudul">Kunjungi Kantor Kelurahan Sukaraja.</h2>
    <p class="sub">Cek jam layanan sebelum datang, lalu buka petunjuk arah langsung dari ponsel Anda.</p>

    <div class="lok-grid">
      <div class="card lok-info">
        <div>
          <h3>Alamat</h3>
          <p class="lok-alamat">{{ $kel['alamat'] }}</p>
          @if ($teleponKantor)
            <p class="lok-kontak">Telepon kantor: <a href="tel:{{ preg_replace('/[^\d+]/', '', $teleponKantor) }}">{{ $teleponKantor }}</a></p>
          @endif
        </div>

        @if (count($jam) > 0)
          <div>
            <h3>Jam Layanan</h3>
            <span class="lok-status" id="lokStatus" role="status" aria-live="polite" hidden></span>
            <ul class="lok-jam" id="lokJam">
              @foreach ($jam as $baris)
                <li data-hari="{{ implode(',', $baris['hari']) }}" data-buka="{{ $baris['buka'] }}" data-tutup="{{ $baris['tutup'] }}" @class(['libur' => ! $baris['buka']])>
                  <span>{{ $baris['label'] }}</span>
                  @if ($baris['buka'])
                    <b>{{ str_replace(':', '.', $baris['buka']) }} – {{ str_replace(':', '.', $baris['tutup']) }} WIB
                      @if (! empty($baris['istirahat']))
                        <small>Istirahat {{ str_replace(':', '.', $baris['istirahat']) }}</small>
                      @endif
                    </b>
                  @else
                    <b>Tutup</b>
                  @endif
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="lok-aksi">
          <a href="{{ $urlPetunjuk }}" class="btn btn-primary" target="_blank" rel="noopener">Petunjuk arah</a>
          <a href="{{ $urlPeta }}" class="btn btn-outline-biru" target="_blank" rel="noopener">Buka di Google Maps</a>
        </div>
      </div>

      <div class="lok-peta">
        <iframe src="{{ $petaEmbed }}" title="Peta lokasi {{ $kel['nama'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

@push('scripts')
<script>
(() => {
  const daftar = document.querySelectorAll('#lokJam li');
  const status = document.getElementById('lokStatus');
  if (!daftar.length || !status) return;

  // Waktu sekarang menurut WIB, apa pun zona waktu perangkat.
  const wib = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
  const hari = wib.getDay();
  const menit = wib.getHours() * 60 + wib.getMinutes();
  const ke = (jam) => { const [h, m] = jam.split(':').map(Number); return h * 60 + m; };

  let buka = false;
  daftar.forEach((li) => {
    if (!li.dataset.hari.split(',').map(Number).includes(hari)) return;
    li.classList.add('hari-ini');
    if (li.dataset.buka && li.dataset.tutup) {
      buka = menit >= ke(li.dataset.buka) && menit < ke(li.dataset.tutup);
    }
  });

  status.hidden = false;
  status.classList.add(buka ? 'buka' : 'tutup');
  status.textContent = buka ? 'Sedang buka' : 'Sedang tutup';
})();
</script>
@endpush