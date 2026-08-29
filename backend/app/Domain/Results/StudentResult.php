<?php

namespace App\Domain\Results;

final readonly class StudentResult
{
    /**
     * @param list<array{examination_subject_id:int|string,raw_mark:float,percentage:float,grade:string,points:float,remark:?string}> $items
     */
    public function __construct(
        public float $totalMarks,
        public float $average,
        public string $grade,
        public float $gradePoints,
        public bool $passed,
        public array $items,
        public ?int $position = null,
        public ?int $positionOutOf = null,
    ) {}

    public function withRanking(int $position, int $outOf): self
    {
        return new self(
            $this->totalMarks, $this->average, $this->grade, $this->gradePoints,
            $this->passed, $this->items, $position, $outOf,
        );
    }

    public function toArray(): array
    {
        return [
            'total_marks' => $this->totalMarks,
            'average' => $this->average,
            'grade' => $this->grade,
            'grade_points' => $this->gradePoints,
            'passed' => $this->passed,
            'position' => $this->position,
            'position_out_of' => $this->positionOutOf,
            'items' => $this->items,
        ];
    }
}
