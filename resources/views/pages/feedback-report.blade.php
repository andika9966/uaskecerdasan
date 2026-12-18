@extends('layouts.app')
@section('title','Laporan Responden')
@section('content')
<style>
.report-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}.report-actions{display:flex;gap:8px;flex-wrap:wrap}.report-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.report-stat{background:#fff;border:1px solid var(--border);border-radius:14px;padding:14px}.report-stat strong{display:block;font-size:20px;margin-top:5px}.report-table{min-width:850px}.report-table th,.report-table td{vertical-align:top}.report-comment{max-width:220px;white-space:normal;overflow-wrap:anywhere}.report-rating{white-space:nowrap}
@media print{ @page{size:A4 landscape;margin:12mm} body{background:#fff!important;color:#111!important;font-size:10pt!important}.app-shell{width:100%!important;max-width:none!important;min-height:0!important;margin:0!important;padding:0!important;box-shadow:none!important;background:#fff!important}.topbar,.sidebar,.drawer-backdrop,.no-print{display:none!important}.content{display:block!important;padding:0!important}.content>section{margin:0 0 12px!important;break-inside:avoid}.card,.report-stat{border:1px solid #bbb!important;border-radius:0!important;box-shadow:none!important;padding:10px!important;background:#fff!important}.title{font-size:20pt!important}.body-copy,.small-copy{color:#333!important}.report-summary{grid-template-columns:repeat(4,1fr)!important}.table-wrap{overflow:visible!important}.report-table{min-width:0!important;width:100%!important;font-size:8pt!important}.report-table th,.report-table td{padding:5px 4px!important;border-bottom:1px solid #ccc!important}.report-comment{max-width:none!important}.badge{background:#fff!important;color:#111!important;border:1px solid #aaa!important}}
</style>
<section class="report-head">
    <div><div class="eyebrow">EVALUASI PENGGUNA</div><h1 class="title" style="margin-top:6px">Laporan Responden Uji Usability</h1><p class="body-copy" style="margin-top:6px">SiberSmart AI · Dicetak {{ now()->format('d/m/Y H:i') }}</p></div>
    <div class="report-actions no-print"><a class="btn btn-outline" href="{{ route('feedback') }}">Kembali</a><button class="btn" type="button" onclick="window.print()"><span class="material-symbols-outlined">print</span>Cetak / Simpan PDF</button></div>
</section>
<section class="report-summary">
    <div class="report-stat"><span class="small-copy">Total responden</span><strong>{{ $feedbacks->count() }}</strong></div>
    <div class="report-stat"><span class="small-copy">Siswa</span><strong>{{ $studentCount }}</strong></div>
    <div class="report-stat"><span class="small-copy">Guru</span><strong>{{ $teacherCount }}</strong></div>
    <div class="report-stat"><span class="small-copy">Rata-rata keseluruhan</span><strong>{{ number_format($overallAverage, 2) }} / 5</strong></div>
</section>
<section class="card">
    <h2 class="panel-title">Rata-rata Penilaian</h2>
    <div class="table-wrap"><table class="table"><thead><tr><th>Aspek</th><th>Rata-rata (1–5)</th></tr></thead><tbody>
    @foreach($ratings as $label => $column)<tr><td>{{ $label }}</td><td>{{ number_format($averages[$column], 2) }}</td></tr>@endforeach
    </tbody></table></div>
</section>
<section class="card">
    <h2 class="panel-title" style="margin-bottom:10px">Rincian Jawaban Responden</h2>
    <div class="table-wrap"><table class="table report-table"><thead><tr><th>No.</th><th>Nama</th><th>Peran</th>@foreach($ratings as $label => $column)<th>{{ $label }}</th>@endforeach<th>Rata-rata</th><th>Saran</th><th>Tanggal</th></tr></thead><tbody>
    @forelse($feedbacks as $feedback)
        @php($rowAverage = collect($ratings)->avg(fn ($column) => $feedback->{$column}))
        <tr><td>{{ $loop->iteration }}</td><td>{{ $feedback->respondent_name }}</td><td>{{ $feedback->role }}</td>@foreach($ratings as $column)<td class="report-rating">{{ $feedback->{$column} }}/5</td>@endforeach<td>{{ number_format($rowAverage, 2) }}</td><td class="report-comment">{{ $feedback->comments ?: '—' }}</td><td>{{ $feedback->created_at?->format('d/m/Y') }}</td></tr>
    @empty
        <tr><td colspan="{{ count($ratings) + 6 }}">Belum ada umpan balik yang tersimpan.</td></tr>
    @endforelse
    </tbody></table></div>
</section>
@endsection
