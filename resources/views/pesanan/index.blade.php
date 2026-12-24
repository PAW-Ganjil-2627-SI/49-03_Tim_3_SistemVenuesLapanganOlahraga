@extends('layouts.app')
@section('title', 'Daftar Pesanan')

@section('content')
  @php
    $user = auth()->user();
    $isAdmin = (bool) ($user?->is_admin || $user?->role === 'admin');
  @endphp

  <header class="page-header">
    <p class="eyebrow">{{ $isAdmin ? 'Administrasi' : 'Pemesanan Lapangan' }}</p>
    <h1>{{ $isAdmin ? 'Kelola Pesanan' : 'Pesanan Saya' }}</h1>
    <p>
      {{ $isAdmin
        ? 'Kelola status pengajuan pesanan lapangan olahraga.'
        : 'Pantau status pesanan lapangan yang sudah kamu ajukan.' }}
    </p>
  </header>

  <div class="btn-group page-actions">
    <a href="{{ route('lapangan.index') }}" class="button secondary">&larr; Kembali ke Daftar Lapangan</a>
    <a href="{{ route('alat.index') }}" class="button secondary">Perlengkapan</a>
    <a href="{{ route('instruktur.index') }}" class="button secondary">Instruktur</a>
  </div>

  @if (session('success'))
    <p class="message success">{{ session('success') }}</p>
  @endif

  <section class="records" aria-labelledby="pesanan-title">
    <div class="section-heading records-heading">
      <div>
        <p class="eyebrow">Riwayat</p>
        <h2 id="pesanan-title">{{ $isAdmin ? 'Daftar Pesanan Lapangan' : 'Riwayat Pesanan Saya' }}</h2>
      </div>
      <span class="record-count">{{ $data_pesanan->count() }} data</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            @if ($isAdmin)
              <th>Pelanggan</th>
            @endif
            <th>Lapangan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($data_pesanan as $p)
            <tr>
              <td>{{ $loop->iteration }}</td>
              @if ($isAdmin)
                <td>{{ $p->user->name ?? '-' }}</td>
              @endif
              <td>{{ $p->lapangan->nama_lapangan ?? $p->id_lapangan }}</td>
              <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
              <td>{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}</td>
              <td>Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
              <td>
                @if ($p->status === 'disetujui')
                  Pesanan disetujui
                @elseif ($p->status === 'ditolak' || $p->status === 'dibatalkan')
                  Pesanan dibatalkan
                @else
                  {{ ucfirst($p->status) }}
                @endif
              </td>
              <td class="actions">
                @if ($isAdmin)
                  @if ($p->status === 'menunggu')
                    <div class="btn-group">
                      <form method="POST" action="{{ route('pesanan.status', $p) }}" class="form-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="disetujui">
                        <button type="submit" class="button small primary">Setujui</button>
                      </form>

                      <form method="POST" action="{{ route('pesanan.status', $p) }}" class="form-inline"
                            onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">
                        <button type="submit" class="button small danger">Batalkan</button>
                      </form>
                    </div>
                  @else
                    -
                  @endif
                @elseif ($p->status === 'menunggu')
                  <form method="POST" action="{{ route('pesanan.batal', $p) }}" class="form-inline"
                        onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="button small danger">Batalkan</button>
                  </form>
                @else
                  -
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td class="empty-state" colspan="{{ $isAdmin ? 8 : 7 }}">Belum ada pesanan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection