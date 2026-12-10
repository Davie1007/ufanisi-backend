<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email', 'name', 'token', 'verified_at', 'unsubscribed_at', 'ip_address'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'unsubscribed_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->whereNotNull('verified_at')->whereNull('unsubscribed_at');
    }

    public function isActive(): bool
    {
        return $this->verified_at !== null && $this->unsubscribed_at === null;
    }
}
