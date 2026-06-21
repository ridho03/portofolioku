@extends('layouts.admin')
@section('title', 'Proyek')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div><h1 class="text-3xl font-bold">Proyek</h1><p class="mt-1 text-zinc-400">Kelola karya, teknologi, tautan, dan galeri proyek.</p></div>
    <a href="{{ route('admin.projects.create') }}" class="rounded-xl bg-cyan-400 px-5 py-3 text-center font-bold text-zinc-950">Tambah Proyek</a>
</div>
<form method="GET" class="mb-5 flex gap-3">
    <input name="q" value="{{ request('q') }}" placeholder="Cari judul proyek..." class="w-full max-w-md rounded-xl border border-white/10 bg-zinc-900 px-4 py-3">
    <button class="rounded-xl border border-white/10 px-5">Cari</button>
</form>
<div class="grid gap-4">
@forelse($projects as $project)
    <article class="grid gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 sm:grid-cols-[120px_1fr_auto] sm:items-center">
        <div class="h-24 overflow-hidden rounded-xl bg-zinc-900">
            @if($project->thumbnail)<img src="{{ asset('storage/'.$project->thumbnail) }}" alt="{{ $project->title }}" class="h-full w-full object-cover">@endif
        </div>
        <div>
            <div class="flex flex-wrap gap-2"><h2 class="font-bold">{{ $project->title }}</h2>@if($project->is_featured)<span class="rounded-full bg-cyan-400/15 px-2 py-1 text-xs text-cyan-300">Unggulan</span>@endif</div>
            <p class="mt-1 text-sm text-zinc-400">{{ $project->category?->name ?? 'Tanpa kategori' }} · {{ ucfirst($project->project_status) }} · {{ $project->is_published ? 'Publik' : 'Tersembunyi' }}</p>
        </div>
        <div class="flex gap-3 text-sm">
            <a href="{{ route('admin.projects.edit', $project) }}" class="text-cyan-400">Edit</a>
            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus proyek ini?')">@csrf @method('DELETE')<button class="text-red-400">Hapus</button></form>
        </div>
    </article>
@empty
    <div class="rounded-2xl border border-dashed border-white/10 p-12 text-center text-zinc-500">Belum ada proyek.</div>
@endforelse
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
