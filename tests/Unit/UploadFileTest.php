<?php

namespace Tests\Unit;

use App\Http\Helpers\UploadFile;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Uploads must never be stored with an executable/script extension in a
 * web-served directory, regardless of the client-supplied filename.
 */
class UploadFileTest extends TestCase
{
    public function test_php_disguised_as_image_is_neutralized(): void
    {
        $file = UploadedFile::fake()->create('evil.php', 10, 'image/png');

        $this->assertSame('png', UploadFile::safeExtension($file));
    }

    public function test_genuine_php_upload_falls_back_to_bin(): void
    {
        $file = UploadedFile::fake()->create('shell.php', 10, 'application/x-httpd-php');

        $this->assertSame('bin', UploadFile::safeExtension($file));
    }

    public function test_legitimate_image_keeps_its_extension(): void
    {
        $file = UploadedFile::fake()->create('photo.jpg', 10, 'image/jpeg');

        $this->assertContains(UploadFile::safeExtension($file), ['jpg', 'jpeg']);
    }
}
