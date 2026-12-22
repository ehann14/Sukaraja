<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Login Admin | Kelurahan Sukaraja</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login">

@include('partials.loading')
<aside>
  <div class="brand">
    <div class="brand-card"><img src="{{ asset('images/logo.png') }}" alt="Kelurahan Sukaraja" class="brand-full"></div>
  </div>
  <h2>Data warga rapi, pelayanan lancar.</h2>
  <p>Panel pengelolaan website kelurahan.</p>
</aside>
<section>
<div style="width:100%;max-width:360px">
  <h1>Masuk admin</h1>
  <p class="muted" style="margin-bottom:22px">Gunakan akun petugas kelurahan.</p>

  @if ($errors->any())
    <div class="error" style="margin-bottom:14px">{{ $errors->first() }}</div>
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
    <button type="submit" class="btn" style="width:100%">Masuk</button>
  </form>
</div>
</section>
</body>
</html>