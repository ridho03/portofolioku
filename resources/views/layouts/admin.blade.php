<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow,noarchive">

    <title>@yield('title', 'Administrator') - PORTOFOLIOKU</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-site min-h-screen bg-zinc-950 text-zinc-100 antialiased">
    <div class="admin-shell min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <div class="admin-sidebar-overlay hidden" data-sidebar-overlay></div>

        <aside class="admin-sidebar" data-sidebar>
            <div class="mb-8 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="font-black tracking-wide text-white">
                    PORTOFOLIO<span class="text-cyan-400">KU</span>
                </a>

                <button
                    type="button"
                    class="rounded-lg border border-white/10 p-2 text-zinc-300 lg:hidden"
                    data-sidebar-close
                    aria-label="Tutup menu administrator"
                >
                    ×
                </button>
            </div>

            <div class="mb-6 rounded-xl border border-white/10 bg-white/5 p-3">
                <p class="text-xs uppercase tracking-[.2em] text-zinc-500">Administrator</p>
                <p class="mt-1 truncate font-semibold text-white">{{ auth()->user()->name }}</p>
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-2 inline-flex text-xs text-cyan-400 transition hover:text-cyan-300"
                >
                    Lihat website publik ↗
                </a>
            </div>

            @php
                $menu = [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
                    ['label' => 'Profil', 'route' => 'admin.profile.edit'],
                    ['label' => 'Pengalaman', 'crud' => 'experiences'],
                    ['label' => 'Pendidikan', 'crud' => 'educations'],
                    ['label' => 'Kategori Skill', 'crud' => 'skill-categories'],
                    ['label' => 'Skills', 'crud' => 'skills'],
                    ['label' => 'Kategori Proyek', 'crud' => 'project-categories'],
                    ['label' => 'Proyek', 'route' => 'admin.projects.index', 'pattern' => 'admin.projects.*'],
                    ['label' => 'Sertifikat', 'crud' => 'certificates'],
                    ['label' => 'Layanan', 'crud' => 'services'],
                    ['label' => 'Kategori Artikel', 'crud' => 'article-categories'],
                    ['label' => 'Artikel', 'route' => 'admin.articles.index', 'pattern' => 'admin.articles.*'],
                    ['label' => 'Pesan Kontak', 'route' => 'admin.messages.index', 'pattern' => 'admin.messages.*', 'badge' => $adminUnreadMessages ?? 0],
                    ['label' => 'Media Sosial', 'crud' => 'social-links'],
                    ['label' => 'CV', 'route' => 'admin.resumes.index', 'pattern' => 'admin.resumes.*'],
                    ['label' => 'Pengaturan Website', 'route' => 'admin.settings.index', 'pattern' => 'admin.settings.*'],
                ];
            @endphp

            <nav class="grid gap-1 text-sm" aria-label="Navigasi administrator">
                @foreach ($menu as $item)
                    @php
                        $url = isset($item['crud'])
                            ? route('admin.crud.index', $item['crud'])
                            : route($item['route']);

                        $active = isset($item['crud'])
                            ? request()->route('module') === $item['crud']
                            : request()->routeIs($item['pattern'] ?? $item['route']);
                    @endphp

                    <a
                        href="{{ $url }}"
                        class="admin-nav-link {{ $active ? 'is-active' : '' }}"
                        @if ($active) aria-current="page" @endif
                    >
                        <span>{{ $item['label'] }}</span>

                        <span class="ml-auto flex items-center gap-2">
                            @if (($item['badge'] ?? 0) > 0)
                                <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-cyan-400 px-2 py-0.5 text-[11px] font-black text-zinc-950">
                                    {{ ($item['badge'] ?? 0) > 99 ? '99+' : $item['badge'] }}
                                </span>
                            @endif

                            @if ($active)
                                <span class="admin-nav-dot" aria-hidden="true"></span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="min-w-0">
            <header class="admin-topbar">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        class="rounded-lg border border-white/10 p-2 text-zinc-300 lg:hidden"
                        data-sidebar-toggle
                        aria-label="Buka menu administrator"
                        aria-expanded="false"
                    >
                        ☰
                    </button>

                    <div>
                        <p class="text-xs uppercase tracking-[.25em] text-zinc-500">Administrator</p>
                        <p class="font-semibold text-white">@yield('title', 'Dashboard')</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" data-loading-form>
                    @csrf
                    <button class="admin-button admin-button-secondary" type="submit" data-submit-button data-loading-text="Keluar...">
                        <span data-button-label>Keluar</span>
                        <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
                    </button>
                </form>
            </header>

            <main class="min-h-[calc(100vh-81px)] bg-zinc-950 p-4 md:p-8">
                <x-admin-alerts />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
