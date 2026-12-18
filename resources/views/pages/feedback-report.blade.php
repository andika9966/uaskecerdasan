@extends('layouts.app')
@section('title', 'Laporan Umpan Balik')
@section('content')
@php
    $susStatements = [
        1 => 'Saya berpikir akan sering menggunakan aplikasi SiberSmart AI.',
        2 => 'Saya merasa aplikasi SiberSmart AI terlalu rumit untuk digunakan.',
        3 => 'Saya merasa aplikasi SiberSmart AI mudah digunakan.',
        4 => 'Saya membutuhkan bantuan orang lain atau orang yang memiliki pengetahuan teknis untuk dapat menggunakan aplikasi SiberSmart AI.',
        5 => 'Saya merasa fitur-fitur dalam aplikasi SiberSmart AI berjalan dengan baik dan saling terintegrasi.',
        6 => 'Saya merasa terdapat terlalu banyak ketidakkonsistenan dalam aplikasi SiberSmart AI.',
        7 => 'Saya merasa kebanyakan orang akan dapat mempelajari penggunaan aplikasi ini dengan cepat.',
        8 => 'Saya merasa aplikasi SiberSmart AI sulit dan merepotkan untuk digunakan.',
        9 => 'Saya merasa percaya diri ketika menggunakan aplikasi SiberSmart AI.',
        10 => 'Saya perlu mempelajari banyak hal terlebih dahulu sebelum dapat menggunakan aplikasi SiberSmart AI.',
    ];
    $printUrl = route('feedback.report', array_merge(request()->query(), ['cetak' => 1]));
