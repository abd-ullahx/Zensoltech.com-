<?php

namespace App\Services;

use App\Models\Blog;

class SitemapService
{
    /**
     * Static pages with their priorities.
     */
    protected static array $staticPages = [
        '/' => 1.00,
        '/contact' => 0.80,
        '/digital-marketing' => 0.80,
        '/search-engine-optimization' => 0.80,
        '/social-media-marketing' => 0.80,
        '/search-engine-marketing' => 0.80,
        '/google-ads' => 0.80,
        '/social-media' => 0.80,
        '/artificial-intelligence' => 0.80,
        '/machine-learning' => 0.80,
        '/natural-language-processing' => 0.80,
        '/ai-automation' => 0.80,
        '/software-development' => 0.80,
        '/web-development' => 0.80,
        '/mobile-apps' => 0.80,
        '/custom-software' => 0.80,
        '/ui-ux-design' => 0.80,
        '/ecommerce-web-development' => 0.80,
        '/healthcare' => 0.80,
        '/education-software-development' => 0.80,
        '/supply-chain-software-solutions' => 0.80,
        '/automotive' => 0.80,
        '/fintech-app-development' => 0.80,
        '/travel' => 0.80,
        '/professional-services-digital-solutions' => 0.80,
        '/portfolio' => 0.80,
        '/about' => 0.80,
        '/blog' => 0.80,
        '/business-mobility' => 0.80,
        '/privacy-policy' => 0.60,
        '/terms-conditions' => 0.60,
        '/careers' => 0.70,
    ];

    /**
     * Regenerate the sitemap.xml file.
     */
    public static function generate(): void
    {
        $baseUrl = rtrim(config('app.url', 'https://zensoltech.com'), '/');
        $now = now()->toIso8601String();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?xml-stylesheet type="text/xsl" href="/sitemap.xsl"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Static pages
        foreach (self::$staticPages as $path => $priority) {
            $loc = $baseUrl . $path;
            $xml .= "<url>\n";
            $xml .= "<loc>{$loc}</loc>\n";
            $xml .= "<lastmod>{$now}</lastmod>\n";
            $xml .= "<priority>" . number_format($priority, 2) . "</priority>\n";
            $xml .= "</url>\n";
        }

        // Blog category filter pages
        $categorySlugs = ['digital-marketing', 'artificial-intelligence', 'software-development'];
        foreach ($categorySlugs as $catSlug) {
            $loc = $baseUrl . '/blog?category=' . $catSlug;
            $xml .= "<url>\n";
            $xml .= "<loc>{$loc}</loc>\n";
            $xml .= "<lastmod>{$now}</lastmod>\n";
            $xml .= "<priority>0.70</priority>\n";
            $xml .= "</url>\n";
        }

        // Published blog posts
        $blogs = Blog::where('status', 1)->orderBy('created_at', 'desc')->get();
        foreach ($blogs as $blog) {
            $loc = $baseUrl . '/blog/' . $blog->slug;
            $lastmod = $blog->updated_at ? $blog->updated_at->toIso8601String() : $now;
            $xml .= "<url>\n";
            $xml .= "<loc>{$loc}</loc>\n";
            $xml .= "<lastmod>{$lastmod}</lastmod>\n";
            $xml .= "<priority>0.70</priority>\n";
            $xml .= "</url>\n";
        }

        $xml .= '</urlset>';

        // Write to public/sitemap.xml
        file_put_contents(public_path('sitemap.xml'), $xml);
    }
}
