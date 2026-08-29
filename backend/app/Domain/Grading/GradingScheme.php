<?php

namespace App\Domain\Grading;

use InvalidArgumentException;

/**
 * An immutable, framework-free representation of a school's grading policy.
 *
 * Bands are treated as lower-bound thresholds: a mark resolves to the highest band whose
 * minMark it reaches. maxMark is retained for display and range validation. This matches how
 * schools express policy ("A is 75-100, B is 65-74") while tolerating fractional averages that
 * land between two integer bands.
 */
final class GradingScheme
{
    /** @var list<GradeBand> ascending by minMark */
    private array $bands;

    /** @param iterable<GradeBand|array{grade:string,min_mark:int|float,max_mark:int|float,points?:int|float,remark?:?string}> $bands */
    public function __construct(iterable $bands, bool $validate = true)
    {
        $normalised = [];
        foreach ($bands as $band) {
            $normalised[] = $band instanceof GradeBand ? $band : new GradeBand(
                grade: (string) $band['grade'],
                minMark: (float) $band['min_mark'],
                maxMark: (float) $band['max_mark'],
                points: (float) ($band['points'] ?? 0),
                remark: $band['remark'] ?? null,
            );
        }

        usort($normalised, fn (GradeBand $a, GradeBand $b) => $a->minMark <=> $b->minMark);
        $this->bands = $normalised;

        if ($validate) {
            $this->assertValid();
        }
    }

    /** Resolve a percentage mark (clamped to 0-100) to a grade band. */
    public function bandFor(float $mark): GradeBand
    {
        $mark = max(0.0, min(100.0, $mark));
        $match = $this->bands[0];

        foreach ($this->bands as $band) {
            if ($mark >= $band->minMark) {
                $match = $band;
            }
        }

        return $match;
    }

    /** @return list<GradeBand> */
    public function bands(): array
    {
        return $this->bands;
    }

    private function assertValid(): void
    {
        if ($this->bands === []) {
            throw new InvalidArgumentException('A grading scheme must have at least one grade band.');
        }

        if (abs($this->bands[0]->minMark) > 0.001) {
            throw new InvalidArgumentException('The lowest grade band must start at 0.');
        }

        $previousMin = null;
        $highestMax = 0.0;

        foreach ($this->bands as $band) {
            if ($band->minMark > $band->maxMark) {
                throw new InvalidArgumentException("Grade {$band->grade}: min_mark cannot exceed max_mark.");
            }
            if ($previousMin !== null && abs($band->minMark - $previousMin) < 0.001) {
                throw new InvalidArgumentException("Two grade bands share the lower bound {$band->minMark}.");
            }
            $previousMin = $band->minMark;
            $highestMax = max($highestMax, $band->maxMark);
        }

        if ($highestMax < 100 - 0.001) {
            throw new InvalidArgumentException('The highest grade band must reach 100.');
        }
    }
}
