<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'SUPER_ADMIN';
    case SchoolAdmin = 'SCHOOL_ADMIN';
    case Teacher = 'TEACHER';
    case Parent = 'PARENT';
    case Student = 'STUDENT';

    /** Roles that operate at platform level (no tenant). */
    public function isPlatform(): bool
    {
        return $this === self::SuperAdmin;
    }

    public static function values(): array
    {
        return array_map(fn (self $r) => $r->value, self::cases());
    }
}
