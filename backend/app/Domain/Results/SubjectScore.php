<?php

namespace App\Domain\Results;

final readonly class SubjectScore
{
    public function __construct(
        public int|string $examinationSubjectId,
        public float $rawMark,
        public float $maximumMark,
    ) {}

    public function percentage(): float
    {
        if ($this->maximumMark <= 0) {
            return 0.0;
        }

        return round(($this->rawMark / $this->maximumMark) * 100, 2);
    }
}
