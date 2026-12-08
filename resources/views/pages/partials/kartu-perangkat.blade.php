{{-- Kartu satu perangkat kelurahan: foto (atau inisial), jabatan, nama. --}}
<article class="card org-card {{ ($reveal ?? false) ? 'reveal' : '' }}">
  <div class="avatar">
    @if ($p->foto_url)
      <img src="{{ $p->foto_url }}" alt="Foto {{ $p->jabatan }}" loading="lazy">
    @else
      {{ $p->inisial }}
    @endif
  </div>
  <h3>{{ $p->jabatan }}</h3>
  @if ($p->nama)
    <p class="org-nama">{{ $p->nama }}</p>
  @else
    <p class="org-nama">Belum diisi</p>
  @endif
</article>  