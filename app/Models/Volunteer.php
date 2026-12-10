<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    protected $fillable = ['event_id', 'email', 'phone', 'roles'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    protected $casts = [
        'roles' => 'array', // Automatically casts JSON to PHP array
    ];
}
