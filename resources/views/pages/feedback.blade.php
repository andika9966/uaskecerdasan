@extends('layouts.app')
@section('title', 'Umpan Balik Aplikasi')
@section('content')
<style>
.feedback-intro{display:flex;flex-direction:column;gap:10px}.feedback-progress{position:sticky;top:74px;z-index:8;background:#fff;border:1px solid var(--border);border-radius:16px;padding:12px 14px;box-shadow:0 4px 16px #14284b0a}.feedback-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:7px;margin-bottom:9px}.feedback-step{text-align:center;color:var(--muted);font-size:10px;font-weight:700}.feedback-step span{width:24px;height:24px;border-radius:50%;display:grid;place-items:center;margin:0 auto 4px;background:var(--bg);border:1px solid var(--border)}.feedback-step.done{color:var(--blue)}.feedback-step.done span{background:var(--blue);border-color:var(--blue);color:#fff}.feedback-section{scroll-margin-top:170px}.feedback-section-head{display:flex;gap:12px;align-items:flex-start;margin-bottom:17px}.feedback-section-number{flex:0 0 34px;height:34px;border-radius:12px;display:grid;place-items:center;background:var(--blue-tint);color:var(--blue);font-weight:800}.feedback-question{border:0;padding:0;margin:0 0 18px;min-width:0}.feedback-question:last-child{margin-bottom:0}.feedback-question legend{font-weight:700;line-height:1.55;margin-bottom:10px}.choice-row{display:flex;flex-wrap:wrap;gap:8px}.choice-pill{position:relative;display:inline-flex;align-items:center;gap:7px;border:1px solid var(--border);border-radius:999px;padding:9px 12px;background:#fff;cursor:pointer;line-height:1.3}.choice-pill:has(input:checked){border-color:var(--blue);background:var(--blue-tint);color:var(--blue)}.choice-pill input{accent-color:var(--blue);margin:0}.yesno .choice-pill{min-width:94px;justify-content:center}.sus-item{padding:14px 0;border-bottom:1px solid var(--border)}.sus-item:first-of-type{padding-top:0}.sus-item:last-child{border-bottom:0;padding-bottom:0}.sus-item legend{font-size:13px}.sus-scale{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:5px}.sus-option{position:relative;display:flex;justify-content:center}.sus-option input{position:absolute;opacity:0;inset:0;width:100%;height:100%;cursor:pointer}.sus-option span{width:100%;height:38px;border:1px solid var(--border);border-radius:10px;background:var(--bg);display:grid;place-items:center;font-weight:700;color:var(--muted)}.sus-option input:checked+span{background:var(--blue);border-color:var(--blue);color:#fff}.sus-option input:focus-visible+span,.choice-pill:has(input:focus-visible){outline:3px solid #8ab0ff;outline-offset:2px}.sus-anchor{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:0 0 12px;color:var(--muted);font-size:10px}.sus-anchor span:last-child{text-align:right}.feedback-errors{border:1px solid #f1b5b5;background:#fff4f4;border-radius:12px;padding:12px;color:#9c2222}.feedback-actions{display:flex;flex-direction:column;gap:10px}@media(min-width:560px){.feedback-section{padding:24px}.feedback-actions{flex-direction:row;align-items:center;justify-content:space-between}}
</style>

<section class="card feedback-intro">
    <div class="eyebrow">EVALUASI PENGGUNA</div>
    <h1 class="title">Bagaimana pengalamanmu?</h1>
    <p class="body-copy">Bantu kami mengembangkan SiberSmart AI. Formulir ini berisi identitas singkat, pengalaman penggunaan, 10 pernyataan SUS, dan saran.</p>
    <span class="badge" style="width:max-content">{{ $count }} responden sudah mengisi</span>
</section>

@if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
@if(session('error'))<div class="feedback-errors" role="alert">{{ session('error') }}</div>@endif
@if($errors->any())
    <div class="feedback-errors" role="alert"><strong>Periksa kembali formulir:</strong><ul style="margin:7px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="feedback-progress" aria-label="Progres pengisian">
    <div class="feedback-steps"><div class="feedback-step"><span>1</span>Identitas</div><div class="feedback-step"><span>2</span>Pengalaman</div><div class="feedback-step"><span>3</span>Penilaian SUS</div><div class="feedback-step"><span>4</span>Saran</div></div>
    <div class="section-head"><span class="small-copy">Progres pengisian</span><strong class="small-copy" id="progress-label">0 dari 3 bagian wajib</strong></div>
    <div class="progress" style="margin-top:7px"><span id="feedback-progress-bar" style="width:0%"></span></div>
</div>

<form class="feedback-form" id="feedback-form" method="POST" action="{{ route('feedback.store') }}">
    @csrf
    <input type="hidden" name="submission_token" value="{{ $submissionToken }}">

    <section class="card feedback-section" data-step="0">
        <div class="feedback-section-head"><span class="feedback-section-number">1</span><div><h2 class="panel-title">Identitas responden</h2><p class="small-copy">Informasi ini membantu kami memahami latar belakang responden.</p></div></div>
        <label class="form-label" for="nama">Nama lengkap <span aria-hidden="true">*</span></label>
        <input class="input" id="nama" name="nama" value="{{ old('nama', session('student_name')) }}" autocomplete="name" minlength="2" maxlength="80" required>
        @error('nama')<div class="error">{{ $message }}</div>@enderror
        <label class="form-label" for="usia">Usia <span aria-hidden="true">*</span></label>
        <input class="input" type="number" id="usia" name="usia" value="{{ old('usia') }}" min="1" max="120" inputmode="numeric" required>
        @error('usia')<div class="error">{{ $message }}</div>@enderror

        <fieldset class="feedback-question" style="margin-top:17px"><legend>Jenis kelamin <span aria-hidden="true">*</span></legend><div class="choice-row">
            @foreach(['Laki-laki','Perempuan','Memilih tidak menjawab'] as $gender)<label class="choice-pill"><input type="radio" name="jenis_kelamin" value="{{ $gender }}" {{ old('jenis_kelamin')===$gender?'checked':'' }} required><span>{{ $gender }}</span></label>@endforeach
        </div>@error('jenis_kelamin')<div class="error">{{ $message }}</div>@enderror</fieldset>

        <fieldset class="feedback-question"><legend>Apakah Anda pernah menggunakan aplikasi pembelajaran digital sebelumnya? <span aria-hidden="true">*</span></legend><div class="choice-row yesno">
            @foreach(['ya'=>'Ya','tidak'=>'Tidak'] as $value=>$label)<label class="choice-pill"><input type="radio" name="pengalaman_digital" value="{{ $value }}" {{ old('pengalaman_digital')===$value?'checked':'' }} required><span>{{ $label }}</span></label>@endforeach
        </div>@error('pengalaman_digital')<div class="error">{{ $message }}</div>@enderror</fieldset>
    </section>

    <section class="card feedback-section" data-step="1">
        <div class="feedback-section-head"><span class="feedback-section-number">2</span><div><h2 class="panel-title">Pengalaman penggunaan</h2><p class="small-copy">Jawablah pertanyaan berikut berdasarkan pengalaman Anda setelah mencoba aplikasi SiberSmart AI.</p></div></div>
        @foreach([
            'pengalaman_login'=>'Apakah Anda berhasil masuk (login) ke aplikasi SiberSmart AI?',
            'pengalaman_navigasi'=>'Apakah Anda dapat memahami tampilan awal dan menu navigasi aplikasi SiberSmart AI?',
            'pengalaman_fitur'=>'Apakah Anda berhasil menemukan dan menggunakan fitur-fitur pembelajaran yang tersedia?',
            'pengalaman_aktivitas'=>'Apakah Anda berhasil mengikuti aktivitas pembelajaran hingga selesai?',
        ] as $field=>$question)
            <fieldset class="feedback-question"><legend>{{ $question }} <span aria-hidden="true">*</span></legend><div class="choice-row yesno">
                @foreach(['ya'=>'Ya','tidak'=>'Tidak'] as $value=>$label)<label class="choice-pill"><input type="radio" name="{{ $field }}" value="{{ $value }}" {{ old($field)===$value?'checked':'' }} required><span>{{ $label }}</span></label>@endforeach
            </div>@error($field)<div class="error">{{ $message }}</div>@enderror</fieldset>
        @endforeach
    </section>

    <section class="card feedback-section" data-step="2">
        <div class="feedback-section-head"><span class="feedback-section-number">3</span><div><h2 class="panel-title">Penilaian usability (SUS)</h2><p class="small-copy">Berikan penilaian terhadap setiap pernyataan berdasarkan pengalaman Anda selama menggunakan aplikasi SiberSmart AI.</p></div></div>
        <div class="sus-anchor"><span>1 · Sangat Tidak Setuju</span><span>5 · Sangat Setuju</span></div>
        @foreach([
            1=>'Saya berpikir akan sering menggunakan aplikasi SiberSmart AI.',
            2=>'Saya merasa aplikasi SiberSmart AI terlalu rumit untuk digunakan.',
            3=>'Saya merasa aplikasi SiberSmart AI mudah digunakan.',
            4=>'Saya membutuhkan bantuan orang lain atau orang yang memiliki pengetahuan teknis untuk dapat menggunakan aplikasi SiberSmart AI.',
            5=>'Saya merasa fitur-fitur dalam aplikasi SiberSmart AI berjalan dengan baik dan saling terintegrasi.',
            6=>'Saya merasa terdapat terlalu banyak ketidakkonsistenan dalam aplikasi SiberSmart AI.',
            7=>'Saya merasa kebanyakan orang akan dapat mempelajari penggunaan aplikasi ini dengan cepat.',
            8=>'Saya merasa aplikasi SiberSmart AI sulit dan merepotkan untuk digunakan.',
            9=>'Saya merasa percaya diri ketika menggunakan aplikasi SiberSmart AI.',
            10=>'Saya perlu mempelajari banyak hal terlebih dahulu sebelum dapat menggunakan aplikasi SiberSmart AI.',
        ] as $number=>$statement)
            <fieldset class="feedback-question sus-item"><legend>{{ $number }}. {{ $statement }} <span aria-hidden="true">*</span></legend><div class="sus-scale" role="radiogroup" aria-label="Pernyataan {{ $number }}">
                @for($value=1;$value<=5;$value++)<label class="sus-option"><input type="radio" name="sus_{{ $number }}" value="{{ $value }}" {{ old('sus_'.$number)==$value?'checked':'' }} required><span>{{ $value }}</span></label>@endfor
            </div>@error('sus_'.$number)<div class="error">{{ $message }}</div>@enderror</fieldset>
        @endforeach
        <p class="small-copy" style="margin:13px 0 0">Pilih satu angka untuk setiap pernyataan. Skor SUS dihitung otomatis setelah formulir dikirim.</p>
    </section>

    <section class="card feedback-section" data-step="3">
        <div class="feedback-section-head"><span class="feedback-section-number">4</span><div><h2 class="panel-title">Saran dan masukan</h2><p class="small-copy">Bagian ini opsional. Ceritakan hal yang dapat kami perbaiki.</p></div></div>
        <label class="form-label" for="kendala">Apa kendala yang Anda alami selama menggunakan aplikasi SiberSmart AI?</label>
        <textarea class="textarea" id="kendala" name="kendala" rows="3" maxlength="3000">{{ old('kendala') }}</textarea>
        @error('kendala')<div class="error">{{ $message }}</div>@enderror
        <label class="form-label" for="saran_fitur">Fitur apa yang menurut Anda perlu diperbaiki atau dikembangkan?</label>
        <textarea class="textarea" id="saran_fitur" name="saran_fitur" rows="3" maxlength="3000">{{ old('saran_fitur') }}</textarea>
        @error('saran_fitur')<div class="error">{{ $message }}</div>@enderror
        <label class="form-label" for="masukan_lain">Apakah Anda memiliki saran atau masukan lainnya?</label>
        <textarea class="textarea" id="masukan_lain" name="masukan_lain" rows="3" maxlength="3000">{{ old('masukan_lain') }}</textarea>
        @error('masukan_lain')<div class="error">{{ $message }}</div>@enderror
    </section>

    <div class="feedback-actions"><p class="small-copy">Tanda <strong>*</strong> menunjukkan pertanyaan wajib diisi.</p><button class="btn btn-wide" id="feedback-submit" type="submit"><span class="material-symbols-outlined">send</span>Kirim Umpan Balik</button></div>
</form>

<script>
(() => {
    const form = document.getElementById('feedback-form');
    const sections = [...form.querySelectorAll('[data-step]')];
    const steps = [...document.querySelectorAll('.feedback-step')];
    const bar = document.getElementById('feedback-progress-bar');
    const label = document.getElementById('progress-label');
    const updateProgress = () => {
        let completed = 0;
        sections.slice(0, 3).forEach((section, index) => {
            const required = [...section.querySelectorAll('[required]')];
            const groups = [...new Set(required.filter(input => input.type === 'radio').map(input => input.name))];
            const complete = groups.every(name => section.querySelector(`input[name="${name}"]:checked`)) &&
                required.filter(input => input.type !== 'radio').every(input => input.value.trim() !== '');
            if (complete) completed++;
            steps[index].classList.toggle('done', complete);
        });
        steps[3].classList.add('done');
        bar.style.width = `${Math.round(completed / 3 * 100)}%`;
        label.textContent = `${completed} dari 3 bagian wajib`;
    };
    form.addEventListener('input', updateProgress);
    form.addEventListener('change', updateProgress);
    form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }
        const button = document.getElementById('feedback-submit');
        button.disabled = true;
        button.textContent = 'Mengirim...';
    });
    updateProgress();
})();
</script>
@endsection
