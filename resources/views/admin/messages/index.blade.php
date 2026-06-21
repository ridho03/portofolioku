@extends('layouts.admin')

@section('title', 'Pesan Kontak')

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
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.22em] text-cyan-400">Kotak Masuk</p>
            <h1 class="mt-2 text-3xl font-black text-white">Pesan Kontak</h1>
            <p class="mt-2 text-sm text-zinc-400">Kelola pesan, tandai status, arsipkan, atau balas pengunjung.</p>
        </div>

        <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer" class="admin-button admin-button-secondary">
            Lihat Form Publik ↗
        </a>
    </div>

    <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <a href="{{ route('admin.messages.index') }}" class="rounded-2xl border border-white/10 bg-white/[.035] p-5 transition hover:-translate-y-1 hover:border-cyan-400/30">
            <p class="text-xs font-bold uppercase tracking-[.15em] text-zinc-500">Semua</p>
            <p class="mt-3 text-3xl font-black text-white">{{ number_format($totalMessages) }}</p>
        </a>

        @foreach ($statusLabels as $status => $label)
            <a
                href="{{ route('admin.messages.index', ['status' => $status]) }}"
                class="rounded-2xl border p-5 transition hover:-translate-y-1 {{ request('status') === $status ? $statusStyles[$status] : 'border-white/10 bg-white/[.035] hover:border-cyan-400/30' }}"
            >
                <p class="text-xs font-bold uppercase tracking-[.15em] {{ request('status') === $status ? '' : 'text-zinc-500' }}">{{ $label }}</p>
                <p class="mt-3 text-3xl font-black text-white">{{ number_format((int) ($statusCounts[$status] ?? 0)) }}</p>
            </a>
        @endforeach
    </div>

    <form method="GET" class="mt-7 grid gap-3 rounded-2xl border border-white/10 bg-white/[.025] p-4 md:grid-cols-[minmax(0,1fr)_210px_auto_auto]">
        <label class="grid gap-2 text-sm">
            <span class="font-semibold text-zinc-300">Pencarian</span>
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Nama, email, nomor, subjek, atau isi pesan..."
                class="admin-form-control"
            >
        </label>

        <label class="grid gap-2 text-sm">
            <span class="font-semibold text-zinc-300">Status</span>
            <select name="status" class="admin-form-control">
                <option value="">Semua status</option>
                @foreach ($statusLabels as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <button class="admin-button admin-button-primary self-end" type="submit">Terapkan</button>

        @if (request()->filled('q') || request()->filled('status'))
            <a class="admin-button admin-button-secondary self-end" href="{{ route('admin.messages.index') }}">Reset</a>
        @endif
    </form>

    <form
        action="{{ route('admin.messages.bulk') }}"
        method="POST"
        class="mt-5"
        data-message-bulk-form
    >
        @csrf

        <div class="mb-4 flex flex-col gap-3 rounded-xl border border-white/10 bg-white/[.025] p-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-zinc-300">
                    <input type="checkbox" class="size-4 rounded border-white/20 bg-zinc-900 text-cyan-400" data-message-select-all>
                    Pilih semua di halaman ini
                </label>
                <span class="text-xs text-zinc-500" data-message-selected-count>0 pesan dipilih</span>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <select name="action" class="admin-form-control min-w-52" data-message-bulk-action>
                    <option value="">Pilih tindakan</option>
                    <option value="mark_read">Tandai sudah dibaca</option>
                    <option value="mark_unread">Tandai belum dibaca</option>
                    <option value="archive">Arsipkan</option>
                    <option value="delete">Hapus permanen</option>
                </select>
                <button type="submit" class="admin-button admin-button-secondary" data-message-bulk-submit disabled>
                    Terapkan
                </button>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[.02]">
            @forelse ($messages as $message)
                <article class="group grid grid-cols-[auto_minmax(0,1fr)] gap-4 border-b border-white/10 p-4 transition last:border-b-0 hover:bg-white/[.035] sm:p-5">
                    <div class="pt-1">
                        <input
                            type="checkbox"
                            name="message_ids[]"
                            value="{{ $message->id }}"
                            class="size-4 rounded border-white/20 bg-zinc-900 text-cyan-400"
                            data-message-checkbox
                            aria-label="Pilih pesan dari {{ $message->name }}"
                        >
                    </div>

                    <a href="{{ route('admin.messages.show', $message) }}" class="min-w-0">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $statusStyles[$message->status] ?? $statusStyles['read'] }}">
                                        {{ $statusLabels[$message->status] ?? ucfirst($message->status) }}
                                    </span>
                                    <span class="text-xs text-zinc-500">{{ $message->created_at->diffForHumans() }}</span>
                                </div>

                                <h2 class="mt-3 truncate text-base font-bold {{ $message->status === 'unread' ? 'text-cyan-200' : 'text-white' }}">
                                    {{ $message->subject }}
                                </h2>
                                <p class="mt-1 truncate text-sm text-zinc-400">{{ $message->name }} · {{ $message->email }}</p>
                                <p class="mt-3 line-clamp-2 text-sm leading-6 text-zinc-500">{{ $message->message }}</p>
                            </div>

                            <time datetime="{{ $message->created_at->toAtomString() }}" class="shrink-0 text-xs text-zinc-500">
                                {{ $message->created_at->format('d M Y, H:i') }}
                            </time>
                        </div>
                    </a>
                </article>
            @empty
                <div class="p-12 text-center">
                    <div class="mx-auto grid size-14 place-items-center rounded-2xl border border-white/10 bg-white/5 text-2xl">✉</div>
                    <h2 class="mt-4 font-bold text-white">Pesan tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-zinc-500">Belum ada pesan atau tidak ada data yang sesuai dengan filter.</p>
                </div>
            @endforelse
        </div>
    </form>

    <div class="mt-6">{{ $messages->links() }}</div>
@endsection
