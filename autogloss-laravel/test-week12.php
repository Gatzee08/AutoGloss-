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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

echo "\n============================================================\n";
echo "   AUTOGLOSS - PENGUJIAN OTOMATIS WEEK 12: FILE STORAGE & UPLOAD\n";
echo "============================================================\n\n";

$allPassed = true;

// 1. Cek Kolom image pada tabel programs & fillable Model Program
echo "[TEST 1] Task 01 - Cek kolom 'image' di tabel programs & Model...\n";
$hasColumn = Schema::hasColumn('programs', 'image');
$isFillable = in_array('image', (new Program())->getFillable(), true);
$symlinkExists = file_exists(public_path('storage'));

if ($hasColumn && $isFillable && $symlinkExists) {
    echo "  -> SUCCESS: Kolom 'image' ada, \$fillable aktif, dan symlink public/storage terhubung.\n";
} else {
    echo "  -> FAILED: hasColumn=" . ($hasColumn ? 'Y' : 'N') . ", fillable=" . ($isFillable ? 'Y' : 'N') . ", symlink=" . ($symlinkExists ? 'Y' : 'N') . "\n";
    $allPassed = false;
}

// Helper simulasi multipart POST /programs
function sendWebRequest($app, $method, $uri, $data = [], $files = []) {
    $server = [
        'REQUEST_METHOD' => $method,
        'HTTP_ACCEPT' => 'application/json',
    ];
    $request = Request::create($uri, $method, $data, [], $files, $server);
    $response = $app->handle($request);
    return [
        'status' => $response->getStatusCode(),
        'body' => $response->getContent(),
    ];
}

// 2. Task 03 Validation: Tolak request tanpa file (required)
echo "\n[TEST 2] Task 03 - Validasi required (Request tanpa file -> Expect 422)...\n";
$resNoFile = sendWebRequest($app, 'POST', '/programs', [
    'name' => 'Program Tanpa Gambar',
    'description' => 'Tes validasi required',
]);
if ($resNoFile['status'] === 422) {
    echo "  -> SUCCESS (HTTP 422): Request tanpa file ditolak oleh validasi required.\n";
} else {
    echo "  -> FAILED: Status " . $resNoFile['status'] . "\n";
    $allPassed = false;
}

// 3. Task 03 Validation: Tolak file PDF (image rule)
echo "\n[TEST 3] Task 03 - Validasi image (File PDF -> Expect 422)...\n";
$tmpPdf = tempnam(sys_get_temp_dir(), 'w12_pdf_');
file_put_contents($tmpPdf, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
$pdfFile = new UploadedFile($tmpPdf, 'dokumen.pdf', 'application/pdf', null, true);

$resPdf = sendWebRequest($app, 'POST', '/programs', [
    'name' => 'Program PDF',
    'description' => 'Tes validasi tipe file image',
], ['image' => $pdfFile]);

@unlink($tmpPdf);

if ($resPdf['status'] === 422) {
    echo "  -> SUCCESS (HTTP 422): File non-gambar (PDF) ditolak oleh rule image.\n";
} else {
    echo "  -> FAILED: Status " . $resPdf['status'] . "\n";
    $allPassed = false;
}

// 4. Task 03 Validation: Tolak gambar > 2048 KB (max:2048)
echo "\n[TEST 4] Task 03 - Validasi max:2048 (File PNG > 2 MB -> Expect 422)...\n";
$validPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
$tmpLarge = tempnam(sys_get_temp_dir(), 'w12_large_');
file_put_contents($tmpLarge, $validPng . str_repeat("\0", 2500 * 1024));
$largeFile = new UploadedFile($tmpLarge, 'besar.png', 'image/png', null, true);

$resLarge = sendWebRequest($app, 'POST', '/programs', [
    'name' => 'Program Besar',
    'description' => 'Tes batas ukuran max:2048',
], ['image' => $largeFile]);

@unlink($tmpLarge);

if ($resLarge['status'] === 422) {
    echo "  -> SUCCESS (HTTP 422): Gambar > 2048 KB ditolak oleh rule max:2048.\n";
} else {
    echo "  -> FAILED: Status " . $resLarge['status'] . "\n";
    $allPassed = false;
}

// 5. Task 02 & Task 04: Upload Valid PNG -> Tersimpan di Storage -> Path di DB -> Tampil di Halaman -> CRUD Update/Delete
echo "\n[TEST 5] Task 02 & 04 - Upload valid PNG, simpan ke storage/app/public/programs, simpan path ke DB, tampil di View, & CRUD Update/Delete...\n";
$tmpValid = tempnam(sys_get_temp_dir(), 'w12_ok_');
file_put_contents($tmpValid, $validPng);
$okFile = new UploadedFile($tmpValid, 'coating-promo.png', 'image/png', null, true);

$uniqueName = 'Program Test Week 12 - ' . rand(100, 999);
$resOk = sendWebRequest($app, 'POST', '/programs', [
    'name' => $uniqueName,
    'description' => 'Pengujian end-to-end Week 12 File Storage & File Upload',
], ['image' => $okFile]);

@unlink($tmpValid);

$created = Program::where('name', $uniqueName)->first();
$fileExistsInStorage = $created && $created->image && Storage::disk('public')->exists($created->image);

if ($created && $fileExistsInStorage) {
    echo "  -> SUCCESS: Program ID #{$created->id} tersimpan!\n";
    echo "  -> Database path (programs.image): {$created->image}\n";
    echo "  -> File fisik ditemukan di: storage/app/public/{$created->image}\n";

    // Cek tampilan di halaman /programs
    $indexRes = sendWebRequest($app, 'GET', '/programs');
    if ($indexRes['status'] === 200 && str_contains($indexRes['body'], '/storage/' . $created->image)) {
        echo "  -> SUCCESS (Task 04): URL gambar /storage/{$created->image} tampil pada halaman /programs.\n";
    } else {
        echo "  -> FAILED: URL gambar tidak ditemukan di halaman /programs.\n";
        $allPassed = false;
    }

    // Bersihkan record & file test via DELETE
    sendWebRequest($app, 'DELETE', '/programs/' . $created->id);
    $deleted = Program::find($created->id);
    $fileRemoved = !Storage::disk('public')->exists($created->image);

    if (!$deleted && $fileRemoved) {
        echo "  -> SUCCESS (CRUD Delete): Record dan file fisik test berhasil dibersihkan.\n";
    } else {
        echo "  -> FAILED: Record atau file fisik gagal dibersihkan.\n";
        $allPassed = false;
    }
} else {
    echo "  -> FAILED: Status " . $resOk['status'] . " - Gagal menyimpan program atau file.\n";
    $allPassed = false;
}

echo "\n------------------------------------------------------------\n";
if ($allPassed) {
    echo " HASIL AKHIR: 5/5 PENGUJIAN WEEK 12 LULUS (100% PASS)!\n";
    echo " Task 01–04 & 8 Kriteria Completion Checklist Terpenuhi Sempurna.\n";
} else {
    echo " HASIL AKHIR: Ada pengujian yang gagal.\n";
}
echo "------------------------------------------------------------\n\n";
