<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapangan &amp; Area</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-navigation.css') }}">
</head>
<body>
    @include('partials.site-navigation')

    <main class="page">
        <header class="page-header">
            <p class="eyebrow">Telkom Sport Hall</p>
            <h1>Lapangan &amp; Area</h1>
            <p>Informasi area dan fasilitas lapangan olahraga.</p>
        </header>

        <div style="margin-bottom: 16px;">
            <a href="{{ route('pesanan.index') }}" class="button secondary">
                {{ auth()->user()->is_admin ? 'Kelola Pesanan' : 'Pesanan Saya' }}
            </a>
        </div>

        @if (session('success'))
            <p class="message success">{{ session('success') }}</p>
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

        @if (auth()->user()->is_admin)
            <section class="panel" aria-labelledby="create-court-title">
                <div class="section-heading">
                    <h2 id="create-court-title">Tambah Lapangan</h2>
                </div>
                <form method="POST" action="{{ route('lapangan.store') }}" class="entry-form">
                    @csrf
                    <label>
                        ID Lapangan
                        <input type="text" name="id_lapangan" value="{{ old('id_lapangan') }}" placeholder="Contoh: LF01" required>
                    </label>
                    <label>
                        Nama Lapangan
                        <input type="text" name="nama_lapangan" value="{{ old('nama_lapangan') }}" placeholder="Contoh: Lapangan Futsal" required>
                    </label>
                    <label>
                        Jenis Rumput / Lantai
                        <select name="jenis_lantai" required>
                            @foreach ($jenis_lantai as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_lantai') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Ukuran (Panjang x Lebar)
                        <input type="text" name="ukuran" value="{{ old('ukuran') }}" placeholder="Contoh: 20m x 15m" required>
                    </label>
                    <label>
                        Status Fisik
                        <select name="status_fisik" required>
                            @foreach ($status_fisik as $status)
                                <option value="{{ $status }}" {{ old('status_fisik') == $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Tarif Sewa / Jam
                        <input type="number" name="tarif" value="{{ old('tarif') }}" placeholder="Contoh: 100000" min="0" required>
                    </label>
                    <div class="form-actions">
                        <button type="submit" class="button primary">Simpan Lapangan</button>
                        <button type="reset" class="button secondary">Reset</button>
                    </div>
                </form>
            </section>
        @endif

        <section class="records" aria-labelledby="courts-title">
            <div class="section-heading records-heading">
                <div>
                    <p class="eyebrow">Direktori</p>
                    <h2 id="courts-title">Daftar Lapangan &amp; Area</h2>
                </div>
                <span class="record-count">{{ $data_lapangan->count() }} data</span>
            </div>

            <form action="{{ route('lapangan.index') }}" method="GET" class="search-form">
                <label>
                    Cari lapangan
                    <input type="search" name="keyword" value="{{ $keyword }}" placeholder="Nama, jenis lantai, atau status" autocomplete="off">
                </label>
                <button type="submit" class="button secondary">Cari</button>
                @if ($keyword)
                    <a class="text-link" href="{{ route('lapangan.index') }}">Reset pencarian</a>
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
                            <th>{{ auth()->user()->is_admin ? 'Aksi' : 'Pesan' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_lapangan as $lapangan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $lapangan->id_lapangan }}</td>
                                <td>{{ $lapangan->nama_lapangan }}</td>
                                <td>{{ $lapangan->jenis_lantai }}</td>
                                <td>{{ $lapangan->ukuran }}</td>
                                <td>Rp{{ number_format($lapangan->tarif, 0, ',', '.') }}</td>
                                <td>{{ $lapangan->status_fisik }}</td>

                                @if (auth()->user()->is_admin)
                                    <td class="actions">
                                        <a class="button small secondary" href="{{ route('lapangan.edit', $lapangan->id_lapangan) }}">Edit</a>
                                        <form action="{{ route('lapangan.destroy', $lapangan->id_lapangan) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button small danger">Hapus</button>
                                        </form>
                                    </td>
                                @else
                                    <td>
                                        <a class="button small primary" href="{{ route('pesanan.create', $lapangan->id_lapangan) }}">
                                            Pesan
                                        </a>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td class="empty-state" colspan="8">Belum ada data lapangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
