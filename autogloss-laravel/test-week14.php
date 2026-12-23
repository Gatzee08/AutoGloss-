<?php

putenv('DB_CONNECTION=sqlite');
$_ENV['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_CONNECTION'] = 'sqlite';

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

echo "\n============================================================\n";
echo "   AUTOGLOSS - PENGUJIAN OTOMATIS WEEK 14: SEO & PERFORMANCE\n";
echo "============================================================\n\n";

function w14Get($app, $uri, $headers = []) {
    $server = ['REQUEST_METHOD' => 'GET'];
    foreach ($headers as $k => $v) {
        $server['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }
    $request = Request::create($uri, 'GET', [], [], [], $server);
    $response = $app->handle($request);
    return [
        'status' => $response->getStatusCode(),
        'headers' => $response->headers->all(),
        'body' => $response->getContent(),
    ];
}

$allPassed = true;

// TEST 1: Kolom slug pada tabel programs & auto-slug di Model Program
echo "[TEST 1] Task URL Structure - Cek kolom 'slug' & auto-generation...\n";
$hasSlug = Schema::hasColumn('programs', 'slug');
$firstProgram = Program::orderBy('id')->first();
if ($hasSlug && $firstProgram && !empty($firstProgram->slug)) {
    echo "  -> SUCCESS: Kolom 'slug' aktif. Contoh: Program #{$firstProgram->id} -> /programs/{$firstProgram->slug}\n";
} else {
    echo "  -> FAILED: hasSlug=" . ($hasSlug ? 'Y' : 'N') . ", firstProgram=" . ($firstProgram?->slug ?? 'null') . "\n";
    $allPassed = false;
}

// TEST 2: Halaman /programs (Metadata, Heading Hierarchy, Semantic HTML, Image Alt & Dimensi)
echo "\n[TEST 2] Task Metadata, Heading, Semantic HTML & Image SEO pada /programs...\n";
$progPage = w14Get($app, '/programs');
$body = $progPage['body'];
$titleMatch = preg_match('/<title>([^<]+)<\/title>/i', $body, $titleCaps);
$hasTitle = $titleMatch && str_contains($titleCaps[1], 'Program');
$hasMetaDesc = (bool) preg_match('/<meta\s+name="description"\s+content="[^"]{30,}"/i', $body);
$hasCanonical = (bool) preg_match('/<link\s+rel="canonical"\s+href="[^"]+"/i', $body);
$h1Count = preg_match_all('/<h1\b/i', $body);
$hasH2 = (bool) preg_match('/<h2\b/i', $body);
$hasSemantic = str_contains($body, '<header') && str_contains($body, '<nav') && str_contains($body, '<main') && str_contains($body, '<article') && str_contains($body, '<footer');
$hasImgAttrs = str_contains($body, 'width="800"') && str_contains($body, 'height="450"') && str_contains($body, 'decoding="async"');

if ($progPage['status'] === 200 && $hasTitle && $hasMetaDesc && $hasCanonical && $h1Count === 1 && $hasH2 && $hasSemantic && $hasImgAttrs) {
    echo "  -> SUCCESS (HTTP 200): Title, Meta Description, Canonical, 1x H1 + H2, Semantic HTML (<header><nav><main><article><footer>), dan atribut gambar terverifikasi.\n";
} else {
    echo "  -> FAILED: status={$progPage['status']}, title=" . ($hasTitle ? 'Y' : 'N') . ", desc=" . ($hasMetaDesc ? 'Y' : 'N') . ", canonical=" . ($hasCanonical ? 'Y' : 'N') . ", h1={$h1Count}, h2=" . ($hasH2 ? 'Y' : 'N') . ", semantic=" . ($hasSemantic ? 'Y' : 'N') . ", imgAttrs=" . ($hasImgAttrs ? 'Y' : 'N') . "\n";
    $allPassed = false;
}

// TEST 3: Detail Program via Slug & 301 Redirect dari ID Numerik
echo "\n[TEST 3] Task URL Slug & 301 Redirect (/programs/{id} -> /programs/{slug})...\n";
if ($firstProgram) {
    $slugRes = w14Get($app, '/programs/' . $firstProgram->slug);
    $idRes = w14Get($app, '/programs/' . $firstProgram->id);
    $loc = $idRes['headers']['location'][0] ?? '';

    if ($slugRes['status'] === 200 && $idRes['status'] === 301 && str_ends_with($loc, '/programs/' . $firstProgram->slug)) {
        echo "  -> SUCCESS: /programs/{$firstProgram->slug} (200 OK) & /programs/{$firstProgram->id} (301 -> {$loc}).\n";
    } else {
        echo "  -> FAILED: slugStatus={$slugRes['status']}, idStatus={$idRes['status']}, location={$loc}\n";
        $allPassed = false;
    }
} else {
    echo "  -> FAILED: Tidak ada data Program untuk diuji.\n";
    $allPassed = false;
}

// TEST 4: Technical SEO (sitemap.xml & robots.txt)
echo "\n[TEST 4] Task Technical SEO - Cek /sitemap.xml & public/robots.txt...\n";
$sitemapRes = w14Get($app, '/sitemap.xml');
$robotsPath = public_path('robots.txt');
$robotsOk = file_exists($robotsPath) && str_contains(file_get_contents($robotsPath), 'Sitemap:');
$sitemapOk = $sitemapRes['status'] === 200
    && str_contains($sitemapRes['headers']['content-type'][0] ?? '', 'xml')
    && $firstProgram
    && str_contains($sitemapRes['body'], '/programs/' . $firstProgram->slug);

if ($sitemapOk && $robotsOk) {
    echo "  -> SUCCESS: /sitemap.xml (HTTP 200 XML) memuat URL slug program & robots.txt valid.\n";
} else {
    echo "  -> FAILED: sitemapOk=" . ($sitemapOk ? 'Y' : 'N') . ", robotsOk=" . ($robotsOk ? 'Y' : 'N') . "\n";
    $allPassed = false;
}

// TEST 5: Halaman Audit Week 14 (/week14) & API /api/programs mengembalikan slug
echo "\n[TEST 5] Task Week 14 Audit Hub (/week14) & API Programs Slug...\n";
$w14Res = w14Get($app, '/week14');
$loginReq = Request::create('/api/login', 'POST', [], [], [], [
    'REQUEST_METHOD' => 'POST',
    'HTTP_ACCEPT' => 'application/json',
    'CONTENT_TYPE' => 'application/json',
], json_encode(['email' => 'user@example.com', 'password' => 'password']));
$loginJson = json_decode($app->handle($loginReq)->getContent(), true);
$token = $loginJson['access_token'] ?? '';

$apiRes = w14Get($app, '/api/programs', [
    'Accept' => 'application/json',
    'Authorization' => 'Bearer ' . $token,
]);
$apiJson = json_decode($apiRes['body'], true);
$firstApiSlug = $apiJson['data'][0]['slug'] ?? null;

if ($w14Res['status'] === 200 && $apiRes['status'] === 200 && !empty($firstApiSlug)) {
    echo "  -> SUCCESS: /week14 (HTTP 200) & GET /api/programs mengembalikan field slug ('{$firstApiSlug}').\n";
} else {
    echo "  -> FAILED: w14={$w14Res['status']}, api={$apiRes['status']}, firstApiSlug=" . var_export($firstApiSlug, true) . "\n";
    $allPassed = false;
}

// TEST 6: Cek Frontend SPA (Pem. Web - Copy) SEO files & tags
echo "\n[TEST 6] Task Frontend SPA SEO - Cek Pem. Web - Copy (index.html, robots.txt, sitemap.xml)...\n";
$spaRoot = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Pem. Web - Copy';
$spaHtml = @file_get_contents($spaRoot . DIRECTORY_SEPARATOR . 'index.html') ?: '';
$spaRobots = file_exists($spaRoot . DIRECTORY_SEPARATOR . 'robots.txt');
$spaSitemap = file_exists($spaRoot . DIRECTORY_SEPARATOR . 'sitemap.xml');
$spaH1Ok = preg_match_all('/<h1\b/i', $spaHtml) === 1 && str_contains($spaHtml, 'class="hero-title"');
$spaDeferOk = str_contains($spaHtml, 'src="js/store.js" defer');
$spaCanonOk = str_contains($spaHtml, 'rel="canonical"');

if ($spaRobots && $spaSitemap && $spaH1Ok && $spaDeferOk && $spaCanonOk) {
    echo "  -> SUCCESS: Frontend SPA memiliki 1x H1 hero, canonical, script defer, robots.txt, dan sitemap.xml.\n";
} else {
    echo "  -> FAILED: robots=" . ($spaRobots ? 'Y' : 'N') . ", sitemap=" . ($spaSitemap ? 'Y' : 'N') . ", h1=" . ($spaH1Ok ? 'Y' : 'N') . ", defer=" . ($spaDeferOk ? 'Y' : 'N') . ", canon=" . ($spaCanonOk ? 'Y' : 'N') . "\n";
    $allPassed = false;
}

echo "\n------------------------------------------------------------\n";
if ($allPassed) {
    echo " HASIL AKHIR: 6/6 PENGUJIAN WEEK 14 LULUS (100% PASS)!\n";
    echo " SEO Metadata, Semantic HTML, Slug URL, Sitemap/Robots & CWV Siap!\n";
} else {
    echo " HASIL AKHIR: Ada pengujian yang gagal.\n";
    exit(1);
}
echo "------------------------------------------------------------\n\n";
