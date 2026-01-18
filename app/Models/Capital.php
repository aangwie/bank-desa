<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capital extends Model
{
    protected $fillable = [
        'operational_id',
        'amount',
        'source',
        'date',
        'description',
    ];
}
