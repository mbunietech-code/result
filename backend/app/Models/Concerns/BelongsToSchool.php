<?php

namespace App\Models\Concerns;

use App\Models\School;
use App\Support\Tenancy\TenantContext;
use App\Support\Tenancy\TenantScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Marks a model as tenant-owned. Applies the global TenantScope and auto-fills
 * school_id on create from the current tenant context.
 */
trait BelongsToSchool
{
    public static function bootBelongsToSchool(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model): void {
            if ($model->getAttribute($model->getTenantColumn()) === null) {
                $schoolId = app(TenantContext::class)->schoolId();
                if ($schoolId !== null) {
                    $model->setAttribute($model->getTenantColumn(), $schoolId);
                }
            }
        });
    }

    public function getTenantColumn(): string
    {
        return 'school_id';
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /** Query without the tenant scope — for platform jobs and console only. */
    public function scopeWithoutTenancy($query)
    {
        return $query->withoutGlobalScope(TenantScope::class);
    }
}
