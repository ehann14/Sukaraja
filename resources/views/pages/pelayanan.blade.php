@extends('layouts.app')

@section('title', 'Pelayanan')
@section('halaman', 'pelayanan')

@section('content')
  @php
      $kel = config('kelurahan');
      $waNomor = preg_replace('/[\s+\-().]/', '', $kel['whatsapp']);

      // Paginasi: jumlah kartu per halaman (dibaca juga oleh JavaScript lewat data-per-halaman).
      $perHalaman = 9;
      $jmlCocok = $layanan->where('cocok', true)->count();
      $maksHal = max(1, (int) ceil($jmlCocok / $perHalaman));
      $halAktif = min(max(1, (int) request()->query('hal', 1)), $maksHal);
      $mulai = ($halAktif - 1) * $perHalaman;
      $urutCocok = 0;
  @endphp

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Pelayanan</span>
      <h1>Daftar Pelayanan</h1>
      <p>Persyaratan, estimasi waktu, dan biaya setiap layanan administrasi. Cari, centang berkas yang sudah siap, lalu datang ke kelurahan tanpa bolak-balik.</p>

      <div class="svc-stats" aria-label="Ringkasan layanan">
        <div><b data-target="{{ $total }}">0</b><span>Jenis layanan</span></div>
        <div><b data-target="{{ $totalKategori }}">0</b><span>Kategori</span></div>
        <div><b data-target="{{ $totalGratis }}">0</b><span>Layanan gratis</span></div>
      </div>
    </div>
  </section>

  <section class="svc-section">
    <div class="container">

      {{-- ===== Toolbar: cari, filter, urutan, tampilan ===== --}}
      <div class="svc-toolbar" id="toolbar">
        <form method="GET" action="{{ route('pelayanan') }}" role="search" class="svc-search" id="formCari">
          @if ($aktif !== 'Semua')
            <input type="hidden" name="kategori" value="{{ $aktif }}">
          @endif
          <span class="svc-search-ico" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
          <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Cari layanan, mis. KTP, nikah, domisili…" autocomplete="off" aria-label="Cari layanan">
          <kbd class="svc-kbd" aria-hidden="true">/</kbd>
          <button type="button" class="svc-clear" id="hapusCari" aria-label="Hapus pencarian" hidden>&times;</button>
        </form>

        <div class="svc-controls">
          <div class="seg" role="group" aria-label="Filter biaya">
            <button type="button" class="seg-btn on" data-biaya="semua">Semua</button>
            <button type="button" class="seg-btn" data-biaya="gratis">Gratis</button>
          </div>

          <button type="button" class="seg-btn pill" id="btnFavFilter" aria-pressed="false" title="Tampilkan layanan yang kamu simpan">Tersimpan <span class="n" id="jmlFav">0</span></button>

          <label class="svc-sort">
            <span class="sr-only">Urutkan</span>
            <select id="urut" aria-label="Urutkan layanan">
              <option value="default">Urutan awal</option>
              <option value="az">Nama A–Z</option>
              <option value="cepat">Paling cepat</option>
            </select>
          </label>

          <div class="seg" role="group" aria-label="Tampilan">
            <button type="button" class="seg-btn on" data-view="grid" aria-label="Tampilan kartu" title="Kartu">Kartu</button>
            <button type="button" class="seg-btn" data-view="list" aria-label="Tampilan daftar" title="Daftar">Daftar</button>
          </div>
        </div>
      </div>

      {{-- ===== Chip kategori ===== --}}
      <div class="tabs svc-tabs" id="tabs" role="tablist" aria-label="Kategori layanan">
        @foreach ($kategori as $kat)
          <a href="{{ route('pelayanan', array_filter(['kategori' => $kat['nama'] === 'Semua' ? null : $kat['nama'], 'q' => $q])) }}"
             data-kat="{{ $kat['nama'] }}"
             @class(['chip', 'on' => $kat['nama'] === $aktif])
             role="tab" aria-selected="{{ $kat['nama'] === $aktif ? 'true' : 'false' }}">
            <svg class="chip-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $kat['ikon'] !!}</svg>{{ $kat['nama'] }}<span class="n" data-jumlah>{{ $kat['jumlah'] }}</span>
          </a>
        @endforeach
      </div>

      {{-- ===== Info hasil ===== --}}
      <div class="svc-info">
        <p id="hasilInfo" role="status" aria-live="polite">Menampilkan <b id="jmlTampil">{{ $jmlCocok ? ($mulai + 1).'–'.min($mulai + $perHalaman, $jmlCocok) : 0 }}</b> dari <span id="jmlCocok">{{ $jmlCocok }}</span> layanan</p>
        <div class="svc-info-act">
          <button type="button" class="link-btn" id="resetFilter" hidden>Reset filter</button>
        </div>
      </div>

      {{-- ===== Daftar layanan ===== --}}
      <div class="svc-grid" id="list" data-view="grid" data-per-halaman="{{ $perHalaman }}">
        @foreach ($layanan as $i => $item)
          <article class="card svc-card"
                   id="{{ $item['slug'] }}"
                   data-slug="{{ $item['slug'] }}"
                   data-nama="{{ $item['nama'] }}"
                   data-kategori="{{ $item['kategori'] }}"
                   data-gratis="{{ $item['gratis'] ? '1' : '0' }}"
                   data-hari="{{ $item['hari'] }}"
                   data-urutan="{{ $i }}"
                   data-estimasi="{{ $item['estimasi'] }}"
                   data-biaya="{{ $item['biaya'] }}"
                   data-cari="{{ $item['cari'] }}"
                   data-jumlah-syarat="{{ count($item['persyaratan']) }}"
                   @unless ($item['cocok'] && ++$urutCocok > $mulai && $urutCocok <= $mulai + $perHalaman) hidden @endunless>

            <div class="svc-head">
              <span class="svc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['ikon'] !!}</svg></span>
              <div class="svc-title">
                <h3 data-judul>{{ $item['nama'] }}</h3>
                <p class="meta">{{ $item['kategori'] }}</p>
              </div>
              <button type="button" class="svc-fav" data-aksi="fav" aria-pressed="false" aria-label="Simpan layanan {{ $item['nama'] }}" title="Simpan layanan ini"><svg class="star" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg></button>
            </div>

            <p class="desc">{{ $item['deskripsi'] }}</p>

            <div class="svc-tags">
              <span class="tag">Estimasi {{ $item['estimasi'] }}</span>
              <span @class(['tag', 'free' => $item['gratis'], 'paid' => ! $item['gratis']])>{{ $item['biaya'] }}</span>
              <span class="tag soft">{{ count($item['persyaratan']) }} persyaratan</span>
            </div>

            <button type="button" class="svc-toggle" data-aksi="buka" aria-haspopup="dialog">
              <span data-label>Lihat persyaratan</span><i class="chev" aria-hidden="true"></i>
            </button>

            <div class="svc-detail" id="detail-{{ $item['slug'] }}">
              <div class="svc-detail-in">
                <div class="svc-progress" aria-live="polite">
                  <div class="svc-progress-row"><b>Checklist berkas</b><span data-progres-teks>0 dari {{ count($item['persyaratan']) }} siap</span></div>
                  <div class="track"><div class="svc-progress-fill" data-progres-bar></div></div>
                </div>

                <ul class="svc-check">
                  @foreach ($item['persyaratan'] as $n => $syarat)
                    <li>
                      <label>
                        <input type="checkbox" data-syarat="{{ $n }}">
                        <span class="box" aria-hidden="true"></span>
                        <span class="txt">{{ $syarat }}</span>
                      </label>
                    </li>
                  @endforeach
                </ul>

                <p class="svc-ready" data-siap hidden>Semua berkas sudah siap. Silakan datang ke kantor kelurahan untuk mengajukan.</p>

                <div class="svc-actions">
                  <button type="button" class="btn-mini" data-aksi="salin">Salin</button>
                  <button type="button" class="btn-mini" data-aksi="bagikan">Bagikan</button>
                  <button type="button" class="btn-mini" data-aksi="cetak">Cetak</button>
                  <button type="button" class="btn-mini ghost" data-aksi="reset-centang">Kosongkan centang</button>
                  <a class="btn-mini wa-btn" data-aksi="tanya" target="_blank" rel="noopener"
                     href="https://wa.me/{{ $waNomor }}?text={{ rawurlencode('Halo Kelurahan Sukaraja, saya ingin bertanya tentang layanan: '.$item['nama']) }}">Tanya via WhatsApp</a>
                </div>
              </div>
            </div>
          </article>
        @endforeach

        <div class="svc-empty" id="kosong" @if ($jmlCocok > 0) hidden @endif>
          <div class="svc-empty-ico" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M8 11h6"/></svg></div>
          <h3>Layanan tidak ditemukan</h3>
          <p>Coba kata kunci lain, atau ubah filter kategori dan biaya.</p>
          <div class="svc-empty-act">
            <button type="button" class="btn btn-primary" data-aksi="reset-semua">Tampilkan semua layanan</button>
            <a class="btn btn-ghost" href="https://wa.me/{{ $waNomor }}?text={{ rawurlencode('Halo Kelurahan Sukaraja, saya ingin bertanya layanan yang tidak ada di daftar.') }}" target="_blank" rel="noopener">Tanya petugas</a>
          </div>
        </div>
      </div>

      {{-- ===== Paginasi ===== --}}
      <div class="svc-pager" id="pager" role="navigation" aria-label="Halaman daftar layanan" @if ($maksHal <= 1) hidden @endif>
        <button type="button" class="pg-btn pg-nav" data-pg="prev" aria-label="Halaman sebelumnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Sebelumnya</span></button>
        <ol class="pg-list" id="pagerList"></ol>
        <button type="button" class="pg-btn pg-nav" data-pg="next" aria-label="Halaman berikutnya"><span>Berikutnya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
        <p class="pg-info" id="pagerInfo">Halaman {{ $halAktif }} dari {{ $maksHal }}</p>
      </div>

    </div>
  </section>

  {{-- ===== Alur pelayanan ===== --}}
  <section class="svc-flow">
    <div class="container">
      <span class="eyebrow">Alur Pelayanan</span>
      <h2>Mengurus surat jadi lebih mudah</h2>
      <p class="sub">Empat langkah singkat dari persiapan sampai dokumen selesai.</p>

      <ol class="flow">
        <li class="flow-step"><span class="flow-no">1</span><h3>Pilih layanan</h3><p>Cari layanan yang kamu butuhkan dan baca persyaratannya.</p></li>
        <li class="flow-step"><span class="flow-no">2</span><h3>Siapkan berkas</h3><p>Centang berkas yang sudah siap, pantau progresnya di setiap kartu.</p></li>
        <li class="flow-step"><span class="flow-no">3</span><h3>Ajukan ke kelurahan</h3><p>Bawa berkas ke kantor kelurahan. Petugas akan memverifikasi dokumenmu.</p></li>
        <li class="flow-step"><span class="flow-no">4</span><h3>Dokumen selesai</h3><p>Ambil dokumen sesuai estimasi waktu layanan.</p></li>
      </ol>

      <div class="svc-cta">
        <div>
          <h3>Masih bingung layanan mana yang tepat?</h3>
          <p>Tim kelurahan siap membantu lewat WhatsApp.</p>
        </div>
        <a class="btn btn-light" href="https://wa.me/{{ $waNomor }}" target="_blank" rel="noopener">Hubungi Kami</a>
      </div>
    </div>
  </section>

  @include('pages.partials.faq')

  {{-- ===== Popup persyaratan ===== --}}
  <div class="svc-modal" id="modal" hidden>
    <div class="svc-modal-bg" data-tutup></div>
    <div class="svc-modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalJudul" tabindex="-1">
      <button type="button" class="svc-modal-x" data-tutup aria-label="Tutup">&times;</button>
      <div class="svc-modal-head">
        <h3 id="modalJudul"></h3>
        <p class="meta" id="modalMeta"></p>
      </div>
      <p class="desc" id="modalDesc"></p>
      <div class="svc-tags" id="modalTags"></div>
      <div id="modalBody"></div>
    </div>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
@endsection