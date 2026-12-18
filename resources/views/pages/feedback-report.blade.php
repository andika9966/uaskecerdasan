@extends('layouts.app')
@section('title', 'Laporan Umpan Balik')
@section('content')
<style>
.report-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}.report-actions{display:flex;gap:8px;flex-wrap:wrap}.report-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.report-stat{background:#fff;border:1px solid var(--border);border-radius:14px;padding:14px}.report-stat strong{display:block;font-size:20px;margin-top:5px}.report-filters{display:grid;grid-template-columns:1fr;gap:10px}.feedback-detail{min-width:260px;max-width:600px;white-space:normal}.feedback-detail summary{color:var(--blue);font-weight:700;cursor:pointer}.detail-grid{display:grid;grid-template-columns:1fr;gap:12px;margin-top:12px}.answer-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px}.answer-chip{border-radius:10px;background:var(--bg);padding:8px;font-size:11px}.report-table{min-width:650px}.score{font-weight:800;font-size:16px}.pagination{display:flex;justify-content:space-between;align-items:center;gap:10px}.pagination a{color:var(--blue);font-weight:700;text-decoration:none}.pagination span{font-size:12px;color:var(--muted)}
@media(min-width:560px){.report-summary{grid-template-columns:repeat(3,minmax(0,1fr))}.report-filters{grid-template-columns:2fr 1fr 1fr auto}.detail-grid{grid-template-columns:1fr 1fr}}
@media print{@page{size:A4 landscape;margin:12mm}body{background:#fff!important;color:#111!important;font-size:10pt!important}.app-shell{width:100%!important;max-width:none!important;min-height:0!important;margin:0!important;padding:0!important;box-shadow:none!important;background:#fff!important}.topbar,.sidebar,.drawer-backdrop,.no-print{display:none!important}.content{display:block!important;padding:0!important}.content>section{margin:0 0 12px!important;break-inside:avoid}.card,.report-stat{border:1px solid #bbb!important;border-radius:0!important;box-shadow:none!important;padding:10px!important;background:#fff!important}.title{font-size:20pt!important}.body-copy,.small-copy{color:#333!important}.report-summary{grid-template-columns:repeat(3,1fr)!important}.table-wrap{overflow:visible!important}.report-table{min-width:0!important;width:100%!important;font-size:8pt!important}.report-table th,.report-table td{padding:5px 4px!important;border-bottom:1px solid #ccc!important}.report-table details{display:block}.report-table details>*{display:block}.pagination{display:none!important}}
</style>

<section class="report-head">
    <div><div class="eyebrow">RINGKASAN EVALUASI</div><h1 class="title" style="margin-top:6px">Laporan Umpan Balik</h1><p class="body-copy" style="margin-top:6px">Jawaban responden dan hasil System Usability Scale SiberSmart AI.</p></div>
    <div class="report-actions no-print"><a class="btn btn-outline" href="{{ route('feedback') }}">Kembali ke formulir</a><button class="btn" type="button" onclick="window.print()"><span class="material-symbols-outlined">print</span>Cetak / PDF</button></div>
</section>

<section class="report-summary">
    <div class="report-stat"><span class="small-copy">Jumlah responden</span><strong>{{ $respondentCount }}</strong></div>
    <div class="report-stat"><span class="small-copy">Rata-rata skor SUS</span><strong>{{ number_format($averageSus, 1) }} / 100</strong></div>
    <div class="report-stat"><span class="small-copy">Skor SUS ≥ 68</span><strong>{{ $highSusCount }}</strong></div>
</section>

<section class="card no-print">
    <form class="report-filters" method="GET" action="{{ route('feedback.report') }}">
        <label><span class="form-label" style="margin-top:0">Cari nama atau masukan</span><input class="input" type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Ketik nama atau kata kunci"></label>
        <label><span class="form-label" style="margin-top:0">Rentang skor SUS</span><select class="select" name="band"><option value="">Semua skor</option><option value="low" @selected(request('band')==='low')>Di bawah 50</option><option value="mid" @selected(request('band')==='mid')>50–67</option><option value="high" @selected(request('band')==='high')>68–100</option></select></label>
        <label><span class="form-label" style="margin-top:0">Urutkan</span><select class="select" name="sort"><option value="date" @selected($sort==='date')>Tanggal</option><option value="name" @selected($sort==='name')>Nama</option><option value="score" @selected($sort==='score')>Skor SUS</option></select></label>
        <label><span class="form-label" style="margin-top:0">Arah</span><select class="select" name="direction"><option value="desc" @selected($direction==='desc')>Terbaru / tertinggi</option><option value="asc" @selected($direction==='asc')>Terlama / terendah</option></select></label>
        <button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Terapkan</button>
    </form>
</section>

<section class="card">
    <div class="section-head" style="margin-bottom:12px"><h2 class="panel-title">Daftar responden</h2><span class="badge">{{ $filteredCount }} hasil</span></div>
    <div class="table-wrap"><table class="table report-table"><thead><tr><th>Responden</th><th>Usia / Jenis kelamin</th><th>Skor SUS</th><th>Tanggal</th><th>Rincian</th></tr></thead><tbody>
    @forelse($feedbacks as $feedback)
        <tr>
            <td><strong>{{ $feedback->respondent_name }}</strong><div class="small-copy">{{ $feedback->used_digital_learning ? 'Pernah menggunakan aplikasi belajar digital' : 'Belum pernah menggunakan aplikasi belajar digital' }}</div></td>
            <td>{{ $feedback->age }} tahun<div class="small-copy">{{ $feedback->gender }}</div></td>
            <td><span class="score">{{ $feedback->sus_score }}</span><span class="small-copy"> / 100</span><div><span class="badge {{ $feedback->sus_score >= 68 ? 'green' : ($feedback->sus_score >= 50 ? 'orange' : '') }}">{{ $feedback->sus_score >= 68 ? 'Baik' : ($feedback->sus_score >= 50 ? 'Perlu ditinjau' : 'Rendah') }}</span></div></td>
            <td>{{ $feedback->created_at?->format('d/m/Y H:i') }}</td>
            <td><details class="feedback-detail"><summary>Lihat jawaban</summary>
                <div class="detail-grid">
                    <div><strong>Pengalaman penggunaan</strong><div class="small-copy" style="margin-top:7px">@foreach(['login'=>'Berhasil masuk','navigation'=>'Memahami navigasi','features'=>'Menemukan fitur belajar','activity'=>'Menyelesaikan aktivitas'] as $key=>$label){{ $label }}: {{ data_get($feedback->experience_answers, $key) ? 'Ya' : 'Tidak' }}@if(!$loop->last)<br>@endif @endforeach</div></div>
                    <div><strong>Jawaban 10 pernyataan SUS</strong><div class="answer-list" style="margin-top:7px">@foreach($feedback->sus_answers ?? [] as $number=>$answer)<span class="answer-chip">P{{ $number }}: <strong>{{ $answer }}/5</strong></span>@endforeach</div></div>
                    <div><strong>Kendala</strong><p class="small-copy">{{ $feedback->usage_obstacles ?: 'Tidak diisi' }}</p><strong>Saran pengembangan fitur</strong><p class="small-copy">{{ $feedback->feature_suggestions ?: 'Tidak diisi' }}</p></div>
                    <div><strong>Masukan lainnya</strong><p class="small-copy">{{ $feedback->other_suggestions ?: 'Tidak diisi' }}</p></div>
                </div>
            </details></td>
        </tr>
    @empty
        <tr><td colspan="5">Belum ada umpan balik sesuai filter yang dipilih.</td></tr>
    @endforelse
    </tbody></table></div>
    <div class="pagination no-print" style="margin-top:14px"><span>Menampilkan {{ $feedbacks->firstItem() ?? 0 }}–{{ $feedbacks->lastItem() ?? 0 }} dari {{ $feedbacks->total() }}</span><div style="display:flex;gap:14px">@if($feedbacks->previousPageUrl())<a href="{{ $feedbacks->previousPageUrl() }}">← Sebelumnya</a>@endif @if($feedbacks->nextPageUrl())<a href="{{ $feedbacks->nextPageUrl() }}">Berikutnya →</a>@endif</div></div>
</section>
@endsection
