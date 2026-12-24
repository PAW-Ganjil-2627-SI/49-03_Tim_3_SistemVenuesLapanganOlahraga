@extends('layouts.app')
@section('title', 'Pesan Lapangan')

@section('content')
  <header class="page-header">
    <p class="eyebrow">Pemesanan Lapangan</p>
    <h1>Pesan Lapangan</h1>
    <p>
      {{ $lapangan->nama_lapangan }} ({{ $lapangan->id_lapangan }}) &mdash;
      Rp{{ number_format($lapangan->tarif, 0, ',', '.') }} / jam
    </p>
  </header>

  @if ($errors->any())
    <div class="message error" role="alert">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <section class="panel">
    <form method="POST" action="{{ route('pesanan.store', $lapangan->id_lapangan) }}">
      @csrf

      <label for="nama_penyewa">Nama Penyewa</label>
      <input id="nama_penyewa" type="text" name="nama_penyewa"
             value="{{ old('nama_penyewa', auth()->user()->name) }}" required>

      <label for="no_hp">No. HP</label>
      <input id="no_hp" type="text" name="no_hp"
             value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" required>

      <label for="tanggal">Tanggal</label>
      <input id="tanggal" type="date" name="tanggal"
             value="{{ old('tanggal') }}" min="{{ date('Y-m-d') }}" required>

      <label for="jam_mulai">Jam Mulai</label>
      <input id="jam_mulai" type="time" name="jam_mulai"
             value="{{ old('jam_mulai') }}" required>

      <label for="durasi">Durasi (jam)</label>
      <input id="durasi" type="number" name="durasi"
             value="{{ old('durasi', 1) }}" min="1" max="8" required>

      <div class="btn-group form-actions">
        <button type="submit" class="button primary">Pesan Sekarang</button>
        <a href="{{ route('lapangan.index') }}" class="button secondary">Kembali</a>
      </div>
    </form>
  </section>
@endsection