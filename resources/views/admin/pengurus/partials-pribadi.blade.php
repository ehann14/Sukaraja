{{-- Field bersama untuk Ketua RW dan Ketua RT: nama, kontak, foto. --}}
<div class="grid2">
  <div class="field">
    <label for="nama_ketua">Nama Ketua</label>
    <input type="text" id="nama_ketua" name="nama_ketua" value="{{ old('nama_ketua', $item->nama_ketua) }}" maxlength="100">
    @error('nama_ketua')<div class="error">{{ $message }}</div>@enderror
  </div>
  <div class="field">
    <label for="kontak">Kontak (No. HP / WhatsApp)</label>
    <input type="text" id="kontak" name="kontak" value="{{ old('kontak', $item->kontak) }}" maxlength="20" placeholder="08xxxxxxxxxx">
    @error('kontak')<div class="error">{{ $message }}</div>@enderror
  </div>
</div>

<div class="field">
  <label for="foto">Foto</label>
  <div class="fotoedit">
    @if ($item->foto_url)
      <img class="foto lg" src="{{ $item->foto_url }}" alt="Foto saat ini">
    @else
      <span class="foto lg ph">Foto</span>
    @endif
    <div>
      <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
      <div class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB. Foto wajah dengan rasio persegi paling bagus. Pratinjau muncul setelah file dipilih.</div>
      @if ($item->foto_url)
        <label class="chk"><input type="checkbox" name="hapus_foto" value="1" @checked(old('hapus_foto'))> Hapus foto saat ini</label>
      @endif
      @error('foto')<div class="error">{{ $message }}</div>@enderror
    </div>
  </div>
</div>
