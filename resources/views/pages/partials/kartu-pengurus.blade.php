{{-- Kartu satu pengurus (Ketua RW / RT): foto, nama, kontak. --}}
@php
    $nomorWa = preg_replace('/\D/', '', (string) $orang->kontak);
@endphp
<div class="card orang {{ $utama ? 'utama' : '' }}">
  @if ($orang->foto_url)
    <img class="foto" src="{{ $orang->foto_url }}" alt="Foto {{ $jabatan }}" loading="lazy">
  @else
    <span class="foto" aria-hidden="true">{{ $inisial }}</span>
  @endif
  <span class="jabatan">{{ $jabatan }}</span>
  @if ($orang->nama_ketua)
    <span class="nama">{{ $orang->nama_ketua }}</span>
  @else
    <span class="nama kosong">Belum diisi</span>
  @endif
  @if ($orang->kontak)
    <a class="kontak" href="tel:{{ $nomorWa }}">{{ $orang->kontak }}</a>
  @else
    <span class="kontak kosong">Kontak belum diisi</span>
  @endif
</div>