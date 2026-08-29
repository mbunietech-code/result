<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

/**
 * Writes append-only audit records (Database Design §55-57, Master Instructions §45).
 * Never stores passwords or secrets — callers pass already-safe value maps.
 */
class AuditLogger
{
    public function record(
        string $action,
        ?Model $entity = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $schoolId = null,
        ?User $actor = null,
    ): void {
        $actor ??= auth()->user();

        AuditLog::create([
            'school_id' => $schoolId ?? $actor?->school_id,
            'user_id' => $actor?->getKey(),
            'action' => $action,
            'entity_type' => $entity ? $entity::class : null,
            'entity_id' => $entity?->getKey(),
            'old_values' => $this->scrub($oldValues),
            'new_values' => $this->scrub($newValues),
            'ip_address' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 500),
            'created_at' => now(),
        ]);
    }

    private function scrub(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        foreach (['password', 'password_confirmation', 'remember_token', 'token', 'secret', 'client_secret'] as $key) {
            unset($values[$key]);
        }

        return $values;
    }
}
