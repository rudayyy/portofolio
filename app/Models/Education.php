<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';
    protected $fillable = ['year', 'school', 'major', 'desc', 'icon', 'current'];
    protected $casts = [
        'current' => 'boolean',
    ];
}
