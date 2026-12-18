@extends('layouts.app')
@section('title','Beranda')
@section('content')
<section><h1 class="title">Halo, {{ $studentName }}!</h1><p class="body-copy" style="margin-top:5px">Kelas {{ session('student_class') }} · Yuk lanjutkan belajar keamanan digital.</p></section>
<section class="card" style="border-left:4px solid var(--blue);padding:18px">
    <div class="section-head">
        <span class="eyebrow">TOPIK BELAJAR HARI INI</span>
        <span class="badge"><span class="material-symbols-outlined" style="font-size:17px">security</span>Keamanan digital</span>
    </div>
    <h2 class="headline" style="margin-top:12px">Yuk, cerdas digital!</h2>
    <p class="body-copy" style="margin-top:7px">Hari ini kita belajar mengenali pesan phishing dan tautan yang mencurigakan.</p>
    <a class="btn" style="margin-top:15px" href="{{ route('materi.index') }}">Lihat Materi</a>
</section>
<section class="card"><div class="flex justify-between items-center gap-2"><h2 class="panel-title">RINGKASAN PROGRES</h2><span class="badge {{ $attempt?->prediction_category==='TINGGI'?'green':($attempt?->prediction_category?'orange':'') }}">{{ $attempt ? 'Level AI: '.$attempt->prediction_category : 'Belum ada prediksi' }}</span></div><div class="grid stats" style="margin-top:17px"><div class="stat"><span class="small-copy">Ketuntasan Modul</span><strong>{{ $completedModules }}/{{ $totalModules }}</strong><div class="progress"><span style="width:{{ $progressPercent }}%"></span></div></div><div class="stat"><span class="small-copy">Skor Kuis Terakhir</span><strong style="color:var(--blue)">{{ $attempt?->score ?? '—' }}</strong><span class="small-copy">Poin</span></div></div></section>
<section class="card"><h2 class="panel-title" style="margin-bottom:14px">Alur Belajarmu</h2><div class="grid" style="grid-template-columns:repeat(4,1fr);text-align:center;gap:7px">@foreach([['menu_book','Baca Materi','materi.index'],['quiz','Kerjakan Kuis','quiz.intro'],['analytics','Analisis AI','hasil'],['auto_awesome','Rekomendasi','rekomendasi']] as [$icon,$label,$route])<a href="{{ route($route) }}" style="color:var(--ink);text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:7px;font-size:11px;font-weight:700"><span class="material-symbols-outlined" style="font-size:22px;color:var(--blue)">{{ $icon }}</span>{{ $label }}</a>@endforeach</div></section>
<section class="card"><div class="section-head"><h2 class="panel-title">Aktivitas Terakhir</h2><a href="{{ route('riwayat') }}" class="small-copy" style="color:var(--blue);text-decoration:none">Lihat Semua →</a></div>@if($attempt)<a href="{{ route('hasil') }}" class="nav-link" style="border-radius:14px;padding:14px 0"><span class="material-symbols-outlined" style="color:var(--blue)">assignment_turned_in</span><span style="flex:1"><strong style="display:block;font-size:13px;color:var(--ink)">Kuis Keamanan Digital #{{ $attempt->id }}</strong><small class="small-copy">{{ $attempt->created_at->format('d M Y') }} · Skor {{ $attempt->score }} ({{ $attempt->prediction_category }})</small></span><span class="material-symbols-outlined">chevron_right</span></a>@else<p class="body-copy" style="margin-top:12px">Belum ada riwayat kuis. Hasil belajar akan muncul di sini setelah kamu menyelesaikan kuis.</p><a class="btn" href="{{ route('quiz.intro') }}" style="margin-top:12px">Mulai Kuis</a>@endif</section>
@endsection
