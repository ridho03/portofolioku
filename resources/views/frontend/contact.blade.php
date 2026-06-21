@extends('layouts.frontend')

@section('title', 'Kontak — PORTOFOLIOKU')
@section('description', 'Hubungi Ridho Setiawan untuk peluang kerja, kolaborasi, dan pengembangan proyek teknologi.')

@section('content')
    <section class="contact-page-shell mx-auto max-w-6xl px-4 py-14 lg:px-8 lg:py-20">
        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-start">
            <aside class="contact-info-card" data-reveal data-glow-card>
                <p class="section-eyebrow">Kontak</p>
                <h1 class="mt-3 text-4xl font-black text-white sm:text-5xl">Mari berdiskusi</h1>
                <p class="mt-5 text-base leading-8 text-slate-300">
                    Kirim pesan untuk peluang kerja, kolaborasi, konsultasi, atau pengembangan proyek di bidang embedded systems, IoT, dan aplikasi web.
                </p>

                <div class="mt-8 grid gap-4">
                    @if ($contactProfile?->public_email)
                        <a href="mailto:{{ $contactProfile->public_email }}" class="contact-method-card">
                            <span class="contact-method-icon" aria-hidden="true">@</span>
                            <span>
                                <span class="contact-method-label">Email</span>
                                <span class="contact-method-value">{{ $contactProfile->public_email }}</span>
                            </span>
                        </a>
                    @endif

                    @if ($contactProfile?->phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactProfile->phone) }}" class="contact-method-card">
                            <span class="contact-method-icon" aria-hidden="true">☎</span>
                            <span>
                                <span class="contact-method-label">Telepon</span>
                                <span class="contact-method-value">{{ $contactProfile->phone }}</span>
                            </span>
                        </a>
                    @endif

                    @if ($contactProfile?->location)
                        <div class="contact-method-card">
                            <span class="contact-method-icon" aria-hidden="true">⌖</span>
                            <span>
                                <span class="contact-method-label">Lokasi</span>
                                <span class="contact-method-value">{{ $contactProfile->location }}</span>
                            </span>
                        </div>
                    @endif
                </div>

                @if ($contactSocialLinks->isNotEmpty())
                    <div class="mt-8">
                        <p class="text-sm font-semibold text-white">Terhubung melalui</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($contactSocialLinks as $social)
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
                @endif
            </aside>

            <div class="contact-form-card" data-reveal>
                <div class="mb-7">
                    <p class="section-eyebrow">Kirim Pesan</p>
                    <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">Ceritakan kebutuhan Anda</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-400">
                        Kolom bertanda bintang wajib diisi. Pesan Anda akan tersimpan dengan aman di dashboard administrator.
                    </p>
                </div>

                @if (session('error'))
                    <div class="contact-alert contact-alert-error mb-6" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div id="contact-validation-summary" class="contact-alert contact-alert-error mb-6" role="alert" tabindex="-1">
                        <p class="font-bold">Periksa kembali data berikut:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('contact.store') }}"
                    method="POST"
                    class="grid gap-5 sm:grid-cols-2"
                    data-loading-form
                    novalidate
                >
                    @csrf

                    <div class="contact-field">
                        <label for="contact-name">Nama <span aria-hidden="true">*</span></label>
                        <input
                            id="contact-name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            maxlength="150"
                            class="contact-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            @if ($errors->has('name')) aria-invalid="true" aria-describedby="contact-name-error" @endif
                        >
                        @error('name')
                            <p id="contact-name-error" class="contact-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="contact-email">Email <span aria-hidden="true">*</span></label>
                        <input
                            id="contact-email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            maxlength="150"
                            class="contact-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            @if ($errors->has('email')) aria-invalid="true" aria-describedby="contact-email-error" @endif
                        >
                        @error('email')
                            <p id="contact-email-error" class="contact-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="contact-phone">Nomor Telepon</label>
                        <input
                            id="contact-phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            autocomplete="tel"
                            maxlength="30"
                            class="contact-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                            @if ($errors->has('phone')) aria-invalid="true" aria-describedby="contact-phone-error" @endif
                        >
                        @error('phone')
                            <p id="contact-phone-error" class="contact-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="contact-subject">Subjek <span aria-hidden="true">*</span></label>
                        <input
                            id="contact-subject"
                            name="subject"
                            type="text"
                            value="{{ old('subject') }}"
                            required
                            maxlength="200"
                            class="contact-control {{ $errors->has('subject') ? 'is-invalid' : '' }}"
                            @if ($errors->has('subject')) aria-invalid="true" aria-describedby="contact-subject-error" @endif
                        >
                        @error('subject')
                            <p id="contact-subject-error" class="contact-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="hidden" aria-hidden="true">
                        <label for="contact-website">Website</label>
                        <input id="contact-website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="contact-field sm:col-span-2">
                        <div class="flex items-center justify-between gap-3">
                            <label for="contact-message">Pesan <span aria-hidden="true">*</span></label>
                            <span class="contact-character-count" data-character-output>0 / 5000</span>
                        </div>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="8"
                            required
                            minlength="10"
                            maxlength="5000"
                            class="contact-control min-h-48 resize-y {{ $errors->has('message') ? 'is-invalid' : '' }}"
                            data-character-input
                            @if ($errors->has('message')) aria-invalid="true" aria-describedby="contact-message-error" @endif
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p id="contact-message-error" class="contact-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-5 text-slate-500">
                            Form dilindungi oleh validasi, CSRF, honeypot, dan pembatasan pengiriman.
                        </p>

                        <button
                            type="submit"
                            class="portfolio-action-primary min-w-40"
                            data-submit-button
                            data-loading-text="Mengirim..."
                        >
                            <span data-button-label>Kirim Pesan</span>
                            <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
