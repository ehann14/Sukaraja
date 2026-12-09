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

/* ===== Pelayanan interaktif =====
 * Penyaringan, pencarian, urutan, checklist berkas, simpan favorit, salin/bagikan/cetak.
 * Semua berjalan di browser tanpa memuat ulang halaman.
 * Data kecil (favorit, centang berkas, tampilan) disimpan di localStorage.
 */
const simpan = {
    baca(kunci, awal) {
        try {
            const nilai = localStorage.getItem(kunci);
            return nilai === null ? awal : JSON.parse(nilai);
        } catch {
            return awal;
        }
    },
    tulis(kunci, nilai) {
        try {
            localStorage.setItem(kunci, JSON.stringify(nilai));
        } catch {
            /* penyimpanan penuh / diblokir: abaikan */
        }
    },
};

function toast(pesan) {
    const el = $('#toast');
    if (!el) return;
    el.textContent = pesan;
    el.classList.add('show');
    clearTimeout(toast.t);
    toast.t = setTimeout(() => el.classList.remove('show'), 2200);
}

async function salinTeks(teks) {
    try {
        await navigator.clipboard.writeText(teks);
        return true;
    } catch {
        const area = document.createElement('textarea');
        area.value = teks;
        area.style.cssText = 'position:fixed;opacity:0';
        document.body.appendChild(area);
        area.select();
        const ok = document.execCommand('copy');
        area.remove();
        return ok;
    }
}

/* Beri tanda <mark> pada kata yang dicari tanpa memakai innerHTML (aman dari XSS). */
function sorotKata(el, teks, kata) {
    el.textContent = '';
    if (!kata) {
        el.textContent = teks;
        return;
    }
    const kecil = teks.toLowerCase();
    const kataKecil = kata.toLowerCase();
    let dari = 0;
    let idx;
    while ((idx = kecil.indexOf(kataKecil, dari)) !== -1) {
        el.append(teks.slice(dari, idx));
        const mark = document.createElement('mark');
        mark.textContent = teks.slice(idx, idx + kata.length);
        el.append(mark);
        dari = idx + kata.length;
    }
    el.append(teks.slice(dari));
}

