<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class AdaptivePredictionService
{
    public function predict(int $score, int $durationSeconds, int $wrongCount): array
    {
        $payload = ['nilai_kuis' => $score, 'waktu_pengerjaan' => $durationSeconds, 'jumlah_salah' => $wrongCount];
        $script = base_path('predict.py');
        $model = base_path('model_prediksi.pkl');
        if (is_file($script) && is_file($model)) {
            try {
                $result = Process::input(json_encode($payload))->timeout(8)->run(['python', $script]);
                if ($result->successful()) {
                    $prediction = json_decode($result->output(), true);
                    $category = strtoupper($prediction['kategori'] ?? '');
                    if (in_array($category, ['TINGGI','SEDANG','RENDAH'], true)) return $this->recommendation($category, $payload);
                }
            } catch (\Throwable $exception) { Log::warning('Model prediksi tidak tersedia; fallback digunakan.', ['message'=>$exception->getMessage()]); }
        }

        // Fallback: kategori ditentukan dari nilai kuis; durasi dan jawaban salah ikut dicatat sebagai fitur model.
        $category = $score >= 80 ? 'TINGGI' : ($score >= 60 ? 'SEDANG' : 'RENDAH');
        return $this->recommendation($category, $payload);
    }

    private function recommendation(string $category, array $features): array
    {
        $recommendations = [
            'TINGGI' => 'Mantap! Lanjutkan ke materi lanjutan dan tantangan keamanan tingkat lanjut.',
            'SEDANG' => 'Kemajuanmu bagus. Perkuat pemahaman dengan latihan tambahan dan ulangi konsep yang masih keliru.',
            'RENDAH' => 'Yuk pelajari kembali penjelasan dasar secara bertahap, lalu coba kuis lagi.',
        ];
        return ['kategori'=>$category, 'rekomendasi'=>$recommendations[$category], 'fitur'=>$features, 'sumber'=>is_file(base_path('model_prediksi.pkl')) ? 'python' : 'fallback'];
    }
}
