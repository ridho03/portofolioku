<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — PORTOFOLIOKU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-950 px-4 text-slate-200">
    <main class="max-w-xl text-center">
        <p class="text-sm font-bold uppercase tracking-[.3em] text-cyan-400">Error 404</p>
        <h1 class="mt-4 text-4xl font-black text-white">Halaman Tidak Ditemukan</h1>
        <p class="mt-4 leading-7 text-slate-400">Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.</p>
        <a href="{ route('home') }" class="mt-8 inline-block rounded-xl bg-cyan-400 px-6 py-3 font-bold text-slate-950">Kembali ke Beranda</a>
    </main>
</body>
</html>
