<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Donation extends Model
{
    protected $fillable = [
        'name', 'email', 'phone_number', 'amount', 'type',
        'mpesa_receipt', 'checkout_request_id', 'status'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    // Scope for successful donations only
    public function scopeSuccessful(Builder $query): Builder
    {
        return $query->where('status', 'success');
    }

    // Scope for members (if we track membership via donation)
    public function scopeMembers(Builder $query): Builder
    {
        return $query->where('type', 'Membership Fee');
    }

}
