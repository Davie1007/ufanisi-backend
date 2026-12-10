<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // Make sure this is imported

class Member extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
