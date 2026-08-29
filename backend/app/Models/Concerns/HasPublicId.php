<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Assigns a ULID `public_id` on create. External identifiers are never the auto-increment PK
 * (Database Design §5).
 */
trait HasPublicId
{
    public static function bootHasPublicId(): void
    {
        static::creating(function ($model): void {
            if (empty($model->public_id)) {
                $model->public_id = (string) Str::ulid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }
}
