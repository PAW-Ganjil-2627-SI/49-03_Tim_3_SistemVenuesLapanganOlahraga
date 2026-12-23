<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Pesanan::with(['lapangan', 'user'])->latest();

        if (! $user->is_admin && $user->role !== 'admin'){
            $query->where('user_id', $user->id);
        }

        return view('pesanan.index', ['data_pesanan' => $query->get()]);
    }

    public function create(string $id)
    {
        abort_unless(! auth()->user()->is_admin, 403);

        $lapangan = Lapangan::where('id_lapangan', $id)
            ->where('status_fisik', 'Baik')
            ->firstOrFail();

        return view('pesanan.create', compact('lapangan'));
    }

    public function store(Request $request, string $id)
    {
        abort_unless(! auth()->user()->is_admin, 403);

        $lapangan = Lapangan::where('id_lapangan', $id)
            ->where('status_fisik', 'Baik')
            ->firstOrFail();

        $data = $request->validate([
            'tanggal'   => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'durasi'    => ['required', 'integer', 'min:1', 'max:8'],
        ]);

        $mulai   = Carbon::createFromFormat('H:i', $data['jam_mulai']);
        $selesai = $mulai->copy()->addHours((int) $data['durasi']);

        if (! $selesai->isSameDay($mulai)) {
            return back()->withErrors(['durasi' => 'Pemesanan tidak boleh melewati tengah malam.'])->withInput();
        }

        $bentrok = Pesanan::where('id_lapangan', $lapangan->id_lapangan)
            ->where('tanggal', $data['tanggal'])
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->where('jam_mulai', '<', $selesai->format('H:i:s'))
            ->where('jam_selesai', '>', $mulai->format('H:i:s'))
            ->exists();

        if ($bentrok) {
            return back()->withErrors(['jam_mulai' => 'Jadwal bentrok dengan pesanan lain di lapangan ini.'])->withInput();
        }

        Pesanan::create([
            'user_id'     => auth()->id(),
            'id_lapangan' => $lapangan->id_lapangan,
            'tanggal'     => $data['tanggal'],
            'jam_mulai'   => $mulai->format('H:i:s'),
            'jam_selesai' => $selesai->format('H:i:s'),
            'total_harga' => $lapangan->tarif * (int) $data['durasi'],
            'status'      => 'menunggu',
        ]);
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dibuat, menunggu persetujuan admin.');
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'disetujui', 'ditolak', 'selesai'])],
        ]);
        $pesanan->update($data);
        return back()->with('success', 'Status pesanan diperbarui.');
    }

   public function batal(Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id === auth()->id() && in_array($pesanan->status, ['menunggu', 'disetujui']), 403);
        $pesanan->update(['status' => 'dibatalkan']);
        return back()->with('success', 'Pesanan dibatalkan.');
    }

}