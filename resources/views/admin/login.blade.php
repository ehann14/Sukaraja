<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Login Admin | Kelurahan Sukaraja</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:linear-gradient(135deg,#0f3d6e,#1d6fb8);color:#0f172a}
.box{width:100%;max-width:400px;background:#fff;border-radius:16px;padding:36px 32px;box-shadow:0 20px 50px rgba(0,0,0,.25)}
.logo{width:52px;height:52px;border-radius:14px;background:#0f3d6e;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 14px}
h1{text-align:center;font-size:1.3rem}
.sub{text-align:center;color:#64748b;font-size:.9rem;margin:4px 0 24px}
label{display:block;font-weight:600;font-size:.9rem;margin-bottom:6px}
input[type=text],input[type=password]{width:100%;padding:11px 12px;border:1px solid #cbd5e1;border-radius:8px;font:inherit}
input:focus{outline:2px solid #93c5fd;border-color:#3b82f6}
.field{margin-bottom:16px}
.chk{display:flex;align-items:center;gap:8px;font-size:.88rem;margin-bottom:20px}
.chk input{width:auto}
.chk label{margin:0;font-weight:400}
button{width:100%;border:0;cursor:pointer;font:inherit;font-weight:600;padding:12px;border-radius:8px;background:#0f3d6e;color:#fff}
button:hover{background:#0c3159}
.error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;font-size:.88rem;margin-bottom:16px}
</style>
</head>
<body>
<div class="box">
  <div class="logo">K</div>
  <h1>Login Admin</h1>
  <p class="sub">Kelurahan Sukaraja</p>

  @if ($errors->any())
    <div class="error">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('admin.login.proses') }}">
    @csrf
    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <div class="chk">
      <input type="checkbox" id="ingat" name="ingat" value="1">
      <label for="ingat">Ingat saya</label>
    </div>
    <button type="submit">Masuk</button>
  </form>
</div>
</body>
</html>