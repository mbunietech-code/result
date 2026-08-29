<?php

namespace App\Models;

use App\Enums\MarkStatus;
use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    use BelongsToSchool, HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'mark' => 'decimal:2',
            'submitted_at' => 'datetime',
            'status' => MarkStatus::class,
        ];
    }

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function examinationSubject(): BelongsTo
    {
        return $this->belongsTo(ExaminationSubject::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
