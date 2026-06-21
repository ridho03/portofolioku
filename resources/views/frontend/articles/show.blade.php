@extends('layouts.frontend')

@section('title', ($article->meta_title ?: $article->title).' — PORTOFOLIOKU')
@section('description', $article->meta_description ?: $article->excerpt)
@if ($article->thumbnail)
    @section('og_image', asset('storage/'.$article->thumbnail))
@endif
@section('og_type', 'article')
@section('canonical', route('articles.show', $article))

@push('structured_data')
    @php
        $articleSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $article->meta_description ?: $article->excerpt,
            'image' => $article->thumbnail ? [asset('storage/'.$article->thumbnail)] : null,
            'datePublished' => $article->published_at?->toAtomString(),
            'dateModified' => $article->updated_at?->toAtomString(),
            'author' => $article->author?->name ? [
                '@type' => 'Person',
                'name' => $article->author->name,
            ] : null,
            'mainEntityOfPage' => route('articles.show', $article),
            'inLanguage' => 'id-ID',
        ], static fn ($value) => $value !== null && $value !== '');
    @endphp
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <article class="article-detail-shell mx-auto max-w-6xl px-4 py-12 lg:px-8 lg:py-16">
        <a href="{{ route('articles.index') }}" class="project-back-link" data-reveal>
            <span aria-hidden="true">←</span>
            Kembali ke daftar artikel
        </a>

        <header class="mx-auto mt-8 max-w-4xl text-center" data-reveal>
            @if ($article->category)
                <span class="project-category-badge">{{ $article->category->name }}</span>
            @endif

            <h1 class="mt-5 text-4xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">
                {{ $article->title }}
            </h1>

            @if ($article->excerpt)
                <p class="mx-auto mt-6 max-w-3xl text-lg leading-8 text-slate-300">
                    {{ $article->excerpt }}
                </p>
            @endif

            <div class="article-meta-row mt-7">
                <span>{{ $article->published_at?->translatedFormat('d F Y') ?? 'Tanggal belum ditentukan' }}</span>
                <span aria-hidden="true">•</span>
                <span>{{ $readingTime }} menit baca</span>
                <span aria-hidden="true">•</span>
                <span>{{ number_format($article->view_count) }} kali dilihat</span>
                @if ($article->author?->name)
                    <span aria-hidden="true">•</span>
                    <span>{{ $article->author->name }}</span>
                @endif
            </div>

            <button
                type="button"
                class="article-copy-button mt-6"
                data-copy-url="{{ url()->current() }}"
                data-copy-label="Salin tautan"
            >
                <span aria-hidden="true">⧉</span>
                <span data-copy-button-label>Salin tautan</span>
            </button>
        </header>

        @if ($article->thumbnail)
            <figure class="article-hero-media mt-10" data-reveal>
                <img
                    src="{{ asset('storage/'.$article->thumbnail) }}"
                    alt="{{ $article->title }}"
                    fetchpriority="high"
                >
            </figure>
        @endif

        <div class="article-content-card mx-auto mt-10 max-w-4xl" data-reveal>
            <div class="article-content">
                {!! nl2br(e($article->content)) !!}
            </div>
        </div>

        @if ($previousArticle || $nextArticle)
            <nav class="project-pagination mx-auto mt-12 max-w-4xl" aria-label="Navigasi artikel" data-reveal>
                <div>
                    @if ($previousArticle)
                        <a href="{{ route('articles.show', $previousArticle) }}" class="project-pagination-link">
                            <span class="project-pagination-label">← Artikel sebelumnya</span>
                            <span class="project-pagination-title">{{ $previousArticle->title }}</span>
                        </a>
                    @endif
                </div>

                <div class="text-right">
                    @if ($nextArticle)
                        <a href="{{ route('articles.show', $nextArticle) }}" class="project-pagination-link">
                            <span class="project-pagination-label">Artikel berikutnya →</span>
                            <span class="project-pagination-title">{{ $nextArticle->title }}</span>
                        </a>
                    @endif
                </div>
            </nav>
        @endif

        @if ($related->isNotEmpty())
            <section class="mx-auto mt-16 max-w-5xl border-t border-white/10 pt-12" aria-labelledby="related-articles-heading">
                <p class="section-eyebrow text-center" data-reveal>Bacaan Berikutnya</p>
                <h2 id="related-articles-heading" class="mt-2 text-center text-3xl font-black text-white" data-reveal>
                    Artikel Terkait
                </h2>

                <div class="mt-7 grid gap-5 md:grid-cols-3">
                    @foreach ($related as $item)
                        <a
                            href="{{ route('articles.show', $item) }}"
                            class="portfolio-related-card"
                            data-reveal
                            data-glow-card
                        >
                            <span class="text-xs font-bold uppercase tracking-[0.18em] text-cyan-300">
                                {{ $item->category?->name ?? 'Artikel' }}
                            </span>
                            <h3 class="mt-3 text-lg font-bold text-white">{{ $item->title }}</h3>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-400">
                                {{ $item->excerpt }}
                            </p>
                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-cyan-300">
                                Baca artikel <span aria-hidden="true">→</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
