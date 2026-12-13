@php
  $v = fn ($key, $default = '') => old($key, $penyewaan?->{$key} ?? $default);
@endphp

<h2>1. Data Pemesan &amp; Tanggal Sewa</h2>
<table>
  <tr>
    <td>Nama Pemesan</td>
    <td><input type="text" name="penyewa" value="{{ $v('penyewa') }}" required></td>
  </tr>
  <tr>
    <td>No. HP / WhatsApp</td>
    <td><input type="tel" name="hp" value="{{ $v('hp') }}" required></td>
  </tr>
  <tr>
    <td>Tanggal Sewa</td>
    <td><input type="date" name="tanggal_sewa" value="{{ $v('tanggal_sewa') }}" required></td>
  </tr>
  <tr>
    <td>Durasi Sewa (Jam)</td>
    <td><input type="number" name="durasi" value="{{ $v('durasi', 1) }}" min="1" required></td>
  </tr>
</table>

<h2>2. Pilih Jumlah Perlengkapan</h2>
<table>
  <tr>
    <th>Nama Perlengkapan</th>
    <th>Tarif Sewa</th>
    <th>Jumlah</th>
  </tr>
  <tr>
    <td>Raket Badminton</td>
    <td>Rp15.000 / jam</td>
    <td><input type="number" name="raket" value="{{ $v('raket', 0) }}" min="0"></td>
  </tr>
  <tr>
    <td>Shuttlecock Satuan</td>
    <td>Rp5.000 / butir</td>
    <td><input type="number" name="cock_satuan" value="{{ $v('cock_satuan', 0) }}" min="0"></td>
  </tr>
  <tr>
    <td>Shuttlecock (Slop)</td>
    <td>Rp60.000 / slop</td>
    <td><input type="number" name="cock_slop" value="{{ $v('cock_slop', 0) }}" min="0"></td>
  </tr>
  <tr>
    <td>Rompi Latihan (Set)</td>
    <td>Rp10.000 / jam</td>
    <td><input type="number" name="rompi" value="{{ $v('rompi', 0) }}" min="0"></td>
  </tr>
  <tr>
    <td>Bola / Perlengkapan Lain</td>
    <td>Rp10.000 / jam</td>
    <td><input type="number" name="bola" value="{{ $v('bola', 0) }}" min="0"></td>
  </tr>
</table>