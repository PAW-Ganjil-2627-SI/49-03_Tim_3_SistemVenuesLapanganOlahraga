<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Instruktur &amp; Coach</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="site-nav" aria-label="Navigasi utama">
        <div class="site-nav-inner">
            <a class="site-nav-brand" href="{{ route('alat.index') }}">Rental Alat Olahraga</a>
            <div class="site-nav-links">
                <a class="site-nav-link" href="{{ route('lapangan.index') }}">Lapangan &amp; Area</a>
            </div>
        </div>
    </nav>

    <main class="page">
        <header class="page-header">
            <p class="eyebrow">Mitra Venue</p>
            <h1>Data Instruktur &amp; Coach</h1>
            <p>Login sebagai {{ auth()->user()->name }}</p>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button class="button secondary" type="submit">Keluar</button>
            </form>
        </header>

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

        <section class="panel" aria-labelledby="form-title">
            <div class="section-heading">
                <h2 id="form-title">{{ $editingInstructor ? 'Edit instruktur' : 'Tambah instruktur' }}</h2>
                @if ($editingInstructor)
                    <a class="text-link" href="{{ route('instruktur.index', request()->only('nama', 'lisensi')) }}">Batal edit</a>
                @endif
            </div>

            <form
                method="post"
                action="{{ $editingInstructor ? route('instruktur.update', $editingInstructor) : route('instruktur.store') }}"
                class="entry-form"
            >
                @csrf
                @if ($editingInstructor)
                    @method('PUT')
                @endif

                <label>
                    Nama instruktur
                    <input type="text" name="nama" maxlength="120" value="{{ old('nama', $editingInstructor->nama ?? '') }}" required>
                </label>
                <label>
                    Nomor lisensi
                    <input type="text" name="nomor_lisensi" maxlength="50" value="{{ old('nomor_lisensi', $editingInstructor->nomor_lisensi ?? '') }}" required>
                </label>
                <label>
                    Keahlian cabang olahraga
                    <input type="text" name="cabang_olahraga" maxlength="120" value="{{ old('cabang_olahraga', $editingInstructor->cabang_olahraga ?? '') }}" required>
                </label>
                <button class="button primary" type="submit">
                    {{ $editingInstructor ? 'Simpan perubahan' : 'Tambah data' }}
                </button>
            </form>
        </section>

        <section class="records" aria-labelledby="records-title">
            <div class="section-heading records-heading">
                <div>
                    <p class="eyebrow">Direktori</p>
                    <h2 id="records-title">Daftar instruktur</h2>
                </div>
                <span class="record-count">{{ $instructors->count() }} data</span>
            </div>

            <form method="get" action="{{ route('instruktur.index') }}" class="search-form">
                <label>
                    Cari nama
                    <input type="search" name="nama" value="{{ $searchName }}" placeholder="Nama instruktur">
                </label>
                <label>
                    Nomor lisensi
                    <input type="search" name="lisensi" value="{{ $searchLicense }}" placeholder="Nomor lisensi">
                </label>
                <button class="button secondary" type="submit">Cari</button>
                @if ($searchName !== '' || $searchLicense !== '')
                    <a class="text-link" href="{{ route('instruktur.index') }}">Reset</a>
                @endif
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Instruktur</th>
                            <th>Nomor Lisensi</th>
                            <th>Keahlian Cabang Olahraga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($instructors as $instructor)
                            <tr>
                                <td>{{ $instructor->nama }}</td>
                                <td>{{ $instructor->nomor_lisensi }}</td>
                                <td>{{ $instructor->cabang_olahraga }}</td>
                                <td class="actions">
                                    <a
                                        class="button small secondary"
                                        href="{{ route('instruktur.index', array_merge(request()->only('nama', 'lisensi'), ['edit' => $instructor->id])) }}"
                                    >Edit</a>
                                    <form
                                        method="post"
                                        action="{{ route('instruktur.destroy', $instructor) }}"
                                        onsubmit="return confirm('Hapus data instruktur ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="button small danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="empty-state" colspan="4">Belum ada data yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
