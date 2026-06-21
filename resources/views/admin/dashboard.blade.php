@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Dashboard Administrator</h1>
        <p class="mt-2 text-zinc-400">Kelola seluruh konten website PORTOFOLIOKU dari satu tempat.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            ['label' => 'Total Proyek', 'value' => $statistics['projects']],
            ['label' => 'Total Artikel', 'value' => $statistics['articles']],
            ['label' => 'Sertifikat', 'value' => $statistics['certificates']],
            ['label' => 'Pesan Baru', 'value' => $statistics['unreadMessages']],
            ['label' => 'Pengunjung Hari Ini', 'value' => $statistics['todayVisitors']],
        ] as $stat)
            <article class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-sm text-zinc-400">{{ $stat['label'] }}</p>
                <p class="mt-3 text-3xl font-black text-white">{{ number_format($stat['value']) }}</p>
            </article>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-bold text-white">Pesan Terbaru</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-sm text-cyan-400">Lihat semua</a>
            </div>
            <div class="divide-y divide-white/10">
                @forelse ($messages as $message)
                    <a href="{{ route('admin.messages.show', $message) }}" class="block py-3 hover:text-cyan-300">
                        <p class="font-medium">{{ $message->subject }}</p>
                        <p class="mt-1 text-sm text-zinc-400">{{ $message->name }} · {{ $message->created_at->diffForHumans() }}</p>
                    </a>
                @empty
                    <p class="py-5 text-sm text-zinc-500">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-bold text-white">Artikel Terbaru</h2>
                <a href="{{ route('admin.articles.index') }}" class="text-sm text-cyan-400">Kelola artikel</a>
            </div>
            <div class="divide-y divide-white/10">
                @forelse ($articles as $article)
                    <a href="{{ route('admin.articles.edit', $article) }}" class="block py-3 hover:text-cyan-300">
                        <p class="font-medium">{{ $article->title }}</p>
                        <p class="mt-1 text-sm text-zinc-400">{{ ucfirst($article->status) }} · {{ $article->created_at->diffForHumans() }}</p>
                    </a>
                @empty
                    <p class="py-5 text-sm text-zinc-500">Belum ada artikel.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
