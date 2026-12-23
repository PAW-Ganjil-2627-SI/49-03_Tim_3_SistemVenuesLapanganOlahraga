<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LapanganApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Data lapangan berhasil diambil',
            'data'    => Lapangan::all(),
        ], 200);
    }

    public function show($id): JsonResponse
    {
        $lapangan = Lapangan::find($id);

        if (! $lapangan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data lapangan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $lapangan,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $lapangan = Lapangan::create($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Data lapangan berhasil ditambahkan',
            'data'    => $lapangan,
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $lapangan = Lapangan::find($id);

        if (! $lapangan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data lapangan tidak ditemukan',
            ], 404);
        }

        $lapangan->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Data lapangan berhasil diperbarui',
            'data'    => $lapangan,
        ], 200);
    }

    public function destroy($id): JsonResponse
    {
        $lapangan = Lapangan::find($id);

        if (! $lapangan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data lapangan tidak ditemukan',
            ], 404);
        }

        $lapangan->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data lapangan berhasil dihapus',
        ], 200);
    }
}