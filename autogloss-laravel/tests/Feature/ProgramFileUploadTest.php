<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramFileUploadTest extends TestCase
{
    /**
     * Valid 1x1 PNG binary (works even when PHP GD extension is disabled).
     */
    private function fakePngContent(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    }

    public function test_programs_index_displays_uploaded_images(): void
    {
        $response = $this->get('/programs');
        $response->assertStatus(200);
        $response->assertSee('Program A');
        $response->assertSee('/storage/programs/');
    }

    public function test_validation_rejects_missing_image_on_store(): void
    {
        $response = $this->post('/programs', [
            'name' => 'Program Tanpa Gambar',
            'description' => 'Harus ditolak rule required',
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_validation_rejects_non_image_pdf_file(): void
    {
        Storage::fake('public');

        $pdf = UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf');

        $response = $this->post('/programs', [
            'name' => 'Program PDF',
            'description' => 'Harus ditolak rule image',
            'image' => $pdf,
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_validation_rejects_image_larger_than_2048_kb(): void
    {
        Storage::fake('public');

        // > 2048 KB (3072 KB)
        $largePng = UploadedFile::fake()->createWithContent(
            'large.png',
            $this->fakePngContent() . str_repeat("\0", 3072 * 1024)
        );

        $response = $this->post('/programs', [
            'name' => 'Program Gambar Besar',
            'description' => 'Harus ditolak rule max:2048',
            'image' => $largePng,
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_valid_image_upload_stores_file_and_saves_path_and_crud_works(): void
    {
        Storage::fake('public');

        $png = UploadedFile::fake()->createWithContent('program-baru.png', $this->fakePngContent());

        // CREATE (Store)
        $storeResponse = $this->post('/programs', [
            'name' => 'Program Test Upload W12',
            'description' => 'Deskripsi program test file upload',
            'image' => $png,
        ]);

        $storeResponse->assertRedirect('/programs');

        $program = Program::where('name', 'Program Test Upload W12')->first();
        $this->assertNotNull($program);
        $this->assertStringStartsWith('programs/', $program->image);
        Storage::disk('public')->assertExists($program->image);

        // READ (Index & Show)
        $this->get('/programs')->assertStatus(200)->assertSee($program->image);
        $this->get('/programs/' . $program->id)->assertStatus(200)->assertSee('storage/app/public/' . $program->image);

        // UPDATE (without replacing image - keeps old path)
        $updateResponse = $this->put('/programs/' . $program->id, [
            'name' => 'Program Test Upload W12 Updated',
            'description' => 'Deskripsi diperbarui',
        ]);
        $updateResponse->assertRedirect('/programs');
        $program->refresh();
        $this->assertEquals('Program Test Upload W12 Updated', $program->name);
        Storage::disk('public')->assertExists($program->image);

        // DELETE
        $oldPath = $program->image;
        $deleteResponse = $this->delete('/programs/' . $program->id);
        $deleteResponse->assertRedirect('/programs');
        $this->assertNull(Program::find($program->id));
        Storage::disk('public')->assertMissing($oldPath);
    }
}
