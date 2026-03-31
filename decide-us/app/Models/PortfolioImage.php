<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioImage extends Model
{
    protected $fillable = [
        'project_id',
        'image_path',
        'category',
        'title',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
