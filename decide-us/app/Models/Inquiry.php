<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'event_date',
        'event_type',
        'message',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function quotation()
    {
        return $this->hasOne(Quotation::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'new'            => 'badge bg-primary',
            'contacted'      => 'badge bg-info text-dark',
            'quotation_sent' => 'badge bg-warning text-dark',
            'booked'         => 'badge bg-success',
            'closed'         => 'badge bg-secondary',
            default          => 'badge bg-primary',
        };
    }
}