<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    // protected $guarded = [];
    protected $fillable = ['user_id', 'title', 'text'];
}
