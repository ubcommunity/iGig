<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Blog\PostInformation;
use App\Models\ClientService\ServiceContent;
use App\Models\Language;
use App\Models\Seller;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [];

        // Static pages
        foreach (['index', 'services', 'frontend.sellers', 'blog', 'aboutus', 'faq', 'pricing', 'contact'] as $name) {
            try {
                $urls[] = ['loc' => route($name), 'priority' => '0.8'];
            } catch (\Throwable $e) {
                // route may not exist in all configurations — skip
            }
        }

        $language = Language::where('is_default', 1)->first();

        if ($language) {
            // Service detail pages
            ServiceContent::where('language_id', $language->id)
                ->whereNotNull('slug')
                ->select('service_id', 'slug')
                ->get()
                ->each(function ($c) use (&$urls) {
                    $urls[] = ['loc' => route('service_details', ['slug' => $c->slug, 'id' => $c->service_id]), 'priority' => '0.7'];
                });

            // Blog posts
            PostInformation::where('language_id', $language->id)
                ->whereNotNull('slug')
                ->select('post_id', 'slug')
                ->get()
                ->each(function ($p) use (&$urls) {
                    $urls[] = ['loc' => route('blog.post_details', ['slug' => $p->slug, 'id' => $p->post_id]), 'priority' => '0.6'];
                });
        }

        // Talent profiles
        Seller::where('status', 1)
            ->whereNotNull('username')
            ->pluck('username')
            ->each(function ($username) use (&$urls) {
                $urls[] = ['loc' => route('frontend.seller.details', ['username' => $username]), 'priority' => '0.6'];
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . htmlspecialchars($u['loc'], ENT_XML1) . '</loc>'
                . '<priority>' . $u['priority'] . '</priority></url>' . "\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $content = "User-agent: *\n"
            . "Allow: /\n"
            . "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
