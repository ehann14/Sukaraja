const b = document.body;
const KUNCI = 'sukaraja.sidebar';
const tombolMenu = document.getElementById('menu');
const desktop = () => window.innerWidth > 820;

// Sidebar: di desktop ditampilkan / disembunyikan penuh (pilihan diingat),
// di HP dibuka sebagai panel geser.
const catatAria = () => {
  const terbuka = desktop() ? !b.classList.contains('tutup') : b.classList.contains('open');
  tombolMenu?.setAttribute('aria-expanded', String(terbuka));
};

// Pulihkan pilihan terakhir tanpa animasi supaya tidak berkedip saat pindah halaman.
try {
  if (desktop() && localStorage.getItem(KUNCI) === 'tutup') {
    b.classList.add('tanpa-anim', 'tutup');
    requestAnimationFrame(() => requestAnimationFrame(() => b.classList.remove('tanpa-anim')));
  }
} catch (e) {}
catatAria();

tombolMenu?.addEventListener('click', () => {
  if (desktop()) {
    const tertutup = b.classList.toggle('tutup');
    try { localStorage.setItem(KUNCI, tertutup ? 'tutup' : 'buka'); } catch (e) {}
  } else {
    b.classList.toggle('open');
  }
  catatAria();
});

document.querySelector('.main')?.addEventListener('click', (e) => {
  if (!e.target.closest('#menu')) {
    b.classList.remove('open');
    catatAria();
  }
});
window.addEventListener('resize', catatAria);

// Grup menu sidebar bisa dilipat (klik judul grup). Pilihan diingat per grup.
// Grup yang berisi halaman yang sedang dibuka selalu terbuka.
const KUNCI_GRUP = 'sukaraja.menu.lipat';
let terlipat = [];
try { terlipat = JSON.parse(localStorage.getItem(KUNCI_GRUP) || '[]'); } catch (e) {}

const aturGrup = (grup, lipat) => {
  grup.classList.toggle('lipat', lipat);
  grup.querySelector('.grp')?.setAttribute('aria-expanded', String(!lipat));
};

document.querySelectorAll('.side .grup').forEach((grup) => {
  const aktif = grup.dataset.aktif === '1';
  aturGrup(grup, !aktif && terlipat.includes(grup.dataset.grup));

  grup.querySelector('.grp')?.addEventListener('click', () => {
    const lipat = !grup.classList.contains('lipat');
    aturGrup(grup, lipat);

    terlipat = terlipat.filter((k) => k !== grup.dataset.grup);
    if (lipat) terlipat.push(grup.dataset.grup);
    try { localStorage.setItem(KUNCI_GRUP, JSON.stringify(terlipat)); } catch (e) {}
  });
});

// Pencarian di halaman daftar
document.querySelectorAll('[data-filter]').forEach((input) => {
  input.addEventListener('input', () => {
    const q = input.value.toLowerCase();
    document.querySelectorAll(input.dataset.filter).forEach((el) => {
      el.hidden = !el.textContent.toLowerCase().includes(q);
    });
  });
});

// Popup konfirmasi hapus
const dlg = document.getElementById('confirm');
let target = null;
document.querySelectorAll('form[data-confirm]').forEach((form) => {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    target = form;
    dlg.querySelector('p').textContent = form.dataset.confirm;
    dlg.returnValue = '';
    dlg.showModal();
  });
});
dlg?.addEventListener('close', () => {
  if (dlg.returnValue === 'ya') target.submit();
});

// Pratinjau foto
document.querySelectorAll('.fotoedit input[type=file]').forEach((input) => {
  input.addEventListener('change', () => {
    if (!input.files[0]) return;
    const img = document.createElement('img');
    img.className = 'foto lg';
    img.alt = 'Pratinjau foto';
    img.src = URL.createObjectURL(input.files[0]);
    input.closest('.fotoedit').querySelector('.foto').replaceWith(img);
  });
});