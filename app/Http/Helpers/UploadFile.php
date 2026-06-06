<?php

namespace App\Http\Helpers;

use Intervention\Image\ImageManagerStatic;

class UploadFile
{
  /**
   * Extensions that must never be written to a web-served directory
   * (server-side scripts / executables that could lead to RCE or stored XSS).
   */
  protected const BLOCKED_EXTENSIONS = [
    'php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'phps', 'phar', 'pht',
    'cgi', 'pl', 'py', 'sh', 'asp', 'aspx', 'jsp', 'exe', 'htaccess', 'svgz',
  ];

  /** Raster types re-encoded to WebP on upload (others are stored unchanged). */
  protected const WEBP_SOURCE_EXTENSIONS = ['jpg', 'jpeg', 'png'];

  /**
   * Derive a safe storage extension: never trust the client extension for
   * blocked types — fall back to one guessed from the file's real content,
   * and neutralise to `.bin` if that is still dangerous.
   */
  public static function safeExtension($file): string
  {
    $extension = strtolower((string) $file->getClientOriginalExtension());

    if ($extension === '' || in_array($extension, self::BLOCKED_EXTENSIONS, true)) {
      $extension = strtolower((string) ($file->guessExtension() ?: 'bin'));
    }

    if ($extension === '' || in_array($extension, self::BLOCKED_EXTENSIONS, true)) {
      $extension = 'bin';
    }

    return $extension;
  }

  public static function store($directory, $file)
  {
    $directory = public_path($directory);

    @mkdir($directory, 0775, true);

    if (($webp = self::storeAsWebp($directory, $file)) !== null) {
      return $webp;
    }

    $fileName = uniqid() . '.' . self::safeExtension($file);
    $file->move($directory, $fileName);

    return $fileName;
  }

  public static function update($directory, $newFile, $oldFile)
  {
    $directory = public_path($directory);
    @unlink($directory . $oldFile);

    @mkdir($directory, 0775, true);

    if (($webp = self::storeAsWebp($directory, $newFile)) !== null) {
      return $webp;
    }

    $fileName = uniqid() . '.' . self::safeExtension($newFile);
    $newFile->move($directory, $fileName);

    return $fileName;
  }

  /**
   * Re-encode a JPEG/PNG upload to WebP and save it, returning the new file
   * name. Returns null when conversion is disabled, the type is not eligible,
   * GD lacks WebP support, or anything fails — callers then fall back to a
   * plain move so an upload is never lost to a conversion error.
   */
  protected static function storeAsWebp(string $directory, $file): ?string
  {
    if (! config('image.webp_enabled', true) || ! function_exists('imagewebp')) {
      return null;
    }

    $extension = strtolower((string) $file->getClientOriginalExtension());

    if (! in_array($extension, self::WEBP_SOURCE_EXTENSIONS, true)) {
      return null;
    }

    try {
      $fileName = uniqid() . '.webp';
      $quality = (int) config('image.webp_quality', 82);

      ImageManagerStatic::configure(['driver' => 'gd']);
      ImageManagerStatic::make($file->getRealPath())
        ->encode('webp', $quality)
        ->save(rtrim($directory, '/') . '/' . $fileName);

      return $fileName;
    } catch (\Throwable $e) {
      return null;
    }
  }
}
