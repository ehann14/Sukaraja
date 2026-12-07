/*
 * JavaScript umum website publik (pengganti Layout.js dan skrip bersama di Index.html):
 * menu mobile, bayangan header saat scroll, reveal, count-up, dan bar animasi.
 *
 * Markup yang dipakai (sama seperti konsep):
 *   angka   : <b data-target="1250">0</b>
 *   bar     : <div class="bar"><div class="row"><b>..</b><span>0%</span></div>
 *             <div class="track"><div class="fill" data-value="85"></div></div></div>
 *   reveal  : tambahkan class "reveal" (opsional "left" / "right")
 */

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

/* ----- Menu mobile ----- */
function menuMobile() {
    const tombol = $('#menuBtn');
    const menu = $('#nav');
    if (!tombol || !menu) return;

    tombol.addEventListener('click', () => {
        const terbuka = menu.classList.toggle('open');
        tombol.setAttribute('aria-expanded', String(terbuka));
    });
}

/* ----- Bayangan header saat di-scroll ----- */
function headerScroll() {
    const header = $('header');
    if (!header) return;

    const periksa = () => header.classList.toggle('scrolled', window.scrollY > 10);
    periksa();
    window.addEventListener('scroll', periksa, { passive: true });
}

/* ----- Animasi angka ----- */
function countUp(el) {
    if (el.dataset.selesai) return;
    el.dataset.selesai = '1';

    const target = Number(el.dataset.target) || 0;
    const langkah = Math.max(1, Math.ceil(target / 60));
    let n = 0;

    const timer = setInterval(() => {
        n = Math.min(target, n + langkah);
        el.textContent = n.toLocaleString('id-ID');
        if (n >= target) clearInterval(timer);
    }, 25);
}

/* ----- Animasi bar ----- */
function fillBar(el) {
    if (el.dataset.selesai) return;
    el.dataset.selesai = '1';

    const nilai = Number(el.dataset.value) || 0;
    const teks = el.closest('.bar')?.querySelector('.row span');
    el.style.width = `${nilai}%`;

    let n = 0;
    const timer = setInterval(() => {
        n = Math.min(nilai, n + 2);
        if (teks) teks.textContent = `${n}%`;
        if (n >= nilai) clearInterval(timer);
    }, 25);
}

/* ----- Pengamat reveal (satu untuk semua halaman) ----- */
function pengamat() {
    if (window._io) return window._io;

    window._io = new IntersectionObserver((daftar) => {
        daftar.forEach((entri) => {
            if (!entri.isIntersecting) return;

            const el = entri.target;
            el.classList.add('in');
            if (el.matches('[data-target]')) countUp(el);
            if (el.matches('.fill')) fillBar(el);
            $$('[data-target]', el).forEach(countUp);
            $$('.fill', el).forEach(fillBar);
            window._io.unobserve(el);
        });
    }, { threshold: 0.12 });

    return window._io;
}

/* Dipanggil ulang oleh halaman yang menambah elemen .reveal secara dinamis. */
window.initReveal = () => {
    const io = pengamat();
    $$('.reveal:not(.seen)').forEach((el, i) => {
        el.classList.add('seen');
        el.style.setProperty('--d', `${(i % 6) * 0.08}s`);
        io.observe(el);
    });
};

/* Reveal otomatis khusus Beranda (menandai bagian-bagian halaman dengan .reveal). */
function revealBeranda() {
    const io = pengamat();
    const tandai = (selector, kelas = '') => $$(selector).forEach((el, i) => {
        el.classList.add('reveal');
        if (kelas) el.classList.add(kelas);
        el.style.setProperty('--d', `${(i % 6) * 0.1}s`);
    });

    tandai('section:not(.hero) .eyebrow, section:not(.hero) h2, section:not(.hero) .sub, .stats .box, .center');
    tandai('.card');
    tandai('.bar');
    tandai('.f-grid > div');
    $('.perf-wrap > div:first-child')?.classList.add('reveal', 'left');
    $('.cek form')?.classList.add('reveal');

    $$('.reveal').forEach((el) => {
        el.classList.add('seen');
        io.observe(el);
    });
}

/* ----- Popup pengumuman (Beranda) ----- */
function popupBeranda() {
    const popup = $('#popup');
    if (!popup) return;

    setTimeout(() => popup.classList.add('show'), 600);
    $('#closePopup')?.addEventListener('click', () => popup.classList.remove('show'));
    popup.addEventListener('click', (e) => {
        if (e.target === popup) popup.classList.remove('show');
    });
}

/* ----- Form Cek Pengajuan (tampilan saja, aktif di Milestone 9) ----- */
function formCekPengajuan() {
    const form = $('#cekForm');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const hasil = $('#hasil');
        hasil.style.display = 'block';
        hasil.textContent = `Nomor ${$('#nomor').value.trim()} belum terhubung ke database. Fitur ini aktif di Milestone 9.`;
    });
}

/* ----- Peta RW: klik kartu RW menampilkan detailnya ----- */
function petaRw() {
    const kartu = $$('.rw');
    const panel = $('#det');
    if (!kartu.length || !panel) return;

    kartu.forEach((el) => el.addEventListener('click', () => {
        kartu.forEach((x) => x.classList.remove('on'));
        el.classList.add('on');

        panel.innerHTML = el.querySelector('template')?.innerHTML ?? '';
        panel.style.display = 'block';
        panel.style.animation = 'none';
        panel.offsetHeight; // paksa reflow supaya animasi diulang
        panel.style.animation = 'fadeUp .5s both';
    }));
}

/* ----- Pelayanan: cari otomatis setelah berhenti mengetik ----- */
function pencarianLayanan() {
    const input = $('#q');
    const form = input?.closest('form');
    if (!input || !form) return;

    let timer;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => form.requestSubmit(), 450);
    });

    // Setelah halaman dimuat ulang oleh pencarian, kembalikan fokus ke kolom cari.
    if (new URLSearchParams(window.location.search).has('q')) {
        input.focus();
        input.setSelectionRange(input.value.length, input.value.length);
    }
}

/* ----- Sorot kartu sesuai #hash di URL (mis. /pelayanan#ktp-pemula) ----- */
function sorotKartu() {
    const id = decodeURIComponent(window.location.hash.slice(1));
    const kartu = id ? document.getElementById(id) : null;
    if (!kartu) return;

    kartu.classList.add('in', 'hl');
    setTimeout(() => kartu.scrollIntoView({ behavior: 'smooth', block: 'center' }), 300);
}

function siap(fn) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fn);
    } else {
        fn();
    }
}

siap(() => {
    menuMobile();
    headerScroll();
    if (document.body.dataset.halaman === 'beranda') {
        revealBeranda();
        popupBeranda();
        formCekPengajuan();
    }
    window.initReveal();
    petaRw();
    pencarianLayanan();
    sorotKartu();
});