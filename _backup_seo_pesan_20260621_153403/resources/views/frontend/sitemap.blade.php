<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach([route('home'),route('about'),route('experiences'),route('educations'),route('skills'),route('projects.index'),route('certificates'),route('services'),route('articles.index'),route('contact')] as $url)
    <url><loc>{{ $url }}</loc><changefreq>weekly</changefreq></url>
@endforeach
@foreach($projects as $project)
    <url><loc>{{ route('projects.show',$project) }}</loc><lastmod>{{ $project->updated_at->toAtomString() }}</lastmod></url>
@endforeach
@foreach($articles as $article)
    <url><loc>{{ route('articles.show',$article) }}</loc><lastmod>{{ $article->updated_at->toAtomString() }}</lastmod></url>
@endforeach
</urlset>