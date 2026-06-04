#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Models\Blog\Post;
use App\Models\ClientService\Service;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Str;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

date_default_timezone_set('Africa/Nairobi');

const IMPORT_PREFIX = 'freepik-';

function note(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

function fail(string $message, int $code = 1): void
{
    fwrite(STDERR, $message . PHP_EOL);
    exit($code);
}

function ensure_directory(string $path): void
{
    if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
        throw new RuntimeException('Unable to create directory: ' . $path);
    }
}

function import_asset(string $sourceRoot, string $relativePath, string $destinationDir, string $targetStem): ?string
{
    $source = rtrim($sourceRoot, '/') . '/' . ltrim($relativePath, '/');

    if (!file_exists($source)) {
        return null;
    }

    ensure_directory($destinationDir);

    $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION) ?: 'jpg');
    $targetName = IMPORT_PREFIX . $targetStem . '.' . $extension;
    $destination = rtrim($destinationDir, '/') . '/' . $targetName;

    if (!copy($source, $destination)) {
        throw new RuntimeException('Failed to copy file: ' . $source);
    }

    return $targetName;
}

function import_service_images(array $services, string $sourceRoot, string $publicPath): array
{
    $updated = 0;
    $missing = [];

    foreach ($services as $entry) {
        $title = $entry['title'] ?? null;
        if (!$title) {
            continue;
        }

        $service = Service::query()
            ->whereHas('content', function ($query) use ($title) {
                $query->where('title', $title);
            })
            ->first();

        if (!$service) {
            $missing[] = 'Service not found in DB: ' . $title;
            continue;
        }

        $key = $entry['key'] ?? Str::slug($title);
        $files = $entry['files'] ?? [];
        $thumbnail = $files['thumbnail'] ?? null;
        $sliders = $files['slider'] ?? [];

        if ($thumbnail) {
            $thumbName = import_asset(
                $sourceRoot,
                $thumbnail,
                $publicPath . '/assets/img/services/thumbnail-images',
                'service-thumb-' . $key
            );

            if ($thumbName) {
                $service->thumbnail_image = $thumbName;
            } else {
                $missing[] = 'Missing thumbnail: ' . $thumbnail;
            }
        }

        if (is_array($sliders) && count($sliders) > 0) {
            $sliderNames = [];
            foreach ($sliders as $index => $slider) {
                $sliderName = import_asset(
                    $sourceRoot,
                    $slider,
                    $publicPath . '/assets/img/services/slider-images',
                    'service-slider-' . $key . '-' . ($index + 1)
                );

                if ($sliderName) {
                    $sliderNames[] = $sliderName;
                } else {
                    $missing[] = 'Missing slider image: ' . $slider;
                }
            }

            if (!empty($sliderNames)) {
                $service->slider_images = json_encode($sliderNames);
            }
        }

        $service->save();
        $updated++;
    }

    return [$updated, $missing];
}

function import_people_images(string $modelClass, string $column, array $entries, string $sourceRoot, string $publicDir, string $lookupColumn): array
{
    $updated = 0;
    $missing = [];

    foreach ($entries as $entry) {
        $lookup = $entry[$lookupColumn] ?? null;
        $relative = $entry['file'] ?? null;

        if (!$lookup || !$relative) {
            continue;
        }

        $record = $modelClass::query()->where($lookupColumn, $lookup)->first();
        if (!$record) {
            $missing[] = "{$modelClass} not found for {$lookupColumn}: {$lookup}";
            continue;
        }

        $key = $entry['key'] ?? Str::slug((string) $lookup);
        $assetName = import_asset($sourceRoot, $relative, $publicDir, $key);

        if ($assetName) {
            $record->{$column} = $assetName;
            $record->save();
            $updated++;
        } else {
            $missing[] = 'Missing person image: ' . $relative;
        }
    }

    return [$updated, $missing];
}

function import_post_images(array $posts, string $sourceRoot, string $publicPath): array
{
    $updated = 0;
    $missing = [];

    foreach ($posts as $entry) {
        $title = $entry['title'] ?? null;
        $relative = $entry['file'] ?? null;

        if (!$title || !$relative) {
            continue;
        }

        $post = Post::query()
            ->whereHas('information', function ($query) use ($title) {
                $query->where('title', $title);
            })
            ->first();

        if (!$post) {
            $missing[] = 'Post not found in DB: ' . $title;
            continue;
        }

        $key = $entry['key'] ?? Str::slug($title);
        $assetName = import_asset($sourceRoot, $relative, $publicPath . '/assets/img/posts', 'post-' . $key);

        if ($assetName) {
            $post->image = $assetName;
            $post->save();
            $updated++;
        } else {
            $missing[] = 'Missing post image: ' . $relative;
        }
    }

    return [$updated, $missing];
}

$sourceRoot = $argv[1] ?? null;
$manifestPath = $argv[2] ?? (__DIR__ . '/freepik_image_manifest.json');

if (!$sourceRoot) {
    fail('Usage: php scripts/import_freepik_images.php /absolute/path/to/freepik-drop [manifest.json]');
}

$sourceRoot = realpath($sourceRoot) ?: $sourceRoot;
$manifestPath = realpath($manifestPath) ?: $manifestPath;

if (!is_dir($sourceRoot)) {
    fail('Source directory not found: ' . $sourceRoot);
}

if (!file_exists($manifestPath)) {
    fail('Manifest file not found: ' . $manifestPath);
}

$manifest = json_decode((string) file_get_contents($manifestPath), true);
if (!is_array($manifest)) {
    fail('Manifest is not valid JSON: ' . $manifestPath);
}

$projectRoot = realpath(__DIR__ . '/..');
$publicPath = $projectRoot . '/public';

[$serviceUpdates, $serviceMissing] = import_service_images($manifest['services'] ?? [], $sourceRoot, $publicPath);
[$sellerUpdates, $sellerMissing] = import_people_images(
    Seller::class,
    'photo',
    $manifest['sellers'] ?? [],
    $sourceRoot,
    $publicPath . '/assets/admin/img/seller-photo',
    'email'
);
[$userUpdates, $userMissing] = import_people_images(
    User::class,
    'image',
    $manifest['users'] ?? [],
    $sourceRoot,
    $publicPath . '/assets/img/users',
    'email_address'
);
[$postUpdates, $postMissing] = import_post_images($manifest['posts'] ?? [], $sourceRoot, $publicPath);

$missing = array_merge($serviceMissing, $sellerMissing, $userMissing, $postMissing);

note('Freepik import completed.');
note('Services updated: ' . $serviceUpdates);
note('Seller profiles updated: ' . $sellerUpdates);
note('Client profiles updated: ' . $userUpdates);
note('Blog posts updated: ' . $postUpdates);

if (!empty($missing)) {
    note('Missing files / unmatched records:');
    foreach ($missing as $item) {
        note('- ' . $item);
    }
}
