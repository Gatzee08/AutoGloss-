<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Week13CorsAndApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function fakePngContent(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    }

    private function createDemoUserAndLogin(): string
    {
        User::create([
            'name' => 'Demo User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);

        $loginRes = $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $loginRes->assertStatus(200);
        return $loginRes->json('access_token');
    }

    public function test_01_cors_preflight_allows_configured_frontend_origins(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Access-Control-Request-Method' => 'GET',
            'Access-Control-Request-Headers' => 'Authorization, Content-Type',
        ])->options('/api/programs');

        $response->assertStatus(204);
        $response->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');

        $liveServer = $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'Authorization, Content-Type',
        ])->options('/api/programs');

        $liveServer->assertStatus(204);
        $liveServer->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5500');
    }

    public function test_02_cors_blocks_untrusted_external_origin(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'https://evil.example.com',
            'Access-Control-Request-Method' => 'GET',
        ])->options('/api/programs');

        $this->assertNull($response->headers->get('Access-Control-Allow-Origin'));
    }

    public function test_03_protected_api_returns_401_with_cors_header_when_missing_token(): void
    {
        $response = $this->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/programs');

        $response->assertStatus(401)
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000')
            ->assertJson(['message' => 'Unauthorized']);
    }

    public function test_04_full_crud_program_api_with_jwt_json_and_formdata(): void
    {
        Storage::fake('public');
        $token = $this->createDemoUserAndLogin();

        Program::create([
            'name' => 'Program Awal',
            'description' => 'Program dari database',
            'image' => null,
        ]);

        // READ (GET /api/programs) with Origin + Bearer token
        $getRes = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/programs');

        $getRes->assertStatus(200)
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000')
            ->assertJsonFragment(['name' => 'Program Awal']);

        // CREATE via JSON (POST /api/programs)
        $postJsonRes = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/programs', [
            'name' => 'Program JSON W13',
            'description' => 'Dikirim sebagai application/json',
        ]);

        $postJsonRes->assertStatus(201)
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000')
            ->assertJsonPath('data.name', 'Program JSON W13');

        $jsonProgramId = $postJsonRes->json('data.id');

        // CREATE via FormData (POST /api/programs with image)
        $png = UploadedFile::fake()->createWithContent('w13-banner.png', $this->fakePngContent());
        $postFormRes = $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->post('/api/programs', [
            'name' => 'Program FormData W13',
            'description' => 'Dikirim via FormData dengan gambar',
            'image' => $png,
        ]);

        $postFormRes->assertStatus(201)
            ->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5500');

        $formProgramId = $postFormRes->json('data.id');
        $storedPath = $postFormRes->json('data.image');
        $this->assertNotEmpty($storedPath);
        Storage::disk('public')->assertExists($storedPath);

        // UPDATE via PUT JSON
        $putRes = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/programs/' . $jsonProgramId, [
            'name' => 'Program JSON W13 Updated',
            'description' => 'Deskripsi diperbarui via PUT',
        ]);

        $putRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Program JSON W13 Updated');

        // UPDATE via POST + _method=PUT (FormData file replacement)
        $newPng = UploadedFile::fake()->createWithContent('w13-updated.png', $this->fakePngContent());
        $putFormRes = $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->post('/api/programs/' . $formProgramId, [
            '_method' => 'PUT',
            'name' => 'Program FormData W13 Updated',
            'description' => 'Gambar diganti via FormData',
            'image' => $newPng,
        ]);

        $putFormRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Program FormData W13 Updated');

        $newStoredPath = $putFormRes->json('data.image');
        Storage::disk('public')->assertMissing($storedPath);
        Storage::disk('public')->assertExists($newStoredPath);

        // DELETE
        $delRes = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson('/api/programs/' . $formProgramId);

        $delRes->assertStatus(200);
        $this->assertNull(Program::find($formProgramId));
        Storage::disk('public')->assertMissing($newStoredPath);
    }

    public function test_05_week13_playground_view_renders_successfully(): void
    {
        $response = $this->get('/week13');
        $response->assertStatus(200);
        $response->assertSee('CORS');
        $response->assertSee('API Integration Hub');
    }
}
