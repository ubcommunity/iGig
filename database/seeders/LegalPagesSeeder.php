<?php

namespace Database\Seeders;

use App\Models\CustomPage\Page;
use App\Models\CustomPage\PageContent;
use App\Models\Footer\QuickLink;
use App\Models\Language;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Publishes the legal policies (docs/legal/*.md) as CMS pages for the default
 * language. Idempotent: re-running updates the content in place. Slugs match
 * the links used in the signup consent and footer.
 */
class LegalPagesSeeder extends Seeder
{
    /**
     * target slug => [title, markdown file, alternative existing slugs to adopt].
     */
    private const POLICIES = [
        'terms-and-conditions' => [
            'title' => 'Terms of Service',
            'file' => 'terms-of-service.md',
            'aliases' => ['terms-of-use', 'terms-of-service', 'terms'],
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy',
            'file' => 'privacy-policy.md',
            'aliases' => [],
        ],
        'refund-and-dispute-policy' => [
            'title' => 'Refund & Dispute Policy',
            'file' => 'refund-and-dispute-policy.md',
            'aliases' => ['refund-policy', 'refund'],
        ],
        'acceptable-use-policy' => [
            'title' => 'Acceptable Use Policy',
            'file' => 'acceptable-use-policy.md',
            'aliases' => ['aup'],
        ],
    ];

    public function run(): void
    {
        $language = Language::where('is_default', 1)->first() ?? Language::first();

        if (! $language) {
            $this->command?->warn('No language found; skipping legal pages.');

            return;
        }

        foreach (self::POLICIES as $slug => $policy) {
            $path = base_path('docs/legal/'.$policy['file']);

            if (! is_file($path)) {
                $this->command?->warn("Missing {$policy['file']}; skipped {$slug}.");
                continue;
            }

            $markdown = file_get_contents($path);
            // Drop the leading "# Title" — the page template shows the title itself.
            $markdown = preg_replace('/\A\s*#\s+.*\R+/', '', $markdown, 1);
            $html = Str::markdown($markdown);

            // Find an existing content row by the target slug or a known alias,
            // so we update the theme's placeholder page in place rather than
            // leaving an orphan behind.
            $content = PageContent::where('language_id', $language->id)
                ->whereIn('slug', array_merge([$slug], $policy['aliases']))
                ->first();

            if ($content) {
                Page::whereKey($content->page_id)->update(['status' => 1]);
                $content->update([
                    'title' => $policy['title'],
                    'slug' => $slug,
                    'content' => $html,
                ]);
                $this->command?->info("Updated page: {$slug}");
            } else {
                $page = Page::create(['status' => 1]);
                PageContent::create([
                    'language_id' => $language->id,
                    'page_id' => $page->id,
                    'title' => $policy['title'],
                    'slug' => $slug,
                    'content' => $html,
                    'meta_keywords' => null,
                    'meta_description' => Str::limit(trim(strip_tags($html)), 155),
                ]);
                $this->command?->info("Created page: {$slug}");
            }
        }

        $this->syncFooterLinks($language);
    }

    /**
     * Ensure the footer "Useful Links" point to the four policy pages. Matches
     * existing rows by URL path suffix (host varies per environment), so it
     * also repairs the old `terms-of-use` link left by the slug rename.
     */
    private function syncFooterLinks(Language $language): void
    {
        $links = [
            ['path' => '/terms-and-conditions', 'title' => 'Terms of Service', 'aliases' => ['/terms-of-use']],
            ['path' => '/privacy-policy', 'title' => 'Privacy Policy', 'aliases' => []],
            ['path' => '/refund-and-dispute-policy', 'title' => 'Refund & Dispute Policy', 'aliases' => []],
            ['path' => '/acceptable-use-policy', 'title' => 'Acceptable Use Policy', 'aliases' => []],
        ];

        $nextSerial = (int) (QuickLink::where('language_id', $language->id)->max('serial_number') ?? 0);

        foreach ($links as $link) {
            $paths = array_merge([$link['path']], $link['aliases']);

            $existing = QuickLink::where('language_id', $language->id)
                ->where(function ($q) use ($paths) {
                    foreach ($paths as $p) {
                        $q->orWhere('url', 'like', '%'.$p);
                    }
                })
                ->first();

            if ($existing) {
                $existing->update(['title' => $link['title'], 'url' => url($link['path'])]);
                $this->command?->info("Footer link updated: {$link['path']}");
            } else {
                QuickLink::create([
                    'language_id' => $language->id,
                    'title' => $link['title'],
                    'url' => url($link['path']),
                    'serial_number' => ++$nextSerial,
                ]);
                $this->command?->info("Footer link added: {$link['path']}");
            }
        }
    }
}
