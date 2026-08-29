<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use App\Models\Concerns\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsTemplate extends Model
{
    use BelongsToSchool, HasFactory, HasPublicId;

    protected $guarded = ['id'];

    /** Render {{placeholder}} tokens against a data map. */
    public function render(array $data): string
    {
        return preg_replace_callback('/\{\{\s*(\w+)\s*\}\}/', function ($m) use ($data) {
            return (string) ($data[$m[1]] ?? $m[0]);
        }, $this->content);
    }
}
