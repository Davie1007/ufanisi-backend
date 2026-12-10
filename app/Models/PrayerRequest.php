<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerRequest extends Model
{
    protected $fillable = ['name', 'email', 'request', 'status', 'prayer_count', 'is_anonymous'];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    // Scope for approved requests only
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved')->orWhere('status', 'answered');
    }
}
