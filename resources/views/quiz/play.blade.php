@extends('layouts.app')
@section('title', 'Kuis Interaktif — Soal '.($index + 1))
@section('content')
<section class="card" style="padding:16px">
    <div class="section-head">
        <strong class="panel-title">Soal {{ $index + 1 }} dari {{ $total }}</strong>
        <span class="badge" aria-label="Waktu pengerjaan berjalan">
            <span class="material-symbols-outlined" style="font-size:16px">timer</span>
            <time id="quiz-timer" data-elapsed-seconds="{{ $elapsedSeconds }}" aria-label="Waktu pengerjaan">{{ sprintf('%02d:%02d', intdiv($elapsedSeconds, 60), $elapsedSeconds % 60) }}</time>
        </span>
    </div>
    <div class="progress" style="margin-top:13px"><span style="width:{{ (($index + 1) / $total) * 100 }}%"></span></div>
</section>

<form action="{{ route('quiz.submit') }}" method="POST" style="display:flex;flex-direction:column;gap:12px">
    @csrf
    <input type="hidden" name="index" value="{{ $index }}">
    <article class="card">
        <span class="badge {{ $question->topic === 'Mengenali Phishing' ? 'orange' : '' }}">{{ $question->topic }}</span>
        <h1 class="subhead" style="margin-top:12px;line-height:1.55">{{ $question->question }}</h1>
    </article>
    <section aria-label="Pilihan Jawaban" style="display:flex;flex-direction:column;gap:10px">
        @foreach($question->options as $key=>$option)
            <label class="option"><input type="radio" name="jawaban" value="{{ $key }}" {{ $selected === $key ? 'checked' : '' }} required><span><strong>{{ $key }}</strong><span style="padding-left:8px">{{ $option }}</span></span></label>
        @endforeach
    </section>
    @error('jawaban')<span class="error">Pilih salah satu jawaban untuk melanjutkan.</span>@enderror
    <div class="bottom-actions">
        @if($index > 0)
            <button class="btn btn-outline" style="flex:1" name="aksi" value="sebelumnya" formnovalidate><span class="material-symbols-outlined">arrow_back</span>Sebelumnya</button>
        @else
            <a href="{{ route('quiz.intro') }}" class="btn btn-outline" style="flex:1"><span class="material-symbols-outlined">arrow_back</span>Sebelumnya</a>
        @endif
        <button class="btn" style="flex:1">{{ $index + 1 === $total ? 'Kirim Jawaban' : 'Berikutnya' }} <span class="material-symbols-outlined">arrow_forward</span></button>
    </div>
</form>

<script>
(() => {
    const timer = document.getElementById('quiz-timer');
    if (!timer) return;

    const elapsedAtRender = Number(timer.dataset.elapsedSeconds) || 0;
    const renderTime = () => {
        const elapsed = elapsedAtRender + Math.floor((Date.now() - startedAt) / 1000);
        const minutes = Math.floor(elapsed / 60).toString().padStart(2, '0');
        const seconds = (elapsed % 60).toString().padStart(2, '0');
        timer.textContent = `${minutes}:${seconds}`;
    };
    const startedAt = Date.now();

    renderTime();
    window.setInterval(renderTime, 250);
    document.addEventListener('visibilitychange', renderTime);
})();
</script>
@endsection