function pelayananInteraktif() {
    const daftar = $('#list');
    if (!daftar) return;

    const kartu = $$('.svc-card', daftar);
    const chip = $$('#tabs .chip');
    const inputCari = $('#q');
    const form = $('#formCari');
    const tombolHapus = $('#hapusCari');
    const selUrut = $('#urut');
    const kosong = $('#kosong');
    const tombolReset = $('#resetFilter');
    const tombolFav = $('#btnFavFilter');
    const toolbar = $('#toolbar');
    const pager = $('#pager');
    const pagerList = $('#pagerList');
    const pagerInfo = $('#pagerInfo');
    const perHalaman = Math.max(1, parseInt(daftar.dataset.perHalaman, 10) || 9);

    const KUNCI_FAV = 'sukaraja.layanan.fav';
    const KUNCI_VIEW = 'sukaraja.layanan.view';
    const kunciCek = (slug) => `sukaraja.layanan.cek.${slug}`;

    const params = new URLSearchParams(window.location.search);
    const state = {
        kat: params.get('kategori') || 'Semua',
        q: (params.get('q') || '').trim(),
        biaya: 'semua',
        urut: 'default',
        view: simpan.baca(KUNCI_VIEW, 'grid'),
        favSaja: false,
        page: Math.max(1, parseInt(params.get('hal'), 10) || 1),
        fav: new Set(simpan.baca(KUNCI_FAV, [])),
    };
    if (!chip.some((c) => c.dataset.kat === state.kat)) state.kat = 'Semua';

    /* ----- Penyaringan ----- */
    const cocokCari = (k) => !state.q || k.dataset.cari.includes(state.q.toLowerCase());
    const cocokBiaya = (k) => state.biaya === 'semua' || k.dataset.gratis === '1';
    const cocokFav = (k) => !state.favSaja || state.fav.has(k.dataset.slug);
    const cocokKat = (k) => state.kat === 'Semua' || k.dataset.kategori === state.kat;

    const cocokSemua = (k) => cocokKat(k) && cocokCari(k) && cocokBiaya(k) && cocokFav(k);
    let hasil = []; // kartu yang cocok filter, sudah terurut (semua halaman)

    /* ----- Paginasi ----- */
    function nomorHalaman(sekarang, maks) {
        const s = new Set([1, maks, sekarang - 1, sekarang, sekarang + 1]);
        if (sekarang <= 3) [2, 3, 4].forEach((n) => s.add(n));
        if (sekarang >= maks - 2) [maks - 1, maks - 2, maks - 3].forEach((n) => s.add(n));
        const a = [...s].filter((n) => n >= 1 && n <= maks).sort((x, y) => x - y);
        const out = [];
        a.forEach((n, i) => {
            if (i && n - a[i - 1] > 1) out.push('…');
            out.push(n);
        });
        return out;
    }

    function gambarPager(maks) {
        pager.hidden = maks <= 1;
        pagerList.replaceChildren(...nomorHalaman(state.page, maks).map((n) => {
            const li = document.createElement('li');
            if (n === '…') {
                li.className = 'pg-gap';
                li.textContent = '…';
                li.setAttribute('aria-hidden', 'true');
                return li;
            }
            const b = document.createElement('button');
            b.type = 'button';
            b.className = `pg-btn${n === state.page ? ' on' : ''}`;
            b.dataset.hal = n;
            b.textContent = n;
            b.setAttribute('aria-label', `Halaman ${n}`);
            if (n === state.page) b.setAttribute('aria-current', 'page');
            li.append(b);
            return li;
        }));
        $('[data-pg="prev"]', pager).disabled = state.page <= 1;
        $('[data-pg="next"]', pager).disabled = state.page >= maks;
        pagerInfo.textContent = `Halaman ${state.page} dari ${maks}`;
    }

    pager.addEventListener('click', (e) => {
        const b = e.target.closest('button');
        if (!b || b.disabled) return;
        let h = state.page;
        if (b.dataset.pg === 'prev') h--;
        else if (b.dataset.pg === 'next') h++;
        else if (b.dataset.hal) h = parseInt(b.dataset.hal, 10);
        else return;
        if (h === state.page) return;
        state.page = h;
        perbarui({ tetapHal: true });
        $('.svc-info').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    function perbarui({ animasi = true, tetapHal = false } = {}) {
        if (!tetapHal) state.page = 1;

        hasil = urutkan().filter(cocokSemua);
        const maks = Math.max(1, Math.ceil(hasil.length / perHalaman));
        state.page = Math.min(Math.max(1, state.page), maks);
        const dari = (state.page - 1) * perHalaman;
        const halaman = new Set(hasil.slice(dari, dari + perHalaman));

        let tampil = 0;

        kartu.forEach((k) => {
            const ok = halaman.has(k);
            const tadiSembunyi = k.hidden;
            k.hidden = !ok;
            if (ok) {
                tampil++;
                if (animasi && tadiSembunyi) {
                    k.style.animation = 'none';
                    k.offsetHeight; // paksa reflow agar animasi muncul ulang
                    k.style.animation = '';
                    k.style.animationDelay = `${Math.min(tampil, 9) * 0.04}s`;
                }
            }
            sorotKata($('[data-judul]', k), k.dataset.nama, ok ? state.q : '');
        });

        // Jumlah di chip dihitung dari filter lain (cari, biaya, favorit) supaya terlihat hasil per kategori.
        chip.forEach((c) => {
            const nama = c.dataset.kat;
            const n = kartu.filter((k) => (nama === 'Semua' || k.dataset.kategori === nama) && cocokCari(k) && cocokBiaya(k) && cocokFav(k)).length;
            const badge = $('[data-jumlah]', c);
            if (badge && badge.textContent !== String(n)) {
                badge.textContent = n;
                badge.classList.add('bump');
                setTimeout(() => badge.classList.remove('bump'), 220);
            }
            c.classList.toggle('on', nama === state.kat);
            c.classList.toggle('kosong', n === 0 && nama !== state.kat);
            c.setAttribute('aria-selected', String(nama === state.kat));
        });

        $('#jmlTampil').textContent = hasil.length ? `${dari + 1}–${dari + tampil}` : '0';
        $('#jmlCocok').textContent = hasil.length;
        kosong.hidden = hasil.length !== 0;
        gambarPager(maks);
        form.classList.toggle('has-value', state.q !== '');
        tombolHapus.hidden = state.q === '';

        const aktifFilter = state.kat !== 'Semua' || state.q || state.biaya !== 'semua' || state.favSaja;
        tombolReset.hidden = !aktifFilter;

        daftar.dataset.view = state.view;
        $$('[data-view]', $('#toolbar')).forEach((b) => b.classList.toggle('on', b.dataset.view === state.view));
        $$('[data-biaya]').forEach((b) => b.classList.toggle('on', b.dataset.biaya === state.biaya));
        tombolFav.setAttribute('aria-pressed', String(state.favSaja));

        tulisUrl();
    }

    function urutkan() {
        const sorter = {
            default: (a, b) => a.dataset.urutan - b.dataset.urutan,
            az: (a, b) => a.dataset.nama.localeCompare(b.dataset.nama, 'id'),
            cepat: (a, b) => a.dataset.hari - b.dataset.hari || a.dataset.urutan - b.dataset.urutan,
        }[state.urut];
        const terurut = [...kartu].sort(sorter);
        terurut.forEach((k) => daftar.insertBefore(k, kosong));
        return terurut;
    }

    function tulisUrl() {
        const p = new URLSearchParams();
        if (state.kat !== 'Semua') p.set('kategori', state.kat);
        if (state.q) p.set('q', state.q);
        if (state.page > 1) p.set('hal', state.page);
        const url = `${window.location.pathname}${p.toString() ? `?${p}` : ''}${window.location.hash}`;
        history.replaceState(null, '', url);
    }

    function resetSemua() {
        Object.assign(state, { kat: 'Semua', q: '', biaya: 'semua', favSaja: false });
        inputCari.value = '';
        perbarui();
    }

    /* ----- Pencarian: langsung saat mengetik ----- */
    form.addEventListener('submit', (e) => e.preventDefault());
    let timer;
    inputCari.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            state.q = inputCari.value.trim();
            perbarui({ animasi: false });
        }, 150);
    });
    inputCari.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && inputCari.value) {
            inputCari.value = '';
            state.q = '';
            perbarui();
        }
    });
    tombolHapus.addEventListener('click', () => {
        inputCari.value = '';
        state.q = '';
        perbarui();
        inputCari.focus();
    });
    // Tekan "/" di mana saja untuk langsung mencari.
    document.addEventListener('keydown', (e) => {
        if (modalKartu || e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
        if (/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement?.tagName)) return;
        e.preventDefault();
        inputCari.focus();
    });

    /* ----- Kategori, biaya, urutan, tampilan ----- */
    chip.forEach((c) => c.addEventListener('click', (e) => {
        e.preventDefault();
        state.kat = c.dataset.kat;
        perbarui();
    }));
    $$('[data-biaya]').forEach((b) => b.addEventListener('click', () => {
        state.biaya = b.dataset.biaya;
        perbarui();
    }));
    $$('[data-view]', toolbar).forEach((b) => b.addEventListener('click', () => {
        state.view = b.dataset.view;
        simpan.tulis(KUNCI_VIEW, state.view);
        perbarui({ animasi: false, tetapHal: true });
    }));
    selUrut.addEventListener('change', () => {
        state.urut = selUrut.value;
        perbarui({ animasi: false });
    });
    tombolFav.addEventListener('click', () => {
        state.favSaja = !state.favSaja;
        if (state.favSaja && state.fav.size === 0) toast('Belum ada layanan tersimpan. Tekan ikon bintang pada kartu.');
        perbarui();
    });
    tombolReset.addEventListener('click', resetSemua);
    $('[data-aksi="reset-semua"]', kosong).addEventListener('click', resetSemua);

    /* ----- Popup persyaratan ----- */
    kartu.forEach((k) => {
        k._detail = $('.svc-detail', k); // dipindah ke popup saat dibuka, dikembalikan saat ditutup
    });
    const modal = $('#modal');
    const panel = $('.svc-modal-panel', modal);
    const modalBody = $('#modalBody');
    let modalKartu = null;
    let pemicu = null;

    function bukaModal(k, dari = null) {
        if (modalKartu) tutupModal(false);
        modalKartu = k;
        pemicu = dari || document.activeElement;
        $('#modalJudul').textContent = k.dataset.nama;
        $('#modalMeta').textContent = k.dataset.kategori;
        $('#modalDesc').textContent = $('.desc', k).textContent;
        $('#modalTags').innerHTML = $('.svc-tags', k).innerHTML;
        modalBody.append(k._detail);
        const lebarScroll = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.overflow = 'hidden';
        if (lebarScroll > 0) document.body.style.paddingRight = `${lebarScroll}px`;
        modal.hidden = false;
        panel.scrollTop = 0;
        panel.focus({ preventScroll: true });
    }

    function tutupModal(pulihFokus = true) {
        if (!modalKartu) return;
        modalKartu.append(modalKartu._detail);
        modalKartu = null;
        modal.hidden = true;
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        if (pulihFokus && pemicu && document.contains(pemicu)) pemicu.focus({ preventScroll: true });
    }

    modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-tutup]')) tutupModal();
    });
    document.addEventListener('keydown', (e) => {
        if (!modalKartu) return;
        if (e.key === 'Escape') {
            e.preventDefault();
            tutupModal();
        } else if (e.key === 'Tab') {
            const fokus = $$('a[href], button:not([disabled]), input:not([disabled])', panel);
            if (!fokus.length) return;
            const awal = fokus[0];
            const akhir = fokus[fokus.length - 1];
            if (e.shiftKey && (document.activeElement === awal || document.activeElement === panel)) {
                e.preventDefault();
                akhir.focus();
            } else if (!e.shiftKey && document.activeElement === akhir) {
                e.preventDefault();
                awal.focus();
            }
        }
    });

    /* ----- Favorit ----- */
    const jmlFav = $('#jmlFav');
    function segarkanFav() {
        jmlFav.textContent = state.fav.size;
        kartu.forEach((k) => {
            const aktif = state.fav.has(k.dataset.slug);
            const btn = $('.svc-fav', k);
            btn.setAttribute('aria-pressed', String(aktif));
            k.classList.toggle('fav-on', aktif);
        });
    }

    /* ----- Checklist berkas ----- */
    function segarkanProgres(k) {
        const d = k._detail;
        const kotak = $$('input[data-syarat]', d);
        const selesai = kotak.filter((c) => c.checked).length;
        const total = kotak.length;
        $('[data-progres-bar]', d).style.width = `${total ? (selesai / total) * 100 : 0}%`;
        $('[data-progres-teks]', d).textContent = `${selesai} dari ${total} siap`;
        $('[data-siap]', d).hidden = !(total > 0 && selesai === total);
    }
    kartu.forEach((k) => {
        const tersimpan = simpan.baca(kunciCek(k.dataset.slug), []);
        $$('input[data-syarat]', k._detail).forEach((c) => {
            c.checked = tersimpan.includes(Number(c.dataset.syarat));
        });
        segarkanProgres(k);
    });

    const saatCentang = (e) => {
        const c = e.target.closest('input[data-syarat]');
        if (!c) return;
        const k = c.closest('.svc-card') || modalKartu;
        if (!k) return;
        const terpilih = $$('input[data-syarat]', k._detail).filter((x) => x.checked).map((x) => Number(x.dataset.syarat));
        simpan.tulis(kunciCek(k.dataset.slug), terpilih);
        segarkanProgres(k);
    };
    daftar.addEventListener('change', saatCentang);
    modal.addEventListener('change', saatCentang);

    /* ----- Aksi pada kartu (delegasi klik) ----- */
    const teksLayanan = (k) => {
        const syarat = $$('.svc-check .txt', k._detail).map((s, i) => `${i + 1}. ${s.textContent.trim()}`).join('\n');
        return `*${k.dataset.nama}*\nKategori: ${k.dataset.kategori}\nEstimasi: ${k.dataset.estimasi}\nBiaya: ${k.dataset.biaya}\n\nPersyaratan:\n${syarat}\n\nInfo lengkap: ${location.origin}${location.pathname}#${k.id}`;
    };

    const tangani = async (e) => {
        const aksi = e.target.closest('[data-aksi]');
        if (!aksi) return;
        const k = aksi.closest('.svc-card') || modalKartu;
        if (!k) return;

        switch (aksi.dataset.aksi) {
            case 'buka':
                bukaModal(k, aksi);
                break;
            case 'fav': {
                const slug = k.dataset.slug;
                const baru = !state.fav.has(slug);
                baru ? state.fav.add(slug) : state.fav.delete(slug);
                simpan.tulis(KUNCI_FAV, [...state.fav]);
                segarkanFav();
                aksi.classList.remove('pop');
                aksi.offsetHeight;
                if (baru) aksi.classList.add('pop');
                toast(baru ? 'Layanan disimpan' : 'Dihapus dari simpanan');
                if (state.favSaja) perbarui({ animasi: false, tetapHal: true });
                break;
            }
            case 'salin':
                toast((await salinTeks(teksLayanan(k).replace(/\*/g, ''))) ? 'Persyaratan disalin' : 'Gagal menyalin');
                break;
            case 'bagikan': {
                const teks = teksLayanan(k);
                if (navigator.share) {
                    try {
                        await navigator.share({ title: k.dataset.nama, text: teks });
                    } catch {
                        /* dibatalkan pengguna */
                    }
                } else {
                    window.open(`https://wa.me/?text=${encodeURIComponent(teks)}`, '_blank', 'noopener');
                }
                break;
            }
            case 'cetak':
                setTimeout(() => window.print(), 150);
                break;
            case 'reset-centang':
                $$('input[data-syarat]', k._detail).forEach((c) => (c.checked = false));
                simpan.tulis(kunciCek(k.dataset.slug), []);
                segarkanProgres(k);
                toast('Centang dikosongkan');
                break;
        }
    };
    daftar.addEventListener('click', tangani);
    modal.addEventListener('click', tangani);

    /* ----- Bayangan toolbar saat menempel di atas ----- */
    if (toolbar) {
        const cek = () => toolbar.classList.toggle('stuck', toolbar.getBoundingClientRect().top <= 70 && window.innerWidth > 700);
        window.addEventListener('scroll', cek, { passive: true });
        cek();
    }

    /* ----- Sorot kartu sesuai #hash (mis. /pelayanan#ktp-pemula) ----- */
    function sorotHash() {
        const id = decodeURIComponent(window.location.hash.slice(1));
        const k = id ? kartu.find((x) => x.id === id) : null;
        if (!k) return;
        if (!cocokSemua(k)) resetSemua();
        if (k.hidden) {
            const idx = hasil.indexOf(k);
            if (idx >= 0) {
                state.page = Math.floor(idx / perHalaman) + 1;
                perbarui({ animasi: false, tetapHal: true });
            }
        }
        k.classList.add('hl');
        setTimeout(() => k.scrollIntoView({ behavior: 'smooth', block: 'center' }), 300);
        setTimeout(() => bukaModal(k), 700);
        setTimeout(() => k.classList.remove('hl'), 3500);
    }
    window.addEventListener('hashchange', sorotHash);

    /* ----- Mulai ----- */
    inputCari.value = state.q;
    $$('.svc-stats [data-target]').forEach(countUp);
    segarkanFav();
    perbarui({ animasi: false, tetapHal: true });
    sorotHash();
}

