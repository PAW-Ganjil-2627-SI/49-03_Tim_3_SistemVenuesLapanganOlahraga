<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lapangan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="site-nav" aria-label="Navigasi utama">
        <div class="site-nav-inner">
            <a class="site-nav-brand" href="{{ route('alat.index') }}">Rental Alat Olahraga</a>
            <div class="site-nav-links">
                <a class="site-nav-link" href="{{ route('lapangan.index') }}" aria-current="page">Lapangan &amp; Area</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <h1>Edit Lapangan</h1>
        <p class="intro">Perbarui informasi lapangan yang ingin diubah.</p>

        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2>Form Edit Lapangan</h2>
        <form method="POST" action="{{ route('lapangan.update', $lapangan->id_lapangan) }}" class="form-grid">
            @csrf
            @method('PUT')

            <div>
                <label>ID Lapangan</label>
                <input type="text" value="{{ $lapangan->id_lapangan }}" disabled>
            </div>
            <div>
                <label>Nama Lapangan</label>
                <input type="text" name="nama_lapangan" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
            </div>
            <div>
                <label>Jenis Rumput / Lantai</label>
                <select name="jenis_lantai">
                    @foreach($jenis_lantai as $jenis)
                        <option value="{{ $jenis }}" {{ old('jenis_lantai', $lapangan->jenis_lantai) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Ukuran (Panjang x Lebar)</label>
                <input type="text" name="ukuran" value="{{ old('ukuran', $lapangan->ukuran) }}" required>
            </div>
            <div>
                <label>Status Fisik</label>
                <select name="status_fisik">
                    @foreach($status_fisik as $status)
                        <option value="{{ $status }}" {{ old('status_fisik', $lapangan->status_fisik) == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Tarif Sewa / Jam (Rp)</label>
                <input type="number" name="tarif" value="{{ old('tarif', $lapangan->tarif) }}" min="0" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="{{ route('lapangan.index') }}" class="btn-secondary">Kembali</a>
            </div>
        </form>
    </main>
</body>
</html>