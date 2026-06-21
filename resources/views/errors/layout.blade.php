<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('code') — PORTOFOLIOKU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="error-page-body">
    <main class="error-page-card" role="main">
        <div class="error-code-orbit" aria-hidden="true">
            <span>@yield('code')</span>
        </div>

        <p class="section-eyebrow">PORTOFOLIOKU</p>
        <h1 class="mt-4 text-3xl font-black text-white sm:text-4xl">@yield('heading')</h1>
        <p class="mx-auto mt-4 max-w-lg text-base leading-7 text-slate-400">@yield('message')</p>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ url('/') }}" class="portfolio-action-primary">Kembali ke Beranda</a>
            <button type="button" class="portfolio-action-secondary" onclick="history.back()">Kembali Sebelumnya</button>
        </div>
    </main>
</body>
</html>
