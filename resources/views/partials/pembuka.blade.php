{{-- Animasi pembuka saat pertama kali masuk website (sekali per sesi tab). --}}
<div id="pembuka" class="pembuka" aria-hidden="true">
  <div class="pembuka-butir"><i style="left:8%;width:6px;height:6px;animation-delay:0s;animation-duration:3.2s"></i><i style="left:18%;width:10px;height:10px;animation-delay:0.6s;animation-duration:3.6s"></i><i style="left:29%;width:5px;height:5px;animation-delay:0.2s;animation-duration:2.8s"></i><i style="left:41%;width:8px;height:8px;animation-delay:1.1s;animation-duration:3.4s"></i><i style="left:55%;width:6px;height:6px;animation-delay:0.4s;animation-duration:3s"></i><i style="left:66%;width:11px;height:11px;animation-delay:0.9s;animation-duration:3.8s"></i><i style="left:78%;width:5px;height:5px;animation-delay:0.1s;animation-duration:2.6s"></i><i style="left:87%;width:9px;height:9px;animation-delay:0.7s;animation-duration:3.3s"></i><i style="left:94%;width:6px;height:6px;animation-delay:1.3s;animation-duration:3s"></i></div>
  <div class="pembuka-kartu">
    <img src="{{ asset('images/logo.png') }}" alt="">
  </div>
  <p class="pembuka-sapa"><b><span style="--i:0">W</span><span style="--i:1">i</span><span style="--i:2">l</span><span style="--i:3">u</span><span style="--i:4">j</span><span style="--i:5">e</span><span style="--i:6">n</span><span style="--i:7">g</span></b> <b><span style="--i:8">S</span><span style="--i:9">u</span><span style="--i:10">m</span><span style="--i:11">p</span><span style="--i:12">i</span><span style="--i:13">n</span><span style="--i:14">g</span></b></p>
  <p class="pembuka-judul">Portal Pelayanan Digital</p>
  <div class="pembuka-garis"><span></span></div>
  <svg class="ombak o1" viewBox="0 0 2400 120" preserveAspectRatio="none"><path d="M0 60Q150 0 300 60T600 60T900 60T1200 60T1500 60T1800 60T2100 60T2400 60V120H0Z"/></svg>
  <svg class="ombak o2" viewBox="0 0 2400 120" preserveAspectRatio="none"><path d="M0 60Q150 0 300 60T600 60T900 60T1200 60T1500 60T1800 60T2100 60T2400 60V120H0Z"/></svg>
  <svg class="ombak ekor" viewBox="0 0 2400 120" preserveAspectRatio="none"><path d="M0 60Q150 0 300 60T600 60T900 60T1200 60T1500 60T1800 60T2100 60T2400 60V120H0Z"/></svg>
</div>

<style>
.pembuka{position:fixed;inset:0;z-index:100000;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:20px;padding:24px;text-align:center;background:linear-gradient(160deg,#1d4ed8,#1e3a8a);animation:pembuka-naik .9s cubic-bezier(.76,0,.24,1) 2.6s forwards}
.pembuka-kartu{background:#fff;border-radius:18px;padding:18px 28px;box-shadow:0 18px 45px rgba(15,23,42,.35);animation:pembuka-muncul .7s cubic-bezier(.2,.9,.3,1.3) .15s both}
.pembuka-kartu img{display:block;width:min(230px,60vw);height:auto}
.pembuka-judul{margin:0;color:#fff;font:600 17px/1.4 system-ui,sans-serif;animation:pembuka-teks .6s ease 1.3s both}
.pembuka-garis{width:min(200px,55vw);height:4px;border-radius:4px;overflow:hidden;background:rgba(255,255,255,.22)}
.pembuka-garis span{display:block;height:100%;background:#f59e0b;transform-origin:left;animation:pembuka-isi 1.7s ease-in-out .7s both}
.pembuka-kartu,.pembuka-sapa,.pembuka-judul,.pembuka-garis{position:relative;z-index:1}
.pembuka-sapa{margin:6px 0 -10px;color:#fff;font:800 clamp(28px,8vw,48px)/1.2 system-ui,sans-serif;display:flex;flex-wrap:wrap;justify-content:center;column-gap:.3em}
.pembuka-sapa b,.pembuka-sapa span{display:inline-block;font-weight:800}
.pembuka-sapa span{animation:pembuka-teks .5s cubic-bezier(.2,.9,.3,1.5) calc(.55s + var(--i) * .05s) both}
.pembuka .ombak{position:absolute;left:0;bottom:0;width:200%;height:clamp(70px,16vh,140px);stroke:none;animation:pembuka-ombak 5s linear infinite}
.pembuka .o1{fill:rgba(96,165,250,.28)}
.pembuka .o2{fill:rgba(56,189,248,.22);height:clamp(50px,11vh,100px);animation-duration:3.2s;animation-direction:reverse}
.pembuka .ekor{fill:#1e3a8a;bottom:auto;top:100%;height:80px;scale:1 -1;margin-top:-1px}
@keyframes pembuka-ombak{to{transform:translateX(-50%)}}
.pembuka-kartu{overflow:hidden}
.pembuka-kartu::after{content:"";position:absolute;top:0;bottom:0;left:-60%;width:40%;background:linear-gradient(90deg,transparent,rgba(125,211,252,.6),transparent);transform:skewX(-20deg);animation:pembuka-kilau .9s ease-in-out 1s both}
@keyframes pembuka-kilau{to{left:130%}}
.pembuka-butir{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.pembuka-butir i{position:absolute;bottom:8%;border-radius:50%;background:#fde68a;box-shadow:0 0 12px 3px rgba(253,230,138,.6);opacity:0;animation:pembuka-melayang 3s ease-out both}
@keyframes pembuka-melayang{20%{opacity:.9}to{opacity:0;transform:translateY(-70vh)}}
@keyframes pembuka-muncul{from{opacity:0;transform:scale(.7)}to{opacity:1;transform:scale(1)}}
@keyframes pembuka-teks{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
@keyframes pembuka-isi{from{transform:scaleX(0)}to{transform:scaleX(1)}}
@keyframes pembuka-naik{to{transform:translateY(calc(-100% - 80px));visibility:hidden}}
@media (prefers-reduced-motion:reduce){
  .pembuka{animation:pembuka-pudar .3s ease 1s forwards}
  .pembuka-butir{display:none}
  .pembuka-kartu::after,.pembuka-kartu,.pembuka-sapa span,.pembuka-judul,.pembuka-garis span,.pembuka .ombak{animation:none}
}
@keyframes pembuka-pudar{to{opacity:0;visibility:hidden}}
</style>

<script>
(() => {
  const layar = document.getElementById('pembuka');

  // Sudah pernah tampil di sesi ini: langsung hapus, tanpa berkedip.
  try {
    if (sessionStorage.getItem('sukaraja.pembuka')) { layar.remove(); return; }
    sessionStorage.setItem('sukaraja.pembuka', '1');
  } catch (e) {}

  layar.addEventListener('animationend', (e) => { if (e.target === layar) layar.remove(); });
  // Klik atau sentuh untuk melewati animasi.
  layar.addEventListener('click', () => layar.remove());
})();
</script>