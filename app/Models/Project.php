<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'location',
        'summary',
        'description',
        'image_path',
        'image_alt',
        'sort_order',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}