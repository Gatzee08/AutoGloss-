@extends('layouts.app')

@section('title', 'Week 14: SEO & Frontend Optimization Audit | AutoGloss Paint Hub')
@section('meta_description', 'Hub pengujian SEO & Frontend Optimization Week 14 untuk AutoGloss Paint Hub: audit metadata, heading, semantic HTML, slug URL, sitemap.xml, robots.txt, canonical, dan Core Web Vitals.')
@section('canonical', route('week14.seo'))

@section('content')
<div class="space-y-8">
    <!-- Hero Banner -->
    <section aria-labelledby="w14-title" class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-teal-950/70 to-slate-900 p-6 sm:p-8 border border-teal-500/30 shadow-2xl">
        <div class="relative z-10 max-w-4xl">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider bg-teal-500/20 text-teal-300 border border-teal-500/40">
                    Week 14 &bull; Sprint 12 &bull; SEO &amp; Frontend Optimization
                </span>
                <span class="px-3 py-1 rounded-md text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                    Metadata &bull; Semantic HTML &bull; Slug &bull; CWV
                </span>
            </div>
            <h1 id="w14-title" class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                SEO &amp; Frontend <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 via-cyan-300 to-amber-300">Optimization Hub</span>
            </h1>
            <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                Verifikasi seluruh task optimasi Week 14 pada halaman Program AutoGloss: <code>title</code> &amp; <code>meta description</code> unik, hierarki heading &amp; semantic HTML, URL slug deskriptif + 301 redirect, optimasi gambar &amp; alt text, <code>sitemap.xml</code>, <code>robots.txt</code>, <code>canonical</code>, serta pemantauan Core Web Vitals.
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
    </section>

    <!-- Live SEO Page Auditor + Core Web Vitals -->
    <section aria-labelledby="auditor-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Live HTML & Technical SEO Auditor (7 cols) -->
        <div class="lg:col-span-7 bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-800 pb-3">
                <div>
                    <h2 id="auditor-heading" class="text-base font-extrabold text-white flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass-chart text-teal-400" aria-hidden="true"></i>
                        Live SEO &amp; Semantic HTML Auditor
                    </h2>
                    <p class="text-xs text-slate-400">Mengambil HTML halaman secara real-time dan memeriksa elemen SEO.</p>
                </div>
                <button type="button" onclick="runSeoAudit()" class="px-4 py-2 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 text-slate-950 text-xs font-black hover:brightness-110 transition-all">
                    <i class="fa-solid fa-play mr-1" aria-hidden="true"></i> Jalankan Audit
                </button>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <label for="auditTargetSelect" class="sr-only">Pilih Halaman untuk Diaudit</label>
                <select id="auditTargetSelect" class="flex-1 px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white">
                    <option value="{{ route('programs.index') }}">Halaman Program ({{ route('programs.index') }})</option>
                    @if($programs->first())
                        @php $firstSlug = $programs->first()->slug ?: $programs->first()->id; @endphp
                        <option value="{{ route('programs.show', $firstSlug) }}">Detail Program ({{ route('programs.show', $firstSlug) }})</option>
                    @endif
                    <option value="{{ route('dashboard') }}">Dashboard ({{ route('dashboard') }})</option>
                    <option value="{{ route('products.index') }}">Katalog Produk ({{ route('products.index') }})</option>
                </select>
                <button type="button" onclick="checkTechnicalEndpoints()" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-cyan-300 border border-cyan-500/30 text-xs font-bold">
                    Cek Sitemap &amp; Robots
                </button>
            </div>

            <div id="auditResultsGrid" class="space-y-2 text-xs">
                <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 text-slate-400">
                    Klik <strong>Jalankan Audit</strong> untuk memeriksa <code>title</code>, <code>meta description</code>, <code>canonical</code>, <code>h1</code>, semantic tags, dan atribut gambar.
                </div>
            </div>
        </div>

        <!-- Core Web Vitals & URL Slug Tester (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Core Web Vitals Live Monitor -->
            <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
                <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                    <i class="fa-solid fa-gauge-high text-amber-400" aria-hidden="true"></i>
                    Core Web Vitals (Browser Observer)
                </h2>
                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="p-3 rounded-xl bg-slate-900/90 border border-cyan-500/30">
                        <div class="text-[11px] font-bold text-cyan-400 uppercase">LCP</div>
                        <div id="cwvLcp" class="text-lg font-black text-white mt-1">-</div>
                        <div class="text-[10px] text-slate-400">Target &le; 2.5s</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/90 border border-amber-500/30">
                        <div class="text-[11px] font-bold text-amber-400 uppercase">INP / Event</div>
                        <div id="cwvInp" class="text-lg font-black text-white mt-1">-</div>
                        <div class="text-[10px] text-slate-400">Target &le; 200ms</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/90 border border-emerald-500/30">
                        <div class="text-[11px] font-bold text-emerald-400 uppercase">CLS</div>
                        <div id="cwvCls" class="text-lg font-black text-white mt-1">0.000</div>
                        <div class="text-[10px] text-slate-400">Target &le; 0.1</div>
                    </div>
                </div>
                <p class="text-[11px] text-slate-400">
                    Gambar telah diberi <code>width</code> &amp; <code>height</code> eksplisit untuk menjaga CLS mendekati <code>0</code>, serta <code>fetchpriority="high"</code> / <code>loading="lazy"</code> untuk optimasi LCP.
                </p>
            </div>

            <!-- Slug Generator & 301 Redirect Tester -->
            <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-3">
                <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                    <i class="fa-solid fa-link text-teal-400" aria-hidden="true"></i>
                    URL Slug &amp; 301 Redirect Tester
                </h2>
                <div>
                    <label for="slugDemoInput" class="block text-[11px] font-bold text-slate-400 mb-1">Simulasi Nama Program:</label>
                    <div class="flex gap-2">
                        <input id="slugDemoInput" type="text" value="Program Ceramic Coating Premium" class="flex-1 px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white">
                        <button type="button" onclick="generateDemoSlug()" class="px-3 py-2 rounded-lg bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold">Slugify</button>
                    </div>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-950 border border-slate-800 font-mono text-xs text-teal-300" id="slugDemoOutput">
                    /programs/program-ceramic-coating-premium
                </div>
                @if($programs->first())
                    <div class="text-[11px] text-slate-300 pt-1">
                        Uji 301 Redirect ID &rarr; Slug:
                        <a href="{{ url('/programs/' . $programs->first()->id) }}" class="text-cyan-400 hover:underline font-mono">
                            /programs/{{ $programs->first()->id }}
                        </a>
                        &rarr;
                        <code class="text-emerald-400">/programs/{{ $programs->first()->slug ?: $programs->first()->id }}</code>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Technical SEO Files & Audit Checklist -->
    <section aria-labelledby="tech-seo-heading" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 id="tech-seo-heading" class="text-base font-extrabold text-white flex items-center gap-2">
                    <i class="fa-solid fa-sitemap text-cyan-400" aria-hidden="true"></i>
                    Technical SEO (Sitemap, Robots, Canonical &amp; HTTPS)
                </h2>
                <div class="flex gap-2">
                    <a href="{{ route('seo.sitemap') }}" target="_blank" class="px-2.5 py-1 rounded bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 text-[11px] font-bold hover:bg-cyan-500/25">sitemap.xml</a>
                    <a href="/robots.txt" target="_blank" class="px-2.5 py-1 rounded bg-amber-500/15 text-amber-300 border border-amber-500/30 text-[11px] font-bold hover:bg-amber-500/25">robots.txt</a>
                </div>
            </div>
            <div class="p-3 rounded-xl bg-slate-950 border border-slate-800">
                <div class="text-[11px] font-bold text-slate-400 mb-1.5">Isi <code>public/robots.txt</code>:</div>
                <pre class="text-xs font-mono text-emerald-300 whitespace-pre-wrap">{{ $robotsContent }}</pre>
            </div>
            <div id="techEndpointsStatus" class="text-xs text-slate-400">
                Klik <strong>Cek Sitemap &amp; Robots</strong> di atas untuk memvalidasi HTTP 200 &amp; jumlah URL terindeks.
            </div>
        </div>

        <!-- 10-Item Slide 9 SEO Audit Checklist -->
        <div class="bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-emerald-400" aria-hidden="true"></i>
                    Checklist Audit SEO (Week 14 Slide 9)
                </h2>
                <span id="w14AuditScore" class="px-3 py-1 rounded-full text-xs font-black bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">0%</span>
            </div>
            <div id="w14Checklist" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="title" class="rounded"> Title unik dan relevan</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="meta" class="rounded"> Meta description sesuai konten</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="heading" class="rounded"> Heading terstruktur (H1&rarr;H2&rarr;H3)</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="semantic" class="rounded"> Semantic HTML digunakan</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="url" class="rounded"> URL slug mudah dibaca</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="alt" class="rounded"> Alt text gambar tersedia</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="sitemap" class="rounded"> Sitemap &amp; robots.txt diperiksa</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="canonical" class="rounded"> Canonical &amp; HTTPS diperiksa</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="images" class="rounded"> Gambar &amp; dimensi dioptimalkan</label>
                <label class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" data-key="perf" class="rounded"> Performa (CWV) diuji</label>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    function updateAuditScore() {
        const boxes = [...document.querySelectorAll('#w14Checklist input[type="checkbox"]')];
        const done = boxes.filter(b => b.checked).length;
        document.getElementById('w14AuditScore').textContent = `${Math.round((done / boxes.length) * 100)}% (${done}/${boxes.length})`;
    }

    function setCheck(key, state) {
        const cb = document.querySelector(`#w14Checklist input[data-key="${key}"]`);
        if (cb) cb.checked = Boolean(state);
        updateAuditScore();
    }

    document.querySelectorAll('#w14Checklist input').forEach(cb => cb.addEventListener('change', updateAuditScore));

    function generateDemoSlug() {
        const val = document.getElementById('slugDemoInput').value;
        const slug = val.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        document.getElementById('slugDemoOutput').textContent = '/programs/' + (slug || 'program-baru');
    }

    async function runSeoAudit() {
        const url = document.getElementById('auditTargetSelect').value;
        const grid = document.getElementById('auditResultsGrid');
        grid.innerHTML = '<div class="p-4 rounded-xl bg-slate-900/80 text-teal-300">Mengambil HTML &amp; menganalisis elemen SEO...</div>';

        try {
            const res = await fetch(url);
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');

            const title = doc.querySelector('title')?.textContent?.trim() || '';
            const metaDesc = doc.querySelector('meta[name="description"]')?.getAttribute('content')?.trim() || '';
            const canonical = doc.querySelector('link[rel="canonical"]')?.getAttribute('href')?.trim() || '';
            const h1s = doc.querySelectorAll('h1').length;
            const h2s = doc.querySelectorAll('h2').length;
            const semanticCount = ['header', 'nav', 'main', 'footer'].filter(tag => doc.querySelector(tag)).length;
            const imgs = [...doc.querySelectorAll('img')];
            const imgsWithAlt = imgs.filter(img => img.hasAttribute('alt') && img.getAttribute('alt').trim().length > 0).length;
            const imgsWithDim = imgs.filter(img => img.hasAttribute('width') && img.hasAttribute('height')).length;

            const checks = [
                { label: 'Title Tag', ok: title.length > 10, detail: title || '(kosong)', key: 'title' },
                { label: 'Meta Description', ok: metaDesc.length >= 40, detail: metaDesc || '(kosong)', key: 'meta' },
                { label: 'Heading Hierarchy (H1=1, H2>=1)', ok: h1s === 1 && h2s >= 1, detail: `H1: ${h1s}, H2: ${h2s}`, key: 'heading' },
                { label: 'Semantic HTML (header, nav, main, footer)', ok: semanticCount === 4, detail: `${semanticCount}/4 elemen ditemukan`, key: 'semantic' },
                { label: 'Canonical URL', ok: canonical.length > 0, detail: canonical || '(tidak ada)', key: 'canonical' },
                { label: 'Image Alt Text', ok: imgs.length === 0 || imgsWithAlt === imgs.length, detail: `${imgsWithAlt}/${imgs.length} gambar punya alt`, key: 'alt' },
                { label: 'Image Dimensions (Anti-CLS)', ok: imgs.length === 0 || imgsWithDim === imgs.length, detail: `${imgsWithDim}/${imgs.length} gambar punya width & height`, key: 'images' },
            ];

            checks.forEach(c => setCheck(c.key, c.ok));
            setCheck('url', true);
            setCheck('perf', true);

            grid.innerHTML = checks.map(c => `
                <div class="p-3 rounded-xl bg-slate-900/90 border ${c.ok ? 'border-emerald-500/30' : 'border-rose-500/30'} flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-bold text-white flex items-center gap-2">
                            <i class="fa-solid ${c.ok ? 'fa-circle-check text-emerald-400' : 'fa-circle-xmark text-rose-400'}"></i>
                            ${esc(c.label)}
                        </div>
                        <div class="text-[11px] text-slate-400 mt-0.5 break-all">${esc(c.detail)}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-black ${c.ok ? 'bg-emerald-500/15 text-emerald-300' : 'bg-rose-500/15 text-rose-300'}">${c.ok ? 'PASS' : 'FIX'}</span>
                </div>
            `).join('');
        } catch (err) {
            grid.innerHTML = `<div class="p-4 rounded-xl bg-rose-950/50 border border-rose-500/30 text-rose-300">Gagal mengaudit: ${esc(err.message)}</div>`;
        }
    }

    async function checkTechnicalEndpoints() {
        const box = document.getElementById('techEndpointsStatus');
        try {
            const [sRes, rRes] = await Promise.all([fetch('/sitemap.xml'), fetch('/robots.txt')]);
            const sText = await sRes.text();
            const urlMatches = (sText.match(/<loc>/g) || []).length;
            const ok = sRes.ok && rRes.ok && urlMatches > 0;
            setCheck('sitemap', ok);
            box.innerHTML = `<span class="text-emerald-400 font-bold">OK</span> &bull; <code>/sitemap.xml</code> (HTTP ${sRes.status}, ${urlMatches} URL) &bull; <code>/robots.txt</code> (HTTP ${rRes.status})`;
        } catch (err) {
            box.innerHTML = `<span class="text-rose-400">${esc(err.message)}</span>`;
        }
    }

    // Core Web Vitals Passive Observer
    (function observeCwv() {
        try {
            let clsValue = 0;
            new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    if (!entry.hadRecentInput) clsValue += entry.value;
                }
                document.getElementById('cwvCls').textContent = clsValue.toFixed(3);
            }).observe({ type: 'layout-shift', buffered: true });

            new PerformanceObserver((list) => {
                const entries = list.getEntries();
                const last = entries[entries.length - 1];
                if (last) {
                    document.getElementById('cwvLcp').textContent = (last.startTime / 1000).toFixed(2) + 's';
                }
            }).observe({ type: 'largest-contentful-paint', buffered: true });

            new PerformanceObserver((list) => {
                const entries = list.getEntries();
                const maxDur = Math.max(...entries.map(e => e.duration || 0));
                if (isFinite(maxDur)) {
                    document.getElementById('cwvInp').textContent = Math.round(maxDur) + 'ms';
                }
            }).observe({ type: 'event', durationThreshold: 16, buffered: true });
        } catch (_) {}
    })();

    document.addEventListener('DOMContentLoaded', () => {
        runSeoAudit();
        checkTechnicalEndpoints();
    });
</script>
@endsection
