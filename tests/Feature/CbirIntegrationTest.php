<?php

namespace Tests\Feature;

use App\Models\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CbirIntegrationTest extends TestCase
{
    public function test_upload_sends_image_to_flask_and_saves_512_features(): void
    {
        $endpoint = parse_url(config('services.cbir.url'));
        $socket = @fsockopen(
            $endpoint['host'] ?? '127.0.0.1',
            $endpoint['port'] ?? 80,
            $errorCode,
            $errorMessage,
            1
        );

        if ($socket === false) {
            $this->markTestSkipped('Server Flask tidak sedang berjalan.');
        }

        fclose($socket);

        $connection = DB::connection();
        $connection->beginTransaction();
        Storage::fake('public');
        $name = 'cbir-integration-'.bin2hex(random_bytes(6));

        try {
            $this->post(route('images.store'), [
                'name' => $name,
                'description' => 'Integration test',
                'image' => UploadedFile::fake()->image('integration.png', 32, 32),
            ])
                ->assertRedirect(route('images.index'))
                ->assertSessionHas('success', 'Gambar dan 512 fiturnya berhasil disimpan.');

            $image = Image::where('name', $name)->firstOrFail();

            $this->assertIsArray($image->features);
            $this->assertCount(512, $image->features);
            Storage::disk('public')->assertExists($image->image_path);
        } finally {
            while ($connection->transactionLevel() > 0) {
                $connection->rollBack();
            }

            Storage::disk('public')->deleteDirectory('images');
        }

        $this->assertDatabaseMissing('images', ['name' => $name]);
    }
}
