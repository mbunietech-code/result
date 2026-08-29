<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use App\Models\Concerns\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Table: parents. Named Guardian because "Parent" is not a valid PHP class name.
 */
class Guardian extends Model
{
    use BelongsToSchool, HasFactory, HasPublicId, SoftDeletes;

    protected $table = 'parents';

    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'parent_student', 'parent_id', 'student_id')
            ->withPivot(['relationship', 'is_primary'])
            ->withTimestamps();
    }

    /** Authoritative link check — never trust a client-supplied student id without this. */
    public function isLinkedTo(int $studentId): bool
    {
        return $this->students()->whereKey($studentId)->exists();
    }
}
