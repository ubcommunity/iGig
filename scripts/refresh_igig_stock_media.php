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

const STOCK_PREFIX = 'stock-';
const LOREMFLICKR_BASE = 'https://loremflickr.com';
const RANDOMUSER_BASE = 'https://randomuser.me/api/portraits';

function note(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

function ensure_directory(string $path): void
{
    if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
        throw new RuntimeException('Unable to create directory: ' . $path);
    }
}

function fetch_bytes(string $url): string
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_USERAGENT => 'CodexLocalDev/1.0',
        CURLOPT_HTTPHEADER => [
            'Accept: image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8',
        ],
    ]);

    $body = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($body === false || $httpCode >= 400 || empty($body)) {
        throw new RuntimeException('Failed to download asset: ' . $url . ($error ? ' (' . $error . ')' : ''));
    }

    return $body;
}

function load_image_from_bytes(string $bytes): GdImage
{
    $image = @imagecreatefromstring($bytes);

    if (!$image instanceof GdImage) {
        throw new RuntimeException('Downloaded bytes are not a valid image.');
    }

    return $image;
}

function crop_and_resize(GdImage $source, int $targetWidth, int $targetHeight): GdImage
{
    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);
    $sourceRatio = $sourceWidth / $sourceHeight;
    $targetRatio = $targetWidth / $targetHeight;

    if ($sourceRatio > $targetRatio) {
        $cropHeight = $sourceHeight;
        $cropWidth = (int) round($sourceHeight * $targetRatio);
        $srcX = (int) floor(($sourceWidth - $cropWidth) / 2);
        $srcY = 0;
    } else {
        $cropWidth = $sourceWidth;
        $cropHeight = (int) round($sourceWidth / $targetRatio);
        $srcX = 0;
        $srcY = (int) floor(($sourceHeight - $cropHeight) / 2);
    }

    $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
    imagecopyresampled(
        $canvas,
        $source,
        0,
        0,
        $srcX,
        $srcY,
        $targetWidth,
        $targetHeight,
        $cropWidth,
        $cropHeight
    );

    return $canvas;
}

function save_jpeg(GdImage $image, string $destination, int $quality = 86): void
{
    ensure_directory(dirname($destination));

    if (!imagejpeg($image, $destination, $quality)) {
        throw new RuntimeException('Failed to write image: ' . $destination);
    }
}

function normalize_tags(string $query): string
{
    $parts = preg_split('/[^a-z0-9]+/i', strtolower($query)) ?: [];
    $parts = array_values(array_unique(array_filter($parts, static fn ($part) => strlen($part) >= 3)));

    if (empty($parts)) {
        $parts = ['business', 'creative', 'professional'];
    }

    return implode(',', array_slice($parts, 0, 5));
}

function loremflickr_url(string $query, string $variant, int $width, int $height, int $lockSeed): string
{
    $tags = normalize_tags(trim($query . ' ' . $variant));

    return sprintf(
        '%s/%d/%d/%s?lock=%d',
        LOREMFLICKR_BASE,
        $width,
        $height,
        rawurlencode($tags),
        $lockSeed
    );
}

function gender_bucket(string $name): string
{
    $femaleNames = [
        'esther', 'lydia', 'mercy', 'janet', 'faith', 'sheila', 'sharon', 'tracy',
        'irene', 'ruth', 'naomi', 'unique', 'rotary', 'rift', 'eldoret', 'north',
    ];

    $first = strtolower(trim(strtok($name, ' ')));

    return in_array($first, $femaleNames, true) ? 'women' : 'men';
}

function randomuser_url(string $name, int $index): string
{
    $bucket = gender_bucket($name);
    $portraitIndex = ($index % 90) + 1;

    return sprintf('%s/%s/%d.jpg', RANDOMUSER_BASE, $bucket, $portraitIndex);
}

function write_remote_image(string $url, string $destination, int $width, int $height): void
{
    $bytes = fetch_bytes($url);
    $source = load_image_from_bytes($bytes);
    $normalized = crop_and_resize($source, $width, $height);
    save_jpeg($normalized, $destination);
    imagedestroy($source);
    imagedestroy($normalized);
}

