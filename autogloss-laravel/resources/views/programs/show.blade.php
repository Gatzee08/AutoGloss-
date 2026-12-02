@extends('layouts.app')

@section('title', 'Detail Program ' . $program->name . ' - AutoGloss')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('programs.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Program
            </a>
            <h1 class="text-2xl font-black text-white">Detail Program &amp; Referensi Storage</h1>
            <p class="text-xs text-slate-400">Menampilkan gambar menggunakan helper Blade <code>asset('storage/' . $program-&gt;image)</code>.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('programs.edit', $program->id) }}" class="px-3.5 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold transition-colors">
                <i class="fa-solid fa-pen-to-square mr-1.5"></i> Edit
            </a>
            <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Hapus program ini?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-600/20 hover:bg-rose-600/30 text-rose-400 border border-rose-500/30 text-xs font-bold transition-colors">
                    <i class="fa-solid fa-trash-can mr-1.5"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 sm:p-8 shadow-xl grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Uploaded Image -->
        <div>
            <div class="h-72 w-full rounded-2xl bg-slate-900 border border-slate-700 overflow-hidden flex items-center justify-center">
                @if($program->image)
                    <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center text-slate-500 text-xs">
                        <i class="fa-regular fa-image text-4xl mb-2 block"></i>
                        Tidak ada file gambar
                    </div>
                @endif
            </div>
        </div>

        <!-- Program Info & Path Mapping -->
        <div class="space-y-4 flex flex-col justify-between">
            <div>
                <span class="px-2.5 py-0.5 rounded text-xs font-mono font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                    PROGRAM #{{ $program->id }}
                </span>
                <h2 class="text-2xl font-black text-white mt-2">{{ $program->name }}</h2>
                <p class="text-xs text-slate-300 mt-3 leading-relaxed">
                    {{ $program->description ?: 'Tidak ada deskripsi tambahan.' }}
                </p>
            </div>

            <div class="space-y-2.5 pt-4 border-t border-slate-800 text-xs">
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <span class="text-[10px] uppercase font-bold text-cyan-400 block">Path di Database (kolom <code>image</code>):</span>
                    <code class="text-white font-mono">{{ $program->image ?: 'null' }}</code>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <span class="text-[10px] uppercase font-bold text-amber-400 block">Lokasi Fisik di Storage Disk:</span>
                    <code class="text-slate-300 font-mono">{{ $program->image ? 'storage/app/public/' . $program->image : '-' }}</code>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <span class="text-[10px] uppercase font-bold text-emerald-400 block">Public URL via Symlink:</span>
                    <code class="text-emerald-300 font-mono break-all">{{ $program->image_url ?: '-' }}</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
