<?php

namespace App\Enums;

enum ExaminationStatus: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Closed = 'closed';
    case Submitted = 'submitted';
    case Review = 'review';
    case Approved = 'approved';
    case Published = 'published';
    case Archived = 'archived';

    /** Allowed forward transitions. */
    public function canTransitionTo(self $to): bool
    {
        return match ($this) {
            self::Draft => in_array($to, [self::Open], true),
            self::Open => in_array($to, [self::Closed, self::Draft], true),
            self::Closed => in_array($to, [self::Open, self::Submitted], true),
            self::Submitted => in_array($to, [self::Review], true),
            self::Review => in_array($to, [self::Approved, self::Submitted], true),
            self::Approved => in_array($to, [self::Published, self::Review], true),
            self::Published => in_array($to, [self::Archived], true),
            self::Archived => false,
        };
    }
}
