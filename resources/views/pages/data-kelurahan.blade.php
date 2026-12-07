@extends('layouts.app')

@section('title', 'Data Kelurahan')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Data Kelurahan</span>
      <h1>Statistik &amp; Data Wilayah</h1>
      <p>Ringkasan data kependudukan Kelurahan Sukaraja per RW.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="grid four" id="sum">
        @foreach ($ringkasan as $item)
          <div class="card reveal stat"><b data-target="{{ $item['nilai'] }}">0</b><span>{{ $item['label'] }}</span></div>
        @endforeach
      </div>

      <h2 style="margin:48px 0 20px" class="reveal">Penduduk per RW</h2>
      <div class="tbl reveal">
        <table>
          <thead>
            <tr><th>RW</th><th>Laki-laki</th><th>Perempuan</th><th>Jumlah KK</th><th>Total</th></tr>
          </thead>
          <tbody id="rows">
            @foreach ($rw as $baris)
              <tr>
                <td>RW {{ $baris['label'] }}</td>
                <td>{{ number_format($baris['laki_laki'], 0, ',', '.') }}</td>
                <td>{{ number_format($baris['perempuan'], 0, ',', '.') }}</td>
                <td>{{ number_format($baris['kk'], 0, ',', '.') }}</td>
                <td>{{ number_format($baris['total'], 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot id="foot">
            <tr>
              <td>Total</td>
              <td>{{ number_format($jumlah['laki_laki'], 0, ',', '.') }}</td>
              <td>{{ number_format($jumlah['perempuan'], 0, ',', '.') }}</td>
              <td>{{ number_format($jumlah['kk'], 0, ',', '.') }}</td>
              <td>{{ number_format($jumlah['total'], 0, ',', '.') }}</td>
            </tr>
          </tfoot>
        </table>
      </div>

      <h2 style="margin:48px 0 20px" class="reveal">Komposisi Penduduk</h2>
      <div id="bars" style="max-width:640px">
        @foreach ($komposisi as $item)
          <div class="bar reveal"><div class="row"><b>{{ $item['label'] }}</b><span>0%</span></div><div class="track"><div class="fill" data-value="{{ $item['persen'] }}"></div></div></div>
        @endforeach
      </div>

      <p class="note2">Semua angka masih 0. Data per RW akan diisi lewat panel admin, dan total dihitung otomatis.</p>
    </div>
  </section>
@endsection