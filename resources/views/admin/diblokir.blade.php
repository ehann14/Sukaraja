<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Akses Diblokir | Kelurahan Sukaraja</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login">
<aside>
  <div class="brand">
    <div class="brand-card"><img src="{{ asset('images/logo.png') }}" alt="Kelurahan Sukaraja" class="brand-full"></div>
  </div>
  <h2>Data warga rapi, pelayanan lancar.</h2>
  <p>Panel pengelolaan website kelurahan.</p>
</aside>
<section>
<div style="width:100%;max-width:360px">
  <h1>Akses diblokir</h1>
  <p class="muted" style="margin:8px 0 18px">
    Alamat IP Anda <strong>{{ $ip }}</strong> diblokir karena gagal masuk
    {{ \App\Models\BlokirIp::MAKS_GAGAL }} kali berturut-turut.
  </p>
  <div class="error">Hubungi administrator kelurahan untuk membuka blokir.</div>
  <p style="margin-top:22px"><a href="{{ route('beranda') }}" class="btn sec" style="display:block;text-align:center">Kembali ke website</a></p>
</div>
</section>
</body>
</html>