<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'interest_rate',
        'savings_rate',
        'duration',
        'status',
        'approved_at',
        'disbursed_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'disbursed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(LoanInstallment::class);
    }

    public function savings(): HasMany
    {
        return $this->hasMany(Saving::class);
    }

    // Helper to calculate monthly components
    public function calculateMonthly()
    {
        $principal = round($this->amount / $this->duration);
        $interest = round($this->amount * ($this->interest_rate / 100));
        $savings = round($this->amount * ($this->savings_rate / 100));
        
        return [
            'principal' => $principal,
            'interest' => $interest,
            'savings' => $savings,
            'total' => $principal + $interest + $savings
        ];
    }
}
