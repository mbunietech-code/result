<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the tenant for the authenticated user. The school is taken from the user record
 * — never from request input. SUPER_ADMIN operates across all tenants and may narrow to one
 * with ?school_id=<public_id> (validated against existing schools).
 */
class ResolveTenant
{
    public function __construct(private readonly TenantContext $tenant) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            $scopeTo = $request->query('school_id');
            if ($scopeTo !== null) {
                $school = \App\Models\School::where('public_id', $scopeTo)->first();
                abort_if($school === null, 404);
                $this->tenant->set($school->id);
            } else {
                $this->tenant->spanAllTenants();
            }

            return $next($request);
        }

        abort_if($user->school_id === null, 403, 'Your account is not attached to a school.');

        $this->tenant->set($user->school_id);

        return $next($request);
    }
}
