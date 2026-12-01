<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $fillable = ['title', 'cat', 'icon', 'desc', 'tags', 'year', 'link'];
    protected $casts = [
        'tags' => 'array',
    ];
}
