<?php

namespace App\Domain\Grading;

final readonly class GradeBand
{
    public function __construct(
        public string $grade,
        public float $minMark,
        public float $maxMark,
        public float $points,
        public ?string $remark = null,
    ) {}

    public function contains(float $mark): bool
    {
        return $mark >= $this->minMark && $mark <= $this->maxMark;
    }
}
