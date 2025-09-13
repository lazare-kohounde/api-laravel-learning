<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    // The filables
    protected $fillable = [
        "title",
        "created_by",
        "description",
        "path_name",
    ];

}
