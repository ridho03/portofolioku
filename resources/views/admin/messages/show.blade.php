@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
    @php
        $statusLabels = [
            'unread' => 'Belum dibaca',
            'read' => 'Sudah dibaca',
            'replied' => 'Sudah dibalas',
            'archived' => 'Diarsipkan',
        ];

        $statusStyles = [
            'unread' => 'border-cyan-400/30 bg-cyan-400/10 text-cyan-200',
            'read' => 'border-blue-400/30 bg-blue-400/10 text-blue-200',
            'replied' => 'border-emerald-400/30 bg-emerald-400/10 text-emerald-200',
            'archived' => 'border-zinc-500/30 bg-zinc-500/10 text-zinc-300',
        ];

        $whatsappNumber = $message->phone ? preg_replace('/\D+/', '', $message->phone) : null;
        if ($whatsappNumber && str_starts_with($whatsappNumber, '0')) {
            $whatsappNumber = '62'.substr($whatsappNumber, 1);
        }

        $replySubject = rawurlencode('Re: '.$message->subject);
        $replyBody = rawurlencode("Halo {$message->name},\n\nTerima kasih telah menghubungi saya melalui website portofolio.\n\n");
    @endphp

    <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-cyan-400 transition hover:text-cyan-300">
        ← Kembali ke pesan
    </a>

    <div class="mt-5 grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/[.03]">
            <header class="border-b border-white/10 p-5 sm:p-7">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $statusStyles[$message->status] ?? $statusStyles['read'] }}">
                            {{ $statusLabels[$message->status] ?? ucfirst($message->status) }}
                        </span>
                        <h1 class="mt-4 break-words text-2xl font-black text-white sm:text-3xl">{{ $message->subject }}</h1>
                        <p class="mt-3 text-sm text-zinc-400">
                            Dikirim {{ $message->created_at->translatedFormat('d F Y, H:i') }}
                            <span class="text-zinc-600">({{ $message->created_at->diffForHumans() }})</span>
                        </p>
                    </div>
                </div>
            </header>

            <div class="grid gap-4 border-b border-white/10 p-5 sm:grid-cols-2 sm:p-7">
                <div class="rounded-xl border border-white/10 bg-zinc-950/50 p-4">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-zinc-500">Pengirim</p>
                    <p class="mt-2 font-bold text-white">{{ $message->name }}</p>
                    <a href="mailto:{{ $message->email }}" class="mt-1 block break-all text-sm text-cyan-400 hover:text-cyan-300">{{ $message->email }}</a>
                </div>

                <div class="rounded-xl border border-white/10 bg-zinc-950/50 p-4">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-zinc-500">Nomor Telepon</p>
                    @if ($message->phone)
                        <p class="mt-2 font-bold text-white">{{ $message->phone }}</p>
                    @else
                        <p class="mt-2 text-sm text-zinc-500">Tidak dicantumkan</p>
                    @endif
                </div>
            </div>

            <div class="p-5 sm:p-7">
                <p class="text-xs font-bold uppercase tracking-[.16em] text-zinc-500">Isi Pesan</p>
                <div class="mt-4 whitespace-pre-line break-words rounded-xl border border-white/10 bg-zinc-950/45 p-5 leading-8 text-zinc-200">{{ $message->message }}</div>
            </div>
        </article>

        <aside class="grid content-start gap-5">
            <section class="rounded-2xl border border-white/10 bg-white/[.03] p-5">
                <h2 class="font-bold text-white">Balas Pesan</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-500">Gunakan email atau WhatsApp, lalu tandai pesan sebagai sudah dibalas.</p>

                <div class="mt-5 grid gap-3">
                    <a
                        href="mailto:{{ $message->email }}?subject={{ $replySubject }}&body={{ $replyBody }}"
                        class="admin-button admin-button-primary"
                    >
                        Balas via Email
                    </a>

                    @if ($whatsappNumber)
                        <a
                            href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo '.$message->name.', terima kasih telah menghubungi saya melalui website portofolio.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="admin-button admin-button-secondary"
                        >
                            Balas via WhatsApp ↗
                        </a>
                    @endif
                </div>
            </section>

            <section class="rounded-2xl border border-white/10 bg-white/[.03] p-5">
                <h2 class="font-bold text-white">Status Pesan</h2>
                <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="mt-4 grid gap-3" data-loading-form>
                    @csrf
                    @method('PATCH')

                    <select name="status" class="admin-form-control">
                        @foreach ($statusLabels as $key => $label)
                            <option value="{{ $key }}" @selected($message->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button class="admin-button admin-button-primary" type="submit" data-submit-button data-loading-text="Menyimpan...">
                        <span data-button-label>Simpan Status</span>
                        <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
                    </button>
                </form>

                @if ($message->read_at)
                    <p class="mt-4 text-xs text-zinc-500">Dibaca: {{ $message->read_at->translatedFormat('d M Y, H:i') }}</p>
                @endif
                @if ($message->replied_at)
                    <p class="mt-1 text-xs text-zinc-500">Dibalas: {{ $message->replied_at->translatedFormat('d M Y, H:i') }}</p>
                @endif
            </section>

            <section class="rounded-2xl border border-red-400/15 bg-red-400/[.035] p-5">
                <h2 class="font-bold text-red-200">Hapus Pesan</h2>
                <p class="mt-2 text-sm leading-6 text-red-200/60">Tindakan ini permanen dan tidak dapat dibatalkan.</p>
                <form
                    action="{{ route('admin.messages.destroy', $message) }}"
                    method="POST"
                    class="mt-4"
                    data-confirm-form
                    data-confirm-message="Hapus pesan ini secara permanen?"
                >
                    @csrf
                    @method('DELETE')
                    <button class="admin-button w-full border border-red-400/30 bg-red-400/10 text-red-200 hover:bg-red-400/15" type="submit">Hapus Pesan</button>
                </form>
            </section>
        </aside>
    </div>
@endsection
