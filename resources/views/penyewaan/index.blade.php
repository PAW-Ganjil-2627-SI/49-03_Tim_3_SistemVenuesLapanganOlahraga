@extends('layouts.app')
@section('title', 'Data Penyewaan')

@section('content')
  <a href="{{ route('alat.index') }}" class="btn">&larr; Daftar Alat</a>
  @if (! $isViewer)
    <a href="{{ route('sewa.create') }}" class="btn">+ Sewa Baru</a>
  @endif

  <h1>Data Penyewaan Perlengkapan</h1>

  @if (session('pesan'))
    <div class="pesan">{{ session('pesan') }}</div>
  @endif

  @if ($errors->any())
    <div class="error">
      <ul>
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if ($baru)
    <div class="hasil">
      <h2>Booking Berhasil Disimpan</h2>
      <p>
        Nama: <b>{{ $baru->penyewa }}</b><br>
        No. HP: {{ $baru->hp }}<br>
        Tanggal Sewa: {{ $baru->tanggal_sewa }}<br>
        Durasi: {{ $baru->durasi }} jam
      </p>
      <table>
        <tr><th>Perlengkapan</th><th>Jumlah</th><th>Subtotal</th></tr>
        @foreach ($baru->rincian() as $r)
          @if ($r['jumlah'] > 0)
            <tr>
              <td>{{ $r['label'] }}</td>
              <td>{{ $r['jumlah'] }}</td>
              <td>Rp{{ number_format($r['jumlah'] * $r['harga'], 0, ',', '.') }}</td>
            </tr>
          @endif
        @endforeach
      </table>
      <p><b>Total Biaya: Rp{{ number_format($baru->total_biaya, 0, ',', '.') }}</b></p>
    </div>
  @endif

  @if ($edit)
    <h2>Edit Data Penyewaan</h2>
    <form action="{{ route('booking.update', $edit) }}" method="POST">
      @csrf
      @method('PUT')
      @include('penyewaan.fields', ['penyewaan' => $edit])
      <input type="submit" value="Update Data">
      <a href="{{ route('booking.index') }}" class="btn">Batal</a>
    </form>
  @endif

  @if ($konfirmasi)
    <div class="hasil">
      <h2>Konfirmasi Hapus</h2>
      <p>
        Yakin ingin menghapus data penyewaan atas nama
        <b>{{ $konfirmasi->penyewa }}</b>
        (tanggal {{ $konfirmasi->tanggal_sewa }},
        total Rp{{ number_format($konfirmasi->total_biaya, 0, ',', '.') }})?
      </p>
      <form action="{{ route('booking.destroy', $konfirmasi) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn">Ya, Hapus</button>
      </form>
      <a href="{{ route('booking.index') }}" class="btn">Batal</a>
    </div>
  @endif

  <h2>Daftar Penyewaan</h2>
  <table>
    <tr>
      <th>No</th><th>Nama</th><th>No. HP</th><th>Tanggal</th><th>Durasi (jam)</th>
      <th>Raket</th><th>Cock Satuan</th><th>Cock Slop</th><th>Rompi</th><th>Bola/Lain</th>
      <th>Total Biaya</th>
      @if ($isAdmin)
        <th>Aksi</th>
      @endif
    </tr>
    @foreach ($daftar as $row)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->penyewa }}</td>
        <td>{{ $row->hp }}</td>
        <td>{{ $row->tanggal_sewa }}</td>
        <td>{{ $row->durasi }}</td>
        <td>{{ $row->raket }}</td>
        <td>{{ $row->cock_satuan }}</td>
        <td>{{ $row->cock_slop }}</td>
        <td>{{ $row->rompi }}</td>
        <td>{{ $row->bola }}</td>
        <td>Rp{{ number_format($row->total_biaya, 0, ',', '.') }}</td>
        @if ($isAdmin)
        <td>
          <a class="aksi" href="{{ route('booking.index', ['edit' => $row->id]) }}">Edit</a> |
          <a class="aksi" href="{{ route('booking.index', ['konfirmasi_hapus' => $row->id]) }}">Hapus</a>
        </td>
        @endif
      </tr>
    @endforeach
  </table>
@endsection