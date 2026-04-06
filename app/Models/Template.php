<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = ['name', 'category', 'file_path', 'thumbnail', 'description', 'features'];

    protected $casts = [
        'features' => 'array',
    ];
}
