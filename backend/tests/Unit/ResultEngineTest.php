<?php

namespace Tests\Unit;

use App\Domain\Grading\GradingScheme;
use App\Domain\Results\ResultEngine;
use App\Domain\Results\SubjectScore;
use PHPUnit\Framework\TestCase;

class ResultEngineTest extends TestCase
{
    private function engine(float $passAverage = 40): ResultEngine
    {
        $scheme = new GradingScheme([
            ['grade' => 'A', 'min_mark' => 75, 'max_mark' => 100, 'points' => 1, 'remark' => 'Excellent'],
            ['grade' => 'B', 'min_mark' => 65, 'max_mark' => 74, 'points' => 2, 'remark' => 'Very Good'],
            ['grade' => 'C', 'min_mark' => 45, 'max_mark' => 64, 'points' => 3, 'remark' => 'Good'],
            ['grade' => 'D', 'min_mark' => 30, 'max_mark' => 44, 'points' => 4, 'remark' => 'Pass'],
            ['grade' => 'F', 'min_mark' => 0, 'max_mark' => 29, 'points' => 5, 'remark' => 'Fail'],
        ]);

        return new ResultEngine($scheme, $passAverage);
    }

    public function test_it_calculates_totals_average_and_grade(): void
    {
        $result = $this->engine()->calculate([
            new SubjectScore(1, 80, 100),
            new SubjectScore(2, 60, 100),
            new SubjectScore(3, 70, 100),
        ]);

        $this->assertSame(210.0, $result->totalMarks);
        $this->assertSame(70.0, $result->average);
        $this->assertSame('B', $result->grade);
        $this->assertTrue($result->passed);
        $this->assertCount(3, $result->items);
        $this->assertSame('A', $result->items[0]['grade']);
        $this->assertSame('C', $result->items[1]['grade']);
    }

    public function test_it_normalises_subjects_with_different_maximum_marks(): void
    {
        $result = $this->engine()->calculate([
            new SubjectScore(1, 25, 50),  // 50%
            new SubjectScore(2, 40, 40),  // 100%
        ]);

        $this->assertSame(65.0, $result->totalMarks);
        $this->assertSame(75.0, $result->average); // mean of 50 and 100
        $this->assertSame('A', $result->grade);
    }

    public function test_it_marks_a_student_below_the_pass_average_as_failed(): void
    {
        $result = $this->engine(40)->calculate([
            new SubjectScore(1, 30, 100),
            new SubjectScore(2, 40, 100),
        ]);

        $this->assertSame(35.0, $result->average);
        $this->assertFalse($result->passed);
        $this->assertSame('D', $result->grade);
    }

    public function test_it_ranks_a_cohort_with_shared_positions_for_ties(): void
    {
        $engine = $this->engine();
        $cohort = [
            'alice' => $engine->calculate([new SubjectScore(1, 90, 100)]),
            'bob' => $engine->calculate([new SubjectScore(1, 80, 100)]),
            'carol' => $engine->calculate([new SubjectScore(1, 80, 100)]),
            'dave' => $engine->calculate([new SubjectScore(1, 50, 100)]),
        ];

        $ranked = $engine->rank($cohort);

        $this->assertSame(1, $ranked['alice']->position);
        $this->assertSame(2, $ranked['bob']->position);
        $this->assertSame(2, $ranked['carol']->position);
        $this->assertSame(4, $ranked['dave']->position);
        $this->assertSame(4, $ranked['alice']->positionOutOf);
    }

    public function test_no_subjects_yields_a_zero_failed_result(): void
    {
        $result = $this->engine()->calculate([]);

        $this->assertSame(0.0, $result->average);
        $this->assertFalse($result->passed);
        $this->assertSame([], $result->items);
    }
}