@endphp
<style>
body .app-shell{width:min(100%,1040px)}
.feedback-report{display:flex;flex-direction:column;gap:16px}
.report-head{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;padding:4px 2px}
.report-intro{display:flex;flex-direction:column;gap:7px;max-width:620px}
.report-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.report-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.report-stat{min-width:0;background:#fff;border:1px solid var(--border);border-radius:16px;padding:16px;box-shadow:0 2px 5px #14284b0a}
.report-stat-label{font-size:12px;color:var(--muted)}
.report-stat strong{display:block;font-size:24px;line-height:1.2;margin-top:7px;color:var(--navy)}
.report-filters{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;align-items:end}
.filter-search{grid-column:1/-1}
.filter-actions{grid-column:1/-1;display:flex;gap:8px}
.filter-actions .btn{flex:1}
.report-results{padding:16px}
.results-heading{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px}
.respondent-list{display:grid;gap:12px}
.respondent-card{min-width:0;background:#fff;border:1px solid var(--border);border-radius:16px;padding:16px;box-shadow:0 2px 5px #14284b08;break-inside:avoid-page;page-break-inside:avoid}
.respondent-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
.respondent-name{font-size:15px;font-weight:800;overflow-wrap:anywhere}
.respondent-subtitle{margin-top:4px;font-size:12px;color:var(--muted);line-height:1.5}
.respondent-score{flex:0 0 auto;min-width:98px;text-align:center;border-radius:14px;padding:10px;background:var(--blue-tint);color:var(--blue)}
.respondent-score strong{display:block;font-size:22px;line-height:1.1}
.respondent-score span{font-size:10px;font-weight:700}
.score-label{display:inline-flex;margin-top:6px;padding:4px 8px;border-radius:999px;background:#fff;font-size:10px;font-weight:700}
.score-label.green{background:var(--green-tint);color:var(--green-text)}
.score-label.orange{background:var(--orange-tint);color:var(--orange-text)}
.respondent-tags{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}
.report-tag{display:inline-flex;align-items:center;padding:5px 9px;border:1px solid var(--border);border-radius:999px;font-size:10px;color:var(--muted);background:#fff}
.feedback-detail{margin-top:13px;border-top:1px solid var(--border);padding-top:11px}
.feedback-detail summary{width:max-content;max-width:100%;color:var(--blue);font-size:12px;font-weight:700;cursor:pointer}
.detail-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:10px;margin-top:12px}
.detail-panel{min-width:0;border:1px solid var(--border);border-radius:12px;padding:12px;background:#fff}
.detail-title{font-size:11px;font-weight:800;color:var(--navy);margin:0 0 8px}
.experience-list{display:grid;gap:6px;margin:0;padding:0;list-style:none}
.experience-list li{display:flex;justify-content:space-between;gap:8px;padding-bottom:5px;border-bottom:1px solid #eef1f5;font-size:11px;line-height:1.4}
.experience-list li:last-child{border:0;padding:0}
.answer-list{display:grid;grid-template-columns:minmax(0,1fr);gap:6px}
.answer-item{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;padding:7px 8px;border-radius:9px;background:var(--bg);font-size:10px;line-height:1.4}
.answer-item span:first-child{min-width:0;overflow-wrap:anywhere}
.answer-value{flex:0 0 auto;min-width:30px;text-align:center;border-radius:7px;background:white;border:1px solid var(--border);padding:3px 5px;font-weight:800;color:var(--blue)}
.suggestion{margin:0 0 9px;font-size:11px;line-height:1.55;white-space:pre-wrap;overflow-wrap:anywhere;color:var(--muted)}
.suggestion:last-child{margin-bottom:0}
.suggestion-label{display:block;margin:0 0 3px;font-size:10px;font-weight:800;color:var(--navy)}
.pagination{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:14px}
.pagination a{color:var(--blue);font-weight:700;text-decoration:none}
.pagination-label{font-size:12px;color:var(--muted)}
.print-only{display:none}
@media(min-width:620px){
    .report-summary{grid-template-columns:repeat(3,minmax(0,1fr))}
    .report-filters{grid-template-columns:minmax(220px,2fr) repeat(3,minmax(130px,1fr)) auto}
    .filter-search,.filter-actions{grid-column:auto}
    .filter-actions .btn{flex:initial}
    .detail-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
    .answer-list{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:480px){
    body .app-shell{width:100%}
    .report-head{align-items:stretch;flex-direction:column}
    .report-actions{display:grid;grid-template-columns:1fr 1fr}
    .report-actions .btn{padding:10px 12px;font-size:12px}
    .report-results{padding:12px}
    .respondent-card{padding:12px}
    .respondent-score{min-width:78px;padding:8px}
    .respondent-score strong{font-size:20px}
    .respondent-name{font-size:14px}
}
@media print{
    @page{size:A4 portrait;margin:13mm}
    html,body{width:auto!important;min-width:0!important;margin:0!important;padding:0!important;background:#fff!important;color:#172033!important;font:9pt/1.35 Arial,sans-serif!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    body .app-shell{width:auto!important;max-width:none!important;min-height:0!important;margin:0!important;padding:0!important;overflow:visible!important;border:0!important;border-radius:0!important;box-shadow:none!important;background:#fff!important}
    .topbar,.sidebar,.drawer-backdrop,.no-print{display:none!important}
    .content{display:block!important;padding:0!important;gap:0!important}
    .feedback-report{gap:9px!important}
    .report-head{display:block!important;padding:0 0 9px!important;border-bottom:2px solid #14284b!important;margin-bottom:2px!important}
    .report-intro{max-width:none!important;gap:4px!important}
    .eyebrow{font-size:8pt!important}
    .title{font-size:19pt!important;line-height:1.15!important;margin:0!important;color:#14284b!important}
    .body-copy{font-size:9pt!important;line-height:1.35!important;color:#444!important}
    .print-only{display:block!important;margin-top:4px!important;color:#555!important;font-size:8pt!important}
    .report-summary{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:7px!important}
    .report-stat{padding:9px!important;border:1px solid #cbd2dc!important;border-radius:8px!important;box-shadow:none!important;break-inside:avoid!important}
    .report-stat-label{font-size:8pt!important;color:#444!important}
    .report-stat strong{font-size:15pt!important;margin-top:3px!important;color:#14284b!important}
    .report-results{padding:0!important;border:0!important;border-radius:0!important;box-shadow:none!important;background:#fff!important}
    .results-heading{margin:2px 0 7px!important}
    .panel-title{font-size:11pt!important}
    .badge{padding:3px 7px!important;font-size:8pt!important;border:1px solid #cbd2dc!important;background:#fff!important;color:#14284b!important}
    .respondent-list{gap:8px!important}
    .respondent-card{padding:9px!important;border:1px solid #aeb7c4!important;border-radius:8px!important;box-shadow:none!important;background:#fff!important;break-inside:avoid-page!important;page-break-inside:avoid!important}
    .respondent-name{font-size:10pt!important;color:#14284b!important}
    .respondent-subtitle,.small-copy{font-size:8pt!important;line-height:1.3!important;color:#444!important}
    .respondent-score{min-width:68px!important;padding:6px!important;border:1px solid #ccd7ee!important;border-radius:7px!important;background:#f2f6ff!important;color:#173f94!important}
    .respondent-score strong{font-size:16pt!important}
    .respondent-score span,.score-label{font-size:7pt!important}
    .respondent-tags{gap:4px!important;margin-top:6px!important}
    .report-tag{padding:3px 6px!important;border-color:#ccd2dc!important;font-size:7pt!important;color:#333!important}
    .feedback-detail{margin-top:7px!important;padding-top:6px!important;border-color:#d5d9df!important}
    .feedback-detail summary{display:none!important}
    .feedback-detail:not([open])>*:not(summary){display:block!important}
    .detail-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:6px!important;margin-top:0!important}
    .detail-panel{padding:7px!important;border-color:#d5d9df!important;border-radius:6px!important;break-inside:avoid!important}
    .detail-title{font-size:8pt!important;margin-bottom:5px!important}
    .experience-list{gap:3px!important}
    .experience-list li{padding-bottom:3px!important;font-size:7.5pt!important}
    .answer-list{grid-template-columns:1fr!important;gap:3px!important}
    .answer-item{padding:4px 5px!important;border-radius:5px!important;background:#f5f6f8!important;font-size:7.5pt!important;line-height:1.25!important}
    .answer-value{min-width:24px!important;padding:2px 4px!important;font-size:7.5pt!important}
    .suggestion{margin-bottom:5px!important;font-size:7.5pt!important;line-height:1.3!important;color:#333!important}
    .suggestion-label{font-size:7pt!important}
    .pagination{display:none!important}
    a{color:inherit!important;text-decoration:none!important}
}
</style>

<div class="feedback-report {{ $printMode ? 'print-mode' : '' }}">
    <header class="report-head">
        <div class="report-intro">
            <div class="eyebrow">RINGKASAN EVALUASI</div>
            <h1 class="title">Laporan Umpan Balik</h1>
            <p class="body-copy">Jawaban responden dan hasil System Usability Scale SiberSmart AI.</p>
            <p class="print-only">SiberSmart AI · Dicetak {{ now()->format('d/m/Y H:i') }} · {{ $filteredCount }} responden pada hasil ini</p>
        </div>
        @unless($printMode)
            <div class="report-actions no-print">
                <a class="btn btn-outline" href="{{ route('guru') }}"><span class="material-symbols-outlined">arrow_back</span>Kembali</a>
                <a class="btn" href="{{ $printUrl }}" target="_blank" rel="noopener"><span class="material-symbols-outlined">picture_as_pdf</span>Ekspor PDF</a>
            </div>
        @endunless
    </header>

    <section class="report-summary" aria-label="Ringkasan skor SUS">
        <div class="report-stat"><span class="report-stat-label">Jumlah responden</span><strong>{{ $respondentCount }}</strong></div>
        <div class="report-stat"><span class="report-stat-label">Rata-rata skor SUS</span><strong>{{ number_format($averageSus, 1) }} <small style="font-size:10pt;font-weight:600">/ 100</small></strong></div>
        <div class="report-stat"><span class="report-stat-label">Skor SUS 68 ke atas</span><strong>{{ $highSusCount }}</strong></div>
    </section>

    @unless($printMode)
        <section class="card no-print">
            <form class="report-filters" method="GET" action="{{ route('feedback.report') }}">
                <label class="filter-search"><span class="form-label" style="margin-top:0">Cari nama atau masukan</span><input class="input" type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Ketik nama atau kata kunci"></label>
                <label><span class="form-label" style="margin-top:0">Rentang skor SUS</span><select class="select" name="band"><option value="">Semua skor</option><option value="low" @selected(request('band')==='low')>Di bawah 50</option><option value="mid" @selected(request('band')==='mid')>50–67</option><option value="high" @selected(request('band')==='high')>68–100</option></select></label>
                <label><span class="form-label" style="margin-top:0">Urutkan</span><select class="select" name="sort"><option value="date" @selected($sort==='date')>Tanggal</option><option value="name" @selected($sort==='name')>Nama</option><option value="score" @selected($sort==='score')>Skor SUS</option></select></label>
                <label><span class="form-label" style="margin-top:0">Arah</span><select class="select" name="direction"><option value="desc" @selected($direction==='desc')>Terbaru / tertinggi</option><option value="asc" @selected($direction==='asc')>Terlama / terendah</option></select></label>
                <div class="filter-actions"><button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Terapkan</button><a class="btn btn-outline" href="{{ route('feedback.report') }}">Reset</a></div>
            </form>
        </section>
    @endunless

    <section class="card report-results">
        <div class="results-heading"><h2 class="panel-title">Daftar responden</h2><span class="badge">{{ $filteredCount }} hasil</span></div>
        <div class="respondent-list">
            @forelse($feedbacks as $feedback)
                <article class="respondent-card">
                    <div class="respondent-top">
                        <div>
                            <h3 class="respondent-name">{{ $feedback->respondent_name }}</h3>
                            <p class="respondent-subtitle">{{ $feedback->age }} tahun · {{ $feedback->gender }} · {{ $feedback->created_at?->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="respondent-score"><strong>{{ number_format((float) $feedback->sus_score, 1) }}</strong><span>SKOR SUS / 100</span><div><span class="score-label {{ $feedback->sus_score >= 68 ? 'green' : ($feedback->sus_score >= 50 ? 'orange' : '') }}">{{ $feedback->sus_score >= 68 ? 'Baik' : ($feedback->sus_score >= 50 ? 'Perlu ditinjau' : 'Rendah') }}</span></div></div>
                    </div>
                    <div class="respondent-tags"><span class="report-tag">{{ $feedback->used_digital_learning ? 'Pernah memakai aplikasi belajar digital' : 'Belum pernah memakai aplikasi belajar digital' }}</span></div>

                    <details class="feedback-detail" @if($printMode) open @endif>
                        <summary>Lihat seluruh jawaban</summary>
                        <div class="detail-grid">
                            <section class="detail-panel">
                                <h4 class="detail-title">Pengalaman penggunaan</h4>
                                <ul class="experience-list">
                                    @foreach(['login'=>'Berhasil masuk ke aplikasi','navigation'=>'Memahami tampilan dan navigasi','features'=>'Menemukan fitur pembelajaran','activity'=>'Menyelesaikan aktivitas pembelajaran'] as $key=>$label)
                                        <li><span>{{ $label }}</span><strong>{{ data_get($feedback->experience_answers, $key) ? 'Ya' : 'Tidak' }}</strong></li>
                                    @endforeach
                                </ul>
                            </section>
                            <section class="detail-panel">
                                <h4 class="detail-title">Jawaban pernyataan SUS (1–5)</h4>
                                <div class="answer-list">
                                    @foreach($susStatements as $number=>$statement)
                                        <div class="answer-item"><span><strong>{{ $number }}.</strong> {{ $statement }}</span><span class="answer-value">{{ data_get($feedback->sus_answers, $number, '—') }}</span></div>
                                    @endforeach
                                </div>
                            </section>
                            <section class="detail-panel">
                                <h4 class="detail-title">Kendala dan saran fitur</h4>
                                <p class="suggestion"><span class="suggestion-label">Kendala</span>{{ $feedback->usage_obstacles ?: 'Tidak diisi' }}</p>
                                <p class="suggestion"><span class="suggestion-label">Saran pengembangan fitur</span>{{ $feedback->feature_suggestions ?: 'Tidak diisi' }}</p>
                            </section>
                            <section class="detail-panel">
                                <h4 class="detail-title">Masukan lainnya</h4>
                                <p class="suggestion">{{ $feedback->other_suggestions ?: 'Tidak diisi' }}</p>
                            </section>
                        </div>
                    </details>
                </article>
            @empty
                <div class="detail-panel" style="text-align:center;padding:24px"><p class="body-copy">Belum ada umpan balik sesuai filter yang dipilih.</p></div>
            @endforelse
        </div>

        @unless($printMode)
            <nav class="pagination no-print" aria-label="Navigasi halaman">
                <span class="pagination-label">Menampilkan {{ $feedbacks->firstItem() ?? 0 }}–{{ $feedbacks->lastItem() ?? 0 }} dari {{ $feedbacks->total() }}</span>
                <div style="display:flex;gap:14px">@if($feedbacks->previousPageUrl())<a href="{{ $feedbacks->previousPageUrl() }}">← Sebelumnya</a>@endif @if($feedbacks->nextPageUrl())<a href="{{ $feedbacks->nextPageUrl() }}">Berikutnya →</a>@endif</div>
            </nav>
        @endunless
    </section>
</div>

@if($printMode)
    <script>window.addEventListener('load', () => window.setTimeout(() => window.print(), 300));</script>
@endif
@endsection
