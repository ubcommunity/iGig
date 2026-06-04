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

const NAPPY_PREFIX = 'nappy-';
const NAPPY_SEARCH_BASE = 'https://nappy.co/search/';
const NAPPY_USER_AGENT = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36';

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

function http_get(string $url): string
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_USERAGENT => NAPPY_USER_AGENT,
        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
            'Accept-Language: en-US,en;q=0.9',
        ],
    ]);

    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($body === false || $status >= 400 || empty($body)) {
        throw new RuntimeException('Request failed for ' . $url . ($error ? ' (' . $error . ')' : ''));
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

function save_jpeg(GdImage $image, string $destination, int $quality = 87): void
{
    ensure_directory(dirname($destination));

    if (!imagejpeg($image, $destination, $quality)) {
        throw new RuntimeException('Failed to write image: ' . $destination);
    }
}

function normalize_query(string $query): string
{
    return trim(preg_replace('/\s+/', ' ', strtolower($query)));
}

function nappy_search_urls(string $query): array
{
    static $cache = [];

    $query = normalize_query($query);
    if (isset($cache[$query])) {
        return $cache[$query];
    }

    $url = NAPPY_SEARCH_BASE . rawurlencode($query);
    $html = http_get($url);
    preg_match_all('/https:\/\/images\.nappy\.co\/photo\/[^"\s>]+/i', html_entity_decode($html), $matches);

    $unique = [];
    foreach ($matches[0] ?? [] as $match) {
        $clean = str_replace('&amp;', '&', $match);
        if (!in_array($clean, $unique, true)) {
            $unique[] = $clean;
        }
    }

    $cache[$query] = $unique;
    return $unique;
}

function select_nappy_images(array $queries, int $needed, array &$usedUrls): array
{
    $selected = [];

    foreach ($queries as $query) {
        foreach (nappy_search_urls($query) as $url) {
            if (isset($usedUrls[$url])) {
                continue;
            }

            $usedUrls[$url] = true;
            $selected[] = $url;

            if (count($selected) >= $needed) {
                return $selected;
            }
        }
    }

    if (count($selected) < $needed) {
        throw new RuntimeException('Not enough unique Nappy images for queries: ' . implode(' | ', $queries));
    }

    return $selected;
}

function write_remote_image(string $url, string $destination, int $width, int $height): void
{
    $bytes = http_get($url);
    $source = load_image_from_bytes($bytes);
    $normalized = crop_and_resize($source, $width, $height);
    save_jpeg($normalized, $destination);
    imagedestroy($source);
    imagedestroy($normalized);
}

function female_first_names(): array
{
    return [
        'esther', 'lydia', 'mercy', 'janet', 'faith', 'sheila', 'sharon', 'tracy',
        'irene', 'ruth', 'naomi',
    ];
}

function is_female_name(string $name): bool
{
    $first = strtolower(trim(strtok($name, ' ')));
    return in_array($first, female_first_names(), true);
}

function person_queries(string $name, bool $female): array
{
    if ($female) {
        return [
            'african businesswoman portrait',
            'black businesswoman portrait',
            'african woman entrepreneur portrait',
            'black creative woman portrait',
            'african professional woman portrait',
        ];
    }

    return [
        'african businessman portrait',
        'black businessman portrait',
        'african male entrepreneur portrait',
        'black creative man portrait',
        'african professional man portrait',
    ];
}

function client_queries(string $name, int $index): array
{
    $presets = [
        ['african businesswoman portrait', 'black businesswoman portrait', 'african professional woman portrait'],
        ['african businessman portrait', 'black businessman portrait', 'african professional man portrait'],
        ['african startup team', 'black business team', 'african office meeting'],
        ['african woman entrepreneur portrait', 'black creative woman portrait', 'african marketing professional'],
        ['african man entrepreneur portrait', 'black founder portrait', 'african consultant portrait'],
    ];

    return $presets[$index % count($presets)];
}

function service_queries(array $entry): array
{
    $key = $entry['key'] ?? '';

    $curated = [
        'brand-identity-system' => [
            'brand designer workspace',
            'logo designer laptop',
            'graphic designer tablet',
            'creative director desk',
        ],
        'seo-growth-plan' => [
            'seo analytics laptop',
            'digital marketing dashboard',
            'search engine optimization report',
            'marketing strategist laptop',
        ],
        'technical-documentation' => [
            'technical writer laptop',
            'software documentation desk',
            'product writer workspace',
            'business writing laptop',
        ],
        'marketing-video-editing' => [
            'video editor workstation',
            'editing timeline monitor',
            'post production studio',
            'creative video production desk',
        ],
        'responsive-business-website' => [
            'web developer laptop',
            'website design meeting',
            'frontend developer workspace',
            'african developer desk',
        ],
        'professional-voice-over' => [
            'voice over studio microphone',
            'podcast microphone studio',
            'recording studio voice talent',
            'audio recording booth',
        ],
        'business-operations-workflows' => [
            'business consulting meeting',
            'operations strategy team',
            'project planning office',
            'team workflow workshop',
        ],
        'fashion-styling-direction' => [
            'fashion stylist wardrobe',
            'campaign styling studio',
            'creative fashion shoot prep',
            'african fashion designer',
        ],
        'data-reporting-pack' => [
            'data analyst dashboard',
            'business analytics laptop',
            'data report meeting',
            'african analyst workspace',
        ],
        'architectural-concept-layouts' => [
            'architect blueprint desk',
            'architectural model workspace',
            'architect drawing plans',
            'design studio blueprints',
        ],
        'ai-automation-systems' => [
            'ai business automation',
            'technology strategy meeting',
            'digital transformation team',
            'african professionals laptop ai',
        ],
        'commercial-photography' => [
            'commercial photographer studio',
            'product photography setup',
            'camera shoot workspace',
            'creative photography team',
        ],
        'custom-illustrations' => [
            'illustrator tablet workspace',
            'digital artist desk',
            'drawing tablet studio',
            'creative illustration process',
        ],
        'social-campaign-management' => [
            'social media marketing team',
            'content planning meeting',
            'campaign analytics laptop',
            'african marketing professionals',
        ],
        'persuasive-copywriting' => [
            'copywriter laptop workspace',
            'content strategy writer',
            'creative writing desk',
            'marketing copy laptop',
        ],
        'explainer-videos' => [
            'storyboard video production',
            'explainer video planning',
            'animation storyboard desk',
            'creative production meeting',
        ],
        'mobile-app-prototype' => [
            'mobile app design prototype',
            'app designer smartphone mockup',
            'product designer phone wireframe',
            'ux design team mobile',
        ],
        'market-research-insights' => [
            'market research team',
            'consumer insights workshop',
            'survey analysis office',
            'strategy research meeting',
        ],
        'reporting-dashboards' => [
            'business dashboard screen',
            'data visualization office',
            'reporting dashboard laptop',
            'analytics presentation team',
        ],
        'event-photography-gallery' => [
            'corporate event photographer',
            'conference photography camera',
            'african business event',
            'event coverage photographer',
        ],
    ];

    if (isset($curated[$key])) {
        return $curated[$key];
    }

    $hint = $entry['query_hint'] ?? '';
    $title = $entry['title'] ?? '';

    return array_values(array_unique(array_filter(array_map('normalize_query', [
        $hint,
        $title,
        $hint . ' workspace',
        $hint . ' professionals',
    ]))));
}

function post_queries(string $categoryName): array
{
    $map = [
        'Marketplace Growth' => ['african business strategy', 'black professionals meeting', 'african office collaboration'],
        'Talent Operations' => ['african creative workspace', 'black freelancers laptop', 'african team planning'],
        'Client Playbooks' => ['african client meeting', 'black team workshop', 'african planning session'],
        'Support & Trust' => ['african support team', 'black professionals customer service', 'african office help desk'],
    ];

    return $map[$categoryName] ?? ['african business team', 'black professionals office'];
}

function update_service_media(array $manifestServices, string $projectRoot, array &$usedUrls): int
{
    $updated = 0;

    foreach ($manifestServices as $entry) {
        $title = $entry['title'] ?? null;
        $key = $entry['key'] ?? null;

        if (!$title || !$key) {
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

        $urls = select_nappy_images(service_queries($entry), 4, $usedUrls);

        $thumbnailName = NAPPY_PREFIX . 'service-thumb-' . $key . '.jpg';
        write_remote_image(
            $urls[0],
            $projectRoot . '/public/assets/img/services/thumbnail-images/' . $thumbnailName,
            1200,
            900
        );

        $sliderNames = [];
        foreach (array_slice($urls, 1) as $index => $url) {
            $sliderName = NAPPY_PREFIX . 'service-slider-' . $key . '-' . ($index + 1) . '.jpg';
            write_remote_image(
                $url,
                $projectRoot . '/public/assets/img/services/slider-images/' . $sliderName,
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

function update_seller_media(string $projectRoot, array &$usedUrls): int
{
    $updated = 0;
    $sellers = Seller::query()->where('email', 'like', '%@igig.local')->orderBy('id')->get();

    foreach ($sellers as $seller) {
        $displayName = (string) ($seller->seller_info->name ?? $seller->username);
        $urls = select_nappy_images(person_queries($displayName, is_female_name($displayName)), 1, $usedUrls);
        $fileName = NAPPY_PREFIX . Str::slug((string) $seller->username) . '.jpg';
        write_remote_image(
            $urls[0],
            $projectRoot . '/public/assets/admin/img/seller-photo/' . $fileName,
            800,
            800
        );
        $seller->photo = $fileName;
        $seller->save();
        $updated++;
    }

    return $updated;
}

function update_client_media(string $projectRoot, array &$usedUrls): int
{
    $updated = 0;
    $clientEmails = [
        'hello@ubcagency.local',
        'projects@rotaryeldoret.local',
        'growth@riftvalleyorganics.local',
        'team@eldorettechhub.local',
        'marketing@northriftwellness.local',
    ];

    $clients = User::query()->whereIn('email_address', $clientEmails)->orderBy('id')->get();

    foreach ($clients as $index => $client) {
        $urls = select_nappy_images(client_queries((string) $client->username, $index), 1, $usedUrls);
        $fileName = NAPPY_PREFIX . Str::slug((string) $client->username) . '.jpg';
        write_remote_image(
            $urls[0],
            $projectRoot . '/public/assets/img/users/' . $fileName,
            800,
            800
        );
        $client->image = $fileName;
        $client->save();
        $updated++;
    }

    return $updated;
}

function update_blog_media(string $projectRoot, array &$usedUrls): int
{
    $updated = 0;
    $posts = Post::query()->with(['information.postCategory'])->orderBy('id')->get();

    foreach ($posts as $post) {
        $information = $post->information->first();
        $title = optional($information)->title;
        $categoryName = optional(optional($information)->postCategory)->name;

        if (!$title) {
            continue;
        }

        $url = select_nappy_images(post_queries((string) $categoryName), 1, $usedUrls)[0];
        $fileName = NAPPY_PREFIX . 'post-' . Str::slug($title) . '.jpg';
        write_remote_image(
            $url,
            $projectRoot . '/public/assets/img/posts/' . $fileName,
            1200,
            800
        );
        $post->image = $fileName;
        $post->save();
        $updated++;
    }

    return $updated;
}

$projectRoot = realpath(__DIR__ . '/..');
$manifestPath = __DIR__ . '/freepik_image_manifest.json';
$manifest = json_decode((string) file_get_contents($manifestPath), true);

if (!is_array($manifest)) {
    throw new RuntimeException('Invalid image manifest: ' . $manifestPath);
}

$usedUrls = [];
$mode = $argv[1] ?? 'all';

$serviceUpdates = 0;
$sellerUpdates = 0;
$clientUpdates = 0;
$postUpdates = 0;

if (in_array($mode, ['all', 'services'], true)) {
    $serviceUpdates = update_service_media($manifest['services'] ?? [], $projectRoot, $usedUrls);
}

if (in_array($mode, ['all', 'profiles'], true)) {
    $sellerUpdates = update_seller_media($projectRoot, $usedUrls);
    $clientUpdates = update_client_media($projectRoot, $usedUrls);
}

if (in_array($mode, ['all', 'blogs'], true)) {
    $postUpdates = update_blog_media($projectRoot, $usedUrls);
}

note('Nappy media refresh completed.');
note('Services updated: ' . $serviceUpdates);
note('Seller profiles updated: ' . $sellerUpdates);
note('Client profiles updated: ' . $clientUpdates);
note('Blog posts updated: ' . $postUpdates);
