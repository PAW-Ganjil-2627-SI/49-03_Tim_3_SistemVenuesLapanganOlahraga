<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Lapangan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <main class="container">
        <h1>Pesan Lapangan</h1>
        <p class="intro">
            {{ $lapangan->nama_lapangan }} ({{ $lapangan->id_lapangan }}) -
            Rp {{ number_format($lapangan->tarif, 0, ',', '.') }} / jam
        </p>

        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pesanan.store', $lapangan->id_lapangan) }}">
            @csrf

            <label>Nama Penyewa</label>
            <input type="text" name="nama_penyewa" value="{{ old('nama_penyewa', auth()->user()->name) }}" required>

            <label>No. HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" required>

            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal') }}" min="{{ date('Y-m-d') }}" required>

            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required>

            <label>Durasi (jam)</label>
            <input type="number" name="durasi" value="{{ old('durasi', 1) }}" min="1" max="8" required>

            <button type="submit" class="btn-primary">Pesan Sekarang</button>
            <a href="{{ route('lapangan.index') }}">Kembali</a>
        </form>
    </main>
</body>
</html>