<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lapangan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-navigation.css') }}">
</head>
<body>
    @include('partials.site-navigation')

    <main class="page">
        <header class="page-header">
            <p class="eyebrow">Lapangan &amp; Area</p>
            <h1>Edit Lapangan</h1>
            <p>Perbarui informasi lapangan yang ingin diubah.</p>
        </header>

        @if ($errors->any())
            <div class="message error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="panel">
            <div class="section-heading">
                <h2>Informasi Lapangan</h2>
            </div>
            <form method="POST" action="{{ route('lapangan.update', $lapangan->id_lapangan) }}" class="entry-form">
                @csrf
                @method('PUT')

                <label>
                    ID Lapangan
                    <input type="text" value="{{ $lapangan->id_lapangan }}" disabled>
                </label>
                <label>
                    Nama Lapangan
                    <input type="text" name="nama_lapangan" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
                </label>
                <label>
                    Jenis Rumput / Lantai
                    <select name="jenis_lantai" required>
                        @foreach ($jenis_lantai as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_lantai', $lapangan->jenis_lantai) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Ukuran (Panjang x Lebar)
                    <input type="text" name="ukuran" value="{{ old('ukuran', $lapangan->ukuran) }}" required>
                </label>
                <label>
                    Status Fisik
                    <select name="status_fisik" required>
                        @foreach ($status_fisik as $status)
                            <option value="{{ $status }}" {{ old('status_fisik', $lapangan->status_fisik) == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Tarif Sewa / Jam (Rp)
                    <input type="number" name="tarif" value="{{ old('tarif', $lapangan->tarif) }}" min="0" required>
                </label>
                <div class="form-actions">
                    <button type="submit" class="button primary">Simpan Perubahan</button>
                    <a href="{{ route('lapangan.index') }}" class="button secondary">Kembali</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
