<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanScheme extends Model
{
    protected $fillable = ['duration', 'interest_rate', 'savings_rate'];
}
