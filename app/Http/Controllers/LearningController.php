<?php
namespace App\Http\Controllers;

use App\Models\{Feedback,Material,Question,QuizAttempt,StudentMaterialProgress};
use App\Services\AdaptivePredictionService;
use Illuminate\Http\Request;

class LearningController extends Controller
{
    public function login(Request $request) { if ($request->session()->has('student_name') && $request->session()->has('student_class')) return redirect()->route('home'); return view('auth.login'); }
    public function authenticate(Request $request) { $data=$request->validate(['nama'=>['required','string','min:2','max:80'],'kelas'=>['required','string','min:2','max:30']]); $request->session()->regenerate(); $request->session()->forget(['quiz_order','quiz_answers','quiz_started','quiz_name','latest_attempt_id']); $request->session()->put(['student_name'=>trim($data['nama']),'student_class'=>trim($data['kelas'])]); return redirect()->intended(route('home')); }
    public function logout(Request $request) { $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login'); }
    public function home(Request $request)
    {
        $studentName = $request->session()->get('student_name');
        $studentClass = $request->session()->get('student_class');
        $attempt = QuizAttempt::where('student_name',$studentName)->where('student_class',$studentClass)->latest()->first();
        $moduleSlugs = ['kata-sandi-aman','mengenali-phishing','privasi-perilaku-aman'];
        $totalModules = Material::whereIn('slug',$moduleSlugs)->count();
        $completedModules = StudentMaterialProgress::where('student_name',$studentName)->where('student_class',$studentClass)->whereNotNull('completed_at')->count();

        return view('pages.home', [
            'materials'=>Material::take(3)->get(), 'attempt'=>$attempt,
            'studentName'=>$studentName, 'completedModules'=>$completedModules,
            'totalModules'=>$totalModules, 'progressPercent'=>$totalModules ? (int) round($completedModules / $totalModules * 100) : 0,
        ]);
    }
    public function materials(Request $request)
    {
        $moduleSlugs = ['kata-sandi-aman','mengenali-phishing','privasi-perilaku-aman'];
        $materials = Material::whereIn('slug',$moduleSlugs)->orderByRaw("CASE slug WHEN 'kata-sandi-aman' THEN 1 WHEN 'mengenali-phishing' THEN 2 WHEN 'privasi-perilaku-aman' THEN 3 ELSE 4 END")->get();
        $completedMaterialIds = StudentMaterialProgress::where('student_name',$request->session()->get('student_name'))->where('student_class',$request->session()->get('student_class'))->whereNotNull('completed_at')->pluck('material_id');
        $totalModules = $materials->count();
        $completedModules = $completedMaterialIds->count();

        return view('pages.materials', [
            'materials'=>$materials, 'completedMaterialIds'=>$completedMaterialIds,
            'completedModules'=>$completedModules, 'totalModules'=>$totalModules,
            'progressPercent'=>$totalModules ? (int) round($completedModules / $totalModules * 100) : 0,
        ]);
    }
    public function detail(Request $request, string $slug)
    {
        $material = Material::where('slug',$slug)->firstOrFail();
        $isCompleted = StudentMaterialProgress::where('student_name',$request->session()->get('student_name'))->where('student_class',$request->session()->get('student_class'))->where('material_id',$material->id)->whereNotNull('completed_at')->exists();
        return view('pages.detail', ['material'=>$material, 'isCompleted'=>$isCompleted]);
    }
    public function completeMaterial(Request $request, string $slug)
    {
        $material = Material::where('slug',$slug)->firstOrFail();
        StudentMaterialProgress::updateOrCreate(
            ['student_name'=>$request->session()->get('student_name'),'student_class'=>$request->session()->get('student_class'),'material_id'=>$material->id],
            ['completed_at'=>now()],
        );
        return redirect()->route('materi.index')->with('success','Materi ditandai selesai. Progres belajarmu sudah diperbarui.');
    }
    public function quizIntro(Request $request) { return view('quiz.intro', ['total'=>Question::count(),'studentName'=>$request->session()->get('student_name','')]); }
    public function quiz(Request $request)
    {
        if ($request->isMethod('get') && !$request->session()->has('quiz_order')) {
            $request->session()->put('quiz_started', now()->timestamp);
            $request->session()->put('quiz_order', Question::orderBy('id')->pluck('id')->all());
            $request->session()->put('quiz_answers', []);
            $request->session()->put('quiz_name', $request->session()->get('student_name'));
        }
        $ids = $request->session()->get('quiz_order', []);
        abort_if(count($ids) === 0, 404, 'Belum ada soal. Jalankan database seeder.');
        $index=max(0,min(count($ids)-1,(int)$request->query('soal',1)-1));
        $question=Question::findOrFail($ids[$index]);
        return view('quiz.play', ['question'=>$question,'index'=>$index,'total'=>count($ids),'selected'=>$request->session()->get("quiz_answers.{$question->id}")]);
    }
    public function submit(Request $request, AdaptivePredictionService $predictor)
    {
        $ids = $request->session()->get('quiz_order', []);
        if (count($ids) === 0) return redirect()->route('quiz.intro');
        $index=max(0,min(count($ids)-1,(int)$request->input('index',0)));
        $question=Question::findOrFail($ids[$index]);
        $answers=$request->session()->get('quiz_answers',[]);
        if ($request->input('aksi') === 'sebelumnya' && $index > 0) {
            if ($request->filled('jawaban') && in_array($request->input('jawaban'), ['A','B','C','D'], true)) $answers[$question->id]=$request->input('jawaban');
            $request->session()->put('quiz_answers',$answers);
            return redirect()->route('quiz.play',['soal'=>$index]);
        }
        $data = $request->validate(['jawaban'=>['required','in:A,B,C,D']]);
        $answers[$question->id]=$data['jawaban'];
        $request->session()->put('quiz_answers',$answers);
        if ($index < count($ids)-1) return redirect()->route('quiz.play',['soal'=>$index+2]);
        $questions = Question::whereIn('id',$ids)->get();
        $correct = $questions->filter(fn($q)=>($answers[$q->id] ?? null) === $q->answer_key)->count();
        $wrong = $questions->count() - $correct;
        $score = (int) round($correct / max(1,$questions->count()) * 100);
        $duration = max(1, now()->timestamp - (int)$request->session()->get('quiz_started',now()->timestamp));
        $prediction = $predictor->predict($score,$duration,$wrong);
        $topicScores=[];
        foreach ($questions->groupBy('topic') as $topic=>$topicQuestions) {
            $right=$topicQuestions->filter(fn($q)=>($answers[$q->id] ?? null)===$q->answer_key)->count();
            $topicScores[$topic]=(int)round($right/max(1,$topicQuestions->count())*100);
        }
        $attempt = QuizAttempt::create(['student_name'=>$request->session()->get('quiz_name',$request->session()->get('student_name','Siswa')),'student_class'=>$request->session()->get('student_class','VII-A'),'score'=>$score,'duration_seconds'=>$duration,'correct_count'=>$correct,'wrong_count'=>$wrong,'topic_scores'=>$topicScores,'prediction_category'=>$prediction['kategori'],'recommendation'=>$prediction['rekomendasi']]);
        $request->session()->put('latest_attempt_id',$attempt->id);
        $request->session()->forget(['quiz_order','quiz_started','quiz_name','quiz_answers']);
        return redirect()->route('hasil');
    }
    public function result(Request $request) { $attempt=QuizAttempt::find($request->session()->get('latest_attempt_id')); return view('pages.result',['attempt'=>$attempt]); }
    public function recommendations(Request $request) { $attempt=QuizAttempt::find($request->session()->get('latest_attempt_id')); $level=match($attempt?->prediction_category){'TINGGI'=>'lanjutan','SEDANG'=>'sedang','RENDAH'=>'dasar',default=>'dasar'}; $materials=Material::where('level',$level)->get(); $weakest=collect($attempt?->topic_scores ?? [])->sort()->keys()->first(); $focusSlug=match($weakest){'Mengenali Phishing'=>'mengenali-phishing','Kata Sandi Aman'=>'kata-sandi-aman','Privasi Digital'=>'privasi-perilaku-aman',default=>'mengenali-phishing'}; return view('pages.recommendations',['attempt'=>$attempt,'materials'=>$materials,'level'=>$level,'focusMaterial'=>Material::where('slug',$focusSlug)->first()]); }
    public function history(Request $request) { $query=QuizAttempt::where('student_name',$request->session()->get('student_name'))->where('student_class',$request->session()->get('student_class'))->latest(); if ($request->filled('level') && in_array($request->input('level'),['RENDAH','SEDANG','TINGGI'],true)) $query->where('prediction_category',$request->input('level')); if ($request->filled('cari')) $query->where(fn($q)=>$q->where('student_name','like','%'.$request->input('cari').'%')->orWhere('prediction_category','like','%'.$request->input('cari').'%')->orWhereDate('created_at',$request->input('cari'))); return view('pages.history',['attempts'=>$query->take(20)->get()]); }
    public function teacher() { return view('pages.teacher',['attempts'=>QuizAttempt::latest()->get(),'students'=>QuizAttempt::distinct('student_name')->count('student_name'),'average'=>round(QuizAttempt::avg('score') ?? 0),'feedbackCount'=>Feedback::count()]); }
    public function feedback() { return view('pages.feedback',['count'=>Feedback::count()]); }
    public function feedbackReport()
    {
        $feedbacks = Feedback::latest()->get();
        $ratings = [
            'Kemudahan penggunaan' => 'ease_rating',
            'Kenyamanan tampilan' => 'visual_rating',
            'Pemahaman materi' => 'usefulness_rating',
            'Manfaat rekomendasi AI' => 'comprehension_rating',
            'Keinginan menggunakan kembali' => 'reuse_rating',
        ];
        $averages = collect($ratings)->mapWithKeys(fn ($column) => [$column => round($feedbacks->avg($column) ?? 0, 2)]);
        $overallAverage = $feedbacks->isEmpty() ? 0 : round($feedbacks->avg(fn ($feedback) => collect($ratings)->avg(fn ($column) => $feedback->{$column})) ?? 0, 2);

        return view('pages.feedback-report', [
            'feedbacks' => $feedbacks,
            'ratings' => $ratings,
            'averages' => $averages,
            'overallAverage' => $overallAverage,
            'studentCount' => $feedbacks->where('role', 'Siswa')->count(),
            'teacherCount' => $feedbacks->where('role', 'Guru')->count(),
        ]);
    }
    public function submitFeedback(Request $request) { $data=$request->validate(['nama'=>['required','string','min:2','max:80'],'peran'=>['required','in:Siswa,Guru'],'kemudahan'=>['required','integer','between:1,5'],'visual'=>['required','integer','between:1,5'],'pemahaman'=>['required','integer','between:1,5'],'rekomendasi'=>['required','integer','between:1,5'],'ingin_kembali'=>['required','integer','between:1,5'],'komentar'=>['nullable','string','max:1000']]); Feedback::create(['respondent_name'=>$data['nama'],'role'=>$data['peran'],'ease_rating'=>$data['kemudahan'],'visual_rating'=>$data['visual'],'usefulness_rating'=>$data['pemahaman'],'comprehension_rating'=>$data['rekomendasi'],'reuse_rating'=>$data['ingin_kembali'],'comments'=>$data['komentar'] ?? null]); return redirect()->route('feedback')->with('success','Terima kasih! Umpan balikmu sudah tersimpan.'); }
}
