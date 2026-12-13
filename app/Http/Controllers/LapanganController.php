<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LapanganController extends Controller
{
    private array $jenisLantai = ['Rumput', 'Matras', 'Vinyl', 'Karet', 'Parket Kayu'];
    private array $statusFisik = ['Baik', 'Rusak', 'Maintenance'];

    public function index(Request $request)
    {
        $keyword = $request->query('keyword');

        $query = Lapangan::query();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('id_lapangan', 'like', "%{$keyword}%")
                  ->orWhere('nama_lapangan', 'like', "%{$keyword}%")
                  ->orWhere('jenis_lantai', 'like', "%{$keyword}%")
                  ->orWhere('ukuran', 'like', "%{$keyword}%")
                  ->orWhere('status_fisik', 'like', "%{$keyword}%");
            });
        }

        if (auth()->user()->role === 'pelanggan') {
            $query->where('status_fisik', 'Baik');
        }

        return view('lapangan', [
            'data_lapangan' => $query->get(),
            'jenis_lantai'  => $this->jenisLantai,
            'status_fisik'  => $this->statusFisik,
            'keyword'       => $keyword,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_lapangan'   => ['required', 'max:5', Rule::unique('lapangan', 'id_lapangan')],
            'nama_lapangan' => ['required', 'max:100'],
            'jenis_lantai'  => ['required', Rule::in($this->jenisLantai)],
            'ukuran'        => ['required', 'max:50'],
            'status_fisik'  => ['required', Rule::in($this->statusFisik)],
            'tarif'         => ['required', 'integer', 'min:0'],
        ]);

        Lapangan::create($data);

        return redirect()->route('lapangan.index')->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('edit_lapangan', [
            'lapangan'     => Lapangan::findOrFail($id),
            'jenis_lantai' => $this->jenisLantai,
            'status_fisik' => $this->statusFisik,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $data = $request->validate([
            'nama_lapangan' => ['required', 'max:100'],
            'jenis_lantai'  => ['required', Rule::in($this->jenisLantai)],
            'ukuran'        => ['required', 'max:50'],
            'status_fisik'  => ['required', Rule::in($this->statusFisik)],
            'tarif'         => ['required', 'integer', 'min:0'],
        ]);

        $lapangan->update($data);

        return redirect()->route('lapangan.index')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Lapangan::findOrFail($id)->delete();

        return redirect()->route('lapangan.index')->with('success', 'Data lapangan berhasil dihapus.');
    }
}
