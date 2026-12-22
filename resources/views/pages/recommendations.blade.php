@extends('layouts.app')
@section('title', 'Rekomendasi AI')
@section('content')
<section>
    <div class="eyebrow">✦ ANALISIS ADAPTIF SIBERSMART</div>
    <h1 class="title" style="margin-top:6px">Rekomendasi AI</h1>
    <p class="small-copy">Berdasarkan {{ $attempt ? 'Percobaan #'.$attempt->id : 'hasil kuis terakhirmu' }}</p>
</section>

<section class="card">
    <div class="section-head">
        <strong class="panel-title">LEVEL KEMAMPUAN SISWA</strong>
        <span class="badge">Skor: {{ $attempt?->score ?? '—' }}/100</span>
    </div>
    <div class="grid stats" style="margin-top:14px">
        @foreach([['RENDAH','< 60'],['SEDANG','60–79'],['TINGGI','≥ 80']] as [$category,$range])
            <div class="card" style="padding:11px;text-align:center;{{ $attempt?->prediction_category === $category ? 'background:var(--blue-tint);border-color:var(--blue)' : '' }}">
                <strong style="font-size:12px">{{ $category }}</strong>
                <div class="small-copy">{{ $range }}</div>
                @if($attempt?->prediction_category === $category)<div class="badge" style="margin-top:6px">Aktif</div>@endif
            </div>
        @endforeach
    </div>
</section>

<section class="card">
    <h2 class="panel-title">Penjelasan Prediksi AI</h2>
    <p class="body-copy" style="margin-top:8px">{{ $attempt?->recommendation ?? 'Selesaikan kuis terlebih dahulu untuk mendapat penjelasan dan jalur belajar yang sesuai.' }}</p>
    @if($attempt)
        <p class="small-copy" style="margin-top:8px">Skor {{ $attempt->score }} menempatkanmu pada level {{ strtolower($attempt->prediction_category) }}. Saran dan jalur belajar di bawah ini mengikuti level tersebut.</p>
    @endif
</section>

<section class="card">
    <div class="section-head">
        <h2 class="panel-title">FOKUS BELAJARMU BERIKUTNYA</h2>
        @if($weakestScore !== null)<span class="badge orange">Skor {{ $weakestScore }}/100</span>@endif
    </div>
    <h3 class="subhead" style="margin-top:12px">{{ $weakestTopic }}</h3>
    <p class="body-copy" style="margin-top:5px">
        @if($weakestTopic === 'Kata Sandi Aman')
            Perkuat cara membuat kata sandi yang unik dan kuat, serta jangan membagikan kata sandi atau kode OTP.
        @elseif($weakestTopic === 'Privasi Digital')
            Ulangi cara menjaga data pribadi, membatasi informasi yang dibagikan, dan berkomunikasi dengan aman.
        @else
            Latih cara mengenali pengirim palsu, tautan mencurigakan, dan pesan yang mendesak sebelum membagikan data.
        @endif
    </p>
</section>

