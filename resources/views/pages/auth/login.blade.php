<x-layouts::auth :title="'Masuk Administrator'">
    <div class="space-y-7">
        <div class="space-y-3">
            <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-cyan-300">
                <span class="h-1.5 w-1.5 rounded-full bg-cyan-300 shadow-[0_0_12px_rgba(103,232,249,0.9)]"></span>
                Portal Administrator
            </div>

            <div>
                <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                    Selamat datang kembali
                </h1>
                <p class="mt-2 max-w-md text-sm leading-6 text-slate-400 sm:text-base">
                    Masuk untuk mengelola profil, proyek, skills, artikel, CV, dan pesan pengunjung PORTOFOLIOKU.
                </p>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-red-400/25 bg-red-500/10 px-4 py-3" role="alert">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-400/10 text-red-300">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 8v5"></path>
                            <path d="M12 16.5h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-red-200">Login belum berhasil</p>
                        <p class="mt-1 text-sm leading-5 text-red-200/75">
                            Periksa kembali email dan kata sandi administrator Anda.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5" data-admin-login-form>
            @csrf

            <div class="space-y-2">
                <label for="email" class="block text-sm font-semibold text-slate-200">
                    Email administrator
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m3 7 9 6 9-6"></path>
                        </svg>
                    </span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        inputmode="email"
                        placeholder="nama@email.com"
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                        class="w-full rounded-2xl border bg-white/[0.04] py-3.5 pl-12 pr-4 text-sm text-white shadow-sm outline-none transition placeholder:text-slate-600 hover:border-cyan-400/30 focus:border-cyan-400 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10 {{ $errors->has('email') ? 'border-red-400/60' : 'border-white/10' }}"
                    >
                </div>
                @error('email')
                    <p class="text-sm text-red-300">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between gap-4">
                    <label for="password" class="block text-sm font-semibold text-slate-200">
                        Kata sandi
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="text-sm font-medium text-cyan-300 transition hover:text-cyan-200 hover:underline"
                        >
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                        </svg>
                    </span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        class="w-full rounded-2xl border bg-white/[0.04] py-3.5 pl-12 pr-12 text-sm text-white shadow-sm outline-none transition placeholder:text-slate-600 hover:border-cyan-400/30 focus:border-cyan-400 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10 {{ $errors->has('password') ? 'border-red-400/60' : 'border-white/10' }}"
                    >
                    <button
                        type="button"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-500 transition hover:text-cyan-300"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                        data-password-toggle
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6S2.5 12 2.5 12Z"></path>
                            <circle cx="12" cy="12" r="2.5"></circle>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-sm text-red-300">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex cursor-pointer items-center gap-3 text-sm text-slate-300">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="h-4 w-4 rounded border-white/20 bg-white/5 text-cyan-400 accent-cyan-400 focus:ring-cyan-400/30"
                >
                <span>Ingat saya di perangkat ini</span>
            </label>

            <button
                type="submit"
                class="group relative flex w-full items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-r from-cyan-300 via-sky-400 to-violet-500 px-5 py-3.5 text-sm font-black text-slate-950 shadow-[0_18px_45px_rgba(34,211,238,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_22px_55px_rgba(34,211,238,0.28)] focus:outline-none focus:ring-4 focus:ring-cyan-300/20 disabled:cursor-wait disabled:opacity-70"
                data-login-submit
            >
                <span class="absolute inset-0 translate-x-[-120%] bg-gradient-to-r from-transparent via-white/35 to-transparent transition-transform duration-700 group-hover:translate-x-[120%]"></span>
                <span class="relative inline-flex items-center gap-2" data-login-label>
                    Masuk ke Dashboard
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m13 6 6 6-6 6"></path>
                    </svg>
                </span>
                <span class="relative hidden items-center gap-2" data-login-loading>
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-90" fill="currentColor" d="M21 12a9 9 0 0 0-9-9v3a6 6 0 0 1 6 6h3Z"></path>
                    </svg>
                    Memproses login...
                </span>
            </button>
        </form>

        <div class="flex items-start gap-3 rounded-2xl border border-white/8 bg-white/[0.025] px-4 py-3 text-xs leading-5 text-slate-500">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M12 3 4.5 6v5.2c0 4.7 3 8.4 7.5 9.8 4.5-1.4 7.5-5.1 7.5-9.8V6L12 3Z"></path>
                <path d="m9 12 2 2 4-4"></path>
            </svg>
            <p>Halaman ini hanya untuk pemilik website. Jangan bagikan akun administrator kepada pihak lain.</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('[data-admin-login-form]');
            const submitButton = document.querySelector('[data-login-submit]');
            const submitLabel = document.querySelector('[data-login-label]');
            const submitLoading = document.querySelector('[data-login-loading]');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.querySelector('[data-password-toggle]');

            if (passwordToggle && passwordInput) {
                passwordToggle.addEventListener('click', () => {
                    const shouldShow = passwordInput.type === 'password';
                    passwordInput.type = shouldShow ? 'text' : 'password';
                    passwordToggle.setAttribute('aria-pressed', String(shouldShow));
                    passwordToggle.setAttribute('aria-label', shouldShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            }

            if (form && submitButton && submitLabel && submitLoading) {
                form.addEventListener('submit', () => {
                    submitButton.disabled = true;
                    submitLabel.classList.add('hidden');
                    submitLoading.classList.remove('hidden');
                    submitLoading.classList.add('inline-flex');
                });
            }
        });
    </script>
</x-layouts::auth>
