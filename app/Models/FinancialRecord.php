<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialRecord extends Model
{
    protected $fillable = ['type', 'category', 'description', 'amount', 'record_date'];

    protected $casts = [
        'amount' => 'decimal:2',
        'record_date' => 'date',
    ];
}
