{{-- Loading screen saat berpindah halaman. Dipakai di layout website, admin, dan login. --}}
<div id="muat" class="muat" role="status" aria-live="polite" aria-hidden="true">
  <div class="muat-lingkar">
    <img src="{{ asset('images/favicon.png') }}" alt="">
  </div>
  <p class="muat-teks">Memuat halaman…</p>
</div>

<style>
.muat{position:fixed;inset:0;z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;background:rgba(15,23,42,.35);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);opacity:0;visibility:hidden;transition:opacity .2s ease,visibility 0s linear .2s}
.muat.tampil{opacity:1;visibility:visible;transition:opacity .2s ease}
.muat-lingkar{position:relative;width:88px;height:88px;border-radius:50%;background:#fff;box-shadow:0 10px 30px rgba(15,23,42,.25);display:grid;place-items:center}
.muat-lingkar::before{content:"";position:absolute;inset:6px;border-radius:50%;border:4px solid #e2e8f0;border-top-color:#1d4ed8}
.muat.tampil .muat-lingkar::before{animation:muat-putar .8s linear infinite}
.muat-lingkar img{width:42px;height:42px;object-fit:contain}
.muat-teks{margin:0;font:600 14px/1.4 system-ui,sans-serif;color:#fff;text-shadow:0 1px 4px rgba(15,23,42,.7)}
@keyframes muat-putar{to{transform:rotate(360deg)}}
@media (prefers-reduced-motion:reduce){.muat.tampil .muat-lingkar::before{animation-duration:2.4s}}
</style>

<script>
(() => {
  const layar = document.getElementById('muat');
  let batas;

  const sembunyi = () => {
    clearTimeout(batas);
    layar.classList.remove('tampil');
    layar.setAttribute('aria-hidden', 'true');
  };

  const tampil = () => {
    clearTimeout(batas);
    layar.classList.add('tampil');
    layar.setAttribute('aria-hidden', 'false');
    // Pengaman: jangan sampai layar tertahan kalau perpindahan halaman gagal.
    batas = setTimeout(sembunyi, 15000);
  };

  // Klik tautan. Dipasang di window supaya berjalan setelah script lain (preventDefault terbaca).
  window.addEventListener('click', (e) => {
    if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

    const a = e.target.closest('a[href]');
    if (!a || a.hasAttribute('download') || (a.target && a.target !== '_self')) return;

    const url = new URL(a.href, window.location.href);
    // Lewati tautan luar, mailto:, tel:, dan sejenisnya.
    if (url.origin !== window.location.origin) return;
    // Lewati lompatan ke bagian di halaman yang sama (#lokasi, dll.).
    if (url.pathname === window.location.pathname && url.search === window.location.search && a.href.includes('#')) return;

    tampil();
  });

  // Kirim form (login, simpan, keluar, pencarian).
  window.addEventListener('submit', (e) => {
    const form = e.target;
    const metode = e.submitter?.getAttribute('formmethod') || form.getAttribute('method') || '';
    const target = e.submitter?.getAttribute('formtarget') || form.getAttribute('target') || '';
    if (e.defaultPrevented || metode.toLowerCase() === 'dialog' || (target && target !== '_self')) return;

    tampil();
  });

  // Popup konfirmasi hapus di admin: form dikirim lewat form.submit(), tanpa event "submit".
  document.addEventListener('close', (e) => {
    if (e.target.id === 'confirm' && e.target.returnValue === 'ya') tampil();
  }, true);

  // Tombol kembali/maju browser: halaman dari cache tidak boleh tertutup loading.
  window.addEventListener('pageshow', sembunyi);
  window.addEventListener('keydown', (e) => { if (e.key === 'Escape') sembunyi(); });
})();
</script>