function update_service_media(array $services, string $projectRoot): int
{
    $updated = 0;

    foreach ($services as $serviceIndex => $entry) {
        $title = $entry['title'] ?? null;
        $queryHint = $entry['query_hint'] ?? null;
        $key = $entry['key'] ?? null;

        if (!$title || !$queryHint || !$key) {
            continue;
        }

        $service = Service::query()
            ->whereHas('content', function ($query) use ($title) {
                $query->where('title', $title);
            })
            ->first();

        if (!$service) {
            note('Skipped missing service: ' . $title);
            continue;
        }

        $thumbnailName = STOCK_PREFIX . 'service-thumb-' . $key . '.jpg';
        $thumbnailPath = $projectRoot . '/public/assets/img/services/thumbnail-images/' . $thumbnailName;
        write_remote_image(
            loremflickr_url($queryHint, 'workspace professional', 1600, 1067, 1100 + $serviceIndex),
            $thumbnailPath,
            1200,
            900
        );

        $sliderVariants = [
            'team collaboration',
            'professional details',
            'meeting studio',
        ];

        $sliderNames = [];
        foreach ($sliderVariants as $variantIndex => $variant) {
            $sliderName = STOCK_PREFIX . 'service-slider-' . $key . '-' . ($variantIndex + 1) . '.jpg';
            $sliderPath = $projectRoot . '/public/assets/img/services/slider-images/' . $sliderName;
            write_remote_image(
                loremflickr_url($queryHint, $variant, 1600, 1067, 2100 + ($serviceIndex * 10) + $variantIndex),
                $sliderPath,
                1600,
                1067
            );
            $sliderNames[] = $sliderName;
        }

        $service->thumbnail_image = $thumbnailName;
        $service->slider_images = json_encode($sliderNames);
        $service->save();
        $updated++;
    }

    return $updated;
}

function update_people_media(string $modelClass, string $lookupColumn, string $imageColumn, array $records, string $destinationDir, string $nameColumn): int
{
    $updated = 0;

    foreach ($records as $index => $record) {
        $lookupValue = $record->{$lookupColumn};
        $displayName = (string) $record->{$nameColumn};
        $fileName = STOCK_PREFIX . Str::slug($displayName ?: (string) $lookupValue) . '.jpg';
        $destination = $destinationDir . '/' . $fileName;

        write_remote_image(randomuser_url($displayName, $index + 1), $destination, 800, 800);

        $record->{$imageColumn} = $fileName;
        $record->save();
        $updated++;
    }

    return $updated;
}

function update_blog_media(string $projectRoot): int
{
    $queryMap = [
        'Marketplace Growth' => 'business strategy team laptop',
        'Talent Operations' => 'creative workspace freelancer team',
        'Client Playbooks' => 'client meeting planning office',
        'Support & Trust' => 'support team customer service office',
    ];

    $updated = 0;
    $posts = Post::query()->with(['information.postCategory'])->get();

    foreach ($posts as $index => $post) {
        $information = $post->information->first();
        $title = optional($information)->title;
        $categoryName = optional(optional($information)->postCategory)->name;

        if (!$title) {
            continue;
        }

        $query = $queryMap[$categoryName] ?? 'business creative team';
        $fileName = STOCK_PREFIX . 'post-' . Str::slug($title) . '.jpg';
        $destination = $projectRoot . '/public/assets/img/posts/' . $fileName;

        write_remote_image(
            loremflickr_url($query, 'editorial blog article', 1600, 1067, 3100 + $index),
            $destination,
            1200,
            800
        );

        $post->image = $fileName;
        $post->save();
        $updated++;
    }

    return $updated;
}

$manifestPath = __DIR__ . '/freepik_image_manifest.json';
$manifest = json_decode((string) file_get_contents($manifestPath), true);

if (!is_array($manifest)) {
    throw new RuntimeException('Invalid service manifest: ' . $manifestPath);
}

$projectRoot = realpath(__DIR__ . '/..');
$mode = $argv[1] ?? 'all';

$sellerRecords = Seller::query()
    ->where('email', 'like', '%@igig.local')
    ->orderBy('id')
    ->get();

$clientRecords = User::query()
    ->whereIn('email_address', [
        'hello@ubcagency.local',
        'projects@rotaryeldoret.local',
        'growth@riftvalleyorganics.local',
        'team@eldorettechhub.local',
        'marketing@northriftwellness.local',
    ])
    ->orderBy('id')
    ->get();

$serviceUpdates = 0;
$sellerUpdates = 0;
$clientUpdates = 0;
$postUpdates = 0;

if (in_array($mode, ['all', 'services'], true)) {
    $serviceUpdates = update_service_media($manifest['services'] ?? [], $projectRoot);
}

if (in_array($mode, ['all', 'profiles'], true)) {
    $sellerUpdates = update_people_media(
        Seller::class,
        'email',
        'photo',
        $sellerRecords->all(),
        $projectRoot . '/public/assets/admin/img/seller-photo',
        'username'
    );
    $clientUpdates = update_people_media(
        User::class,
        'email_address',
        'image',
        $clientRecords->all(),
        $projectRoot . '/public/assets/img/users',
        'username'
    );
}

if (in_array($mode, ['all', 'blogs'], true)) {
    $postUpdates = update_blog_media($projectRoot);
}

note('Stock media refresh completed.');
note('Services updated: ' . $serviceUpdates);
note('Seller profiles updated: ' . $sellerUpdates);
note('Client profiles updated: ' . $clientUpdates);
note('Blog posts updated: ' . $postUpdates);
