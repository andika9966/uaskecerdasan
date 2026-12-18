@extends('layouts.app')
@section('title', 'Kuis Interaktif — Soal '.($index + 1))
@section('content')
<section class="card" style="padding:16px">
    <div class="section-head">
        <strong class="panel-title">Soal {{ $index + 1 }} dari {{ $total }}</strong>
        <span class="badge quiz-timer-badge" aria-label="Sisa waktu untuk soal ini">
            <span class="material-symbols-outlined" style="font-size:16px">timer</span>
            <span class="small-copy" style="font-weight:700">Sisa</span>
            <time id="quiz-timer" data-remaining-seconds="{{ $remainingSeconds }}" aria-label="Sisa waktu">{{ sprintf('%02d:%02d', intdiv($remainingSeconds, 60), $remainingSeconds % 60) }}</time>
        </span>
    </div>
    <div class="progress" style="margin-top:13px"><span style="width:{{ (($index + 1) / $total) * 100 }}%"></span></div>
</section>

<form id="quiz-form" action="{{ route('quiz.submit') }}" method="POST" style="display:flex;flex-direction:column;gap:12px">
    @csrf
    <input type="hidden" name="index" value="{{ $index }}">
    <input type="hidden" id="timer-expired" name="timer_expired" value="0">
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
    const form = document.getElementById('quiz-form');
    const expiredInput = document.getElementById('timer-expired');
    if (!timer || !form || !expiredInput) return;

    const remainingAtRender = Number(timer.dataset.remainingSeconds) || 0;
    const startedAt = Date.now();
    let submittedOnTimeout = false;
    const renderCountdown = () => {
        const elapsed = Math.floor((Date.now() - startedAt) / 1000);
        const remaining = Math.max(0, remainingAtRender - elapsed);
        const minutes = Math.floor(remaining / 60).toString().padStart(2, '0');
        const seconds = (remaining % 60).toString().padStart(2, '0');
        timer.textContent = `${minutes}:${seconds}`;
        timer.closest('.quiz-timer-badge')?.classList.toggle('orange', remaining <= 10 && remaining > 0);

        if (remaining === 0 && !submittedOnTimeout) {
            submittedOnTimeout = true;
            expiredInput.value = '1';
            form.submit();
        }
    };

    renderCountdown();
    window.setInterval(renderCountdown, 250);
    document.addEventListener('visibilitychange', renderCountdown);
})();
</script>
@endsection
