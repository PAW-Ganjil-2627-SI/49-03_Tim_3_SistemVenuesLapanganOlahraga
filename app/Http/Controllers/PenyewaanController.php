<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    private function hitungTotal(array $d): int
    {
        return ($d['raket'] * 15000 * $d['durasi'])
             + ($d['cock_satuan'] * 5000)
             + ($d['cock_slop'] * 60000)
             + ($d['rompi'] * 10000 * $d['durasi'])
             + ($d['bola'] * 10000 * $d['durasi']);
    }

    private function dataTervalidasi(Request $request): array
    {
        $d = $request->validate([
            'penyewa'      => 'required|string|max:100',
            'hp'           => 'required|string|max:20',
            'tanggal_sewa' => 'required|date',
            'durasi'       => 'required|integer|min:1',
            'raket'        => 'nullable|integer|min:0',
            'cock_satuan'  => 'nullable|integer|min:0',
            'cock_slop'    => 'nullable|integer|min:0',
            'rompi'        => 'nullable|integer|min:0',
            'bola'         => 'nullable|integer|min:0',
        ]);

        foreach (['raket', 'cock_satuan', 'cock_slop', 'rompi', 'bola'] as $k) {
            $d[$k] = (int) ($d[$k] ?? 0);
        }
        $d['total_biaya'] = $this->hitungTotal($d);

        return $d;
    }

    public function index(Request $request)
    {
        $isAdmin    = (bool) ($request->user()?->is_admin ?? false);
        $isViewer   = ! $isAdmin && $request->user()?->role === 'viewer';
        $bookingId  = $request->session()->get('booking_id');
        $baru       = $bookingId ? Penyewaan::find($bookingId) : null;
        $edit       = ($isAdmin && $request->filled('edit')) ? Penyewaan::find($request->input('edit')) : null;
        $konfirmasi = ($isAdmin && $request->filled('konfirmasi_hapus')) ? Penyewaan::find($request->input('konfirmasi_hapus')) : null;
        $daftar     = $isAdmin ? Penyewaan::orderBy('id', 'desc')->get() : collect();

        return view('penyewaan.index', compact('baru', 'edit', 'konfirmasi', 'daftar', 'isAdmin', 'isViewer'));
    }

    public function create(Request $request)
    {
        return view('penyewaan.form');
    }

    public function store(Request $request)
    {
        $p = Penyewaan::create($this->dataTervalidasi($request));

        $request->session()->put('booking_id', $p->getKey());

        return redirect()
            ->route('booking.index')
            ->with('pesan', 'Booking berhasil disimpan. Silakan lanjutkan konfirmasi pembayaran.');
    }

    public function update(Request $request, Penyewaan $penyewaan)
    {
        $penyewaan->update($this->dataTervalidasi($request));

        return redirect()->route('booking.index')->with('pesan', 'Data penyewaan berhasil diupdate.');
    }

    public function destroy(Penyewaan $penyewaan)
    {
        $penyewaan->delete();

        return redirect()->route('booking.index')->with('pesan', 'Data penyewaan berhasil dihapus.');
    }

    public function ketersediaan()
    {
        return view('penyewaan.ketersediaan');
    }
}