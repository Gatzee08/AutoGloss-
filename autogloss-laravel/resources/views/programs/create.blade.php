@extends('layouts.app')

@section('title', 'Tambah Program & Upload Gambar | AutoGloss Paint Hub')
@section('meta_description', 'Formulir penambahan program AutoGloss beserta slug URL SEO dan upload file gambar ke Laravel public storage.')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('programs.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Program
        </a>
        <div class="flex items-center gap-2 mb-1">
            <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                Week 12 &bull; Task 02 &amp; Task 03
            </span>
        </div>
        <h1 class="text-2xl font-black text-white">Tambah Program Baru (File Upload)</h1>
        <p class="text-xs text-slate-400">Form mengirim request <code>multipart/form-data</code>, memvalidasi <code>required|image|max:2048</code>, dan menyimpan ke <code>storage/app/public/programs</code>.</p>
    </div>

    <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nama Program -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                    Nama Program <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: AutoGloss Nano Ceramic Coating Masterclass" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500">
                @error('name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL Slug SEO (Week 14) -->
            <div>
                <label for="slug" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                    URL Slug SEO <span class="text-slate-400 font-normal normal-case">(opsional — otomatis dibuat dari nama program)</span>
                </label>
                <div class="flex items-center bg-slate-900 border border-slate-700 rounded-xl overflow-hidden focus-within:border-emerald-500">
                    <span class="px-3 py-2.5 text-xs font-mono text-slate-400 bg-slate-950 border-r border-slate-800">/programs/</span>
                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}" placeholder="otomatis-dari-nama-program" class="w-full px-3 py-2.5 bg-transparent text-sm text-teal-300 font-mono focus:outline-none">
                </div>
                @error('slug')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                    Deskripsi Program
                </label>
                <textarea name="description" id="description" rows="3" placeholder="Jelaskan kurikulum, sertifikasi, atau fasilitas program..." class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Upload File Gambar -->
            <div>
                <label for="image" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                    Upload Gambar Program <span class="text-rose-400">*</span>
                </label>
                <div class="p-4 rounded-xl bg-slate-900/90 border-2 border-dashed border-slate-700 hover:border-emerald-500/60 transition-colors space-y-3">
                    <input type="file" name="image" id="image" accept="image/*" class="block w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500 cursor-pointer">
                    <div class="flex flex-wrap gap-2 text-[11px] text-slate-400">
                        <span class="px-2 py-0.5 rounded bg-rose-500/10 text-rose-300 border border-rose-500/20">required</span>
                        <span class="px-2 py-0.5 rounded bg-cyan-500/10 text-cyan-300 border border-cyan-500/20">image (JPG, PNG, WEBP, GIF)</span>
                        <span class="px-2 py-0.5 rounded bg-amber-500/10 text-amber-300 border border-amber-500/20">max:2048 KB (2 MB)</span>
                    </div>
                    <!-- Live Preview -->
                    <div id="previewWrapper" class="hidden pt-2">
                        <p class="text-[11px] font-semibold text-emerald-400 mb-1.5">Preview Gambar yang Dipilih:</p>
                        <img id="imagePreview" src="#" alt="Preview" class="h-44 w-full max-w-sm object-cover rounded-xl border border-slate-700">
                    </div>
                </div>
                @error('image')
                    <p class="text-xs text-rose-400 mt-1.5 font-semibold"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-700 flex justify-end gap-3">
                <a href="{{ route('programs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:brightness-110 text-white text-sm font-bold shadow-lg shadow-emerald-500/25 transition-all">
                    <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Upload &amp; Simpan Program
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    let slugManuallyEdited = false;

    function toSeoSlug(value) {
        return value
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');
    }

    slugInput.addEventListener('input', () => {
        slugManuallyEdited = slugInput.value.trim().length > 0;
    });

    nameInput.addEventListener('input', () => {
        if (!slugManuallyEdited) {
            slugInput.value = toSeoSlug(nameInput.value);
        }
    });

    document.getElementById('image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const wrapper = document.getElementById('previewWrapper');
        const preview = document.getElementById('imagePreview');

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                preview.src = ev.target.result;
                wrapper.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            wrapper.classList.add('hidden');
        }
    });
</script>
@endsection
