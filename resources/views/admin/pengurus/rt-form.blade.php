@extends('admin.layouts.admin')

@section('title', $item->exists ? 'Edit Data RT' : 'Tambah Data RT')

@section('content')
  <div class="head">
    <h1>{{ $item->exists ? 'Edit Data RT '.sprintf('%02d', $item->nomor) : 'Tambah Data RT' }}</h1>
    <a href="{{ route('admin.pengurus.index') }}" class="btn sec">← Kembali</a>
  </div>

  <div class="card form-card">
    <form method="POST" action="{{ $item->exists ? route('admin.pengurus.rt.update', $item) : route('admin.pengurus.rt.store') }}" enctype="multipart/form-data">
      @csrf
      @if ($item->exists)
        @method('PUT')
      @endif

      <div class="grid2">
        <div class="field">
          <label for="rw_id">RW</label>
          <select id="rw_id" name="rw_id" required>
            <option value="">— Pilih RW —</option>
            @foreach ($daftarRw as $rw)
              <option value="{{ $rw->id }}" @selected((int) old('rw_id', $item->rw_id) === (int) $rw->id)>RW {{ sprintf('%02d', $rw->nomor) }}</option>
            @endforeach
          </select>
          @error('rw_id')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="nomor">Nomor RT</label>
          <input type="number" id="nomor" name="nomor" value="{{ old('nomor', $item->nomor) }}" min="1" max="99" required>
          @error('nomor')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>

      @include('admin.pengurus.partials-pribadi', ['item' => $item])

      <div class="form-act">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('admin.pengurus.index') }}" class="btn sec">Batal</a>
      </div>
    </form>
  </div>
@endsection
