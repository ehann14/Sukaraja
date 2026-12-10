@php
    /* Pertanyaan umum (FAQ). Dikelola dari admin, menu "FAQ". Disembunyikan bila belum ada yang aktif. */
    $faqs = \App\Models\Faq::semuaAktif();

    $skemaFaq = $faqs->isEmpty() ? null : [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->pertanyaan,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => implode(' ', $f->paragraf())],
        ])->values()->all(),
    ];
@endphp

@if ($faqs->isNotEmpty())
@push('head')
<style>
.faq{background:var(--bg)}
.faq-list{max-width:820px;margin:28px auto 0;display:grid;gap:12px}
.faq-cari{display:block;width:100%;max-width:820px;margin:24px auto 0;padding:12px 18px;border:1px solid var(--border);border-radius:999px;font:inherit;background:#fff}
.faq-cari:focus{outline:3px solid rgba(59,130,246,.35);border-color:var(--primary)}
.faq-item{background:#fff;border:1px solid var(--border);border-radius:14px;transition:border-color .2s,box-shadow .2s}
.faq-item[open]{border-color:var(--primary);box-shadow:0 8px 20px rgba(15,23,42,.06)}
.faq-item summary{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px 20px;cursor:pointer;font-weight:600;list-style:none}
.faq-item summary::-webkit-details-marker{display:none}
.faq-item summary::after{content:"+";flex:none;width:28px;height:28px;border-radius:50%;display:grid;place-items:center;background:#eff6ff;color:var(--primary);font-size:1.2rem;line-height:1;transition:transform .2s}
.faq-item[open] summary::after{content:"\2212";background:var(--primary);color:#fff}
.faq-item summary:focus-visible{outline:3px solid rgba(59,130,246,.45);outline-offset:2px;border-radius:14px}
.faq-jawab{padding:0 20px 18px;color:var(--muted);font-size:.95rem;line-height:1.65}
.faq-jawab p+p{margin-top:10px}
.faq-kosong{max-width:820px;margin:20px auto 0;text-align:center;color:var(--muted)}
@media print{.faq-cari{display:none}.faq-item{break-inside:avoid}}
</style>
<script type="application/ld+json">{!! json_encode($skemaFaq, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

<section class="faq" id="faq" aria-labelledby="faqJudul">
  <div class="container">
    <div style="text-align:center">
      <span class="eyebrow">Pertanyaan Umum</span>
      <h2 id="faqJudul">Sering ditanyakan warga</h2>
      <p class="sub" style="margin-inline:auto">Jawaban singkat untuk pertanyaan yang paling sering masuk ke loket dan WhatsApp kelurahan.</p>
    </div>

    @if ($faqs->count() > 6)
      <input type="search" class="faq-cari" id="faqCari" placeholder="Cari pertanyaan" aria-label="Cari pertanyaan">
    @endif

    <div class="faq-list" id="faqList">
      @foreach ($faqs as $faq)
        <details class="faq-item" data-teks="{{ \Illuminate\Support\Str::lower($faq->pertanyaan.' '.$faq->jawaban) }}">
          <summary>{{ $faq->pertanyaan }}</summary>
          <div class="faq-jawab">
            @foreach ($faq->paragraf() as $paragraf)
              <p>{{ $paragraf }}</p>
            @endforeach
          </div>
        </details>
      @endforeach
    </div>
    <p class="faq-kosong" id="faqKosong" hidden>Tidak ada pertanyaan yang cocok. Coba kata kunci lain atau hubungi kami lewat WhatsApp.</p>
  </div>
</section>

@push('scripts')
<script>
(() => {
  const cari = document.getElementById('faqCari');
  if (!cari) return;
  const item = [...document.querySelectorAll('#faqList .faq-item')];
  const kosong = document.getElementById('faqKosong');
  cari.addEventListener('input', () => {
    const kata = cari.value.trim().toLowerCase();
    let ada = 0;
    item.forEach((el) => {
      const cocok = !kata || el.dataset.teks.includes(kata);
      el.hidden = !cocok;
      if (cocok) ada++;
    });
    kosong.hidden = ada !== 0;
  });
})();
</script>
@endpush
@endif