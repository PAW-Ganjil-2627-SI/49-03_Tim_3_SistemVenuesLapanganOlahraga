@php
    $v = fn ($key, $default = '') => old($key, $penyewaan?->{$key} ?? $default);
@endphp

<section class="form-section">
    <h2 class="form-section-title">1. Data Pemesan &amp; Tanggal Sewa</h2>
    <div class="form-grid">
        <label>
            Nama Pemesan
            <input type="text" name="penyewa" value="{{ $v('penyewa') }}" required>
        </label>
        <label>
            No. HP / WhatsApp
            <input type="tel" name="hp" value="{{ $v('hp') }}" required>
        </label>
        <label>
            Tanggal Sewa
            <input type="date" name="tanggal_sewa" value="{{ $v('tanggal_sewa') }}" required>
        </label>
        <label>
            Durasi Sewa (Jam)
            <input type="number" name="durasi" value="{{ $v('durasi', 1) }}" min="1" required>
        </label>
    </div>
</section>

<section class="form-section">
    <h2 class="form-section-title">2. Pilih Jumlah Perlengkapan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Perlengkapan</th>
                    <th>Tarif Sewa</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Raket Badminton</td>
                    <td>Rp15.000 / jam</td>
                    <td><input type="number" name="raket" value="{{ $v('raket', 0) }}" min="0"></td>
                </tr>
                <tr>
                    <td>Shuttlecock Satuan</td>
                    <td>Rp5.000 / butir</td>
                    <td><input type="number" name="cock_satuan" value="{{ $v('cock_satuan', 0) }}" min="0"></td>
                </tr>
                <tr>
                    <td>Shuttlecock (Slop)</td>
                    <td>Rp60.000 / slop</td>
                    <td><input type="number" name="cock_slop" value="{{ $v('cock_slop', 0) }}" min="0"></td>
                </tr>
                <tr>
                    <td>Rompi Latihan (Set)</td>
                    <td>Rp10.000 / jam</td>
                    <td><input type="number" name="rompi" value="{{ $v('rompi', 0) }}" min="0"></td>
                </tr>
                <tr>
                    <td>Bola / Perlengkapan Lain</td>
                    <td>Rp10.000 / jam</td>
                    <td><input type="number" name="bola" value="{{ $v('bola', 0) }}" min="0"></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
