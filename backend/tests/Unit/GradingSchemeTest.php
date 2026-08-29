<?php

namespace Tests\Unit;

use App\Domain\Grading\GradingScheme;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class GradingSchemeTest extends TestCase
{
    private function sampleBands(): array
    {
        return [
            ['grade' => 'A', 'min_mark' => 75, 'max_mark' => 100, 'points' => 1, 'remark' => 'Excellent'],
            ['grade' => 'B', 'min_mark' => 65, 'max_mark' => 74, 'points' => 2, 'remark' => 'Very Good'],
            ['grade' => 'C', 'min_mark' => 45, 'max_mark' => 64, 'points' => 3, 'remark' => 'Good'],
            ['grade' => 'D', 'min_mark' => 30, 'max_mark' => 44, 'points' => 4, 'remark' => 'Pass'],
            ['grade' => 'F', 'min_mark' => 0, 'max_mark' => 29, 'points' => 5, 'remark' => 'Fail'],
        ];
    }

    public function test_it_resolves_marks_to_the_correct_band(): void
    {
        $scheme = new GradingScheme($this->sampleBands());

        $this->assertSame('A', $scheme->bandFor(100)->grade);
        $this->assertSame('A', $scheme->bandFor(75)->grade);
        $this->assertSame('B', $scheme->bandFor(74)->grade);
        $this->assertSame('C', $scheme->bandFor(45)->grade);
        $this->assertSame('F', $scheme->bandFor(0)->grade);
        $this->assertSame('F', $scheme->bandFor(29.99)->grade);
    }

    public function test_it_rejects_a_scheme_with_duplicate_lower_bounds(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new GradingScheme([
            ['grade' => 'A', 'min_mark' => 50, 'max_mark' => 100, 'points' => 1],
            ['grade' => 'B', 'min_mark' => 50, 'max_mark' => 99, 'points' => 2],
            ['grade' => 'F', 'min_mark' => 0, 'max_mark' => 49, 'points' => 5],
        ]);
    }

    public function test_it_rejects_a_scheme_that_does_not_start_at_zero(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new GradingScheme([
            ['grade' => 'A', 'min_mark' => 50, 'max_mark' => 100, 'points' => 1],
            ['grade' => 'F', 'min_mark' => 10, 'max_mark' => 49, 'points' => 5],
        ]);
    }

    public function test_it_rejects_a_scheme_that_does_not_reach_100(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new GradingScheme([
            ['grade' => 'P', 'min_mark' => 0, 'max_mark' => 90, 'points' => 1],
        ]);
    }

    public function test_a_school_can_define_its_own_totally_different_scale(): void
    {
        $scheme = new GradingScheme([
            ['grade' => 'Distinction', 'min_mark' => 80, 'max_mark' => 100, 'points' => 4],
            ['grade' => 'Merit', 'min_mark' => 60, 'max_mark' => 79, 'points' => 3],
            ['grade' => 'Pass', 'min_mark' => 40, 'max_mark' => 59, 'points' => 2],
            ['grade' => 'Fail', 'min_mark' => 0, 'max_mark' => 39, 'points' => 0],
        ]);

        $this->assertSame('Distinction', $scheme->bandFor(85)->grade);
        $this->assertSame('Merit', $scheme->bandFor(60)->grade);
    }
}
