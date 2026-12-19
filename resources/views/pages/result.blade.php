@extends('layouts.app')
@section('title', 'Hasil Belajar')
@section('content')
<section>
    <div class="eyebrow">LAPORAN EVALUASI</div>
    <h1 class="title" style="margin-top:5px">Hasil Belajar</h1>
    <p class="small-copy">Semua progres materi dan hasil kuis tersimpan untuk {{ session('student_name') }} · Kelas {{ session('student_class') }}.</p>
</section>

<section class="card">
    <div class="section-head">
        <div>
            <h2 class="panel-title">Progres Materi</h2>
            <p class="small-copy" style="margin-top:5px">{{ $completedMaterialIds->count() }} dari {{ $materials->count() }} materi selesai</p>
        </div>
        <span class="badge navy">{{ $materials->count() ? round($completedMaterialIds->count() / $materials->count() * 100) : 0 }}%</span>
    </div>
    <div class="progress" style="margin-top:12px"><span style="width:{{ $materials->count() ? round($completedMaterialIds->count() / $materials->count() * 100) : 0 }}%"></span></div>
    @foreach($materials as $material)
        @php($isCompleted = $completedMaterialIds->contains($material->id))
        <div class="section-head" style="padding:12px 0;border-bottom:1px solid var(--border)">
            <span class="body-copy">{{ $material->title }}</span>
            <span class="badge {{ $isCompleted ? 'green' : '' }}">{{ $isCompleted ? 'Selesai' : 'Belum selesai' }}</span>
        </div>
    @endforeach
</section>

<section>
    <div class="section-head">
        <div>
            <h2 class="panel-title">Riwayat Hasil Kuis</h2>
            <p class="small-copy" style="margin-top:5px">{{ $attempts->count() }} hasil tersimpan</p>
        </div>
        <a class="btn btn-outline" href="{{ route('quiz.intro') }}">Kuis Baru</a>
    </div>
</section>

@forelse($attempts as $attempt)
    <section class="card">
        <div class="section-head">
            <div>
                <h3 class="panel-title">Percobaan #{{ $attempt->id }}</h3>
                <p class="small-copy">{{ $attempt->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="badge {{ $attempt->prediction_category === 'TINGGI' ? 'green' : ($attempt->prediction_category === 'SEDANG' ? 'orange' : '') }}">{{ $attempt->prediction_category }}</span>
        </div>

        <div class="grid stats" style="margin-top:15px">
            <div><span class="eyebrow">SKOR</span><div class="subhead">{{ $attempt->score }} / 100</div></div>
            <div><span class="eyebrow">BENAR / SALAH</span><div class="subhead">{{ $attempt->correct_count }} / {{ $attempt->wrong_count }}</div></div>
            <div><span class="eyebrow">DURASI</span><div class="subhead">{{ intdiv($attempt->duration_seconds, 60) }}m {{ $attempt->duration_seconds % 60 }}d</div></div>
        </div>

        @if($attempt->topic_scores)
            <h4 class="panel-title" style="margin-top:18px">Skor per Subtopik</h4>
            @foreach($attempt->topic_scores as $topic => $topicScore)
                <div style="margin-top:12px">
                    <div class="section-head"><span class="body-copy">{{ $topic }}</span><strong>{{ $topicScore }}</strong></div>
                    <div class="progress" style="margin-top:6px"><span style="width:{{ $topicScore }}%"></span></div>
                </div>
            @endforeach
        @endif

        <div class="hero" style="margin-top:16px">
            <span class="eyebrow">REKOMENDASI BELAJAR</span>
            <p class="body-copy">{{ $attempt->recommendation }}</p>
        </div>
    </section>
@empty
    <section class="card">
        <p class="body-copy">Belum ada hasil kuis tersimpan. Selesaikan kuis untuk melihat hasil dan progres belajarmu di sini.</p>
        <a class="btn" style="margin-top:12px" href="{{ route('quiz.intro') }}">Mulai kuis</a>
    </section>
@endforelse
@endsection
