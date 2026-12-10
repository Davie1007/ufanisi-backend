<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title', 'venue', 'latitude', 'longitude', 'starts_at', 'status'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function volunteers()
    {
        return $this->hasMany(Volunteer::class);
    }

    // This is crucial: it only gets visits that are status 'upcoming' and in the future
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at', 'asc');
    }
}
