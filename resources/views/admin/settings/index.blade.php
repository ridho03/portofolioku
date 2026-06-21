@extends('layouts.admin')
@section('title','Pengaturan Website')
@section('content')
<h1 class="text-3xl font-bold">Pengaturan Website</h1><p class="mt-2 text-zinc-400">Atur nama website, SEO, kontak, dan tampilan dasar.</p>
<form action="{{ route('admin.settings.update') }}" method="POST" class="mt-6 grid gap-5 rounded-2xl border border-white/10 bg-white/5 p-6 md:grid-cols-2">@csrf @method('PUT')
@forelse($settings as $setting)<label class="grid gap-2 text-sm {{ $setting->type==='textarea' ? 'md:col-span-2' : '' }}"><span class="font-medium">{{ str($setting->key)->replace('.',' ')->headline() }}</span>@if($setting->type==='textarea')<textarea name="settings[{{ $setting->key }}]" rows="4" class="rounded-xl border border-white/10 bg-zinc-900 px-4 py-3">{{ old('settings.'.$setting->key,$setting->value) }}</textarea>@else<input name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key,$setting->value) }}" class="rounded-xl border border-white/10 bg-zinc-900 px-4 py-3">@endif</label>@empty<p class="md:col-span-2 text-zinc-500">Jalankan PortfolioDatabaseSeeder untuk membuat data pengaturan awal.</p>@endforelse
<div class="md:col-span-2"><button class="rounded-xl bg-cyan-400 px-6 py-3 font-bold text-zinc-950">Simpan Pengaturan</button></div>
</form>
@endsection