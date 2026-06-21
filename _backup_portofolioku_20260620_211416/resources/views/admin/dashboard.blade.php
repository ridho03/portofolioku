<x-layouts::app :title="__('Dashboard Administrator')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        {{-- Judul halaman --}}
        <section>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Dashboard Administrator
            </h1>

            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                Selamat datang, {{ auth()->user()->name }}.
                Kelola seluruh konten PORTOFOLIOKU melalui halaman ini.
            </p>
        </section>

        {{-- Statistik ringkas --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article
                class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm
                       dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">
                    Total Proyek
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    0
                </p>
            </article>

            <article
                class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm
                       dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">
                    Total Artikel
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    0
                </p>
            </article>

            <article
                class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm
                       dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">
                    Total Sertifikat
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    0
                </p>
            </article>

            <article
                class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm
                       dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">
                    Pesan Baru
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    0
                </p>
            </article>
        </section>

        {{-- Status aplikasi --}}
        <section
            class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm
                   dark:border-zinc-700 dark:bg-zinc-900">
            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                Status Sistem
            </h2>

            <div class="mt-4 flex items-center gap-3">
                <span
                    class="h-3 w-3 rounded-full bg-green-500"
                    aria-hidden="true"></span>

                <p class="text-sm text-zinc-700 dark:text-zinc-300">
                    Sistem PORTOFOLIOKU berhasil dijalankan.
                </p>
            </div>
        </section>
    </div>
</x-layouts::app>