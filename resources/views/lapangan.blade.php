<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Lapangan Olahraga</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <main class="container">
        <div style="text-align:right; margin-bottom:10px;">
            Login sebagai <strong>{{ auth()->user()->name }}</strong>
            ({{ auth()->user()->role }})
            <a href="{{ route('pesanan.index') }}" style="margin:0 8px;">
                {{ auth()->user()->role === 'admin' ? 'Kelola Pesanan' : 'Pesanan Saya' }}
            </a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-secondary">Logout</button>
            </form>
        </div>

        <h1>Pendataan Lapangan Olahraga</h1>
        <p class="intro">Informasi terkait data semua area dan lapangan olahraga: jenis rumput/lantai, ukuran, dan status fisik.</p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(auth()->user()->role === 'admin')
        <h2>Form Tambah Lapangan</h2>
        <form method="POST" action="{{ route('lapangan.store') }}" class="form-grid">
            @csrf
            <div>
                <label>ID Lapangan</label>
                <input type="text" name="id_lapangan" value="{{ old('id_lapangan') }}" placeholder="Contoh: LF01" required>
            </div>

            <div>
                <label>Nama Lapangan</label>
                <input type="text" name="nama_lapangan" value="{{ old('nama_lapangan') }}" placeholder="Contoh: Lapangan Futsal" required>
            </div>

            <div>
                <label>Jenis Rumput / Lantai</label>
                <select name="jenis_lantai">
                    @foreach($jenis_lantai as $jenis)
                        <option value="{{ $jenis }}" {{ old('jenis_lantai') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Ukuran (Panjang x Lebar)</label>
                <input type="text" name="ukuran" value="{{ old('ukuran') }}" placeholder="Contoh: 20m x 15m" required>
            </div>

            <div>
                <label>Status Fisik</label>
                <select name="status_fisik">
                    @foreach($status_fisik as $status)
                        <option value="{{ $status }}" {{ old('status_fisik') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Tarif Sewa / Jam</label>
                <input type="number" name="tarif" value="{{ old('tarif') }}" placeholder="Contoh: 100000" min="0" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Simpan Lapangan</button>
                <button type="reset" class="btn-secondary">Reset</button>
            </div>
        </form>
        @endif

        <h2>Daftar Lapangan &amp; Area</h2>

        <form action="{{ route('lapangan.index') }}" method="GET">
            <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Masukkan kata kunci..." autocomplete="off">
            <button type="submit">Cari</button>
            @if($keyword)
                <a href="{{ route('lapangan.index') }}">Reset pencarian</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                    <th>No</th>
                        <th>ID Lapangan</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis Lantai/Rumput</th>
                        <th>Ukuran</th>
                        <th>Tarif/Jam</th>
                        <th>Status</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                        @if(auth()->user()->role === 'pelanggan')
                            <th>Pesan</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($data_lapangan as $lapangan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $lapangan->id_lapangan }}</td>
                        <td>{{ $lapangan->nama_lapangan }}</td>
                        <td>{{ $lapangan->jenis_lantai }}</td>
                        <td>{{ $lapangan->ukuran }}</td>
                        <td>Rp {{ number_format($lapangan->tarif, 0, ',', '.') }}</td>
                        <td>{{ $lapangan->status_fisik }}</td>
                            @if(auth()->user()->role === 'admin')
                            <td class="actions">
                                <a href="{{ route('lapangan.edit', $lapangan->id_lapangan) }}">Edit</a>
                                <form action="{{ route('lapangan.destroy', $lapangan->id_lapangan) }}" method="POST"
                                    class="form-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </td>
                            @endif

                            @if(auth()->user()->role === 'pelanggan')
                            <td>
                                <form action="{{ route('pesanan.create', $lapangan->id_lapangan) }}" method="GET" class="form-inline">
                                    <button type="submit" class="btn-primary">Pesan</button>
                                </form>
                            </td>
                            @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">Belum ada data lapangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>