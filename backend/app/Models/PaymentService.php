<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use App\Models\Concerns\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentService extends Model
{
    use BelongsToSchool, HasFactory, HasPublicId;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'payment_required' => 'boolean',
        ];
    }

    public function isFree(): bool
    {
        return ! $this->payment_required || (float) $this->price <= 0;
    }

    public function isEnabled(): bool
    {
        return $this->status === 'enabled';
    }
}
