<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Terlalu Banyak Permintaan | Kelurahan Sukaraja</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#f1f5f9;color:#0f172a;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
.kotak{width:100%;max-width:440px;background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:36px 30px;text-align:center}
.kotak img{height:52px;margin-bottom:18px}
h1{font-size:1.35rem;margin:0 0 10px}
p{margin:0 0 8px;color:#475569;line-height:1.55;font-size:.95rem}
.kode{display:inline-block;margin-top:14px;font-size:.78rem;color:#94a3b8}
a.btn{display:inline-block;margin-top:18px;padding:10px 20px;border-radius:10px;background:#1d4ed8;color:#fff;font-weight:700;font-size:.9rem;text-decoration:none}
</style>
</head>
<body>
<main class="kotak">
  <img src="{{ asset('images/logo.png') }}" alt="Kelurahan Sukaraja">
  <h1>Terlalu banyak permintaan</h1>
  <p>Anda mengakses website ini terlalu sering dalam waktu singkat.</p>
  @php
    $tunggu = (int) (($exception->getHeaders()['Retry-After'] ?? 0));
  @endphp
  <p>
    @if ($tunggu > 0)
      Silakan coba lagi sekitar {{ $tunggu >= 60 ? ceil($tunggu / 60).' menit' : $tunggu.' detik' }} lagi.
    @else
      Silakan coba lagi beberapa saat lagi.
    @endif
  </p>
  <a href="{{ url('/') }}" class="btn">Kembali ke beranda</a>
  <div class="kode">Kode 429</div>
</main>
</body>
</html>