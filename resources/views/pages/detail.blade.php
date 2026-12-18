@extends('layouts.app')
@section('title','Detail Materi: '.$material->title)
@section('content')
<a class="icon-button" href="{{ route('materi.index') }}" aria-label="Kembali ke Materi Pembelajaran"><span class="material-symbols-outlined">arrow_back</span></a>
<article class="card"><div class="eyebrow">{{ $material->category }} · {{ $material->duration_minutes }} Menit</div><h1 class="title" style="margin-top:8px">{{ $material->title }}</h1><div class="article" style="margin-top:18px">{!! $material->content !!}</div><div class="bottom-actions"><a href="{{ route('quiz.intro') }}" class="btn btn-outline" style="flex:1">Mulai Kuis</a>@if($isCompleted)<span class="btn" style="flex:1;opacity:.75;cursor:default"><span class="material-symbols-outlined">check_circle</span>Selesai</span>@else<form method="POST" action="{{ route('materi.complete',$material->slug) }}" style="flex:1">@csrf<button type="submit" class="btn" style="width:100%"><span class="material-symbols-outlined">check_circle</span>Tandai Selesai</button></form>@endif</div></article>
@endsection
