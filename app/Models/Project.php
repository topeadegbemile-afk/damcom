<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'location',
        'category',
        'description',
        'image',
        'featured',
    ];

    protected static function booted()
    {
        static::creating(function ($project) {

            if (!$project->slug) {
                $project->slug = Str::slug($project->name);
            }

        });
    }
}