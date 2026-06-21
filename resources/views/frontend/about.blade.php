@extends('layouts.frontend')
@section('title','Tentang Saya — PORTOFOLIOKU')
@section('description',$profile?->short_description ?? 'Tentang pemilik portofolio.')
@section('content')
<section class="mx-auto max-w-5xl px-4 py-20 lg:px-8">
<p class="text-sm font-bold uppercase tracking-[.25em] text-cyan-400">Tentang Saya</p><h1 class="mt-3 text-4xl font-black text-white">{{ $profile?->full_name ?? 'Profil belum diisi' }}</h1>
<div class="mt-10 grid gap-10 md:grid-cols-[280px_1fr]">
<div>@if($profile?->profile_photo)<img src="{{ asset('storage/'.$profile->profile_photo) }}" alt="{{ $profile->full_name }}" class="aspect-square w-full rounded-3xl object-cover">@else<div class="aspect-square rounded-3xl bg-white/5"></div>@endif</div>
<div><h2 class="text-2xl font-bold text-white">{{ $profile?->professional_title }}</h2><div class="mt-5 whitespace-pre-line text-lg leading-8 text-slate-400">{{ $profile?->biography ?? $profile?->short_description }}</div><dl class="mt-8 grid gap-4 sm:grid-cols-2"><div class="rounded-xl border border-white/10 p-4"><dt class="text-sm text-slate-500">Lokasi</dt><dd class="mt-1 font-semibold text-white">{{ $profile?->location ?? '—' }}</dd></div><div class="rounded-xl border border-white/10 p-4"><dt class="text-sm text-slate-500">Ketersediaan</dt><dd class="mt-1 font-semibold text-white">{{ $profile?->availability_status ?? '—' }}</dd></div></dl></div>
</div>
</section>
@endsection