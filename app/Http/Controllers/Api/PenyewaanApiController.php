<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use Illuminate\Http\Request;

class PenyewaanApiController extends Controller
{
    private function hitungTotal(array $d): int
    {
        return ($d['raket'] * 15000 * $d['durasi'])
             + ($d['cock_satuan'] * 5000)
             + ($d['cock_slop'] * 60000)
             + ($d['rompi'] * 10000 * $d['durasi'])
             + ($d['bola'] * 10000 * $d['durasi']);
    }

    private function validasiData(Request $request, bool $partial = false): array
    {
        $reqRule = $partial ? 'sometimes|required' : 'required';

        $d = $request->validate([
            'penyewa'      => "{$reqRule}|string|max:100",
            'hp'           => "{$reqRule}|string|max:20",
            'tanggal_sewa' => "{$reqRule}|date",
            'durasi'       => "{$reqRule}|integer|min:1",
            'raket'        => 'nullable|integer|min:0',
            'cock_satuan'  => 'nullable|integer|min:0',
            'cock_slop'    => 'nullable|integer|min:0',
            'rompi'        => 'nullable|integer|min:0',
            'bola'         => 'nullable|integer|min:0',
        ]);

        return $d;
    }

    public function katalog()
    {
        return response()->json([
            'modul' => 'Individu B - Rental Alat Olahraga',
            'data'  => [
                ['kode' => 'raket',       'nama' => 'Raket Badminton',       'kondisi' => 'Bagus / Layak Pakai', 'tarif' => 15000, 'satuan' => 'jam'],
                ['kode' => 'cock_satuan', 'nama' => 'Shuttlecock Satuan',    'kondisi' => 'Baru',                'tarif' => 5000,  'satuan' => 'butir'],
                ['kode' => 'cock_slop',   'nama' => 'Shuttlecock (Slop)',      'kondisi' => 'Baru (Slop)',         'tarif' => 60000, 'satuan' => 'slop'],
                ['kode' => 'rompi',       'nama' => 'Rompi Latihan (Set)',   'kondisi' => 'Bagus / Bersih',      'tarif' => 10000, 'satuan' => 'jam'],
                ['kode' => 'bola',        'nama' => 'Bola / Perlengkapan Lain','kondisi' => 'Bagus',               'tarif' => 10000, 'satuan' => 'jam'],
            ],
        ]);
    }

    public function index()
    {
        return response()->json([
            'data' => Penyewaan::orderByDesc('id')->get(),
        ]);
    }

    public function show(Penyewaan $penyewaan)
    {
        return response()->json([
            'data' => $penyewaan,
        ]);
    }

    public function store(Request $request)
    {
        $d = $this->validasiData($request, false);

        foreach (['raket', 'cock_satuan', 'cock_slop', 'rompi', 'bola'] as $k) {
            $d[$k] = (int) ($d[$k] ?? 0);
        }
        $d['total_biaya'] = $this->hitungTotal($d);

        $penyewaan = Penyewaan::create($d);

        return response()->json([
            'message' => 'Penyewaan berhasil dibuat.',
            'data'    => $penyewaan,
        ], 201);
    }

    public function update(Request $request, Penyewaan $penyewaan)
    {
        $d = $this->validasiData($request, true);

        $merged = [
            'raket'       => (int) ($d['raket'] ?? $penyewaan->raket),
            'cock_satuan' => (int) ($d['cock_satuan'] ?? $penyewaan->cock_satuan),
            'cock_slop'   => (int) ($d['cock_slop'] ?? $penyewaan->cock_slop),
            'rompi'       => (int) ($d['rompi'] ?? $penyewaan->rompi),
            'bola'        => (int) ($d['bola'] ?? $penyewaan->bola),
            'durasi'      => (int) ($d['durasi'] ?? $penyewaan->durasi),
        ];

        $d['total_biaya'] = $this->hitungTotal($merged);
        $penyewaan->update($d);

        return response()->json([
            'message' => 'Penyewaan berhasil diupdate.',
            'data'    => $penyewaan->fresh(),
        ]);
    }

    public function destroy(Penyewaan $penyewaan)
    {
        $penyewaan->delete();

        return response()->json([
            'message' => 'Penyewaan berhasil dihapus.',
        ]);
    }
}