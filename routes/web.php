<?php
use App\Http\Controllers\LearningController;
use App\Http\Middleware\EnsureStudentLogin;
use Illuminate\Support\Facades\Route;
Route::get('/login', [LearningController::class,'login'])->name('login');
Route::post('/login', [LearningController::class,'authenticate'])->name('login.store');
Route::middleware(EnsureStudentLogin::class)->group(function () {
    Route::post('/logout', [LearningController::class,'logout'])->name('logout');
    Route::get('/', [LearningController::class,'home'])->name('home');
    Route::get('/materi', [LearningController::class,'materials'])->name('materi.index');
    Route::get('/materi/{slug}', [LearningController::class,'detail'])->name('materi.detail');
    Route::post('/materi/{slug}/selesai', [LearningController::class,'completeMaterial'])->name('materi.complete');
    Route::get('/kuis', [LearningController::class,'quizIntro'])->name('quiz.intro');
    Route::get('/kuis/mulai', [LearningController::class,'quiz'])->name('quiz.play');
    Route::post('/kuis/mulai', [LearningController::class,'submit'])->name('quiz.submit');
    Route::get('/hasil', [LearningController::class,'result'])->name('hasil');
    Route::get('/rekomendasi', [LearningController::class,'recommendations'])->name('rekomendasi');
    Route::get('/riwayat', [LearningController::class,'history'])->name('riwayat');
    Route::get('/guru', [LearningController::class,'teacher'])->name('guru');
    Route::get('/umpan-balik', [LearningController::class,'feedback'])->name('feedback');
    Route::post('/umpan-balik', [LearningController::class,'submitFeedback'])->name('feedback.store');
    Route::get('/laporan-responden', [LearningController::class,'feedbackReport'])->name('feedback.report');
});
