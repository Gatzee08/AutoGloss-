<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    /**
     * Menampilkan daftar program AutoGloss beserta gambar dari storage.
     * Week 12 - Task 04: Display Uploaded Image.
     */
    public function index(Request $request)
    {
        $query = Program::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $programs = $query->latest()->get();
        $storageLinkExists = file_exists(public_path('storage'));

        return view('programs.index', compact('programs', 'storageLinkExists'));
    }

    /**
     * Form tambah program baru (dengan input upload file image).
     */
    public function create()
    {
        return view('programs.create');
    }

    /**
     * Menyimpan program baru, memvalidasi file upload, menyimpan ke storage disk public,
     * dan mencatat path-nya di kolom `image` database.
     * Week 12 - Task 02 (Upload) & Task 03 (Validation).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:programs,slug',
            'description' => 'nullable|string',
            'image' => 'required|image|max:2048',
        ], [
            'name.required' => 'Nama program wajib diisi.',
            'name.max' => 'Nama program maksimal 255 karakter.',
            'slug.unique' => 'Slug URL program sudah digunakan, gunakan nama atau slug lain.',
            'image.required' => 'File gambar program wajib dipilih dan diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar yang valid (JPG, PNG, GIF, WEBP).',
            'image.max' => 'Ukuran gambar maksimal 2048 KB (2 MB).',
        ]);

        $file = $request->file('image');
        $path = $file->store('programs', 'public');

        Program::create([
            'name' => $validated['name'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug']) : null,
            'description' => $validated['description'] ?? null,
            'image' => $path,
        ]);

        return redirect()->route('programs.index')
            ->with('success', 'Program "' . $validated['name'] . '" berhasil disimpan & file diunggah ke: ' . $path);
    }

    /**
     * Menampilkan detail program beserta informasi path storage vs database.
     * Week 14: Redirect 301 otomatis jika diakses lewat ID numerik ke URL slug kanonikal.
     */
    public function show(Request $request, Program $program)
    {
        $segment = $request->route('program');
        $rawParam = $request->segment(2);
        if ($program->slug && $rawParam !== $program->slug) {
            return redirect()->route('programs.show', $program->slug, 301);
        }

        return view('programs.show', compact('program'));
    }

    /**
     * Form edit program (mendukung pembaruan gambar atau mempertahankan gambar lama).
     */
    public function edit(Program $program)
    {
        return view('programs.edit', compact('program'));
    }

    /**
     * Memperbarui data program (CRUD Update tetap berjalan + optional ganti file gambar).
     */
    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:programs,slug,' . $program->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Nama program wajib diisi.',
            'name.max' => 'Nama program maksimal 255 karakter.',
            'slug.unique' => 'Slug URL program sudah digunakan, gunakan slug lain.',
            'image.image' => 'File pengganti harus berupa gambar yang valid (JPG, PNG, GIF, WEBP).',
            'image.max' => 'Ukuran gambar maksimal 2048 KB (2 MB).',
        ]);

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ];
        if (!empty($validated['slug'])) {
            $data['slug'] = Str::slug($validated['slug']);
        }

        if ($request->hasFile('image')) {
            // Hapus file lama dari public disk jika ada
            if ($program->image && !Str::startsWith($program->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($program->image);
            }

            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        return redirect()->route('programs.index')
            ->with('success', 'Program "' . $program->name . '" berhasil diperbarui!');
    }

    /**
     * Menghapus program dan membersihkan file gambar dari storage.
     */
    public function destroy(Program $program)
    {
        $name = $program->name;

        if ($program->image && !Str::startsWith($program->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()->route('programs.index')
            ->with('success', 'Program "' . $name . '" dan file gambarnya berhasil dihapus!');
    }
}