<section class="card">
    <h2 class="panel-title">Jalur Belajar yang Disesuaikan</h2>
    <p class="small-copy" style="margin-top:6px">
        @if($attempt?->prediction_category === 'TINGGI')
            Skor tinggi: lanjutkan dengan materi pengayaan dan tantangan penerapan.
        @elseif($attempt?->prediction_category === 'SEDANG')
            Skor sedang: perkuat topik dengan skor terendah, lalu cek kembali pemahamanmu.
        @else
            Skor rendah atau belum ada hasil: mulai dari konsep dasar secara bertahap.
        @endif
    </p>
    <div style="display:flex;flex-direction:column;gap:15px;margin-top:15px">
        @if($attempt?->prediction_category === 'TINGGI')
            @php($advancedMaterial = $materials->first())
            <div>
                <strong>1. Pelajari materi pengayaan{{ $advancedMaterial ? ': '.$advancedMaterial->title : '' }}</strong>
                <div class="small-copy" style="margin:6px 0">Terapkan prinsip keamanan digital pada situasi yang lebih kompleks.</div>
                @if($advancedMaterial)<a class="btn" href="{{ route('materi.detail', $advancedMaterial->slug) }}">Buka Materi Lanjutan</a>@endif
            </div>
            <div>
                <strong>2. Tinjau {{ $focusMaterial?->title ?? $weakestTopic }}</strong>
                <div class="small-copy" style="margin:6px 0">Periksa lagi bagian yang memperoleh skor subtopik terendah.</div>
                @if($focusMaterial)<a class="btn btn-outline" href="{{ route('materi.detail', $focusMaterial->slug) }}">Tinjau Subtopik</a>@endif
            </div>
            <div>
                <strong>3. Uji pemahaman dengan kuis ulang</strong>
                <div class="small-copy" style="margin:6px 0">Pastikan kamu bisa menerapkan konsep pada soal baru.</div>
                <a class="btn" href="{{ route('quiz.intro') }}">Mulai Kuis</a>
            </div>
        @elseif($attempt?->prediction_category === 'SEDANG')
            <div>
                <strong>1. Pelajari kembali {{ $focusMaterial?->title ?? $weakestTopic }}</strong>
                <div class="small-copy" style="margin:6px 0">Mulai dari subtopik dengan skor terendah agar konsep yang belum kuat lebih jelas.</div>
                @if($focusMaterial)<a class="btn" href="{{ route('materi.detail', $focusMaterial->slug) }}">Buka Materi</a>@endif
            </div>
            <div>
                <strong>2. Catat dan pahami jawaban yang keliru</strong>
                <div class="small-copy" style="margin:6px 0">Bandingkan jawabanmu dengan penjelasan di materi.</div>
                <a class="btn btn-outline" href="{{ route('materi.index') }}">Lihat Semua Materi</a>
            </div>
            <div>
                <strong>3. Kerjakan kuis ulang</strong>
                <div class="small-copy" style="margin:6px 0">Gunakan hasil berikutnya untuk melihat peningkatan skor.</div>
                <a class="btn" href="{{ route('quiz.intro') }}">Mulai Kuis Ulang</a>
            </div>
        @else
            <div>
                <strong>1. Pelajari konsep dasar {{ $focusMaterial?->title ?? $weakestTopic }}</strong>
                <div class="small-copy" style="margin:6px 0">Baca perlahan dan pahami contoh serta tips aman pada materi.</div>
                @if($focusMaterial)<a class="btn" href="{{ route('materi.detail', $focusMaterial->slug) }}">Buka Materi Dasar</a>@endif
            </div>
            <div>
                <strong>2. Baca materi dasar lainnya</strong>
                <div class="small-copy" style="margin:6px 0">Bangun pemahaman sedikit demi sedikit sebelum mencoba lagi.</div>
                <a class="btn btn-outline" href="{{ route('materi.index') }}">Lihat Semua Materi</a>
            </div>
            <div>
                <strong>3. Coba kuis lagi setelah belajar</strong>
                <div class="small-copy" style="margin:6px 0">Gunakan hasil kuis baru untuk melihat kemajuanmu.</div>
                <a class="btn" href="{{ route('quiz.intro') }}">Mulai Kuis Ulang</a>
            </div>
        @endif
    </div>
</section>

<section class="card">
    <h2 class="panel-title">Bagaimana adaptasi untuk level lain?</h2>
    <div class="grid" style="gap:9px;margin-top:12px">
        <div class="notice"><strong>TINGGI (≥ 80)</strong> Mendapat materi pengayaan dan soal tantangan untuk menerapkan konsep pada situasi yang lebih kompleks.</div>
        <div class="notice" style="background:var(--orange-tint);color:var(--orange-text)"><strong>SEDANG (60–79)</strong> Mengulang topik dengan skor terendah, berlatih pada bagian yang masih keliru, lalu mencoba kuis kembali.</div>
        <div class="notice"><strong>RENDAH (&lt; 60)</strong> Mendapat penjelasan ulang konsep dasar dan jalur belajar bertahap sebelum mengulang kuis.</div>
    </div>
</section>
@endsection
