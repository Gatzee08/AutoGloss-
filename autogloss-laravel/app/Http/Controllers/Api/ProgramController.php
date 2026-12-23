<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    /**
     * GET /api/programs - Protected Endpoint (Week 11, Week 12 & Week 13)
     * Mengembalikan daftar program beserta path image dan URL publik.
     */
    public function index()
    {
        $programs = Program::select('id', 'name', 'slug', 'description', 'image')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $programs
        ], 200);
    }

    /**
     * POST /api/programs - Tambah data program baru via JSON atau FormData (Protected)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:programs,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Nama program wajib diisi.',
            'name.max' => 'Nama program maksimal 255 karakter.',
            'slug.unique' => 'Slug URL program sudah digunakan.',
            'image.image' => 'File harus berupa gambar (JPG, PNG, WEBP, GIF).',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB.',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('programs', 'public');
        }

        $program = Program::create([
            'name' => $validated['name'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug']) : null,
            'description' => $validated['description'] ?? null,
            'image' => $path,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $path
                ? 'Program berhasil ditambahkan beserta gambar'
                : 'Program berhasil ditambahkan',
            'data' => $program
        ], 201);
    }

    /**
     * GET /api/programs/{id} - Detail program (mendukung ID maupun slug SEO)
     */
    public function show(string $id)
    {
        $program = Program::where('slug', $id)
            ->when(is_numeric($id), fn ($q) => $q->orWhere('id', $id))
            ->first();

        if (!$program) {
            return response()->json([
                'message' => 'Program tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $program
        ], 200);
    }

    /**
     * PUT/PATCH /api/programs/{id} (atau POST + _method=PUT untuk FormData) - Update program & optional replace image
     */
    public function update(Request $request, string $id)
    {
        $program = Program::where('slug', $id)
            ->when(is_numeric($id), fn ($q) => $q->orWhere('id', $id))
            ->first();

        if (!$program) {
            return response()->json([
                'status' => 'error',
                'message' => 'Program tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:programs,slug,' . $program->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Nama program wajib diisi.',
            'name.max' => 'Nama program maksimal 255 karakter.',
            'slug.unique' => 'Slug URL program sudah digunakan.',
            'image.image' => 'File harus berupa gambar (JPG, PNG, WEBP, GIF).',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB.',
        ]);

        $data = [
            'name' => $validated['name'],
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $program->description,
        ];
        if (!empty($validated['slug'])) {
            $data['slug'] = Str::slug($validated['slug']);
        }

        if ($request->hasFile('image')) {
            if ($program->image && !Str::startsWith($program->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($program->image);
            }
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Program berhasil diperbarui',
            'data' => $program
        ], 200);
    }

    /**
     * DELETE /api/programs/{id} - Hapus program dan file gambar
     */
    public function destroy(string $id)
    {
        $program = Program::where('slug', $id)
            ->when(is_numeric($id), fn ($q) => $q->orWhere('id', $id))
            ->first();

        if (!$program) {
            return response()->json([
                'status' => 'error',
                'message' => 'Program tidak ditemukan'
            ], 404);
        }

        if ($program->image && !Str::startsWith($program->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Program berhasil dihapus'
        ], 200);
    }
}
