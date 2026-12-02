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
     * GET /api/programs - Protected Endpoint (Week 11 & Week 12)
     * Mengembalikan daftar program beserta path image dan URL publik.
     */
    public function index()
    {
        $programs = Program::select('id', 'name', 'description', 'image')->get();

        // Fallback jika tabel masih kosong sebelum di-seed
        if ($programs->isEmpty()) {
            $programs = collect([
                [
                    'id' => 1,
                    'name' => 'Program A',
                    'description' => 'AutoGloss Paint Protection Film (PPF) Training',
                    'image' => null,
                    'image_url' => null,
                ],
                [
                    'id' => 2,
                    'name' => 'Program B',
                    'description' => 'Ceramic Coating Specialist Masterclass',
                    'image' => null,
                    'image_url' => null,
                ],
            ]);
        }

        return response()->json([
            'data' => $programs
        ], 200);
    }

    /**
     * POST /api/programs - Tambah data program baru dengan File Upload & Validation (Protected)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|max:2048',
        ], [
            'image.required' => 'File gambar program wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB.',
        ]);

        $path = $request->file('image')->store('programs', 'public');

        $program = Program::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'image' => $path,
        ]);

        return response()->json([
            'message' => 'Program berhasil ditambahkan beserta gambar',
            'data' => $program
        ], 201);
    }

    /**
     * GET /api/programs/{id} - Detail program
     */
    public function show(string $id)
    {
        $program = Program::find($id);

        if (!$program) {
            return response()->json([
                'message' => 'Program tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'data' => $program
        ], 200);
    }

    /**
     * PUT/PATCH /api/programs/{id} - Update program & optional replace image
     */
    public function update(Request $request, string $id)
    {
        $program = Program::find($id);

        if (!$program) {
            return response()->json([
                'message' => 'Program tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? $program->description,
        ];

        if ($request->hasFile('image')) {
            if ($program->image && !Str::startsWith($program->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($program->image);
            }
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        return response()->json([
            'message' => 'Program berhasil diperbarui',
            'data' => $program
        ], 200);
    }

    /**
     * DELETE /api/programs/{id} - Hapus program dan file gambar
     */
    public function destroy(string $id)
    {
        $program = Program::find($id);

        if (!$program) {
            return response()->json([
                'message' => 'Program tidak ditemukan'
            ], 404);
        }

        if ($program->image && !Str::startsWith($program->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return response()->json([
            'message' => 'Program berhasil dihapus'
        ], 200);
    }
}
