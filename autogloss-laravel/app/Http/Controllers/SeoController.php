<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Program;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * Menghasilkan sitemap.xml dinamis untuk crawler mesin pencari (Week 14 - Technical SEO).
     */
    public function sitemap(): Response
    {
        $staticUrls = [
            [
                'loc' => url('/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => route('programs.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'loc' => route('products.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'loc' => route('categories.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ],
            [
                'loc' => route('week14.seo'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ],
        ];

        $programs = Program::orderBy('id')->get();
        $products = Product::orderBy('id')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($staticUrls as $item) {
            $xml .= $this->buildUrlNode(
                $item['loc'],
                $item['lastmod'],
                $item['changefreq'],
                $item['priority']
            );
        }

        foreach ($programs as $program) {
            $identifier = !empty($program->slug) ? $program->slug : $program->id;
            $xml .= $this->buildUrlNode(
                route('programs.show', $identifier),
                optional($program->updated_at)->toAtomString() ?? now()->toAtomString(),
                'weekly',
                '0.8'
            );
        }

        foreach ($products as $product) {
            $xml .= $this->buildUrlNode(
                route('products.show', $product->id),
                optional($product->updated_at)->toAtomString() ?? now()->toAtomString(),
                'weekly',
                '0.8'
            );
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    /**
     * Halaman Week 14: SEO & Frontend Optimization Audit Hub.
     */
    public function week14()
    {
        $programs = Program::orderBy('id')->get();
        $totalProducts = Product::count();
        $robotsPath = public_path('robots.txt');
        $robotsContent = file_exists($robotsPath) ? file_get_contents($robotsPath) : '';

        return view('week14-seo', compact('programs', 'totalProducts', 'robotsContent'));
    }

    private function buildUrlNode(string $loc, string $lastmod, string $changefreq, string $priority): string
    {
        $escapedLoc = htmlspecialchars($loc, ENT_XML1, 'UTF-8');
        return "  <url>\n"
            . "    <loc>{$escapedLoc}</loc>\n"
            . "    <lastmod>{$lastmod}</lastmod>\n"
            . "    <changefreq>{$changefreq}</changefreq>\n"
            . "    <priority>{$priority}</priority>\n"
            . "  </url>\n";
    }
}
