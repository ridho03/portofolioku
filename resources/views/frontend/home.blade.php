@extends('layouts.frontend')

@section('title', ($profile?->full_name ?? 'PORTOFOLIOKU').' — '.($profile?->professional_title ?? 'Portofolio Profesional'))
@section('description', $profile?->short_description ?? 'Portofolio profesional teknologi, IoT, embedded system, dan web development.')

@section('content')
<section class="relative overflow-hidden border-b border-white/10" id="beranda">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(34,211,238,.15),transparent_35%),radial-gradient(circle_at_bottom_left,rgba(139,92,246,.12),transparent_30%)]"></div>

    <div class="relative mx-auto grid min-h-[78vh] max-w-7xl items-center gap-12 px-4 py-20 lg:grid-cols-[1.25fr_.75fr] lg:px-8">
        <div data-reveal>
            <p class="mb-5 text-sm font-semibold uppercase tracking-[.3em] text-cyan-400">
                Portofolio Profesional
            </p>

            <h1 class="max-w-4xl text-4xl font-black leading-tight text-white sm:text-6xl">
                Halo, saya
                <span class="bg-gradient-to-r from-cyan-400 to-violet-400 bg-clip-text text-transparent">
                    {{ $profile?->full_name ?? 'Ridho Setiawan' }}
                </span>
            </h1>

            <h2 class="mt-5 text-xl font-semibold text-slate-300 sm:text-2xl">
                {{ $profile?->professional_title ?? 'Electrical Engineer · IoT · Web Developer' }}
            </h2>

            <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-400">
                {{ $profile?->short_description ?? 'Saya membangun solusi teknologi yang menghubungkan perangkat, data, dan aplikasi web.' }}
            </p>

            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('projects.index') }}" class="interactive-button interactive-button-primary">
                    Lihat Proyek
                    <span aria-hidden="true">→</span>
                </a>

                @if ($activeResume ?? null)
                    <a href="{{ route('resume.download') }}" class="interactive-button interactive-button-secondary">
                        Unduh CV
                    </a>
                @endif

                <a href="{{ route('contact') }}" class="interactive-button interactive-button-secondary interactive-button-violet">
                    Hubungi Saya
                </a>
            </div>

            @if ($siteSocialLinks->isNotEmpty())
                <div class="mt-6 flex flex-wrap gap-2" aria-label="Media sosial">
                    @foreach ($siteSocialLinks as $social)
                        <a
                            href="{{ $social->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="social-chip"
                        >
                            {{ $social->platform }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="mt-10 grid max-w-xl grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="stat-card" data-reveal>
                    <p class="text-3xl font-black text-white">
                        <span data-counter="{{ $profile?->years_experience ?? 0 }}">0</span>+
                    </p>
                    <p class="text-sm text-slate-500">Tahun pengalaman</p>
                </div>

                <div class="stat-card" data-reveal>
                    <p class="text-3xl font-black text-white">
                        <span data-counter="{{ $profile?->completed_projects ?? $projects->count() }}">0</span>+
                    </p>
                    <p class="text-sm text-slate-500">Proyek dikerjakan</p>
                </div>

                <div class="stat-card" data-reveal>
                    <p class="text-3xl font-black text-white">
                        <span data-counter="{{ $skills->count() }}">0</span>+
                    </p>
                    <p class="text-sm text-slate-500">Skill utama</p>
                </div>
            </div>
        </div>

        <div class="mx-auto w-full max-w-md" data-reveal>
            <div class="profile-frame glow-card" data-glow-card>
                @if ($profile?->profile_photo)
                    <img
                        src="{{ asset('storage/'.$profile->profile_photo) }}"
                        alt="Foto {{ $profile->full_name }}"
                        class="h-full w-full rounded-[1.5rem] object-cover transition duration-700 hover:scale-[1.03]"
                        loading="eager"
                    >
                @else
                    <div class="flex h-full items-center justify-center rounded-[1.5rem] bg-slate-900 text-8xl font-black text-cyan-400">
                        {{ str($profile?->full_name ?? 'RS')->substr(0, 1) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 lg:px-8" id="skills">
    <div class="section-heading" data-reveal>
        <div>
            <p class="text-sm font-bold uppercase tracking-[.25em] text-cyan-400">Keahlian</p>
            <h2 class="mt-3 text-3xl font-black text-white">Skills Utama</h2>
        </div>
        <a href="{{ route('skills') }}" class="section-link">Lihat semua →</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($skills as $skill)
            <article class="interactive-card glow-card p-5" data-reveal data-glow-card>
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-bold text-white">{{ $skill->name }}</h3>
                    <span class="text-sm font-semibold text-cyan-400">{{ $skill->proficiency_percentage }}%</span>
                </div>

                <p class="mt-2 text-sm text-slate-500">{{ $skill->category?->name }}</p>

                <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10" aria-hidden="true">
                    <div
                        class="skill-progress-fill"
                        data-progress="{{ $skill->proficiency_percentage }}"
                        style="width: 0"
                    ></div>
                </div>
            </article>
        @empty
            <p class="text-slate-500">Data skill belum tersedia.</p>
        @endforelse
    </div>
</section>

<section class="border-y border-white/10 bg-white/[.02]" id="proyek">
    <div class="mx-auto max-w-7xl px-4 py-20 lg:px-8">
        <div class="section-heading" data-reveal>
            <div>
                <p class="text-sm font-bold uppercase tracking-[.25em] text-violet-400">Karya</p>
                <h2 class="mt-3 text-3xl font-black text-white">Proyek Unggulan</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="section-link">Semua proyek →</a>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($projects as $project)
                <article class="interactive-card group overflow-hidden" data-reveal>
                    <a href="{{ route('projects.show', $project) }}" class="block h-full">
                        <div class="aspect-video overflow-hidden bg-slate-800">
                            @if ($project->thumbnail)
                                <img
                                    src="{{ asset('storage/'.$project->thumbnail) }}"
                                    alt="{{ $project->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                                >
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-slate-500">
                                    Gambar proyek belum tersedia
                                </div>
                            @endif
                        </div>

                        <div class="p-5">
                            <p class="text-xs uppercase tracking-wider text-cyan-400">
                                {{ $project->category?->name ?? 'Proyek' }}
                            </p>
                            <h3 class="mt-2 text-xl font-bold text-white transition group-hover:text-cyan-300">
                                {{ $project->title }}
                            </h3>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-400">
                                {{ $project->short_description }}
                            </p>
                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-cyan-400">
                                Lihat detail <span class="transition group-hover:translate-x-1" aria-hidden="true">→</span>
                            </span>
                        </div>
                    </a>
                </article>
            @empty
                <p class="text-slate-500">Belum ada proyek unggulan.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-2">
        <div data-reveal>
            <p class="text-sm font-bold uppercase tracking-[.25em] text-cyan-400">Pengalaman</p>
            <h2 class="mt-3 text-3xl font-black text-white">Perjalanan Profesional</h2>

            <div class="mt-8 grid gap-4">
                @forelse ($experiences as $experience)
                    <article class="interactive-card p-5" data-reveal>
                        <p class="font-bold text-white">{{ $experience->position }}</p>
                        <p class="mt-1 text-cyan-400">{{ $experience->company_name }}</p>
                        <p class="mt-2 text-sm text-slate-500">
                            {{ $experience->start_date?->translatedFormat('M Y') }}
                            —
                            {{ $experience->is_current ? 'Sekarang' : $experience->end_date?->translatedFormat('M Y') }}
                        </p>
                    </article>
                @empty
                    <p class="text-slate-500">Belum ada pengalaman.</p>
                @endforelse
            </div>
        </div>

        <div data-reveal>
            <p class="text-sm font-bold uppercase tracking-[.25em] text-violet-400">Layanan</p>
            <h2 class="mt-3 text-3xl font-black text-white">Yang Dapat Saya Kerjakan</h2>

            <div class="mt-8 grid gap-4">
                @forelse ($services as $service)
                    <article class="interactive-card p-5" data-reveal>
                        <h3 class="font-bold text-white">{{ $service->name }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">{{ $service->short_description }}</p>
                    </article>
                @empty
                    <p class="text-slate-500">Belum ada layanan.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

@if ($certificates->isNotEmpty())
<section class="border-y border-white/10 bg-white/[.02]">
    <div class="mx-auto max-w-7xl px-4 py-20 lg:px-8">
        <div class="section-heading" data-reveal>
            <div>
                <p class="text-sm font-bold uppercase tracking-[.25em] text-violet-400">Pencapaian</p>
                <h2 class="mt-3 text-3xl font-black text-white">Sertifikat Terbaru</h2>
            </div>
            <a href="{{ route('certificates') }}" class="section-link">Lihat semua →</a>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($certificates as $certificate)
                <article class="interactive-card overflow-hidden" data-reveal>
                    @if ($certificate->image_path)
                        <img
                            src="{{ asset('storage/'.$certificate->image_path) }}"
                            alt="{{ $certificate->title }}"
                            class="aspect-[4/3] w-full object-cover"
                            loading="lazy"
                        >
                    @endif
                    <div class="p-5">
                        <h3 class="font-bold text-white">{{ $certificate->title }}</h3>
                        <p class="mt-2 text-sm text-slate-500">{{ $certificate->issuer }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($articles->isNotEmpty())
<section class="border-t border-white/10">
    <div class="mx-auto max-w-7xl px-4 py-20 lg:px-8">
        <div class="section-heading" data-reveal>
            <div>
                <p class="text-sm font-bold uppercase tracking-[.25em] text-cyan-400">Wawasan</p>
                <h2 class="mt-3 text-3xl font-black text-white">Artikel Terbaru</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="section-link">Semua artikel →</a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($articles as $article)
                <a href="{{ route('articles.show', $article) }}" class="interactive-card block p-5" data-reveal>
                    <p class="text-xs text-cyan-400">{{ $article->category?->name }}</p>
                    <h3 class="mt-2 text-lg font-bold text-white">{{ $article->title }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-400">{{ $article->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="mx-auto max-w-7xl px-4 pb-20 lg:px-8" data-reveal>
    <div class="cta-panel glow-card" data-glow-card>
        <h2 class="text-3xl font-black text-white">Punya ide atau peluang kolaborasi?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-slate-400">
            Mari berdiskusi tentang proyek IoT, embedded system, sistem monitoring, atau pengembangan aplikasi web.
        </p>
        <a href="{{ route('contact') }}" class="interactive-button interactive-button-primary mt-7">
            Hubungi Saya
            <span aria-hidden="true">→</span>
        </a>
    </div>
</section>
@endsection
