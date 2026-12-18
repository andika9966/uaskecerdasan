@extends('layouts.app')
@section('title','Materi Pembelajaran')
@section('content')
<div><div class="eyebrow">KURIKULUM INFORMATIKA VII</div><h1 class="title" style="margin-top:5px">Materi Pembelajaran</h1><p class="body-copy" style="margin-top:5px">Ketuk salah satu modul di bawah ini untuk membaca penjelasan, contoh kasus, dan tips keamanan.</p></div>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
<section class="card"><div class="section-head"><strong class="panel-title">Ketuntasan Modul</strong><span class="small-copy">{{ $completedModules }}/{{ $totalModules }} ({{ $progressPercent }}%)</span></div><div class="progress" style="margin-top:11px"><span style="width:{{ $progressPercent }}%"></span></div></section>
@foreach($materials as $index=>$material)
    @php($isCompleted=$completedMaterialIds->contains($material->id))
    <article class="card"><div class="section-head"><span class="eyebrow">Bab {{ $index+1 }} · {{ $material->duration_minutes }} Menit</span><span class="badge {{ $isCompleted?'green':'' }}">{{ $isCompleted?'Selesai':'Belum dibaca' }}</span></div><h2 class="headline" style="margin-top:11px">{{ $material->title }}</h2><p class="body-copy" style="margin-top:6px">{{ $material->summary }}</p><div class="flex justify-between small-copy" style="margin:16px 0 7px"><span>Progres baca</span><span>{{ $isCompleted?'100':'0' }}%</span></div><div class="progress" style="margin-bottom:15px"><span style="width:{{ $isCompleted?100:0 }}%"></span></div><a class="btn" href="{{ route('materi.detail',$material->slug) }}">{{ $isCompleted?'Baca Ulang':'Baca Materi' }}</a></article>
@endforeach
@endsection
