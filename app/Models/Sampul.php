<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampul extends Model
{
    protected $table = 'sampul';

    protected $fillable = [
        'title',
        'description',
    ];
}
