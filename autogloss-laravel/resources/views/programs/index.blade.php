@extends('layouts.app')

@section('title', 'Program Pelatihan & Kemitraan AutoGloss | AutoGloss Paint Hub')
@section('meta_description', 'Daftar resmi program pelatihan ceramic coating, sertifikasi PPF, dan kemitraan bengkel body repair AutoGloss Paint Hub dengan URL SEO deskriptif dan aset teroptimasi.')
@section('canonical', route('programs.index'))

@push('head')
@php
    $itemList = $programs->values()->map(function ($p, $idx) {
        return [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $p->name,
            'url' => route('programs.show', $p),
        ];
    })->all();
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Program Pelatihan & Kemitraan AutoGloss',
        'description' => 'Daftar program pelatihan ceramic coating, sertifikasi PPF, dan kemitraan bengkel body repair AutoGloss Paint Hub.',
        'url' => route('programs.index'),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $itemList,
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="space-y-8">
    <!-- Header Banner Program (Semantic Section + H1) -->
    <section aria-labelledby="programs-hero-title" class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-emerald-950/60 to-slate-900 p-6 sm:p-8 border border-emerald-500/30 shadow-2xl">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-3xl">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-400 border border-emerald-500/40">
                        Week 12–14 &bull; Program &amp; SEO Optimization
                    </span>
                    <span class="px-3 py-1 rounded-md text-xs font-bold {{ $storageLinkExists ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/40' : 'bg-rose-500/20 text-rose-400 border border-rose-500/40' }}">
                        <i class="fa-solid {{ $storageLinkExists ? 'fa-link' : 'fa-link-slash' }} mr-1" aria-hidden="true"></i>
                        storage:link {{ $storageLinkExists ? 'Aktif (public/storage)' : 'Belum Terhubung' }}
                    </span>
                    <span class="px-3 py-1 rounded-md text-xs font-bold bg-teal-500/20 text-teal-300 border border-teal-500/40">
                        <i class="fa-solid fa-link mr-1" aria-hidden="true"></i> Slug URL SEO Aktif
                    </span>
                </div>
                <h1 id="programs-hero-title" class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Program AutoGloss &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-cyan-400 to-amber-300">Katalog Kemitraan</span>
                </h1>
                <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                    Halaman program teroptimasi SEO: metadata unik, hierarki heading semantik (<code>H1 &rarr; H2 &rarr; H3</code>), slug URL deskriptif (<code>/programs/{slug}</code>), gambar dengan dimensi eksplisit &amp; lazy loading, serta terhubung ke Laravel REST API &amp; Storage.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="{{ route('week14.seo') }}" class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-bold bg-slate-800 hover:bg-slate-700 text-teal-300 border border-teal-500/30 transition-all">
                    <i class="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i>
                    Audit SEO
                </a>
                <a href="{{ route('programs.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-extrabold bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/25 hover:brightness-110 transition-all">
                    <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                    Tambah Program &amp; Upload Gambar
                </a>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
    </section>

    <!-- Search Bar -->
    <section aria-label="Pencarian Program" class="bg-brand-card p-4 rounded-xl border border-slate-700/60 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('programs.index') }}" class="flex-1 flex items-center gap-2">
            <label for="program-search" class="sr-only">Cari nama, slug, atau deskripsi program</label>
            <div class="relative flex-grow max-w-md">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400" aria-hidden="true">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input id="program-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, slug, atau deskripsi program..." class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white placeholder-slate-400 focus:outline-none focus:border-emerald-500">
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
    </section>

    <!-- Programs Grid (H2 -> Article -> H3) -->
    <section aria-labelledby="programs-list-heading" class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 id="programs-list-heading" class="text-lg font-extrabold text-white flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-emerald-400" aria-hidden="true"></i>
                Daftar Program Resmi AutoGloss
            </h2>
            <span class="text-xs text-slate-400">URL kanonikal berbasis slug deskriptif</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($programs as $program)
                @php
                    $programSlug = $program->slug ?: $program->id;
                    $altText = $program->name . ($program->description ? ' — ' . \Illuminate\Support\Str::limit(strip_tags($program->description), 75) : ' — Program resmi AutoGloss Paint Hub');
                @endphp
                <article class="bg-brand-card rounded-2xl border border-slate-700/60 overflow-hidden flex flex-col hover:border-emerald-500/50 hover:shadow-xl transition-all group">
                    <!-- Uploaded Image Preview (Width/Height prevents CLS, lazy/priority optimizes LCP) -->
                    <div class="relative aspect-[16/9] w-full bg-slate-900 overflow-hidden">
                        @if($program->image)
                            <img
                                src="{{ $program->image_url }}"
                                alt="{{ $altText }}"
                                width="800"
                                height="450"
                                decoding="async"
                                @if($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            >
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-500 bg-slate-900/90" aria-hidden="true">
                                <i class="fa-regular fa-image text-4xl mb-2"></i>
                                <span class="text-xs">Belum ada gambar terunggah</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-transparent to-transparent" aria-hidden="true"></div>

                        <!-- ID Badge -->
                        <div class="absolute top-3 left-3">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-slate-900/90 text-emerald-400 border border-emerald-500/30 font-mono">
                                PROGRAM #{{ $program->id }}
                            </span>
                        </div>

                        <!-- SEO Slug URL Badge -->
                        <div class="absolute bottom-3 left-3 right-3">
                            <div class="px-2.5 py-1 rounded-lg bg-slate-950/85 border border-slate-700/70 backdrop-blur-sm flex items-center gap-2 text-[10px] font-mono text-cyan-300 truncate">
                                <i class="fa-solid fa-link text-teal-400 flex-shrink-0" aria-hidden="true"></i>
                                <span class="truncate" title="/programs/{{ $programSlug }}">/programs/{{ $programSlug }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Content -->
                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="text-base font-extrabold text-white group-hover:text-emerald-300 transition-colors mb-2">
                            <a href="{{ route('programs.show', $programSlug) }}" class="hover:underline focus:outline-none focus:underline">
                                {{ $program->name }}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-300 leading-relaxed flex-grow line-clamp-3">
                            {{ $program->description ?: 'Tidak ada deskripsi untuk program ini.' }}
                        </p>

                        <!-- Storage Location Info -->
                        <div class="mt-4 pt-3 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between gap-2">
                            <span>Gambar Storage:</span>
                            <code class="text-emerald-400 truncate max-w-[200px]">
                                {{ $program->image ? '/storage/' . $program->image : '-' }}
                            </code>
                        </div>

                        <!-- CRUD Actions -->
                        <div class="mt-4 pt-3 border-t border-slate-800 flex items-center gap-2">
                            <a href="{{ route('programs.show', $programSlug) }}" class="flex-1 text-center py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition-colors">
                                <i class="fa-solid fa-eye mr-1" aria-hidden="true"></i> Detail
                            </a>
                            <a href="{{ route('programs.edit', $programSlug) }}" class="flex-1 text-center py-2 rounded-lg bg-cyan-600/20 hover:bg-cyan-600/30 text-cyan-300 border border-cyan-500/30 text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-pen-to-square mr-1" aria-hidden="true"></i> Edit
                            </a>
                            <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Hapus program {{ $program->name }} beserta file gambarnya?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 text-xs font-semibold transition-colors" aria-label="Hapus Program {{ $program->name }}" title="Hapus Program">
                                    <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-brand-card p-12 rounded-2xl border border-slate-700/60 text-center">
                    <div class="w-16 h-16 rounded-full bg-slate-800 text-slate-500 flex items-center justify-center mx-auto text-2xl mb-4" aria-hidden="true">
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
    </section>

    <!-- Ringkasan Arsitektur & Checklist SEO/Storage -->
    <section aria-labelledby="architecture-heading" class="space-y-4">
        <h2 id="architecture-heading" class="text-lg font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-compass-drafting text-cyan-400" aria-hidden="true"></i>
            Arsitektur Storage &amp; Optimasi SEO Halaman Program
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Database vs File Storage -->
            <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-cyan-400" aria-hidden="true"></i>
                    Pemisahan Tanggung Jawab: Database vs Storage
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-900/80 border border-cyan-500/30">
                        <span class="px-2 py-0.5 rounded bg-cyan-500/20 text-cyan-300 font-bold text-[10px] uppercase">Database (Metadata)</span>
                        <p class="text-slate-300 mt-2 leading-relaxed">
                            Tabel <code>programs</code> menyimpan kolom <code>slug</code> untuk URL SEO dan path <code>image</code>:
                        </p>
                        <code class="block mt-2 p-2 rounded bg-slate-950 text-cyan-300 font-mono">programs/program-a.svg</code>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-900/80 border border-amber-500/30">
                        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-bold text-[10px] uppercase">File Storage (Fisik)</span>
                        <p class="text-slate-300 mt-2 leading-relaxed">
                            File gambar tersaji via symlink publik dengan dimensi eksplisit &amp; lazy loading:
                        </p>
                        <code class="block mt-2 p-2 rounded bg-slate-950 text-amber-300 font-mono">storage/app/public/programs/</code>
                    </div>
                </div>
            </div>

            <!-- Week 14 SEO Checklist -->
            <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-check text-emerald-400" aria-hidden="true"></i>
                        Week 14 SEO &amp; Performance Checklist
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                        Terverifikasi
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-300">
                    <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400" aria-hidden="true"></i>
                        <span>Title &amp; meta description unik</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400" aria-hidden="true"></i>
                        <span>Semantic HTML &amp; H1&rarr;H2&rarr;H3</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400" aria-hidden="true"></i>
                        <span>Slug URL deskriptif &amp; 301 redirect</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400" aria-hidden="true"></i>
                        <span>Alt text, dimensi &amp; lazy load</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400" aria-hidden="true"></i>
                        <span>Sitemap XML &amp; robots.txt</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-900/60 border border-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400" aria-hidden="true"></i>
                        <span>Canonical &amp; skema HTTPS</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
