@extends('layouts.admin')

@section('title', $config['title'])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.25em] text-cyan-400">Manajemen Konten</p>
            <h1 class="mt-2 text-3xl font-bold text-white">{{ $config['title'] }}</h1>
            <p class="mt-2 text-zinc-400">Tambah, ubah, cari, dan hapus data dengan aman.</p>
        </div>

        <a
            href="{{ route('admin.crud.create', $module) }}"
            class="admin-button admin-button-primary"
        >
            <span aria-hidden="true">＋</span>
            <span>Tambah Data</span>
        </a>
    </div>

    <form method="GET" class="admin-search-bar" role="search">
        <label for="crud-search" class="sr-only">Cari data {{ $config['title'] }}</label>
        <input
            id="crud-search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari data..."
            class="admin-field-control flex-1"
        >
        <button class="admin-button admin-button-secondary" type="submit">Cari</button>

        @if (request()->filled('q'))
            <a href="{{ route('admin.crud.index', $module) }}" class="admin-button admin-button-ghost">
                Reset
            </a>
        @endif
    </form>

    <div class="admin-table-wrap">
        <table class="min-w-full divide-y divide-white/10 text-sm">
            <thead class="bg-white/5 text-left text-zinc-400">
                <tr>
                    @foreach ($config['columns'] as $label)
                        <th class="px-4 py-3 font-medium">{{ $label }}</th>
                    @endforeach
                    <th class="px-4 py-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-white/10">
                @forelse ($items as $item)
                    <tr class="admin-table-row">
                        @foreach ($config['columns'] as $column => $label)
                            @php
                                $value = data_get($item, $column);

                                if ($value instanceof \Illuminate\Support\Carbon) {
                                    $value = $value->translatedFormat('d M Y');
                                } elseif (is_bool($value)) {
                                    $value = $value ? 'Ya' : 'Tidak';
                                }
                            @endphp

                            <td class="px-4 py-4 text-zinc-200">{{ $value ?? '—' }}</td>
                        @endforeach

                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <a
                                href="{{ route('admin.crud.edit', [$module, $item->id]) }}"
                                class="admin-action-link text-cyan-400 hover:text-cyan-300"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.crud.destroy', [$module, $item->id]) }}"
                                method="POST"
                                class="inline"
                                data-confirm-form
                                data-confirm-message="Hapus data ini secara permanen?"
                            >
                                @csrf
                                @method('DELETE')
                                <button class="admin-action-link ml-3 text-red-400 hover:text-red-300" type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($config['columns']) + 1 }}" class="px-4 py-14 text-center">
                            <div class="mx-auto max-w-sm">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/5 text-xl" aria-hidden="true">∅</div>
                                <p class="mt-4 font-medium text-zinc-300">Belum ada data.</p>
                                <p class="mt-1 text-sm text-zinc-500">Tambahkan data pertama untuk mulai menampilkan konten.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $items->links() }}</div>
@endsection
