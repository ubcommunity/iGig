#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Models\ClientService\ServiceContent;
use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$counts = 0;

$contents = ServiceContent::query()->orderBy('id')->get();

foreach ($contents as $content) {
    $baseSlug = createSlug((string) $content->title);
    $slug = $baseSlug;
    $suffix = 2;

    while (
        ServiceContent::query()
            ->where('language_id', $content->language_id)
            ->where('slug', $slug)
            ->where('id', '!=', $content->id)
            ->exists()
    ) {
        $slug = $baseSlug . '-' . $suffix;
        $suffix++;
    }

    if ($content->slug !== $slug) {
        $content->slug = $slug;
        $content->save();
        $counts++;
    }
}

fwrite(STDOUT, "Normalized service slugs: {$counts}" . PHP_EOL);
