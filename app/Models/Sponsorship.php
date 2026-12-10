<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sponsorship extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'amount', 'tier', 'status',
        'standing_order_ref', 'start_date', 'end_date', 'failure_count'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'amount' => 'decimal:2',
    ];
}
