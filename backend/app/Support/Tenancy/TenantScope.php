<?php

namespace App\Support\Tenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global scope applied to every tenant-owned model. Adds `where school_id = <current tenant>`
 * unless the current context spans all tenants (SUPER_ADMIN) or has been explicitly bypassed.
 */
final class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $context = app(TenantContext::class);

        if ($context->spansAll()) {
            return;
        }

        // No resolved tenant and not a platform context: return nothing rather than everything.
        $schoolId = $context->schoolId();
        $column = $model->getTable().'.'.$model->getTenantColumn();

        if ($schoolId === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($column, $schoolId);
    }
}
