<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'curriculum_name',
        'name',
        'code',
        'description',
        'is_active',
    ];
}
