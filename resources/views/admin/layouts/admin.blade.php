<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title') | Admin Kelurahan Sukaraja</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:#f1f5f9;color:#0f172a;line-height:1.5}
a{color:inherit;text-decoration:none}
.topbar{background:#0f3d6e;color:#fff}
.topbar .in{max-width:1100px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;gap:24px;flex-wrap:wrap}
.topbar .brand{font-weight:700;font-size:1.05rem}
.topbar nav{display:flex;gap:6px;flex:1;flex-wrap:wrap}
.topbar nav a{padding:8px 14px;border-radius:8px;font-size:.92rem;opacity:.85}
.topbar nav a:hover,.topbar nav a.on{background:rgba(255,255,255,.16);opacity:1}
.topbar .right{display:flex;gap:10px;align-items:center;font-size:.9rem}
.topbar .right a{opacity:.85}
.topbar .right a:hover{opacity:1}
.wrap{max-width:1100px;margin:0 auto;padding:28px 20px 60px}
.head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px;flex-wrap:wrap}
h1{font-size:1.5rem}
.card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:24px}
.btn{display:inline-block;border:0;cursor:pointer;font:inherit;font-size:.9rem;font-weight:600;padding:9px 16px;border-radius:8px;background:#0f3d6e;color:#fff}
.btn:hover{background:#0c3159}
.btn.sec{background:#e2e8f0;color:#0f172a}
.btn.sec:hover{background:#cbd5e1}
.btn.red{background:#dc2626}
.btn.red:hover{background:#b91c1c}
.btn.sm{padding:6px 12px;font-size:.82rem}
.btn.out{background:transparent;border:1px solid rgba(255,255,255,.5)}
.alert{padding:12px 16px;border-radius:8px;margin-bottom:18px;font-size:.92rem}
.alert.ok{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
.alert.err{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.tbl{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.92rem}
th,td{padding:12px 14px;text-align:left;border-bottom:1px solid #e2e8f0;vertical-align:top}
th{background:#f8fafc;font-size:.8rem;text-transform:uppercase;letter-spacing:.04em;color:#475569}
tfoot td{font-weight:700;background:#f8fafc}
td.num,th.num{text-align:right}
.act{display:flex;gap:6px;flex-wrap:nowrap;align-items:center}
.act form{display:inline}
.muted{color:#64748b;font-size:.85rem}
.badge{display:inline-block;padding:2px 10px;border-radius:999px;background:#e0f2fe;color:#075985;font-size:.78rem;font-weight:600}
label{display:block;font-weight:600;font-size:.9rem;margin-bottom:6px}
input[type=text],input[type=number],input[type=password],select,textarea{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff}
input:focus,select:focus,textarea:focus{outline:2px solid #93c5fd;border-color:#3b82f6}
textarea{min-height:130px;resize:vertical}
.field{margin-bottom:18px}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.hint{font-size:.8rem;color:#64748b;margin-top:4px}
.error{font-size:.82rem;color:#dc2626;margin-top:4px}
.form-act{display:flex;gap:10px;margin-top:8px}
.foto{width:56px;height:56px;border-radius:50%;object-fit:cover;background:#e2e8f0;flex:none}
.foto.ph{display:grid;place-items:center;color:#64748b;font-weight:700;font-size:1.1rem}
.foto.lg{width:120px;height:120px;font-size:2rem}
.rwbox{background:#fff;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:20px;overflow:hidden}
.rwbox>.top{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 20px;background:#f8fafc;border-bottom:1px solid #e2e8f0;flex-wrap:wrap}
.rwbox h2{font-size:1.1rem}
.person{display:flex;align-items:center;gap:14px;min-width:0}
.person b{display:block}
.person .muted{display:block}
.rwbox .row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid #e2e8f0;flex-wrap:wrap}
.rwbox .row:last-child{border-bottom:0}
.fotoedit{display:flex;gap:18px;align-items:center;flex-wrap:wrap}
.chk{display:flex;align-items:center;gap:8px;font-weight:400;margin-top:8px}
@media(max-width:640px){.grid2,.grid3{grid-template-columns:1fr}}
</style>
</head>
<body>
<header class="topbar">
  <div class="in">
    <span class="brand">Admin Sukaraja</span>
    <nav>
      <a href="{{ route('admin.layanan.index') }}" @class(['on' => request()->routeIs('admin.layanan.*')])>Pelayanan</a>
      <a href="{{ route('admin.data.index') }}" @class(['on' => request()->routeIs('admin.data.*')])>Data</a>
      <a href="{{ route('admin.pengurus.index') }}" @class(['on' => request()->routeIs('admin.pengurus.*')])>Pengurus RT/RW</a>
      <a href="{{ route('admin.perangkat.index') }}" @class(['on' => request()->routeIs('admin.perangkat.*')])>Struktur Organisasi</a>
    </nav>
    <div class="right">
      <a href="{{ route('beranda') }}" target="_blank" rel="noopener">Lihat Website ↗</a>
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="btn sm out">Keluar</button>
      </form>
    </div>
  </div>
</header>

<main class="wrap">
  @if (session('status'))
    <div class="alert ok">{{ session('status') }}</div>
  @endif
  @yield('content')
</main>
</body>
</html>