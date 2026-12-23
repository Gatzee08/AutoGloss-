@extends('layouts.app')

@section('title', 'Edit Program ' . $program->name . ' | AutoGloss Paint Hub')
@section('meta_description', 'Perbarui detail, slug URL SEO, dan gambar untuk program ' . $program->name . ' di AutoGloss Paint Hub.')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('programs.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Program
        </a>
        <h1 class="text-2xl font-black text-white">Edit Program &amp; Ganti Gambar</h1>
        <p class="text-xs text-slate-400">Memperbarui Program ID: #{{ $program->id }}. Kosongkan input file jika ingin mempertahankan gambar lama.</p>
    </div>

    <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('programs.update', $program->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Program -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                    Nama Program <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $program->name) }}" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-cyan-500">
                @error('name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL Slug SEO (Week 14) -->
            <div>
                <label for="slug" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                    URL Slug SEO
                </label>
                <div class="flex items-center bg-slate-900 border border-slate-700 rounded-xl overflow-hidden focus-within:border-cyan-500">
                    <span class="px-3 py-2.5 text-xs font-mono text-slate-400 bg-slate-950 border-r border-slate-800">/programs/</span>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $program->slug) }}" placeholder="slug-url-program" class="w-full px-3 py-2.5 bg-transparent text-sm text-teal-300 font-mono focus:outline-none">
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
                <textarea name="description" id="description" rows="3" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-cyan-500">{{ old('description', $program->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gambar Saat Ini & Input Pengganti -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <p class="text-[11px] font-bold text-slate-400 uppercase mb-2">Gambar Tersimpan Saat Ini:</p>
                    @if($program->image)
                        <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="h-36 w-full object-cover rounded-lg border border-slate-700 mb-2">
                        <code class="block text-[10px] text-cyan-400 font-mono truncate">{{ $program->image }}</code>
                    @else
                        <div class="h-36 flex items-center justify-center bg-slate-950 rounded-lg text-xs text-slate-500">
                            Belum ada gambar
                        </div>
                    @endif
                </div>

                <div class="p-4 rounded-xl bg-slate-900/90 border border-slate-700 space-y-3">
                    <label for="image" class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                        Ganti Gambar Baru (Opsional)
                    </label>
                    <input type="file" name="image" id="image" accept="image/*" class="block w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-cyan-600 file:text-white hover:file:bg-cyan-500 cursor-pointer">
                    <p class="text-[11px] text-slate-400">Validasi: <code>image|max:2048</code> (maks. 2 MB). File lama akan otomatis dihapus saat diganti.</p>
                    <div id="previewWrapper" class="hidden pt-1">
                        <p class="text-[11px] font-semibold text-emerald-400 mb-1">Preview Pengganti:</p>
                        <img id="imagePreview" src="#" alt="Preview" class="h-28 w-full object-cover rounded-lg border border-emerald-500/40">
                    </div>
                    @error('image')
                        <p class="text-xs text-rose-400 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-700 flex justify-end gap-3">
                <a href="{{ route('programs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-sm font-bold shadow-lg shadow-cyan-600/25 transition-all">
                    <i class="fa-solid fa-check mr-1.5"></i> Perbarui Program
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
