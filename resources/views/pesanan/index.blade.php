<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <main class="container">
        <h1>{{ auth()->user()->is_admin ? 'Kelola Pesanan' : 'Pesanan Saya' }}</h1>
        <p><a href="{{ route('lapangan.index') }}">&larr; Kembali ke daftar lapangan</a></p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        @if(auth()->user()->is_admin)<th>Pelanggan</th>@endif
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_pesanan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        @if(auth()->user()->is_admin)<td>{{ $p->user->name }}</td>@endif
                        <td>{{ $p->lapangan->nama_lapangan ?? $p->id_lapangan }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}</td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if($p->status === 'disetujui')
                                Pesanan disetujui
                            @elseif($p->status === 'ditolak' || $p->status === 'dibatalkan')
                                Pesanan dibatalkan
                            @else
                                {{ ucfirst($p->status) }}
                            @endif
                        </td>
                        <td>
                            @if(auth()->user()->is_admin)
                                @if($p->status === 'menunggu')
                                    <form method="POST" action="{{ route('pesanan.status', $p) }}" class="form-inline" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="disetujui">
                                        <button type="submit" class="btn-primary">Setujui</button>
                                    </form>

                                    <form method="POST" action="{{ route('pesanan.status', $p) }}" class="form-inline" style="display:inline;"
                                          onsubmit="return confirm('Batalkan pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="btn-hapus">Batalkan</button>
                                    </form>
                                @else
                                    -
                                @endif
                            @elseif($p->status === 'menunggu')
                                <form method="POST" action="{{ route('pesanan.batal', $p) }}" class="form-inline"
                                      onsubmit="return confirm('Batalkan pesanan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-hapus">Batalkan</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
