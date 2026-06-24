{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($staticUrls as $item)
        <url>
            <loc>{{ $item['url'] }}</loc>
            <priority>{{ $item['priority'] }}</priority>
            <changefreq>{{ $item['changefreq'] }}</changefreq>
        </url>
    @endforeach

    @foreach ($weddingUrls as $item)
        <url>
            <loc>{{ $item['url'] }}</loc>
            <lastmod>{{ $item['lastmod'] }}</lastmod>
            <priority>{{ $item['priority'] }}</priority>
            <changefreq>{{ $item['changefreq'] }}</changefreq>
        </url>
    @endforeach
</urlset>
