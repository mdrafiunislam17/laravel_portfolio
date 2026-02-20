<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    //
       protected $fillable = [
        "title",
        "short_detail",
        "detail",
        "image",
        "posted_by",
        "posted_on",
        "status",
    ];
}
