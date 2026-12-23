@extends('layouts.app')
@section('title', 'Rental Alat Olahraga')

@section('content')
  <h1>Telkom Sport Hall</h1>
  <p>Jl. Bojongsantos, Kab. Bandung</p>
  <hr>

  <h2>Rental Perlengkapan Olahraga</h2>
  <p>Berikut adalah daftar perlengkapan olahraga yang tersedia untuk disewa:</p>

  <table>
    <tr>
      <th>No</th>
      <th>Nama Perlengkapan</th>
      <th>Kondisi</th>
      <th>Tarif Sewa</th>
    </tr>
    <tr><td>1</td><td>Raket Badminton</td><td>Bagus / Layak Pakai</td><td>Rp15.000 / jam</td></tr>
    <tr><td>2</td><td>Shuttlecock Satuan</td><td>Baru</td><td>Rp5.000 / butir</td></tr>
    <tr><td>3</td><td>Shuttlecock</td><td>Baru (Slop)</td><td>Rp60.000 / slop</td></tr>
    <tr><td>4</td><td>Rompi Latihan (Set)</td><td>Bagus / Bersih</td><td>Rp10.000 / jam</td></tr>
    <tr><td>5</td><td>Bola / Perlengkapan Lain</td><td>Bagus</td><td>Rp10.000 / jam</td></tr>
  </table>

  <br>
  @if (! auth()->user() || auth()->user()->role !== 'viewer')
    <a href="{{ route('sewa.create') }}" class="btn">Lanjut ke Form Sewa</a>
  @endif
@endsection