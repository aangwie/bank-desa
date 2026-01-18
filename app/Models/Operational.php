<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operational extends Model
{
    protected $fillable = [
        'amount',
        'type',
        'source_type',
        'date',
        'description',
    ];
}
