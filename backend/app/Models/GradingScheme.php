<?php

namespace App\Models;

use App\Domain\Grading\GradingScheme as GradingSchemeValue;
use App\Models\Concerns\BelongsToSchool;
use App\Models\Concerns\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradingScheme extends Model
{
    use BelongsToSchool, HasFactory, HasPublicId;

    protected $guarded = ['id'];

    public function rules(): HasMany
    {
        return $this->hasMany(GradingRule::class);
    }

    public function isFrozen(): bool
    {
        return $this->status === 'frozen';
    }

    /** Build the framework-free value object used by the ResultEngine. */
    public function toValueObject(): GradingSchemeValue
    {
        return new GradingSchemeValue(
            $this->rules->map(fn (GradingRule $r) => [
                'grade' => $r->grade,
                'min_mark' => (float) $r->min_mark,
                'max_mark' => (float) $r->max_mark,
                'points' => (float) $r->points,
                'remark' => $r->remark,
            ])->all(),
        );
    }
}
