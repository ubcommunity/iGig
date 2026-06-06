<?php

namespace Tests\Feature;

use App\Http\Helpers\UploadFile;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * The upload helper re-encodes raster images to WebP while leaving other types
 * (and disabled conversion) untouched. Writes to a throwaway public subfolder
 * that is cleaned up after each test.
 */
class WebpUploadTest extends TestCase
{
    private string $dir = 'assets/img/webp-test/';

    protected function tearDown(): void
    {
        $abs = public_path($this->dir);
        if (is_dir($abs)) {
            array_map('unlink', glob($abs.'*') ?: []);
            @rmdir($abs);
        }
        parent::tearDown();
    }

    public function test_png_upload_is_converted_to_webp(): void
    {
        config(['image.webp_enabled' => true]);

        $name = UploadFile::store($this->dir, UploadedFile::fake()->image('avatar.png', 64, 64));

        $this->assertStringEndsWith('.webp', $name);
        $path = public_path($this->dir.$name);
        $this->assertFileExists($path);
        $this->assertSame('image/webp', mime_content_type($path));
    }

    public function test_non_raster_type_is_stored_unchanged(): void
    {
        $name = UploadFile::store($this->dir, UploadedFile::fake()->create('icon.svg', 4, 'image/svg+xml'));

        $this->assertStringEndsWith('.svg', $name);
        $this->assertFileExists(public_path($this->dir.$name));
    }

    public function test_conversion_can_be_disabled(): void
    {
        config(['image.webp_enabled' => false]);

        $name = UploadFile::store($this->dir, UploadedFile::fake()->image('photo.jpg', 32, 32));

        $this->assertStringEndsWith('.jpg', $name);
    }
}
