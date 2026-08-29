<?php

namespace App\Support\Tenancy;

/**
 * Holds the school id that tenant-owned queries are scoped to for the current request/job.
 * Resolved from the authenticated user by middleware — never from client input.
 */
final class TenantContext
{
    private ?int $schoolId = null;

    private bool $spansAllTenants = false;

    public function set(?int $schoolId): void
    {
        $this->schoolId = $schoolId;
        $this->spansAllTenants = false;
    }

    /** Platform context (SUPER_ADMIN): no automatic school scoping. */
    public function spanAllTenants(): void
    {
        $this->schoolId = null;
        $this->spansAllTenants = true;
    }

    public function schoolId(): ?int
    {
        return $this->schoolId;
    }

    public function hasTenant(): bool
    {
        return $this->schoolId !== null;
    }

    public function spansAll(): bool
    {
        return $this->spansAllTenants;
    }

    public function clear(): void
    {
        $this->schoolId = null;
        $this->spansAllTenants = false;
    }

    /** Run a callback scoped to a specific school, restoring the previous context afterwards. */
    public function actAs(?int $schoolId, callable $callback): mixed
    {
        $previousId = $this->schoolId;
        $previousSpan = $this->spansAllTenants;

        $this->set($schoolId);

        try {
            return $callback();
        } finally {
            $this->schoolId = $previousId;
            $this->spansAllTenants = $previousSpan;
        }
    }
}
