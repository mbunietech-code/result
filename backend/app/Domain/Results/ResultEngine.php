<?php

namespace App\Domain\Results;

use App\Domain\Grading\GradingScheme;

/**
 * Authoritative result calculator. Pure and framework-free so it can be unit tested
 * in isolation (Master Development Instructions §69). The backend is the only place
 * official results are computed — never the Flutter client.
 */
final class ResultEngine
{
    public function __construct(
        private readonly GradingScheme $scheme,
        private readonly float $passAverage = 40.0,
    ) {}

    /**
     * @param list<SubjectScore> $scores
     */
    public function calculate(array $scores): StudentResult
    {
        if ($scores === []) {
            return new StudentResult(0, 0, $this->gradeFor(0)['grade'], 0, false, []);
        }

        $items = [];
        $totalRaw = 0.0;
        $percentageSum = 0.0;
        $pointsSum = 0.0;

        foreach ($scores as $score) {
            $pct = $score->percentage();
            $band = $this->gradeFor($pct);
            $totalRaw += $score->rawMark;
            $percentageSum += $pct;
            $pointsSum += $band['points'];

            $items[] = [
                'examination_subject_id' => $score->examinationSubjectId,
                'raw_mark' => round($score->rawMark, 2),
                'percentage' => $pct,
                'grade' => $band['grade'],
                'points' => $band['points'],
                'remark' => $band['remark'],
            ];
        }

        $average = round($percentageSum / count($scores), 2);
        $overall = $this->gradeFor($average);

        return new StudentResult(
            totalMarks: round($totalRaw, 2),
            average: $average,
            grade: $overall['grade'],
            gradePoints: round($pointsSum, 2),
            passed: $average >= $this->passAverage,
            items: $items,
        );
    }

    /**
     * Assign 1-based positions to a cohort of already-calculated results, keyed however the
     * caller likes. Ties share a position; the next position skips accordingly (1,2,2,4).
     *
     * @param array<int|string, StudentResult> $results
     * @return array<int|string, StudentResult>
     */
    public function rank(array $results): array
    {
        $ordered = $results;
        uasort($ordered, fn (StudentResult $a, StudentResult $b) => $b->average <=> $a->average);

        $count = count($ordered);
        $position = 0;
        $seen = 0;
        $previousAverage = null;
        $ranked = [];

        foreach ($ordered as $key => $result) {
            $seen++;
            if ($previousAverage === null || abs($result->average - $previousAverage) > 0.001) {
                $position = $seen;
            }
            $previousAverage = $result->average;
            $ranked[$key] = $result->withRanking($position, $count);
        }

        return $ranked;
    }

    /** @return array{grade:string,points:float,remark:?string} */
    private function gradeFor(float $percentage): array
    {
        $band = $this->scheme->bandFor(max(0.0, min(100.0, $percentage)));

        return ['grade' => $band->grade, 'points' => $band->points, 'remark' => $band->remark];
    }
}
