@extends('layouts.app')

@section('title', 'Program AutoGloss & File Management - Week 12')

@section('content')
<div class="space-y-8">
    <!-- Header Banner Week 12 -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-emerald-950/60 to-slate-900 p-6 sm:p-8 border border-emerald-500/30 shadow-2xl">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-3xl">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-400 border border-emerald-500/40">
                        Pertemuan 12 &bull; File Storage &amp; File Upload
                    </span>
                    <span class="px-3 py-1 rounded-md text-xs font-bold {{ $storageLinkExists ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/40' : 'bg-rose-500/20 text-rose-400 border border-rose-500/40' }}">
                        <i class="fa-solid {{ $storageLinkExists ? 'fa-link' : 'fa-link-slash' }} mr-1"></i>
                        storage:link {{ $storageLinkExists ? 'Aktif (public/storage)' : 'Belum Terhubung' }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Program AutoGloss &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-cyan-400 to-amber-300">File Management</span>
                </h1>
                <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                    Implementasi terintegrasi <strong>Task 01–04 Week 12</strong>: kolom <code>image</code> pada tabel <code>programs</code>, upload file via <code>multipart/form-data</code>, validasi <code>required|image|max:2048</code>, penyimpanan di <code>storage/app/public/programs</code>, dan tampilan gambar menggunakan <code>asset('storage/' . $program-&gt;image)</code>.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="{{ route('programs.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-extrabold bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/25 hover:brightness-110 transition-all">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    Tambah Program &amp; Upload Gambar
                </a>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Search Bar -->
    <div class="bg-brand-card p-4 rounded-xl border border-slate-700/60 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('programs.index') }}" class="flex-1 flex items-center gap-2">
            <div class="relative flex-grow max-w-md">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau deskripsi program..." class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
            </div>
            <button type="submit" class="py-2 px-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-bold transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('programs.index') }}" class="py-2 px-3 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-lg text-xs font-semibold">
                    Reset
                </a>
            @endif
        </form>

        <div class="text-xs text-slate-400">
            Total Program: <strong class="text-white">{{ $programs->count() }}</strong> &bull; Disk: <code class="text-emerald-400">public</code>
        </div>
    </div>

    <!-- Programs Grid (Task 04: Display Uploaded Image) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($programs as $program)
            <div class="bg-brand-card rounded-2xl border border-slate-700/60 overflow-hidden flex flex-col hover:border-emerald-500/50 hover:shadow-xl transition-all group">
                <!-- Uploaded Image Preview -->
                <div class="relative h-52 w-full bg-slate-900 overflow-hidden">
                    @if($program->image)
                        <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-500 bg-slate-900/90">
                            <i class="fa-regular fa-image text-4xl mb-2"></i>
                            <span class="text-xs">Belum ada gambar terunggah</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-transparent to-transparent"></div>

                    <!-- ID Badge -->
                    <div class="absolute top-3 left-3">
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-slate-900/90 text-emerald-400 border border-emerald-500/30 font-mono">
                            PROGRAM #{{ $program->id }}
                        </span>
                    </div>

                    <!-- Database Image Path Badge -->
                    <div class="absolute bottom-3 left-3 right-3">
                        <div class="px-2.5 py-1 rounded-lg bg-slate-950/85 border border-slate-700/70 backdrop-blur-sm flex items-center gap-2 text-[10px] font-mono text-cyan-300 truncate">
                            <i class="fa-solid fa-database text-amber-400 flex-shrink-0"></i>
                            <span class="truncate" title="{{ $program->image ?: 'null' }}">{{ $program->image ?: 'image: null' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="text-base font-extrabold text-white group-hover:text-emerald-300 transition-colors mb-2">
                        {{ $program->name }}
                    </h3>
                    <p class="text-xs text-slate-300 leading-relaxed flex-grow line-clamp-3">
                        {{ $program->description ?: 'Tidak ada deskripsi untuk program ini.' }}
                    </p>

                    <!-- Storage Location Info -->
                    <div class="mt-4 pt-3 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
                        <span>URL Publik:</span>
                        <code class="text-emerald-400 truncate max-w-[200px]">
                            {{ $program->image ? '/storage/' . $program->image : '-' }}
                        </code>
                    </div>

                    <!-- CRUD Actions -->
                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center gap-2">
                        <a href="{{ route('programs.show', $program->id) }}" class="flex-1 text-center py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition-colors">
                            <i class="fa-solid fa-eye mr-1"></i> Detail
                        </a>
                        <a href="{{ route('programs.edit', $program->id) }}" class="flex-1 text-center py-2 rounded-lg bg-cyan-600/20 hover:bg-cyan-600/30 text-cyan-400 border border-cyan-500/30 text-xs font-semibold transition-colors">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                        </a>
                        <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Hapus program {{ $program->name }} beserta file gambarnya?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-400 border border-rose-500/30 text-xs font-semibold transition-colors" title="Hapus Program">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-brand-card p-12 rounded-2xl border border-slate-700/60 text-center">
                <div class="w-16 h-16 rounded-full bg-slate-800 text-slate-500 flex items-center justify-center mx-auto text-2xl mb-4">
                    <i class="fa-solid fa-images"></i>
                </div>
                <h3 class="text-base font-bold text-white">Belum ada program</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    Tambahkan program baru dan unggah gambarnya ke Laravel Storage.
                </p>
                <a href="{{ route('programs.create') }}" class="inline-block mt-4 px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-bold">
                    + Tambah Program Pertama
                </a>
            </div>
        @endforelse
    </div>

    <!-- Ringkasan Arsitektur & Completion Checklist Week 12 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Database vs File Storage -->
        <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-cyan-400"></i>
                Pemisahan Tanggung Jawab: Database vs Storage
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-slate-900/80 border border-cyan-500/30">
                    <span class="px-2 py-0.5 rounded bg-cyan-500/20 text-cyan-400 font-bold text-[10px] uppercase">Database (Metadata)</span>
                    <p class="text-slate-300 mt-2 leading-relaxed">
                        Kolom <code>image</code> pada tabel <code>programs</code> hanya menyimpan string path relatif, contoh:
                    </p>
                    <code class="block mt-2 p-2 rounded bg-slate-950 text-cyan-300 font-mono">programs/abc123.jpg</code>
                </div>
                <div class="p-4 rounded-xl bg-slate-900/80 border border-amber-500/30">
                    <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 font-bold text-[10px] uppercase">File Storage (Fisik)</span>
                    <p class="text-slate-300 mt-2 leading-relaxed">
                        File biner gambar disimpan di disk <code>public</code> pada direktori:
                    </p>
                    <code class="block mt-2 p-2 rounded bg-slate-950 text-amber-300 font-mono">storage/app/public/programs/</code>
                </div>
            </div>
        </div>

        <!-- Sprint 10 / Week 12 Completion Checklist -->
        <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-emerald-400"></i>
                    Week 12 Completion Checklist
                </h3>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                    Terintegrasi End-to-End
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-300">
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Migration <code>image</code> tersedia</span>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Form menerima input file</span>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Validasi <code>required|image|max:2048</code></span>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>File tersimpan di <code>storage</code></span>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Path tersimpan di database</span>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Image tampil di halaman</span>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>CRUD lama tetap berjalan</span>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Commit &amp; update repository</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
