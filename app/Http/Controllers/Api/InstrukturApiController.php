<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrukturApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Data instruktur berhasil diambil',
            'data' => Instruktur::orderByDesc('id')->get(),
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $instruktur = Instruktur::find($id);

        if (! $instruktur) {
            return $this->notFound();
        }

        return response()->json([
            'status' => 'success',
            'data' => $instruktur,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $instruktur = Instruktur::create($this->validatedData($request));

        return response()->json([
            'status' => 'success',
            'message' => 'Data instruktur berhasil ditambahkan',
            'data' => $instruktur,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $instruktur = Instruktur::find($id);

        if (! $instruktur) {
            return $this->notFound();
        }

        $instruktur->update($this->validatedData($request, $instruktur));

        return response()->json([
            'status' => 'success',
            'message' => 'Data instruktur berhasil diperbarui',
            'data' => $instruktur->refresh(),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $instruktur = Instruktur::find($id);

        if (! $instruktur) {
            return $this->notFound();
        }

        $instruktur->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data instruktur berhasil dihapus',
        ]);
    }

    private function validatedData(Request $request, ?Instruktur $instruktur = null): array
    {
        $licenseRule = Rule::unique('instruktur', 'nomor_lisensi');
        if ($instruktur) {
            $licenseRule->ignore($instruktur->id);
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nomor_lisensi' => ['required', 'string', 'max:50', $licenseRule],
            'cabang_olahraga' => ['required', 'string', 'max:120'],
        ]);
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'Data instruktur tidak ditemukan',
        ], 404);
    }
}
