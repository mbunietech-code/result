<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Filament panel middleware. Establishes the tenant context for admin panel requests the same
 * way ResolveTenant does for the API: SUPER_ADMIN spans all tenants, SCHOOL_ADMIN is pinned to
 * their own school. The global TenantScope then isolates every query.
 */
class ApplyPanelTenant
{
    public function __construct(private readonly TenantContext $tenant) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null) {
            if ($user->hasRole(Role::SuperAdmin->value)) {
                $this->tenant->spanAllTenants();
            } elseif ($user->school_id !== null) {
                $this->tenant->set($user->school_id);
            }
        }

        return $next($request);
    }
}
