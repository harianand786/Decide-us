<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'client_name',
        'event_type',
        'event_date',
        'description',
        'cover_image',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function images()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
