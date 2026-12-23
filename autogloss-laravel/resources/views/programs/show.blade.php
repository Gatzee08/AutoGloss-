@extends('layouts.app')

@php
    $programSlug = $program->slug ?: $program->id;
    $metaDesc = \Illuminate\Support\Str::limit(
        strip_tags($program->description ?: 'Detail program pelatihan dan layanan ' . $program->name . ' dari AutoGloss Paint Hub.'),
        155
    );
@endphp

@section('title', $program->name . ' | Program AutoGloss Paint Hub')
@section('meta_description', $metaDesc)
@section('canonical', route('programs.show', $programSlug))
@section('og_type', 'article')
@if($program->image_url)
    @section('og_image', $program->image_url)
@endif

@push('head')
@php
    $programSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $program->name,
        'description' => $metaDesc,
        'url' => route('programs.show', $programSlug),
        'provider' => [
            '@type' => 'Organization',
            'name' => 'AutoGloss Paint Hub',
        ],
    ];
    if ($program->image_url) {
        $programSchema['image'] = $program->image_url;
    }
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Dashboard',
                'item' => route('dashboard'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Program AutoGloss',
                'item' => route('programs.index'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $program->name,
                'item' => route('programs.show', $programSlug),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($programSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('programs.index') }}" class="hover:text-white transition-colors">Program</a>
        <span aria-hidden="true">/</span>
        <span class="text-emerald-400 font-semibold truncate">{{ $program->name }}</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('programs.index') }}" class="text-xs text-slate-400 hover:text-white transition-colors inline-flex items-center gap-1.5 mb-2">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke Daftar Program
            </a>
            <h1 class="text-2xl sm:text-3xl font-black text-white">{{ $program->name }}</h1>
            <p class="text-xs text-slate-400 mt-1">
                URL SEO Kanonikal: <code class="text-teal-300">/programs/{{ $programSlug }}</code>
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('programs.edit', $programSlug) }}" class="px-3.5 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold transition-colors">
                <i class="fa-solid fa-pen-to-square mr-1.5" aria-hidden="true"></i> Edit
            </a>
            <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Hapus program ini?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-600/20 hover:bg-rose-600/30 text-rose-300 border border-rose-500/30 text-xs font-bold transition-colors">
                    <i class="fa-solid fa-trash-can mr-1.5" aria-hidden="true"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <article class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 sm:p-8 shadow-xl grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Uploaded Image (LCP element with explicit dimensions & fetchpriority=high) -->
        <div>
            <div class="aspect-[16/9] w-full rounded-2xl bg-slate-900 border border-slate-700 overflow-hidden flex items-center justify-center">
                @if($program->image)
                    <img
                        src="{{ $program->image_url }}"
                        alt="{{ $program->name }} — {{ $metaDesc }}"
                        width="800"
                        height="450"
                        fetchpriority="high"
                        decoding="async"
                        class="w-full h-full object-cover"
                    >
                @else
                    <div class="text-center text-slate-500 text-xs" aria-hidden="true">
                        <i class="fa-regular fa-image text-4xl mb-2 block"></i>
                        Tidak ada file gambar
                    </div>
                @endif
            </div>
        </div>

        <!-- Program Info & Path Mapping -->
        <div class="space-y-4 flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded text-xs font-mono font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                        PROGRAM #{{ $program->id }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded text-xs font-mono font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30">
                        slug: {{ $programSlug }}
                    </span>
                </div>
                <h2 class="text-xl font-black text-white mt-3">Deskripsi &amp; Detail Program</h2>
                <p class="text-sm text-slate-300 mt-2 leading-relaxed">
                    {{ $program->description ?: 'Tidak ada deskripsi tambahan.' }}
                </p>
            </div>

            <div class="space-y-2.5 pt-4 border-t border-slate-800 text-xs">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Storage &amp; URL</h3>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <span class="text-[10px] uppercase font-bold text-teal-400 block">Canonical URL (SEO Friendly):</span>
                    <code class="text-teal-300 font-mono break-all">{{ route('programs.show', $programSlug) }}</code>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <span class="text-[10px] uppercase font-bold text-cyan-400 block">Path di Database (kolom <code>image</code>):</span>
                    <code class="text-white font-mono">{{ $program->image ?: 'null' }}</code>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <span class="text-[10px] uppercase font-bold text-emerald-400 block">Public URL via Symlink:</span>
                    <code class="text-emerald-300 font-mono break-all">{{ $program->image_url ?: '-' }}</code>
                </div>
            </div>
        </div>
    </article>

    <!-- Search Engine Snippet Preview (Week 14 - Slide 3) -->
    <section aria-labelledby="serp-preview-heading" class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-3">
        <div class="flex items-center justify-between">
            <h2 id="serp-preview-heading" class="text-base font-bold text-white flex items-center gap-2">
                <i class="fa-brands fa-google text-amber-400" aria-hidden="true"></i>
                Search Engine Snippet Preview (Metadata Halaman)
            </h2>
            <span class="text-[11px] px-2.5 py-0.5 rounded bg-teal-500/15 text-teal-300 border border-teal-500/30 font-semibold">
                301 Redirect aktif dari /programs/{{ $program->id }}
            </span>
        </div>
        <div class="bg-white rounded-xl p-4 text-slate-900 space-y-1">
            <div class="text-xs text-emerald-700 font-medium truncate">{{ route('programs.show', $programSlug) }}</div>
            <div class="text-lg font-semibold text-blue-700 leading-snug">{{ $program->name }} | Program AutoGloss Paint Hub</div>
            <p class="text-xs text-slate-600 leading-relaxed">{{ $metaDesc }}</p>
        </div>
    </section>
</div>
@endsection
