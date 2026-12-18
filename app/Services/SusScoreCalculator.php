<?php

namespace App\Services;

class SusScoreCalculator
{
    /** @param array<int, int> $answers Answers keyed from 1 through 10. */
    public function calculate(array $answers): float
    {
        $contribution = 0;

        for ($question = 1; $question <= 10; $question++) {
            $answer = (int) $answers[$question];
            $contribution += $question % 2 === 1 ? $answer - 1 : 5 - $answer;
        }

        return $contribution * 2.5;
    }
}
