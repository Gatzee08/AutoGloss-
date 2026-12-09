<?php

putenv('DB_CONNECTION=sqlite');
$_ENV['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_CONNECTION'] = 'sqlite';

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

echo "\n============================================================\n";
echo "   AUTOGLOSS - PENGUJIAN OTOMATIS WEEK 13: CORS & API INTEGRATION\n";
echo "============================================================\n\n";

function w13Request($app, $method, $uri, $data = [], $headers = [], $files = []) {
    $isMultipart = !empty($files);
    $server = [
        'REQUEST_METHOD' => $method,
        'HTTP_ACCEPT' => 'application/json',
    ];
    if (!$isMultipart) {
        $server['CONTENT_TYPE'] = 'application/json';
    }

    foreach ($headers as $key => $val) {
        $server['HTTP_' . strtoupper(str_replace('-', '_', $key))] = $val;
    }

    if ($isMultipart) {
        $request = Request::create($uri, $method, $data, [], $files, $server);
    } else {
        $content = !empty($data) ? json_encode($data) : null;
        $request = Request::create($uri, $method, [], [], [], $server, $content);
    }

    $response = $app->handle($request);
    return [
        'status' => $response->getStatusCode(),
        'headers' => $response->headers->all(),
        'body' => json_decode($response->getContent(), true),
    ];
}

$allPassed = true;

// TEST 1: Preflight CORS OPTIONS request dari frontend http://localhost:3000
echo "[TEST 1] Task 01 - Preflight CORS OPTIONS /api/programs (Origin: http://localhost:3000)...\n";
$corsRes = w13Request($app, 'OPTIONS', '/api/programs', [], [
    'Origin' => 'http://localhost:3000',
    'Access-Control-Request-Method' => 'GET',
    'Access-Control-Request-Headers' => 'Authorization, Content-Type',
]);
$allowOrigin = $corsRes['headers']['access-control-allow-origin'][0] ?? null;
if ($corsRes['status'] === 204 && $allowOrigin === 'http://localhost:3000') {
    echo "  -> SUCCESS (HTTP 204): Access-Control-Allow-Origin = {$allowOrigin}\n";
} else {
    echo "  -> FAILED: Status {$corsRes['status']}, Allow-Origin=" . var_export($allowOrigin, true) . "\n";
    $allPassed = false;
}

// TEST 2: Login JWT (POST /api/login) dengan Origin lintas domain
echo "\n[TEST 2] Task 02 - Login JWT POST /api/login (Cross-Origin)...\n";
$loginRes = w13Request($app, 'POST', '/api/login', [
    'email' => 'user@example.com',
    'password' => 'password',
], ['Origin' => 'http://localhost:3000']);
$token = $loginRes['body']['access_token'] ?? null;
$loginCors = $loginRes['headers']['access-control-allow-origin'][0] ?? null;
if ($loginRes['status'] === 200 && !empty($token) && $loginCors === 'http://localhost:3000') {
    echo "  -> SUCCESS (HTTP 200): JWT diterima & header CORS aktif.\n";
} else {
    echo "  -> FAILED: " . json_encode($loginRes) . "\n";
    $allPassed = false;
}

// TEST 3: GET /api/programs dengan Bearer Token
echo "\n[TEST 3] Task 02 - GET /api/programs dengan Bearer Token...\n";
$getRes = w13Request($app, 'GET', '/api/programs', [], [
    'Origin' => 'http://localhost:3000',
    'Authorization' => 'Bearer ' . $token,
]);
if ($getRes['status'] === 200 && isset($getRes['body']['data']) && is_array($getRes['body']['data'])) {
    echo "  -> SUCCESS (HTTP 200): " . count($getRes['body']['data']) . " program dimuat dari DB.\n";
} else {
    echo "  -> FAILED: " . json_encode($getRes) . "\n";
    $allPassed = false;
}

// TEST 4: POST /api/programs via FormData (Create + Upload Gambar)
echo "\n[TEST 4] Task 03 - POST /api/programs via FormData (Create + Upload)...\n";
$validPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
$tmpPng = storage_path('app/w13_test.png');
file_put_contents($tmpPng, $validPng);
$pngFile = new UploadedFile($tmpPng, 'w13-test.png', 'image/png', null, true);

$postRes = w13Request($app, 'POST', '/api/programs', [
    'name' => 'Program W13 CLI Test',
    'description' => 'Dibuat via POST FormData API',
], [
    'Origin' => 'http://localhost:3000',
    'Authorization' => 'Bearer ' . $token,
], ['image' => $pngFile]);
@unlink($tmpPng);

$createdId = $postRes['body']['data']['id'] ?? null;
$createdImage = $postRes['body']['data']['image'] ?? null;
if ($postRes['status'] === 201 && $createdId && $createdImage && Storage::disk('public')->exists($createdImage)) {
    echo "  -> SUCCESS (HTTP 201): Program #{$createdId} dibuat & file disimpan ({$createdImage}).\n";
} else {
    echo "  -> FAILED: " . json_encode($postRes) . "\n";
    $allPassed = false;
}

// TEST 5: PUT /api/programs/{id} (Edit Data)
echo "\n[TEST 5] Task 03 - PUT /api/programs/{$createdId} (Update)...\n";
$putRes = w13Request($app, 'PUT', "/api/programs/{$createdId}", [
    'name' => 'Program W13 CLI Updated',
    'description' => 'Diperbarui via PUT JSON',
], [
    'Origin' => 'http://localhost:3000',
    'Authorization' => 'Bearer ' . $token,
]);
if ($putRes['status'] === 200 && ($putRes['body']['data']['name'] ?? '') === 'Program W13 CLI Updated') {
    echo "  -> SUCCESS (HTTP 200): Data program berhasil diperbarui.\n";
} else {
    echo "  -> FAILED: " . json_encode($putRes) . "\n";
    $allPassed = false;
}

// TEST 6: DELETE /api/programs/{id} (Hapus Data + File)
echo "\n[TEST 6] Task 03 - DELETE /api/programs/{$createdId} (Delete)...\n";
$delRes = w13Request($app, 'DELETE', "/api/programs/{$createdId}", [], [
    'Origin' => 'http://localhost:3000',
    'Authorization' => 'Bearer ' . $token,
]);
if ($delRes['status'] === 200 && !Storage::disk('public')->exists($createdImage)) {
    echo "  -> SUCCESS (HTTP 200): Program & file test berhasil dihapus.\n";
} else {
    echo "  -> FAILED: " . json_encode($delRes) . "\n";
    $allPassed = false;
}

echo "\n------------------------------------------------------------\n";
if ($allPassed) {
    echo " HASIL AKHIR: 6/6 PENGUJIAN WEEK 13 LULUS (100% PASS)!\n";
    echo " CORS, Fetch/JSON, JWT Bearer, FormData & CRUD API Siap Digunakan.\n";
} else {
    echo " HASIL AKHIR: Ada pengujian yang gagal.\n";
}
echo "------------------------------------------------------------\n\n";
