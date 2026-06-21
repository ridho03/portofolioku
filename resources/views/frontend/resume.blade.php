@extends('layouts.frontend')
@section('title','Curriculum Vitae — PORTOFOLIOKU')
@section('content')
<section class="mx-auto max-w-5xl px-4 py-20 text-center lg:px-8"><h1 class="text-4xl font-black text-white">Curriculum Vitae</h1><p class="mx-auto mt-4 max-w-2xl text-slate-400">Lihat atau unduh CV terbaru dalam format PDF.</p><div class="mt-8 flex justify-center gap-3"><a href="{{ route('resume.show') }}" target="_blank" class="rounded-xl border border-white/10 px-6 py-3">Lihat CV</a><a href="{{ route('resume.download') }}" class="rounded-xl bg-cyan-400 px-6 py-3 font-bold text-slate-950">Unduh CV</a></div></section>
@endsection