@extends('layouts.admin')
@section('title','Detail Pesan')
@section('content')
<a href="{{ route('admin.messages.index') }}" class="text-sm text-cyan-400">← Kembali</a>
<div class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-6">
<div class="flex flex-col gap-4 border-b border-white/10 pb-5 sm:flex-row sm:items-start sm:justify-between"><div><h1 class="text-2xl font-bold">{{ $message->subject }}</h1><p class="mt-2 text-zinc-400">{{ $message->name }} · <a class="text-cyan-400" href="mailto:{{ $message->email }}">{{ $message->email }}</a>@if($message->phone) · {{ $message->phone }}@endif</p></div><p class="text-sm text-zinc-500">{{ $message->created_at->format('d M Y H:i') }}</p></div>
<div class="whitespace-pre-line py-8 leading-8 text-zinc-200">{{ $message->message }}</div>
<div class="flex flex-wrap gap-3 border-t border-white/10 pt-5">
<form action="{{ route('admin.messages.update',$message) }}" method="POST" class="flex gap-3">@csrf @method('PATCH')<select name="status" class="rounded-xl border border-white/10 bg-zinc-900 px-4 py-2">@foreach(['unread'=>'Belum dibaca','read'=>'Dibaca','replied'=>'Dibalas','archived'=>'Arsip'] as $key=>$label)<option value="{{ $key }}" @selected($message->status===$key)>{{ $label }}</option>@endforeach</select><button class="rounded-xl bg-cyan-400 px-4 py-2 font-bold text-zinc-950">Simpan Status</button></form>
<a href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject) }}" class="rounded-xl border border-white/10 px-4 py-2">Balas via Email</a>
<form action="{{ route('admin.messages.destroy',$message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')<button class="rounded-xl border border-red-400/30 px-4 py-2 text-red-400">Hapus</button></form>
</div></div>
@endsection