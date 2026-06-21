@extends('layouts.frontend')
@section('title','Kontak — PORTOFOLIOKU')
@section('content')
<section class="mx-auto max-w-5xl px-4 py-20 lg:px-8"><div class="grid gap-12 lg:grid-cols-[.7fr_1.3fr]"><div><p class="text-sm font-bold uppercase tracking-[.25em] text-cyan-400">Kontak</p><h1 class="mt-3 text-4xl font-black text-white">Mari berdiskusi</h1><p class="mt-5 leading-8 text-slate-400">Kirim pesan untuk peluang kerja, kolaborasi, atau pengembangan proyek teknologi.</p></div><form action="{{ route('contact.store') }}" method="POST" class="grid gap-5 rounded-3xl border border-white/10 bg-white/[.03] p-6 sm:grid-cols-2">@csrf
<label class="grid gap-2 text-sm"><span>Nama *</span><input name="name" required value="{{ old('name') }}" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3"></label>
<label class="grid gap-2 text-sm"><span>Email *</span><input type="email" name="email" required value="{{ old('email') }}" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3"></label>
<label class="grid gap-2 text-sm"><span>Nomor Telepon</span><input name="phone" value="{{ old('phone') }}" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3"></label>
<label class="grid gap-2 text-sm"><span>Subjek *</span><input name="subject" required value="{{ old('subject') }}" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3"></label>
<label class="hidden" aria-hidden="true"><span>Website</span><input name="website" tabindex="-1" autocomplete="off"></label>
<label class="grid gap-2 text-sm sm:col-span-2"><span>Pesan *</span><textarea name="message" required rows="7" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3">{{ old('message') }}</textarea></label>
@if($errors->any())<div class="sm:col-span-2 rounded-xl border border-red-400/30 bg-red-400/10 p-4 text-sm text-red-200"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="sm:col-span-2"><button class="rounded-xl bg-cyan-400 px-6 py-3 font-bold text-slate-950">Kirim Pesan</button></div>
</form></div></section>
@endsection