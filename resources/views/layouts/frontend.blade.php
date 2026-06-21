<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $resolvePublicImage = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            if (str_starts_with($path, '/storage/') || str_starts_with($path, 'storage/')) {
                return url('/'.ltrim($path, '/'));
            }

            return asset('storage/'.ltrim($path, '/'));
        };

        $siteName = $siteSettings['general.site_name'] ?? 'PORTOFOLIOKU';
        $defaultTitle = $siteSettings['seo.default_meta_title'] ?? $siteName;
        $defaultDescription = $siteSettings['seo.default_meta_description']
            ?? ($siteProfile?->short_description
            ?? 'Portofolio profesional bidang teknologi, IoT, embedded system, dan web development.');

        $pageTitle = trim($__env->yieldContent('title')) ?: $defaultTitle;
        $pageDescription = trim($__env->yieldContent('description')) ?: $defaultDescription;
        $pageDescription = str($pageDescription)->squish()->limit(160, '')->toString();
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
        $robots = trim($__env->yieldContent('robots')) ?: 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';
        $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
        $yieldedOgImage = trim($__env->yieldContent('og_image'));

        $defaultImagePath = $siteSettings['seo.default_og_image']
            ?? $siteProfile?->cover_image
            ?? $siteProfile?->profile_photo;
        $ogImage = $yieldedOgImage ?: $resolvePublicImage($defaultImagePath);

        $profileImage = $resolvePublicImage($siteProfile?->profile_photo);
        $sameAs = collect($siteSocialLinks ?? collect())
            ->pluck('url')
            ->filter(fn ($url) => str_starts_with((string) $url, 'http'))
            ->values()
            ->all();

        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => route('home'),
            'description' => $defaultDescription,
            'inLanguage' => 'id-ID',
        ];

        $personSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $siteProfile?->full_name,
            'url' => route('home'),
            'image' => $profileImage,
            'jobTitle' => $siteProfile?->professional_title,
            'description' => $siteProfile?->short_description,
            'email' => $siteProfile?->public_email,
            'address' => $siteProfile?->location ? [
                '@type' => 'PostalAddress',
                'addressLocality' => $siteProfile->location,
            ] : null,
            'sameAs' => $sameAs ?: null,
        ], static fn ($value) => $value !== null && $value !== '');

        $navigation = [
            ['label' => 'Tentang', 'route' => 'about', 'patterns' => ['about']],
            ['label' => 'Skills', 'route' => 'skills', 'patterns' => ['skills']],
            ['label' => 'Proyek', 'route' => 'projects.index', 'patterns' => ['projects.*']],
            ['label' => 'Sertifikat', 'route' => 'certificates', 'patterns' => ['certificates']],
            ['label' => 'Artikel', 'route' => 'articles.index', 'patterns' => ['articles.*']],
            ['label' => 'Kontak', 'route' => 'contact', 'patterns' => ['contact', 'contact.store']],
        ];
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="{{ $siteProfile?->full_name ?? $siteName }}">
    <meta name="theme-color" content="#020617">
    <meta name="color-scheme" content="dark">

    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:alt" content="{{ $pageTitle }}">
    @endif

    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    @if ($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif

    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if ($siteProfile)
        <script type="application/ld+json">{!! json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
    @stack('structured_data')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portfolio-site min-h-screen bg-slate-950 text-slate-200 antialiased selection:bg-cyan-400 selection:text-slate-950">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-cyan-300 focus:px-4 focus:py-2 focus:font-bold focus:text-slate-950">
        Lewati ke konten utama
    </a>

    <div class="page-progress" data-page-progress aria-hidden="true"></div>

    <header class="portfolio-header" data-header>
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 lg:px-8" aria-label="Navigasi utama">
            <a
                href="{{ route('home') }}"
                class="brand-link text-lg font-black tracking-wide text-white"
                @if (request()->routeIs('home')) aria-current="page" @endif
            >
                PORTOFOLIO<span class="text-cyan-400">KU</span>
            </a>

            <button
                type="button"
                class="mobile-menu-button md:hidden"
                data-mobile-menu-button
                aria-label="Buka menu"
                aria-controls="mobile-menu"
                aria-expanded="false"
            >
                <span aria-hidden="true" data-menu-icon>☰</span>
            </button>

            <div class="hidden items-center gap-1 md:flex">
                @foreach ($navigation as $item)
                    @php($active = request()->routeIs(...$item['patterns']))
                    <a
                        class="nav-link {{ $active ? 'is-active' : '' }}"
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        <div id="mobile-menu" class="mobile-menu hidden md:hidden" data-mobile-menu>
            <div class="mx-auto grid max-w-7xl gap-2 px-4 py-4">
                @foreach ($navigation as $item)
                    @php($active = request()->routeIs(...$item['patterns']))
                    <a
                        class="mobile-nav-link {{ $active ? 'is-active' : '' }}"
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="mx-auto mt-5 max-w-7xl px-4 lg:px-8" data-reveal>
            <div class="rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-emerald-200" role="status">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-white/10 bg-slate-950">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-2 lg:px-8">
            <div data-reveal>
                <p class="text-lg font-bold text-white">{{ $siteProfile?->full_name ?? 'PORTOFOLIOKU' }}</p>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">{{ $siteProfile?->short_description }}</p>
            </div>

            <div class="flex flex-wrap items-start gap-3 md:justify-end" data-reveal>
                @foreach (($siteSocialLinks ?? collect()) as $social)
                    <a
                        href="{{ $social->url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="social-link"
                    >
                        {{ $social->platform }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="border-t border-white/10 py-5 text-center text-sm text-slate-500">
            © {{ date('Y') }} {{ $siteProfile?->full_name ?? 'PORTOFOLIOKU' }}. Seluruh hak dilindungi.
        </div>
    </footer>

    <button
        type="button"
        class="back-to-top"
        data-back-to-top
        aria-label="Kembali ke bagian atas"
        title="Kembali ke atas"
    >
        ↑
    </button>

    @if ($siteProfile?->whatsapp_number)
        @php($whatsapp = preg_replace('/\D+/', '', $siteProfile->whatsapp_number))
        <a
            href="https://wa.me/{{ $whatsapp }}"
            target="_blank"
            rel="noopener noreferrer"
            class="whatsapp-button"
            aria-label="Hubungi melalui WhatsApp"
        >
            <span class="whatsapp-pulse" aria-hidden="true"></span>
            WhatsApp
        </a>
    @endif

    @stack('scripts')
</body>
</html>
