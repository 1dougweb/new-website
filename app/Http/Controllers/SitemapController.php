<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
    <url>
        <loc>'.url('/').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>'.url('/servicos/wordpress').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>'.url('/servicos/laravel').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>'.url('/servicos/vuejs').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>'.url('/servicos/nuxtjs').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>'.url('/servicos/blogs').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>'.url('/servicos/lojas-virtuais').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>'.url('/blog').'</loc>
        <lastmod>'.date('Y-m-d').'</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
</urlset>';

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml');
    }
}