/* ===== Beranda: slider "Layanan Utama" (bergeser ke samping) =====
 * Geser otomatis tiap beberapa detik, tombol kiri/kanan, titik penanda, seret dengan mouse,
 * swipe di HP, dan panah keyboard. Berhenti saat disorot/difokus/tab tidak aktif.
 */
function layananUtama() {
    const track = $('#luTrack');
    if (!track) return;

    const seksi = track.closest('.lu');
    const kartu = $$('.lu-card', track);
    const wadahDot = $('#luDots');
    const btnPrev = $('#luPrev');
    const btnNext = $('#luNext');
    const btnJeda = $('#luPause');
    const kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const JEDA = 4000;

    const IKON_JEDA = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>';
    const IKON_PUTAR = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>';

    let halaman = 1;
    let dijeda = kurangGerak; // pengguna yang mengurangi animasi tidak diberi geser otomatis
    let disorot = false;
    let terlihat = false;
    let seret = null;
    let tahanKlik = false;

    const kiri = (k) => k.offsetLeft - kartu[0].offsetLeft;
    const maksScroll = () => Math.max(0, track.scrollWidth - track.clientWidth);
    const langkah = () => (kartu.length > 1 ? kiri(kartu[1]) : track.clientWidth);
    const perilaku = () => (kurangGerak ? 'auto' : 'smooth');

    function hitungHalaman() {
        const tampak = Math.max(1, Math.round(track.clientWidth / Math.max(1, langkah())));
        halaman = Math.max(1, kartu.length - tampak + 1);
    }

    function aktif() {
        if (track.scrollLeft >= maksScroll() - 4) return halaman - 1;
        let terbaik = 0;
        let jarak = Infinity;
        kartu.forEach((k, i) => {
            const d = Math.abs(kiri(k) - track.scrollLeft);
            if (d < jarak) {
                jarak = d;
                terbaik = i;
            }
        });
        return Math.min(terbaik, halaman - 1);
    }

    function ke(i) {
        const idx = Math.max(0, Math.min(i, kartu.length - 1));
        track.scrollTo({ left: Math.min(kiri(kartu[idx]), maksScroll()), behavior: perilaku() });
    }

    const berikut = () => {
        const i = aktif();
        ke(i >= halaman - 1 ? 0 : i + 1);
    };
    const sebelum = () => {
        const i = aktif();
        ke(i <= 0 ? halaman - 1 : i - 1);
    };

    /* ----- Titik penanda ----- */
    function bangunDot() {
        hitungHalaman();
        wadahDot.textContent = '';
        for (let i = 0; i < halaman; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'lu-dot';
            dot.tabIndex = -1;
            dot.addEventListener('click', () => ke(i));
            wadahDot.append(dot);
        }
        segarkanDot();
    }
    function segarkanDot() {
        const i = aktif();
        $$('.lu-dot', wadahDot).forEach((d, n) => d.classList.toggle('on', n === i));
    }

    let rafScroll;
    track.addEventListener('scroll', () => {
        cancelAnimationFrame(rafScroll);
        rafScroll = requestAnimationFrame(segarkanDot);
    }, { passive: true });
    window.addEventListener('resize', bangunDot);

    /* ----- Tombol ----- */
    btnPrev?.addEventListener('click', sebelum);
    btnNext?.addEventListener('click', berikut);

    function aturJeda(nilai) {
        dijeda = nilai;
        if (!btnJeda) return;
        btnJeda.setAttribute('aria-pressed', String(dijeda));
        btnJeda.setAttribute('aria-label', dijeda ? 'Putar geser otomatis' : 'Jeda geser otomatis');
        btnJeda.innerHTML = dijeda ? IKON_PUTAR : IKON_JEDA;
    }
    btnJeda?.addEventListener('click', () => aturJeda(!dijeda));
    aturJeda(dijeda);

    track.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            berikut();
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            sebelum();
        }
    });

    /* ----- Seret dengan mouse (sentuhan sudah ditangani browser) ----- */
    track.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse' || e.button !== 0) return;
        seret = { x: e.clientX, kiri: track.scrollLeft, gerak: false };
    });
    window.addEventListener('pointermove', (e) => {
        if (!seret) return;
        const dx = e.clientX - seret.x;
        if (!seret.gerak && Math.abs(dx) > 5) {
            seret.gerak = true;
            track.classList.add('drag');
        }
        if (seret.gerak) track.scrollLeft = seret.kiri - dx;
    });
    const lepas = () => {
        if (!seret) return;
        const dipakai = seret.gerak;
        seret = null;
        if (!dipakai) return;
        tahanKlik = true; // cegah klik tak sengaja pada tautan setelah menyeret
        setTimeout(() => (tahanKlik = false), 0);
        track.classList.remove('drag');
        ke(aktif());
    };
    window.addEventListener('pointerup', lepas);
    window.addEventListener('pointercancel', lepas);
    track.addEventListener('click', (e) => {
        if (tahanKlik) e.preventDefault();
    }, true);
    track.addEventListener('dragstart', (e) => e.preventDefault());

    /* ----- Geser otomatis ----- */
    seksi.addEventListener('mouseenter', () => (disorot = true));
    seksi.addEventListener('mouseleave', () => (disorot = false));
    seksi.addEventListener('focusin', () => (disorot = true));
    seksi.addEventListener('focusout', () => (disorot = false));

    setInterval(() => {
        if (dijeda || disorot || seret || !terlihat || document.hidden) return;
        berikut();
    }, JEDA);

    /* ----- Animasi masuk dari kanan + hanya geser saat terlihat ----- */
    new IntersectionObserver((daftar) => {
        daftar.forEach((entri) => {
            terlihat = entri.isIntersecting;
            if (entri.isIntersecting) seksi.classList.add('lu-visible');
        });
    }, { threshold: 0.25 }).observe(seksi);

    bangunDot();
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
    pelayananInteraktif();
    layananUtama();
});