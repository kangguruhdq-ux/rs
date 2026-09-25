<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staff extends Model
{
    protected $fillable = [
        'user_id',
        'staff_number',
        'full_name',
        'department',
        'position',
        'phone',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateStaffNumber(string $dept = 'STF'): string
    {
        $latest = static::orderBy('id', 'desc')->first();
        $next = $latest ? ($latest->id + 1) : 1;
        return sprintf('%s-%04d', strtoupper(substr($dept, 0, 3)), $next);
    }
}
