<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstrukturController extends Controller
{
    public function index(Request $request): View
    {
        $isAdmin = $request->user()?->is_admin ?? false;

        $filters = $request->validate([
            'nama' => ['nullable', 'string', 'max:120'],
            'lisensi' => ['nullable', 'string', 'max:50'],
        ]);

        $searchName = $filters['nama'] ?? '';
        $searchLicense = $filters['lisensi'] ?? '';

        $instructors = Instruktur::query()
            ->when($searchName !== '', fn (Builder $query) => $query->where('nama', 'like', "%{$searchName}%"))
            ->when($searchLicense !== '', fn (Builder $query) => $query->where('nomor_lisensi', 'like', "%{$searchLicense}%"))
            ->orderByDesc('id')
            ->get();

        $editingInstructor = $isAdmin && $request->filled('edit')
            ? Instruktur::findOrFail((int) $request->query('edit'))
            : null;

        return view('instruktur.index', compact(
            'editingInstructor',
            'instructors',
            'isAdmin',
            'searchLicense',
            'searchName',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        Instruktur::create($this->validatedData($request));

        return redirect()
            ->route('instruktur.index')
            ->with('success', 'Data instruktur berhasil ditambahkan.');
    }

    public function update(Request $request, Instruktur $instruktur): RedirectResponse
    {
        $instruktur->update($this->validatedData($request, $instruktur));

        return redirect()
            ->route('instruktur.index')
            ->with('success', 'Data instruktur berhasil diperbarui.');
    }

    public function destroy(Instruktur $instruktur): RedirectResponse
    {
        $instruktur->delete();

        return redirect()
            ->route('instruktur.index')
            ->with('success', 'Data instruktur berhasil dihapus.');
    }

    /**
     * @return array{nama: string, nomor_lisensi: string, cabang_olahraga: string}
     */
    private function validatedData(Request $request, ?Instruktur $instruktur = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nomor_lisensi' => [
                'required',
                'string',
                'max:50',
                Rule::unique('instruktur', 'nomor_lisensi')->ignore($instruktur),
            ],
            'cabang_olahraga' => ['required', 'string', 'max:120'],
        ]);
    }
}
