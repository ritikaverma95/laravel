<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class imageModel extends Model
{
        use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'message',
        'image'
    ];
}
