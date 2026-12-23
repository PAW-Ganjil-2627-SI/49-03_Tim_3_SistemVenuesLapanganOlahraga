@extends('layouts.app')
@section('title', 'Rental Alat Olahraga')

@section('content')
  <header class="page-header">
    <p class="eyebrow">Telkom Sport Hall</p>
    <h1>Perlengkapan Olahraga</h1>
    <p>Daftar perlengkapan yang tersedia untuk disewa di Jl. Bojongsantos, Kab. Bandung.</p>
  </header>

  <section class="records" aria-labelledby="equipment-title">
    <div class="section-heading records-heading">
      <div>
        <p class="eyebrow">Rental</p>
        <h2 id="equipment-title">Daftar Perlengkapan</h2>
      </div>
      <span class="record-count">5 jenis</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Perlengkapan</th>
            <th>Kondisi</th>
            <th>Tarif Sewa</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>1</td><td>Raket Badminton</td><td>Bagus / Layak Pakai</td><td>Rp15.000 / jam</td></tr>
          <tr><td>2</td><td>Shuttlecock Satuan</td><td>Baru</td><td>Rp5.000 / butir</td></tr>
          <tr><td>3</td><td>Shuttlecock</td><td>Baru (Slop)</td><td>Rp60.000 / slop</td></tr>
          <tr><td>4</td><td>Rompi Latihan (Set)</td><td>Bagus / Bersih</td><td>Rp10.000 / jam</td></tr>
          <tr><td>5</td><td>Bola / Perlengkapan Lain</td><td>Bagus</td><td>Rp10.000 / jam</td></tr>
        </tbody>
      </table>
    </div>

    <div class="btn-group section-actions">
      <a href="{{ route('sewa.create') }}" class="button primary">Lanjut ke Form Sewa</a>
      <a href="{{ route('instruktur.index') }}" class="button secondary">Daftar Instruktur</a>
    </div>
  </section>
@endsection