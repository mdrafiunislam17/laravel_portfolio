<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    //

        protected $fillable = [
        'title',
        'client',
        'branding',
        'date',
        'description',
        'image',
        'status'
    ];
}
