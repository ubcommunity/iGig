<?php

namespace App\Http\Helpers;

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
    $fileName = uniqid() . '.' . self::safeExtension($file);

    @mkdir($directory, 0775, true);
    $file->move($directory, $fileName);

    return $fileName;
  }

  public static function update($directory, $newFile, $oldFile)
  {
    $directory = public_path($directory);
    @unlink($directory . $oldFile);

    $fileName = uniqid() . '.' . self::safeExtension($newFile);

    @mkdir($directory, 0775, true);
    $newFile->move($directory, $fileName);

    return $fileName;
  }
}
