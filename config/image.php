<?php

return [

  /*
  |--------------------------------------------------------------------------
  | WebP upload conversion
  |--------------------------------------------------------------------------
  |
  | When enabled, JPEG/PNG uploads handled by App\Http\Helpers\UploadFile are
  | re-encoded to WebP (smaller, same visual quality) before being stored.
  | SVG/GIF/ICO and other types are left untouched, and any conversion failure
  | falls back to storing the original file. Requires GD with WebP support.
  |
  */

  'webp_enabled' => (bool) env('IMAGE_WEBP_ENABLED', true),

  // 0-100; ~82 is a good size/quality balance for photographic content.
  'webp_quality' => (int) env('IMAGE_WEBP_QUALITY', 82),

];
