@extends('admin.layouts.admin')

@section('title', 'Ganti Password')

@push('head')
<style>
.syarat{list-style:none;margin:10px 0 0;padding:0;display:grid;gap:6px;font-size:.83rem;color:var(--mut)}
.syarat li::before{content:"\25CB";display:inline-block;width:20px;color:#94a3b8}
.syarat li.ok{color:#14622f}
.syarat li.ok::before{content:"\2713";color:#1f9d55;font-weight:700}
.pw-wrap{display:flex;gap:8px}
.pw-wrap input{flex:1;min-width:0}
</style>
@endpush

@section('content')
  <div class="head">
    <div>
      <h1>Ganti Password</h1>
      <p class="muted">Akun: <b>{{ auth()->user()->username }}</b></p>
    </div>
  </div>

  <div class="card form-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.akun.password.update') }}" id="formPassword" data-min="{{ $minPanjang }}" data-username="{{ auth()->user()->username }}">
      @csrf
      @method('PUT')

      <div class="field">
        <label for="password_lama">Password lama</label>
        <input type="password" id="password_lama" name="password_lama" autocomplete="current-password" required>
        @error('password_lama')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="password">Password baru</label>
        <div class="pw-wrap">
          <input type="password" id="password" name="password" autocomplete="new-password" minlength="{{ $minPanjang }}" required>
          <button type="button" class="btn sec" id="lihatPassword" aria-pressed="false">Lihat</button>
        </div>
        @error('password')<div class="error">{{ $message }}</div>@enderror

        <ul class="syarat" id="syarat" aria-live="polite">
          <li data-aturan="panjang">Minimal {{ $minPanjang }} karakter</li>
          <li data-aturan="huruf">Huruf besar dan huruf kecil</li>
          <li data-aturan="angka">Mengandung angka</li>
          <li data-aturan="simbol">Mengandung simbol (! @ # $ % &amp; dst.)</li>
          <li data-aturan="username">Tidak mengandung username</li>
        </ul>
      </div>

      <div class="field">
        <label for="password_confirmation">Ulangi password baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
        <div class="error" id="tidakSama" hidden>Konfirmasi belum sama dengan password baru.</div>
      </div>

      <p class="hint" style="margin-bottom:18px">Setelah password diganti, perangkat atau browser lain yang sedang masuk dengan akun ini akan otomatis keluar.</p>

      <div class="form-act">
        <button type="submit" class="btn">Simpan password</button>
        <a href="{{ route('admin.dashboard') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>

  <script src="{{ asset('js/ganti-password.js') }}"></script>
@endsection