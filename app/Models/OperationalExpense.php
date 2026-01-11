<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationalExpense extends Model
{
    protected $fillable = [
        'expense_type_id',
        'amount',
        'source',
        'description',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function expenseType()
    {
        return $this->belongsTo(ExpenseType::class);
    }
}
