{{-- Bagan struktur organisasi kelurahan (dipakai di Beranda dan Tentang). --}}
@php
  $lurah = $perangkat->get(1, collect());
  $sekretaris = $perangkat->get(2, collect());
  $kasi = $perangkat->get(3, collect())->values();
  $staf = $perangkat->get(4, collect())->values();
  $bendahara = $perangkat->get(5, collect());
  $jumlahKolom = max($kasi->count(), $staf->count());
@endphp

@if ($perangkat->isEmpty())
  <p class="sub">Struktur organisasi belum diisi.</p>
@else
  <div class="bagan">
    @if ($lurah->isNotEmpty())
      <div class="bagan-baris">
        <div></div>
        <div class="bagan-tengah">
          @foreach ($lurah as $p)
            @include('pages.partials.kartu-perangkat', ['p' => $p])
          @endforeach
        </div>
        <div></div>
      </div>
    @endif

    @if ($sekretaris->isNotEmpty() || $bendahara->isNotEmpty())
      <div class="bagan-baris">
        <div></div>
        <div class="bagan-tengah">
          @foreach ($sekretaris as $p)
            @include('pages.partials.kartu-perangkat', ['p' => $p])
          @endforeach
        </div>
        <div class="bagan-samping">
          @foreach ($bendahara as $p)
            @include('pages.partials.kartu-perangkat', ['p' => $p])
          @endforeach
        </div>
      </div>
    @endif

    @if ($jumlahKolom > 0)
      <div class="bagan-seksi" style="--kolom: {{ $jumlahKolom }}">
        @for ($i = 0; $i < $jumlahKolom; $i++)
          <div class="bagan-kolom">
            @if ($kasi->has($i))
              @include('pages.partials.kartu-perangkat', ['p' => $kasi[$i]])
            @endif
            @if ($staf->has($i))
              <div class="bagan-staf">
                @include('pages.partials.kartu-perangkat', ['p' => $staf[$i]])
              </div>
            @endif
          </div>
        @endfor
      </div>
    @endif
  </div>
@endif