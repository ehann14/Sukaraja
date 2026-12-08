@extends('layouts.app')

@section('title', 'Data Kelurahan')

@push('head')
<style>
.peng-rw{margin-bottom:32px}
.peng-rw>h3{font-size:1.15rem;margin-bottom:14px;color:var(--primary-dark)}
.peng-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:16px}
.orang{display:flex;flex-direction:column;align-items:center;text-align:center;gap:6px}
.orang.utama{border-color:var(--primary);background:#eff6ff}
.orang .foto{width:96px;height:96px;border-radius:50%;object-fit:cover;background:#e2e8f0;display:grid;place-items:center;font-weight:700;color:var(--muted);font-size:1.4rem}
.orang .jabatan{font-size:.78rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--primary)}
.orang .nama{font-weight:700}
.orang .nama.kosong,.orang .kontak.kosong{color:var(--muted);font-weight:400;font-size:.9rem}
.orang .kontak{font-size:.9rem;color:var(--muted)}
.orang a.kontak:hover{color:var(--primary)}
.rekap-rw h3{margin-bottom:10px;color:var(--primary-dark)}
.facts li.panjang{flex-direction:column;gap:4px}
.grid.three{grid-template-columns:repeat(3,1fr);margin-top:0}
@media(max-width:900px){.grid.three{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Data Kelurahan</span>
      <h1>Statistik &amp; Data Wilayah</h1>
      <p>Rekap Data Kependudukan Kelurahan Sukaraja{{ $periode ? ' · Periode: '.$periode : '' }}</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="grid four" id="sum">
        @foreach ($ringkasan as $item)
          <div class="card reveal stat"><b data-target="{{ $item['nilai'] }}">0</b><span>{{ $item['label'] }}</span></div>
        @endforeach
      </div>

      <h2 style="margin:48px 0 20px" class="reveal">Rekap per RW</h2>
      <div class="grid two" id="rows" style="margin-top:0">
        @forelse ($rw as $baris)
          <div class="card reveal rekap-rw">
            <h3>RW {{ $baris['label'] }}</h3>
            <ul class="facts">
              <li><span>Jumlah RT</span>{{ $baris['jumlah_rt'] }}</li>
              <li><span>Jumlah KK</span>{{ $baris['kk'] }}</li>
              <li><span>Jumlah penduduk</span>{{ $baris['penduduk'] }}</li>
              <li class="panjang"><span>Agama</span>{{ $baris['agama'] }}</li>
              <li><span>Penduduk tidak tetap</span>{{ $baris['tidak_tetap'] }}</li>
            </ul>
          </div>
        @empty
          <p class="sub">Data RW belum tersedia.</p>
        @endforelse
      </div>

      <h2 style="margin:48px 0 20px" class="reveal">Total Keseluruhan</h2>
      <div class="grid three rekap-total">
        <div class="card reveal">
          <h3>Total Keseluruhan</h3>
          <ul class="facts">
            <li><span>Jumlah RT</span>{{ $total['rt'] }}</li>
            <li><span>Jumlah RW</span>{{ $total['rw'] }}</li>
            <li><span>Jumlah KK</span>{{ $total['kk'] }}</li>
            @if ($total['wni'] !== null)
              <li><span>WNI</span>{{ $total['wni'] }}</li>
              <li><span>WNA</span>{{ $total['wna'] }}</li>
            @endif
            <li><span>Jumlah penduduk</span>{{ $total['penduduk'] }} jiwa</li>
            <li><span>Laki-laki</span>{{ $total['laki_laki'] }}</li>
            <li><span>Perempuan</span>{{ $total['perempuan'] }}</li>
          </ul>
        </div>
        <div class="card reveal">
          <h3>Jumlah Menurut Agama</h3>
          <ul class="facts">
            @foreach ($total['agama'] as $agama)
              <li><span>{{ $agama['label'] }}</span>{{ $agama['nilai'] }}</li>
            @endforeach
            <li><span><b>Total</b></span><b>{{ $total['agama_total'] }}</b></li>
          </ul>
        </div>
        <div class="card reveal">
          <h3>Penduduk Tidak Tetap</h3>
          <ul class="facts">
            <li><span>Laki-laki</span>{{ $total['tidak_tetap_laki_laki'] }}</li>
            <li><span>Perempuan</span>{{ $total['tidak_tetap_perempuan'] }}</li>
            <li><span><b>Total</b></span><b>{{ $total['tidak_tetap'] }}</b></li>
          </ul>
        </div>
      </div>

      @if ($sumber)
        <p class="sub" style="margin-top:16px">Sumber: {{ $sumber }}</p>
      @endif

      <h2 style="margin:48px 0 20px" class="reveal">Komposisi Penduduk</h2>
      <div id="bars" style="max-width:640px">
        @foreach ($komposisi as $item)
          <div class="bar reveal"><div class="row"><b>{{ $item['label'] }}</b><span>0%</span></div><div class="track"><div class="fill" data-value="{{ $item['persen'] }}"></div></div></div>
        @endforeach
      </div>

      <h2 style="margin:48px 0 20px" class="reveal">Pengurus RW &amp; RT</h2>
      @forelse ($pengurus as $item)
        <div class="peng-rw reveal">
          <h3>RW {{ sprintf('%02d', $item->nomor) }}</h3>
          <div class="peng-grid">
            @include('pages.partials.kartu-pengurus', ['jabatan' => 'Ketua RW '.sprintf('%02d', $item->nomor), 'orang' => $item, 'inisial' => sprintf('%02d', $item->nomor), 'utama' => true])
            @foreach ($item->rts as $rt)
              @include('pages.partials.kartu-pengurus', ['jabatan' => 'Ketua RT '.sprintf('%02d', $rt->nomor), 'orang' => $rt, 'inisial' => sprintf('%02d', $rt->nomor), 'utama' => false])
            @endforeach
          </div>
        </div>
      @empty
        <p class="sub">Data pengurus belum tersedia.</p>
      @endforelse

    </div>
  </section>
@endsection