<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'notes',
    ];

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class, 'email', 'email');
    }
}
