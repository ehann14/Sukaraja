// Pengecekan syarat password secara langsung + tombol lihat/sembunyikan.
// Aturan sebenarnya tetap diperiksa di server (AkunController).
(function () {
  var form = document.getElementById('formPassword');
  if (!form) return;

  var baru = document.getElementById('password');
  var ulang = document.getElementById('password_confirmation');
  var pesanBeda = document.getElementById('tidakSama');
  var tombol = document.getElementById('lihatPassword');
  var min = parseInt(form.getAttribute('data-min'), 10) || 12;
  var username = (form.getAttribute('data-username') || '').toLowerCase();

  var cek = {
    panjang: function (s) { return s.length >= min; },
    huruf: function (s) { return /[a-z]/.test(s) && /[A-Z]/.test(s); },
    angka: function (s) { return /\d/.test(s); },
    simbol: function (s) { return /[^A-Za-z0-9]/.test(s); },
    username: function (s) {
      return s.length > 0 && !(username.length >= 3 && s.toLowerCase().indexOf(username) !== -1);
    }
  };

  function perbarui() {
    var s = baru.value;
    var semua = true;

    Object.keys(cek).forEach(function (nama) {
      var li = document.querySelector('#syarat [data-aturan="' + nama + '"]');
      var ok = cek[nama](s);
      if (li) li.classList.toggle('ok', ok);
      if (!ok) semua = false;
    });

    var beda = ulang.value.length > 0 && ulang.value !== s;
    pesanBeda.hidden = !beda;

    return semua && !beda && ulang.value === s;
  }

  baru.addEventListener('input', perbarui);
  ulang.addEventListener('input', perbarui);

  tombol.addEventListener('click', function () {
    var tampil = baru.type === 'password';
    baru.type = tampil ? 'text' : 'password';
    ulang.type = tampil ? 'text' : 'password';
    tombol.textContent = tampil ? 'Sembunyikan' : 'Lihat';
    tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
  });

  form.addEventListener('submit', function (e) {
    if (!perbarui()) e.preventDefault();
  });

  perbarui();
})();