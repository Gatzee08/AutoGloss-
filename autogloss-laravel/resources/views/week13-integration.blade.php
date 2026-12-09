@extends('layouts.app')

@section('title', 'Week 13: CORS & API Integration Hub')

@section('content')
<div class="space-y-8">
    <!-- Header Banner Week 13 -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-sky-950 to-slate-900 p-6 sm:p-8 border border-sky-500/30 shadow-2xl">
        <div class="relative z-10 max-w-4xl">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider bg-sky-500/20 text-sky-400 border border-sky-500/40">
                    Pertemuan 13 &bull; CORS &amp; API Integration
                </span>
                <span class="px-3 py-1 rounded-md text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/40">
                    Fetch API &bull; JSON &bull; JWT Bearer &bull; FormData
                </span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                CORS &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-cyan-300 to-emerald-400">API Integration Hub</span>
            </h1>
            <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                Implementasi lengkap <strong>3 Tugas Utama Week 13</strong>: (1) Mengatur CORS di <code>config/cors.php</code>, (2) Menghubungkan Program API menggunakan <code>fetch()</code> + JSON + JWT Bearer Token, dan (3) CRUD lengkap (<code>GET</code>, <code>POST</code>, <code>PUT</code>, <code>DELETE</code>, serta <code>FormData</code> upload file).
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- 3 Tasks Overview + Active CORS Config -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Task 01: CORS Configuration Viewer (5 cols) -->
        <div class="lg:col-span-5 bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-sky-400"></i>
                    Task 01: Konfigurasi CORS Aktif
                </h2>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                    config/cors.php
                </span>
            </div>

            <div class="space-y-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800">
                    <div class="text-slate-400 font-semibold mb-1">Paths Diizinkan:</div>
                    <code class="text-cyan-300 font-mono">{{ implode(', ', $corsConfig['paths'] ?? ['api/*']) }}</code>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800">
                    <div class="text-slate-400 font-semibold mb-1.5">Allowed Origins (Frontend):</div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach(($corsConfig['allowed_origins'] ?? []) as $origin)
                            <span class="px-2 py-0.5 rounded bg-sky-500/10 text-sky-300 border border-sky-500/20 font-mono text-[11px]">{{ $origin }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 flex items-center justify-between">
                    <span class="text-slate-400">Allowed Methods &amp; Headers:</span>
                    <code class="text-emerald-400 font-mono">* (GET, POST, PUT, DELETE, Authorization)</code>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-800 space-y-2">
                <div class="text-xs font-bold text-slate-300">Uji Preflight &amp; CORS Header Sekarang:</div>
                <div class="flex gap-2">
                    <input type="text" id="w13CorsOriginInput" value="http://localhost:3000" class="flex-1 px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono">
                    <button type="button" onclick="testCorsPreflight()" class="px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition-colors">
                        <i class="fa-solid fa-vial mr-1"></i> Uji CORS
                    </button>
                </div>
                <div id="w13CorsTestResult" class="text-[11px] font-mono p-2.5 rounded-lg bg-slate-950 border border-slate-800 text-slate-400">
                    Klik "Uji CORS" untuk memverifikasi header Access-Control-Allow-Origin.
                </div>
            </div>
        </div>

        <!-- Task 02 & 03: Interactive JWT + CRUD Program API (7 cols) -->
        <div class="lg:col-span-7 bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-800 pb-3">
                <div>
                    <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                        <i class="fa-solid fa-plug-circle-bolt text-emerald-400"></i>
                        Task 02 &amp; 03: Live Program API CRUD (Fetch + JWT + FormData)
                    </h2>
                    <p class="text-xs text-slate-400">Login untuk memperoleh JWT Bearer Token, lalu kelola data <code>programs</code> melalui REST API.</p>
                </div>
                <span id="w13LaravelJwtBadge" class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                    Belum Login
                </span>
            </div>

            <!-- Login Row -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <input type="email" id="w13AuthEmail" value="user@example.com" placeholder="Email" class="px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white">
                <input type="password" id="w13AuthPass" value="password" placeholder="Password" class="px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white">
                <div class="flex gap-2">
                    <button type="button" onclick="w13Login()" class="flex-1 py-2 px-3 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-colors">
                        <i class="fa-solid fa-key mr-1"></i> Login JWT
                    </button>
                    <button type="button" onclick="w13LoadPrograms()" class="py-2 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-colors" title="GET /api/programs">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </button>
                </div>
            </div>

            <!-- Form Create / Update Program (POST / PUT + FormData) -->
            <form id="w13CrudForm" onsubmit="w13SaveProgram(event)" class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 space-y-3">
                <input type="hidden" id="w13EditId">
                <div class="flex items-center justify-between">
                    <span id="w13FormHeading" class="text-xs font-bold text-cyan-400 uppercase tracking-wider">Tambah Program Baru (POST /api/programs)</span>
                    <button type="button" id="w13CancelEditBtn" onclick="w13ResetForm()" class="hidden text-[11px] text-slate-400 hover:text-white">Batal Edit</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" id="w13Name" required placeholder="Nama program..." class="px-3 py-2 bg-slate-950 border border-slate-700 rounded-lg text-xs text-white">
                    <input type="file" id="w13Image" accept="image/*" class="px-2.5 py-1.5 bg-slate-950 border border-slate-700 rounded-lg text-xs text-slate-300 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-bold file:bg-sky-600 file:text-white">
                </div>
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <input type="text" id="w13Desc" placeholder="Deskripsi program..." class="flex-1 px-3 py-2 bg-slate-950 border border-slate-700 rounded-lg text-xs text-white">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-gradient-to-r from-sky-500 to-cyan-500 text-slate-950 text-xs font-black hover:brightness-110 transition-all whitespace-nowrap">
                        <i class="fa-solid fa-paper-plane mr-1"></i> Simpan via API
                    </button>
                </div>
            </form>

            <!-- Live Programs Table -->
            <div class="overflow-x-auto rounded-xl border border-slate-800">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900 text-slate-400 uppercase text-[11px]">
                        <tr>
                            <th class="py-2.5 px-3">ID</th>
                            <th class="py-2.5 px-3">Gambar</th>
                            <th class="py-2.5 px-3">Nama Program</th>
                            <th class="py-2.5 px-3">Deskripsi</th>
                            <th class="py-2.5 px-3 text-right">Aksi CRUD</th>
                        </tr>
                    </thead>
                    <tbody id="w13TableBody" class="divide-y divide-slate-800 bg-slate-950/60">
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-500">Klik <strong>Login JWT</strong> untuk memuat data <code>GET /api/programs</code>.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Console Viewer & Checklist Week 13 -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl flex flex-col">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-800">
                <span class="text-xs font-mono text-slate-300"><i class="fa-solid fa-terminal text-sky-400 mr-1.5"></i> Live Fetch API &amp; JSON Response Console</span>
                <span id="w13ConsoleStatus" class="text-xs font-bold text-slate-400">READY</span>
            </div>
            <pre id="w13Console" class="w-full h-72 p-4 rounded-xl bg-slate-950 font-mono text-xs text-slate-300 overflow-auto border border-slate-800 leading-relaxed">// Output request/response JSON akan tampil di sini.</pre>
        </div>

        <div class="lg:col-span-5 bg-brand-card rounded-2xl border border-slate-700/60 p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-base font-extrabold text-white flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-emerald-400"></i>
                    Target Akhir Week 13
                </h3>
                <span id="w13CheckBadge" class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">0 / 8</span>
            </div>
            <div class="space-y-2 text-xs text-slate-300" id="w13Checklist">
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_cors" class="rounded bg-slate-950 border-slate-700"> <span>Tidak ada error CORS (<code>config/cors.php</code> aktif)</span></label>
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_connect" class="rounded bg-slate-950 border-slate-700"> <span>Frontend terhubung dengan Laravel via Fetch API</span></label>
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_login" class="rounded bg-slate-950 border-slate-700"> <span>Login menggunakan API/JWT berhasil (<code>POST /api/login</code>)</span></label>
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_bearer" class="rounded bg-slate-950 border-slate-700"> <span>API dilindungi diakses dengan Bearer Token</span></label>
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_get" class="rounded bg-slate-950 border-slate-700"> <span>Data program tampil dari database (<code>GET</code>)</span></label>
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_post" class="rounded bg-slate-950 border-slate-700"> <span>Fitur tambah data berhasil (<code>POST</code> / <code>FormData</code>)</span></label>
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_put" class="rounded bg-slate-950 border-slate-700"> <span>Fitur edit data berhasil (<code>PUT</code> / <code>_method=PUT</code>)</span></label>
                <label class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-900/70 border border-slate-800"><input type="checkbox" id="t_del" class="rounded bg-slate-950 border-slate-700"> <span>Fitur hapus data berhasil (<code>DELETE</code>)</span></label>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let w13Token = localStorage.getItem('autogloss_jwt_token') || null;
    let w13Items = [];

    function escHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    function markCheck(id) {
        const el = document.getElementById(id);
        if (el) el.checked = true;
        const all = document.querySelectorAll('#w13Checklist input[type="checkbox"]');
        const done = [...all].filter(c => c.checked).length;
        document.getElementById('w13CheckBadge').innerText = `${done} / ${all.length}`;
    }

    function logW13(method, url, status, body) {
        document.getElementById('w13ConsoleStatus').innerText = `${method} · HTTP ${status}`;
        document.getElementById('w13Console').innerText =
            `[${new Date().toLocaleTimeString()}] ${method} ${url}\nHTTP Status: ${status}\n\n` +
            JSON.stringify(body, null, 2);
    }

    async function testCorsPreflight() {
        const origin = document.getElementById('w13CorsOriginInput').value.trim();
        const out = document.getElementById('w13CorsTestResult');
        try {
            const res = await fetch('/api/programs', {
                method: 'OPTIONS',
                headers: {
                    'Origin': origin,
                    'Access-Control-Request-Method': 'GET',
                    'Access-Control-Request-Headers': 'Authorization, Content-Type'
                }
            });
            const allowOrigin = res.headers.get('Access-Control-Allow-Origin') || '(tidak diset / same-origin)';
            out.innerHTML = `<span class="text-emerald-400">HTTP ${res.status}</span> · Access-Control-Allow-Origin: <strong>${escHtml(allowOrigin)}</strong>`;
            markCheck('t_cors');
        } catch (err) {
            out.innerHTML = `<span class="text-rose-400">Error: ${escHtml(err.message)}</span>`;
        }
    }

    async function w13Login() {
        const email = document.getElementById('w13AuthEmail').value.trim();
        const password = document.getElementById('w13AuthPass').value;
        const res = await fetch('/api/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        const data = await res.json();
        logW13('POST', '/api/login', res.status, data);
        if (res.ok && data.access_token) {
            w13Token = data.access_token;
            localStorage.setItem('autogloss_jwt_token', w13Token);
            document.getElementById('w13LaravelJwtBadge').innerText = 'JWT Aktif';
            document.getElementById('w13LaravelJwtBadge').className = 'px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30';
            markCheck('t_login');
            markCheck('t_connect');
            await w13LoadPrograms();
        }
    }

    async function w13LoadPrograms() {
        if (!w13Token) {
            alert('Klik Login JWT terlebih dahulu.');
            return;
        }
        const res = await fetch('/api/programs', {
            headers: { 'Authorization': `Bearer ${w13Token}`, 'Accept': 'application/json' }
        });
        const data = await res.json();
        logW13('GET', '/api/programs', res.status, data);
        if (res.ok) {
            w13Items = data.data || [];
            markCheck('t_bearer');
            markCheck('t_get');
            renderW13Table();
        }
    }

    function renderW13Table() {
        const tbody = document.getElementById('w13TableBody');
        if (!w13Items.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada data program.</td></tr>';
            return;
        }
        tbody.innerHTML = w13Items.map(p => `
            <tr>
                <td class="py-2.5 px-3 font-mono text-emerald-400">#${p.id}</td>
                <td class="py-2.5 px-3">${p.image_url ? `<img src="${escHtml(p.image_url)}" class="w-12 h-8 object-cover rounded border border-slate-700">` : '-'}</td>
                <td class="py-2.5 px-3 font-bold text-white">${escHtml(p.name)}</td>
                <td class="py-2.5 px-3 text-slate-400">${escHtml(p.description || '-')}</td>
                <td class="py-2.5 px-3 text-right space-x-1">
                    <button type="button" onclick="w13Edit(${p.id})" class="px-2.5 py-1 rounded bg-sky-500/20 text-sky-300 hover:bg-sky-500/30">Edit</button>
                    <button type="button" onclick="w13Delete(${p.id})" class="px-2.5 py-1 rounded bg-rose-500/20 text-rose-300 hover:bg-rose-500/30">Hapus</button>
                </td>
            </tr>
        `).join('');
    }

    function w13Edit(id) {
        const p = w13Items.find(x => Number(x.id) === Number(id));
        if (!p) return;
        document.getElementById('w13EditId').value = p.id;
        document.getElementById('w13Name').value = p.name;
        document.getElementById('w13Desc').value = p.description || '';
        document.getElementById('w13FormHeading').innerText = `Edit Program #${p.id} (PUT /api/programs/${p.id})`;
        document.getElementById('w13CancelEditBtn').classList.remove('hidden');
    }

    function w13ResetForm() {
        document.getElementById('w13EditId').value = '';
        document.getElementById('w13CrudForm').reset();
        document.getElementById('w13FormHeading').innerText = 'Tambah Program Baru (POST /api/programs)';
        document.getElementById('w13CancelEditBtn').classList.add('hidden');
    }

    async function w13SaveProgram(e) {
        e.preventDefault();
        if (!w13Token) {
            alert('Login JWT terlebih dahulu!');
            return;
        }
        const id = document.getElementById('w13EditId').value;
        const name = document.getElementById('w13Name').value.trim();
        const description = document.getElementById('w13Desc').value.trim();
        const file = document.getElementById('w13Image').files[0];

        let url = id ? `/api/programs/${id}` : '/api/programs';
        let method = id ? 'PUT' : 'POST';
        let headers = { 'Authorization': `Bearer ${w13Token}`, 'Accept': 'application/json' };
        let body;

        if (file) {
            const fd = new FormData();
            if (id) fd.append('_method', 'PUT');
            fd.append('name', name);
            fd.append('description', description);
            fd.append('image', file);
            method = 'POST';
            body = fd;
        } else {
            headers['Content-Type'] = 'application/json';
            body = JSON.stringify({ name, description });
        }

        const res = await fetch(url, { method, headers, body });
        const data = await res.json();
        logW13(id ? 'PUT' : 'POST', url, res.status, data);
        if (res.ok) {
            markCheck(id ? 't_put' : 't_post');
            w13ResetForm();
            await w13LoadPrograms();
        }
    }

    async function w13Delete(id) {
        if (!w13Token || !confirm(`Hapus Program #${id}?`)) return;
        const res = await fetch(`/api/programs/${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${w13Token}`, 'Accept': 'application/json' }
        });
        const data = await res.json();
        logW13('DELETE', `/api/programs/${id}`, res.status, data);
        if (res.ok) {
            markCheck('t_del');
            await w13LoadPrograms();
        }
    }

    document.querySelectorAll('#w13Checklist input').forEach(cb => cb.addEventListener('change', () => {
        const all = document.querySelectorAll('#w13Checklist input[type="checkbox"]');
        const done = [...all].filter(c => c.checked).length;
        document.getElementById('w13CheckBadge').innerText = `${done} / ${all.length}`;
    }));

    if (w13Token) {
        document.getElementById('w13LaravelJwtBadge').innerText = 'JWT Aktif';
        document.getElementById('w13LaravelJwtBadge').className = 'px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30';
        w13LoadPrograms();
    }
</script>
@endsection
