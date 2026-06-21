@extends('layouts.frontend')

@section('title', ($project->meta_title ?: $project->title).' — PORTOFOLIOKU')
@section('description', $project->meta_description ?: $project->short_description)
@if ($project->thumbnail)
    @section('og_image', asset('storage/'.$project->thumbnail))
@endif
@section('og_type', 'article')
@section('canonical', route('projects.show', $project))

@push('structured_data')
    @php
        $projectSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project->title,
            'description' => $project->meta_description ?: $project->short_description,
            'image' => $project->thumbnail ? asset('storage/'.$project->thumbnail) : null,
            'dateCreated' => $project->project_year ? (string) $project->project_year : null,
            'url' => route('projects.show', $project),
            'keywords' => collect($project->technologies)->filter()->implode(', '),
            'inLanguage' => 'id-ID',
        ], static fn ($value) => $value !== null && $value !== '');
    @endphp
    <script type="application/ld+json">{!! json_encode($projectSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $statusLabels = [
            'prototype' => 'Prototipe',
            'development' => 'Dalam Pengembangan',
            'completed' => 'Selesai',
            'maintenance' => 'Pemeliharaan',
        ];

        $heroImage = $project->thumbnail
            ? asset('storage/'.$project->thumbnail)
            : ($coverImage ? asset('storage/'.$coverImage->image_path) : null);
    @endphp

    <section class="project-detail-shell mx-auto max-w-7xl px-4 py-12 lg:px-8 lg:py-16">
        <a href="{{ route('projects.index') }}" class="project-back-link" data-reveal>
            <span aria-hidden="true">←</span>
            Kembali ke daftar proyek
        </a>

        <div class="mt-7 grid gap-8 lg:grid-cols-[minmax(0,1fr)_320px] lg:items-start">
            <header data-reveal>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="project-category-badge">
                        {{ $project->category?->name ?? 'Proyek' }}
                    </span>

                    @if ($project->project_status)
                        <span class="project-status-badge">
                            {{ $statusLabels[$project->project_status] ?? ucfirst($project->project_status) }}
                        </span>
                    @endif
                </div>

                <h1 class="mt-5 max-w-4xl text-4xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">
                    {{ $project->title }}
                </h1>

                <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-300">
                    {{ $project->short_description }}
                </p>
            </header>

            <aside class="project-meta-card" data-reveal data-glow-card>
                <dl class="grid gap-5 text-sm">
                    <div>
                        <dt class="project-meta-label">Tahun pengerjaan</dt>
                        <dd class="project-meta-value">{{ $project->project_year ?? 'Belum dicantumkan' }}</dd>
                    </div>

                    <div>
                        <dt class="project-meta-label">Status proyek</dt>
                        <dd class="project-meta-value">
                            {{ $statusLabels[$project->project_status] ?? ucfirst((string) $project->project_status) }}
                        </dd>
                    </div>

                    @if ($project->client_name)
                        <div>
                            <dt class="project-meta-label">Klien / pihak terkait</dt>
                            <dd class="project-meta-value">{{ $project->client_name }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($project->demo_url || $project->repository_url)
                    <div class="mt-7 grid gap-3">
                        @if ($project->demo_url)
                            <a
                                href="{{ $project->demo_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="portfolio-action-primary"
                            >
                                Lihat Demo
                                <span aria-hidden="true">↗</span>
                            </a>
                        @endif

                        @if ($project->repository_url)
                            <a
                                href="{{ $project->repository_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="portfolio-action-secondary"
                            >
                                Buka Repository
                                <span aria-hidden="true">↗</span>
                            </a>
                        @endif
                    </div>
                @endif
            </aside>
        </div>

        @if ($heroImage)
            <figure class="project-hero-media mt-10" data-reveal>
                <img
                    src="{{ $heroImage }}"
                    alt="Tampilan utama proyek {{ $project->title }}"
                    fetchpriority="high"
                >
            </figure>
        @endif

        <div class="mt-12 grid gap-10 lg:grid-cols-[minmax(0,1fr)_280px]">
            <article class="project-description-card" data-reveal>
                <p class="section-eyebrow">Tentang Proyek</p>
                <h2 class="mt-3 text-2xl font-black text-white sm:text-3xl">Ringkasan pengembangan</h2>

                <div class="project-rich-text mt-6">
                    {!! nl2br(e($project->full_description ?: $project->short_description)) !!}
                </div>
            </article>

            <aside class="project-tech-card" data-reveal>
                <p class="section-eyebrow">Teknologi</p>
                <h2 class="mt-3 text-xl font-bold text-white">Perangkat dan tools</h2>

                @if (collect($project->technologies)->filter()->isNotEmpty())
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($project->technologies as $technology)
                            <span class="technology-chip">{{ $technology }}</span>
                        @endforeach
                    </div>
                @else
                    <p class="mt-4 text-sm leading-6 text-slate-400">
                        Teknologi proyek belum dicantumkan.
                    </p>
                @endif
            </aside>
        </div>

        @if ($project->images->isNotEmpty())
            <section class="mt-16" aria-labelledby="project-gallery-heading">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <div>
                        <p class="section-eyebrow">Dokumentasi</p>
                        <h2 id="project-gallery-heading" class="mt-2 text-3xl font-black text-white">
                            Galeri Proyek
                        </h2>
                    </div>
                    <p class="text-sm text-slate-400">Klik gambar untuk melihat ukuran lebih besar.</p>
                </div>

                <div class="project-gallery-grid mt-7">
                    @foreach ($project->images as $image)
                        <button
                            type="button"
                            class="project-gallery-item"
                            data-gallery-item
                            data-gallery-src="{{ asset('storage/'.$image->image_path) }}"
                            data-gallery-alt="{{ $image->alt_text ?: $project->title }}"
                            data-gallery-caption="{{ $image->caption }}"
                            aria-label="Buka gambar galeri {{ $loop->iteration }}"
                            data-reveal
                        >
                            <img
                                src="{{ asset('storage/'.$image->image_path) }}"
                                alt="{{ $image->alt_text ?: $project->title }}"
                                loading="lazy"
                            >
                            <span class="project-gallery-overlay" aria-hidden="true">
                                <span>Lihat gambar</span>
                            </span>
                            @if ($image->is_cover)
                                <span class="project-cover-badge">Sampul</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </section>

            <div class="gallery-lightbox" data-gallery-lightbox hidden aria-hidden="true">
                <button type="button" class="gallery-lightbox-close" data-gallery-close aria-label="Tutup galeri">×</button>
                <button type="button" class="gallery-lightbox-nav gallery-lightbox-prev" data-gallery-prev aria-label="Gambar sebelumnya">←</button>
                <figure class="gallery-lightbox-content">
                    <img src="" alt="" data-gallery-lightbox-image>
                    <figcaption data-gallery-lightbox-caption></figcaption>
                </figure>
                <button type="button" class="gallery-lightbox-nav gallery-lightbox-next" data-gallery-next aria-label="Gambar berikutnya">→</button>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <section class="mt-16 border-t border-white/10 pt-12" aria-labelledby="related-projects-heading">
                <p class="section-eyebrow" data-reveal>Jelajahi Lainnya</p>
                <h2 id="related-projects-heading" class="mt-2 text-3xl font-black text-white" data-reveal>
                    Proyek Terkait
                </h2>

                <div class="mt-7 grid gap-5 md:grid-cols-3">
                    @foreach ($related as $item)
                        <a
                            href="{{ route('projects.show', $item) }}"
                            class="portfolio-related-card"
                            data-reveal
                            data-glow-card
                        >
                            <span class="text-xs font-bold uppercase tracking-[0.18em] text-cyan-300">
                                {{ $item->category?->name ?? 'Proyek' }}
                            </span>
                            <h3 class="mt-3 text-lg font-bold text-white">{{ $item->title }}</h3>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-400">
                                {{ $item->short_description }}
                            </p>
                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-cyan-300">
                                Lihat detail <span aria-hidden="true">→</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($previousProject || $nextProject)
            <nav class="project-pagination mt-14" aria-label="Navigasi proyek" data-reveal>
                <div>
                    @if ($previousProject)
                        <a href="{{ route('projects.show', $previousProject) }}" class="project-pagination-link">
                            <span class="project-pagination-label">← Proyek sebelumnya</span>
                            <span class="project-pagination-title">{{ $previousProject->title }}</span>
                        </a>
                    @endif
                </div>

                <div class="text-right">
                    @if ($nextProject)
                        <a href="{{ route('projects.show', $nextProject) }}" class="project-pagination-link">
                            <span class="project-pagination-label">Proyek berikutnya →</span>
                            <span class="project-pagination-title">{{ $nextProject->title }}</span>
                        </a>
                    @endif
                </div>
            </nav>
        @endif
    </section>
@endsection
