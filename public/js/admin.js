const b = document.body;

// Sidebar: buka di HP, lipat di desktop
document.getElementById('menu')?.addEventListener('click', () => {
  b.classList.toggle(window.innerWidth <= 820 ? 'open' : 'mini');
});
document.querySelector('.main')?.addEventListener('click', (e) => {
  if (!e.target.closest('#menu')) b.classList.remove('open');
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
