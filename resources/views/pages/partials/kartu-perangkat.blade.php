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
  <p>{{ $p->nama ?: 'Belum diisi' }}</p>
</article>