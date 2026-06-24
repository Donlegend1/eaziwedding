<?php

namespace App\Http\Controllers;

use App\Models\Wedding;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate the dynamic sitemap XML.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $staticUrls = [
            ['url' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['url' => url('/about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/faq'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/login'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['url' => url('/register'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ];

        // Retrieve published weddings with exception fallback
        try {
            $weddings = Wedding::where('is_published', true)
                ->orderBy('updated_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            $weddings = collect();
        }

        $weddingUrls = [];
        foreach ($weddings as $wedding) {
            $weddingUrls[] = [
                'url' => url('/' . $wedding->slug),
                'lastmod' => $wedding->updated_at ? $wedding->updated_at->toAtomString() : now()->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'weekly'
            ];
        }

        $content = view('sitemap', [
            'staticUrls' => $staticUrls,
            'weddingUrls' => $weddingUrls
        ])->render();

        return response($content, 200)
            ->header('Content-Type', 'text/xml');
    }
}
