<!DOCTYPE html>
<html lang="id" class="dark">
    <head>
        @include('partials.head')
        <meta name="robots" content="noindex, nofollow">
    </head>
    <body class="min-h-screen overflow-x-hidden bg-slate-950 text-slate-100 antialiased">
        <div class="relative min-h-screen overflow-hidden">
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl"></div>
                <div class="absolute -bottom-40 right-[-8rem] h-[32rem] w-[32rem] rounded-full bg-violet-600/10 blur-3xl"></div>
                <div class="absolute inset-0 opacity-[0.035]" style="background-image: linear-gradient(rgba(255,255,255,.65) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.65) 1px, transparent 1px); background-size: 42px 42px;"></div>
            </div>

            <div class="relative z-10 grid min-h-screen lg:grid-cols-[1.08fr_0.92fr]">
                <aside class="relative hidden overflow-hidden border-r border-white/8 p-12 lg:flex lg:flex-col lg:justify-between xl:p-16">
                    <div>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-white transition hover:text-cyan-200" wire:navigate>
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-300 via-sky-400 to-violet-500 text-xl font-black text-slate-950 shadow-[0_16px_42px_rgba(34,211,238,0.2)]">P</span>
                            <span>
                                <span class="block text-lg font-black tracking-tight">PORTOFOLIOKU</span>
                                <span class="block text-xs uppercase tracking-[0.25em] text-slate-500">Admin Workspace</span>
                            </span>
                        </a>

                        <div class="mt-28 max-w-xl">
                            <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-slate-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(74,222,128,0.8)]"></span>
                                Sistem siap digunakan
                            </div>

                            <h2 class="text-5xl font-black leading-[1.08] tracking-tight text-white xl:text-6xl">
                                Kelola portofolio dari satu tempat yang
                                <span class="bg-gradient-to-r from-cyan-300 via-sky-400 to-violet-400 bg-clip-text text-transparent">aman dan profesional.</span>
                            </h2>

                            <p class="mt-6 max-w-lg text-base leading-8 text-slate-400 xl:text-lg">
                                Perbarui profil, tampilkan proyek terbaik, kelola artikel, CV, sertifikat, dan pesan pengunjung tanpa menyentuh kode aplikasi.
                            </p>

                            <div class="mt-10 grid max-w-lg grid-cols-3 gap-3">
                                <div class="rounded-2xl border border-white/8 bg-white/[0.035] p-4">
                                    <div class="text-lg font-black text-cyan-300">CRUD</div>
                                    <div class="mt-1 text-xs leading-5 text-slate-500">Konten dinamis</div>
                                </div>
                                <div class="rounded-2xl border border-white/8 bg-white/[0.035] p-4">
                                    <div class="text-lg font-black text-violet-300">SEO</div>
                                    <div class="mt-1 text-xs leading-5 text-slate-500">Siap ditemukan</div>
                                </div>
                                <div class="rounded-2xl border border-white/8 bg-white/[0.035] p-4">
                                    <div class="text-lg font-black text-emerald-300">Aman</div>
                                    <div class="mt-1 text-xs leading-5 text-slate-500">Akses terbatas</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-6 text-xs text-slate-600">
                        <span>© {{ now()->year }} PORTOFOLIOKU</span>
                        <span>Laravel · MySQL · Tailwind CSS</span>
                    </div>
                </aside>

                <main class="flex min-h-screen flex-col px-5 py-6 sm:px-8 lg:px-12 xl:px-20">
                    <div class="flex items-center justify-between lg:hidden">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-white" wire:navigate>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-300 via-sky-400 to-violet-500 font-black text-slate-950">P</span>
                            <span class="font-black tracking-tight">PORTOFOLIOKU</span>
                        </a>
                    </div>

                    <div class="flex flex-1 items-center justify-center py-10 lg:py-12">
                        <div class="w-full max-w-[31rem]">
                            <div class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-[0_30px_90px_rgba(2,6,23,0.65)] backdrop-blur-xl sm:p-9">
                                {{ $slot }}
                            </div>

                            <div class="mt-6 text-center">
                                <a
                                    href="{{ route('home') }}"
                                    class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-cyan-300"
                                    wire:navigate
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="m15 18-6-6 6-6"></path>
                                    </svg>
                                    Kembali ke portofolio
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
