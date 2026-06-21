<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@php
    $staticPages = [
        ['url' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['url' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['url' => route('experiences'), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['url' => route('educations'), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['url' => route('skills'), 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['url' => route('projects.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => route('certificates'), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['url' => route('services'), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['url' => route('articles.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['url' => route('contact'), 'changefreq' => 'yearly', 'priority' => '0.6'],
    ];
@endphp
@foreach ($staticPages as $page)
    <url>
        <loc>{{ $page['url'] }}</loc>
        <changefreq>{{ $page['changefreq'] }}</changefreq>
        <priority>{{ $page['priority'] }}</priority>
    </url>
@endforeach
@foreach ($projects as $project)
    <url>
        <loc>{{ route('projects.show', $project) }}</loc>
        <lastmod>{{ $project->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
@endforeach
@foreach ($articles as $article)
    <url>
        <loc>{{ route('articles.show', $article) }}</loc>
        <lastmod>{{ $article->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
@endforeach
</urlset>
