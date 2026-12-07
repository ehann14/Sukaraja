@extends('admin.layouts.admin')

@section('title', 'Edit Ketua RW '.sprintf('%02d', $item->nomor))

@section('content')
  <div class="head">
    <h1>Data Ketua RW {{ sprintf('%02d', $item->nomor) }}</h1>
    <a href="{{ route('admin.pengurus.index') }}" class="btn sec">← Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ route('admin.pengurus.rw.update', $item) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      @include('admin.pengurus.partials-pribadi', ['item' => $item])

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.pengurus.index') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>
@endsection
