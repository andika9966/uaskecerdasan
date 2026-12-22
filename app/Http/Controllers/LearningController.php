<?php
namespace App\Http\Controllers;

use App\Models\{Feedback,Material,Question,QuizAttempt,StudentMaterialProgress};
use App\Services\AdaptivePredictionService;
use App\Services\SusScoreCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

class LearningController extends Controller
{
    public function login(Request $request) { if ($request->session()->has('student_name') && $request->session()->has('student_class')) return redirect()->route('home'); return view('auth.login'); }
    public function authenticate(Request $request) { $data=$request->validate(['nama'=>['required','string','min:2','max:80'],'kelas'=>['required','string','min:2','max:30']]); $request->session()->regenerate(); $request->session()->forget(['quiz_order','quiz_answers','quiz_started','quiz_name','quiz_question_started_at','latest_attempt_id']); $request->session()->put(['student_name'=>trim($data['nama']),'student_class'=>trim($data['kelas'])]); return redirect()->intended(route('home')); }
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
            $request->session()->put('quiz_question_started_at', []);
            $request->session()->put('quiz_name', $request->session()->get('student_name'));
        }
        $ids = $request->session()->get('quiz_order', []);
        abort_if(count($ids) === 0, 404, 'Belum ada soal. Jalankan database seeder.');
        $index=max(0,min(count($ids)-1,(int)$request->query('soal',1)-1));
        $question=Question::findOrFail($ids[$index]);
        $questionStartedAt = $request->session()->get("quiz_question_started_at.{$question->id}");
        if (!$questionStartedAt) {
            $questionStartedAt = now()->timestamp;
            $request->session()->put("quiz_question_started_at.{$question->id}", $questionStartedAt);
        }
        $elapsedOnQuestion = max(0, now()->timestamp - (int) $questionStartedAt);
        $remainingSeconds = max(0, 30 - $elapsedOnQuestion);
        return view('quiz.play', ['question'=>$question,'index'=>$index,'total'=>count($ids),'selected'=>$request->session()->get("quiz_answers.{$question->id}"),'remainingSeconds'=>$remainingSeconds]);
    }
    public function submit(Request $request, AdaptivePredictionService $predictor)
    {
        $ids = $request->session()->get('quiz_order', []);
        if (count($ids) === 0) return redirect()->route('quiz.intro');
        $index=max(0,min(count($ids)-1,(int)$request->input('index',0)));
        $question=Question::findOrFail($ids[$index]);
        $answers=$request->session()->get('quiz_answers',[]);
        $questionStartedAt = (int) $request->session()->get("quiz_question_started_at.{$question->id}", 0);
        $questionExpired = !$questionStartedAt || now()->timestamp - $questionStartedAt >= 30 || $request->boolean('timer_expired');
        if ($request->input('aksi') === 'sebelumnya' && $index > 0) {
            if (!$questionExpired && $request->filled('jawaban') && in_array($request->input('jawaban'), ['A','B','C','D'], true)) $answers[$question->id]=$request->input('jawaban');
            $request->session()->put('quiz_answers',$answers);
            return redirect()->route('quiz.play',['soal'=>$index]);
        }
        if (!$questionExpired) {
            $data = $request->validate(['jawaban'=>['required','in:A,B,C,D']]);
            $answers[$question->id]=$data['jawaban'];
        }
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
        $request->session()->forget(['quiz_order','quiz_started','quiz_name','quiz_answers','quiz_question_started_at']);
        return redirect()->route('hasil');
    }
    public function result(Request $request)
    {
        $studentName = $request->session()->get('student_name');
        $studentClass = $request->session()->get('student_class');
        $attempts = QuizAttempt::where('student_name', $studentName)
            ->where('student_class', $studentClass)
            ->latest()
            ->get();
        $materials = Material::whereIn('slug', ['kata-sandi-aman', 'mengenali-phishing', 'privasi-perilaku-aman'])
            ->orderByRaw("CASE slug WHEN 'kata-sandi-aman' THEN 1 WHEN 'mengenali-phishing' THEN 2 WHEN 'privasi-perilaku-aman' THEN 3 ELSE 4 END")
            ->get();
        $completedMaterialIds = StudentMaterialProgress::where('student_name', $studentName)
            ->where('student_class', $studentClass)
            ->whereNotNull('completed_at')
            ->pluck('material_id');

        return view('pages.result', [
            'attempt' => $attempts->first(),
            'attempts' => $attempts,
            'materials' => $materials,
            'completedMaterialIds' => $completedMaterialIds,
        ]);
    }
    public function recommendations(Request $request)
    {
        $attempt = QuizAttempt::where('student_name', $request->session()->get('student_name'))
            ->where('student_class', $request->session()->get('student_class'))
            ->latest()
            ->first();

        $level = match ($attempt?->prediction_category) {
            'TINGGI' => 'lanjutan',
            'SEDANG' => 'sedang',
            default => 'dasar',
        };

        $topicSlugs = [
            'Kata Sandi Aman' => 'kata-sandi-aman',
            'Mengenali Phishing' => 'mengenali-phishing',
            'Privasi Digital' => 'privasi-perilaku-aman',
        ];
        $topicScores = collect($attempt?->topic_scores ?? []);
        $weakestTopic = $topicScores->isNotEmpty() ? $topicScores->sort()->keys()->first() : null;
        $focusSlug = $topicSlugs[$weakestTopic] ?? 'mengenali-phishing';
        $focusMaterial = Material::where('slug', $focusSlug)->first();

        return view('pages.recommendations', [
            'attempt' => $attempt,
            'materials' => Material::where('level', $level)->get(),
            'level' => $level,
            'focusMaterial' => $focusMaterial,
            'weakestTopic' => $weakestTopic ?? $focusMaterial?->title ?? 'Mengenali Phishing',
            'weakestScore' => $weakestTopic ? $topicScores->get($weakestTopic) : null,
        ]);
    }
    public function history(Request $request) { $query=QuizAttempt::where('student_name',$request->session()->get('student_name'))->where('student_class',$request->session()->get('student_class'))->latest(); if ($request->filled('level') && in_array($request->input('level'),['RENDAH','SEDANG','TINGGI'],true)) $query->where('prediction_category',$request->input('level')); if ($request->filled('cari')) $query->where(fn($q)=>$q->where('student_name','like','%'.$request->input('cari').'%')->orWhere('prediction_category','like','%'.$request->input('cari').'%')->orWhereDate('created_at',$request->input('cari'))); return view('pages.history',['attempts'=>$query->take(20)->get()]); }
    public function teacher(Request $request)
    {
        $storedClasses = QuizAttempt::query()->select('student_class')->distinct()->orderBy('student_class')->pluck('student_class');
        $storedByKey = $storedClasses->groupBy(fn ($class) => $this->normalizeClassKey($class));
        $classes = collect([
            ['key' => 'VIIA', 'label' => 'VII-A'],
            ['key' => 'VIIB', 'label' => 'VII-B'],
        ])->map(function ($class) use ($storedByKey) {
            $class['values'] = $storedByKey->get($class['key'], collect())->values()->all();
            return $class;
        });
        $classLabelsByValue = [];
        foreach ($classes as $class) {
            foreach ($class['values'] as $value) $classLabelsByValue[$value] = $class['label'];
        }

        $selectedClass = $request->query('kelas');
        if (!is_string($selectedClass) || !$classes->contains(fn ($class) => $class['key'] === $selectedClass)) $selectedClass = null;

        $allowedClassValues = $classes->flatMap(fn ($class) => $class['values'])->all();
        $attemptQuery = QuizAttempt::query()->whereIn('student_class', $allowedClassValues);
        if ($selectedClass !== null) {
            $selectedGroup = $classes->firstWhere('key', $selectedClass);
            $attemptQuery->whereIn('student_class', $selectedGroup['values']);
        }
        $attempts = $attemptQuery->latest()->get();

        return view('pages.teacher', [
            'attempts' => $attempts,
            'classes' => $classes,
            'classLabelsByValue' => $classLabelsByValue,
            'selectedClass' => $selectedClass,
            'students' => $attempts->unique(fn ($attempt) => $attempt->student_name.'|'.$this->normalizeClassKey($attempt->student_class))->count(),
            'average' => round($attempts->avg('score') ?? 0),
            'feedbackCount' => Feedback::whereNotNull('sus_score')->count(),
        ]);
    }

    private function normalizeClassKey(string $class): string
    {
        $class = preg_replace('/^kelas\s*/iu', '', trim($class)) ?? trim($class);
        return preg_replace('/[\s_-]+/u', '', mb_strtoupper($class)) ?? mb_strtoupper($class);
    }
    public function feedback(Request $request)
    {
        $token = $request->session()->get('feedback_submission_token');
        if (!$token) {
            $token = (string) Str::uuid();
            $request->session()->put('feedback_submission_token', $token);
        }

        return view('pages.feedback', [
            'count' => Feedback::whereNotNull('sus_score')->count(),
            'submissionToken' => $token,
        ]);
    }
    public function feedbackReport(Request $request)
    {
        $validSorts = ['date', 'name', 'score'];
        $sort = in_array($request->query('sort'), $validSorts, true) ? $request->query('sort') : 'date';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';
        $query = Feedback::whereNotNull('sus_score');

        if ($search = mb_substr(trim((string) $request->query('q', '')), 0, 100)) {
            $query->where(function ($builder) use ($search) {
                $builder->where('respondent_name', 'like', "%{$search}%")
                    ->orWhere('feature_suggestions', 'like', "%{$search}%")
                    ->orWhere('other_suggestions', 'like', "%{$search}%")
                    ->orWhere('usage_obstacles', 'like', "%{$search}%");
            });
        }

        if ($request->query('band') === 'low') $query->where('sus_score', '<', 50);
        if ($request->query('band') === 'mid') $query->whereBetween('sus_score', [50, 67]);
        if ($request->query('band') === 'high') $query->where('sus_score', '>', 67);

        $orderColumn = match ($sort) {
            'name' => 'respondent_name',
            'score' => 'sus_score',
            default => 'created_at',
        };
        $printMode = $request->boolean('cetak');
        $filteredCount = (clone $query)->count();
        $orderedQuery = (clone $query)->orderBy($orderColumn, $direction);
        $feedbacks = $printMode ? $orderedQuery->get() : $orderedQuery->paginate(15)->withQueryString();
        $completed = Feedback::whereNotNull('sus_score');

        return view('pages.feedback-report', [
            'feedbacks' => $feedbacks,
            'respondentCount' => (clone $completed)->count(),
            'averageSus' => round((clone $completed)->avg('sus_score') ?? 0, 1),
            'highSusCount' => (clone $completed)->where('sus_score', '>', 67)->count(),
            'filteredCount' => $filteredCount,
            'sort' => $sort,
            'direction' => $direction,
            'printMode' => $printMode,
        ]);
    }

    public function submitFeedback(Request $request, SusScoreCalculator $calculator)
    {
        $rules = [
            'submission_token' => ['required', 'uuid'],
            'nama' => ['required', 'string', 'min:2', 'max:80'],
            'usia' => ['required', 'integer', 'between:1,120'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan,Memilih tidak menjawab'],
            'pengalaman_digital' => ['required', 'in:ya,tidak'],
            'pengalaman_login' => ['required', 'in:ya,tidak'],
            'pengalaman_navigasi' => ['required', 'in:ya,tidak'],
            'pengalaman_fitur' => ['required', 'in:ya,tidak'],
            'pengalaman_aktivitas' => ['required', 'in:ya,tidak'],
            'kendala' => ['nullable', 'string', 'max:3000'],
            'saran_fitur' => ['nullable', 'string', 'max:3000'],
            'masukan_lain' => ['nullable', 'string', 'max:3000'],
        ];
        for ($question = 1; $question <= 10; $question++) {
            $rules["sus_{$question}"] = ['required', 'integer', 'between:1,5'];
        }

        $data = $request->validate($rules);
        $token = $request->session()->get('feedback_submission_token');
        if (!$token || !hash_equals($token, $data['submission_token'])) {
            return redirect()->route('feedback')->with('error', 'Formulir ini sudah dikirim atau kedaluwarsa. Buka formulir baru untuk mengirim umpan balik.');
        }
        if (Feedback::where('submission_token', $token)->exists()) {
            $request->session()->forget('feedback_submission_token');
            return redirect()->route('feedback')->with('success', 'Umpan balik ini sudah tersimpan. Terima kasih!');
        }

        $answers = [];
        for ($question = 1; $question <= 10; $question++) {
            $answers[$question] = (int) $data["sus_{$question}"];
        }
        $susScore = $calculator->calculate($answers);
        $experience = [
            'login' => $data['pengalaman_login'] === 'ya',
            'navigation' => $data['pengalaman_navigasi'] === 'ya',
            'features' => $data['pengalaman_fitur'] === 'ya',
            'activity' => $data['pengalaman_aktivitas'] === 'ya',
        ];

        try {
            Feedback::create([
                'respondent_name' => trim($data['nama']),
                'role' => 'Responden',
                // Keep legacy, non-null columns populated while older records remain compatible.
                'ease_rating' => $answers[3],
                'visual_rating' => $answers[5],
                'usefulness_rating' => $answers[1],
                'comprehension_rating' => $answers[7],
                'reuse_rating' => $answers[9],
                'comments' => $data['masukan_lain'] ?? null,
                'age' => $data['usia'],
                'gender' => $data['jenis_kelamin'],
                'used_digital_learning' => $data['pengalaman_digital'] === 'ya',
                'experience_answers' => $experience,
                'sus_answers' => $answers,
                'sus_score' => $susScore,
                'usage_obstacles' => $data['kendala'] ?? null,
                'feature_suggestions' => $data['saran_fitur'] ?? null,
                'other_suggestions' => $data['masukan_lain'] ?? null,
                'submission_token' => $token,
            ]);
        } catch (QueryException $exception) {
            if (!Feedback::where('submission_token', $token)->exists()) throw $exception;
            Log::info('Pengiriman umpan balik duplikat diabaikan.', ['submission_token' => $token]);
        }

        $request->session()->forget('feedback_submission_token');
        return redirect()->route('feedback')->with('success', "Terima kasih! Umpan balik tersimpan. Skor SUS kamu: {$susScore}/100.");
    }
}
