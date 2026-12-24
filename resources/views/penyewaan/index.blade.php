@extends('layouts.app')
@section('title', 'Data Penyewaan')

@section('content')
  <header class="page-header">
    <p class="eyebrow">{{ $isAdmin ? 'Administrasi' : 'Konfirmasi Sewa' }}</p>
    <h1>{{ $isAdmin ? 'Data Penyewaan Perlengkapan' : 'Konfirmasi & Pembayaran Sewa' }}</h1>
    <p>
      {{ $isAdmin
        ? 'Daftar transaksi penyewaan perlengkapan olahraga.'
        : 'Periksa rincian booking Anda dan selesaikan konfirmasi pembayaran.' }}
    </p>
  </header>

  <div class="btn-group page-actions">
    <a href="{{ route('lapangan.index') }}" class="button secondary">Lapangan &amp; Area</a>
    <a href="{{ route('alat.index') }}" class="button secondary">Perlengkapan</a>
    <a href="{{ route('sewa.create') }}" class="button primary">+ Sewa Baru</a>
    <a href="{{ route('instruktur.index') }}" class="button secondary">Instruktur</a>
  </div>

  @if (session('pesan'))
    <p class="message success">{{ session('pesan') }}</p>
  @endif

  @if ($errors->any())
    <div class="message error" role="alert">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if ($baru)
    <section class="panel">
      <div class="section-heading">
        <h2>Booking Berhasil Disimpan</h2>
      </div>
      <p>
        Nama: <strong>{{ $baru->penyewa }}</strong><br>
        No. HP: {{ $baru->hp }}<br>
        Tanggal Sewa: {{ $baru->tanggal_sewa }}<br>
        Durasi: {{ $baru->durasi }} jam
      </p>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Perlengkapan</th><th>Jumlah</th><th>Subtotal</th></tr>
          </thead>
          <tbody>
            @foreach ($baru->rincian() as $r)
              @if ($r['jumlah'] > 0)
                <tr>
                  <td>{{ $r['label'] }}</td>
                  <td>{{ $r['jumlah'] }}</td>
                  <td>Rp{{ number_format($r['jumlah'] * $r['harga'], 0, ',', '.') }}</td>
                </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
      <p><strong>Total Biaya: Rp{{ number_format($baru->total_biaya, 0, ',', '.') }}</strong></p>

      @if (! $isAdmin)
        <p class="message success">
          Silakan lakukan pembayaran sebesar <strong>Rp{{ number_format($baru->total_biaya, 0, ',', '.') }}</strong>
          dan konfirmasikan ke admin/loket Telkom Sport Hall dengan menyebut nama <strong>{{ $baru->penyewa }}</strong>.
        </p>
      @endif
    </section>
  @elseif (! $isAdmin)
    <section class="panel">
      <div class="section-heading">
        <h2>Belum Ada Booking Aktif</h2>
      </div>
      <p>Klik <strong>+ Sewa Baru</strong> untuk membuat penyewaan perlengkapan dan melihat ringkasan konfirmasi pembayaran Anda.</p>
    </section>
  @endif

  @if ($isAdmin && $edit)
    <section class="panel">
      <h2 class="form-section-title">Edit Data Penyewaan</h2>
      <form action="{{ route('booking.update', $edit) }}" method="POST">
        @csrf
        @method('PUT')
        @include('penyewaan.fields', ['penyewaan' => $edit])
        <div class="form-actions">
          <button class="button primary" type="submit">Update Data</button>
          <a href="{{ route('booking.index') }}" class="button secondary">Batal</a>
        </div>
      </form>
    </section>
  @endif

  @if ($isAdmin && $konfirmasi)
    <section class="panel">
      <h2 class="form-section-title">Konfirmasi Hapus</h2>
      <p>
        Yakin ingin menghapus data penyewaan atas nama
        <strong>{{ $konfirmasi->penyewa }}</strong>
        (tanggal {{ $konfirmasi->tanggal_sewa }},
        total Rp{{ number_format($konfirmasi->total_biaya, 0, ',', '.') }})?
      </p>
      <div class="btn-group">
        <form action="{{ route('booking.destroy', $konfirmasi) }}" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="button danger">Ya, Hapus</button>
        </form>
        <a href="{{ route('booking.index') }}" class="button secondary">Batal</a>
      </div>
    </section>
  @endif

  @if ($isAdmin)
    <section class="records" aria-labelledby="bookings-title">
      <div class="section-heading records-heading">
        <div>
          <p class="eyebrow">Riwayat</p>
          <h2 id="bookings-title">Daftar Penyewaan</h2>
        </div>
        <span class="record-count">{{ $daftar->count() }} data</span>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>No. HP</th>
              <th>Tanggal</th>
              <th>Durasi (jam)</th>
              <th>Raket</th>
              <th>Cock Satuan</th>
              <th>Cock Slop</th>
              <th>Rompi</th>
              <th>Bola/Lain</th>
              <th>Total Biaya</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($daftar as $row)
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
                <td class="actions">
                  <a class="button small secondary" href="{{ route('booking.index', ['edit' => $row->id]) }}">Edit</a>
                  <a class="button small danger" href="{{ route('booking.index', ['konfirmasi_hapus' => $row->id]) }}">Hapus</a>
                </td>
              </tr>
            @empty
              <tr>
                <td class="empty-state" colspan="12">Belum ada data penyewaan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  @endif
@endsection