@extends('layouts.admin')
@section('title', 'Artikel')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div><h1 class="text-3xl font-bold">Artikel</h1><p class="mt-1 text-zinc-400">Kelola konten blog, status publikasi, dan SEO.</p></div>
    <a href="{{ route('admin.articles.create') }}" class="rounded-xl bg-cyan-400 px-5 py-3 text-center font-bold text-zinc-950">Tulis Artikel</a>
</div>
<form method="GET" class="mb-5 grid gap-3 sm:grid-cols-[1fr_180px_auto]">
    <input name="q" value="{{ request('q') }}" placeholder="Cari artikel..." class="rounded-xl border border-white/10 bg-zinc-900 px-4 py-3">
    <select name="status" class="rounded-xl border border-white/10 bg-zinc-900 px-4 py-3">
        <option value="">Semua status</option>
        @foreach(['draft'=>'Draft','published'=>'Terbit','archived'=>'Arsip'] as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach
    </select>
    <button class="rounded-xl border border-white/10 px-5">Filter</button>
</form>
<div class="overflow-x-auto rounded-2xl border border-white/10">
<table class="min-w-full divide-y divide-white/10 text-sm">
<thead class="bg-white/5 text-left text-zinc-400"><tr><th class="px-4 py-3">Judul</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Dilihat</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
<tbody class="divide-y divide-white/10">
@forelse($articles as $article)
<tr><td class="px-4 py-4 font-medium">{{ $article->title }}</td><td class="px-4 py-4">{{ $article->category?->name ?? '—' }}</td><td class="px-4 py-4">{{ ucfirst($article->status) }}</td><td class="px-4 py-4">{{ number_format($article->view_count) }}</td><td class="px-4 py-4 text-right"><a href="{{ route('admin.articles.edit',$article) }}" class="mr-3 text-cyan-400">Edit</a><form class="inline" action="{{ route('admin.articles.destroy',$article) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="text-red-400">Hapus</button></form></td></tr>
@empty<tr><td colspan="5" class="px-4 py-12 text-center text-zinc-500">Belum ada artikel.</td></tr>@endforelse
</tbody></table></div>
<div class="mt-6">{{ $articles->links() }}</div>
@endsection
