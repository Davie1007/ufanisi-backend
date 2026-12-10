<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    protected $fillable = ['email', 'phone', 'roles'];

    protected $casts = [
        'roles' => 'array', // Automatically casts JSON to PHP array
    ];
}
