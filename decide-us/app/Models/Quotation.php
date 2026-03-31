<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = [
        'inquiry_id',
        'client_name',
        'client_email',
        'event_type',
        'event_date',
        'total_amount',
        'advance_payment',
        'notes',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
        'total_amount' => 'decimal:2',
        'advance_payment' => 'decimal:2',
    ];

    public function getBalanceAmountAttribute()
    {
        return max(0, $this->total_amount - $this->advance_payment);
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class);
    }
}
