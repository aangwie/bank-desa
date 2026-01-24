<?php

namespace App\Console\Commands;

use App\Models\Capital;
use App\Models\Loan;
use App\Models\LoanInstallment;
use Illuminate\Console\Command;

class FixLoanRounding extends Command
{
    protected $signature = 'fix:loan-rounding';
    protected $description = 'Fix rounding errors in loan installments and capital entries';

    public function handle()
    {
        $this->info('Starting loan rounding fix...');
        
        // Get all loans that have been disbursed (active or paid)
        $loans = Loan::whereIn('status', ['active', 'paid'])->with('installments')->get();
        
        $fixed = 0;
        foreach ($loans as $loan) {
            $installments = $loan->installments()->orderBy('installment_number')->get();
            
            if ($installments->isEmpty()) continue;
            
            $totalPrincipal = $installments->sum('amount_principal');
            $difference = $totalPrincipal - $loan->amount;
            
            if ($difference != 0) {
                $this->line("Loan #{$loan->id}: Principal sum = {$totalPrincipal}, Loan amount = {$loan->amount}, Diff = {$difference}");
                
                // Find the last installment (paid or unpaid) and adjust
                $lastInstallment = $installments->last();
                $newPrincipal = $lastInstallment->amount_principal - $difference;
                $newTotal = $newPrincipal + $lastInstallment->amount_interest + $lastInstallment->amount_savings;
                
                $lastInstallment->update([
                    'amount_principal' => $newPrincipal,
                    'total_amount' => $newTotal,
                ]);
                
                // If last installment was paid, we also need to fix the Capital entry
                if ($lastInstallment->status === 'paid') {
                    $capitalEntry = Capital::where('source', 'Angsuran Pokok Pinjaman #' . $loan->id)
                        ->where('description', 'like', "%angsuran #{$lastInstallment->installment_number}%")
                        ->first();
                    
                    if ($capitalEntry) {
                        $capitalEntry->update([
                            'amount' => $newPrincipal,
                            'credit' => $newPrincipal,
                        ]);
                        $this->line("  -> Fixed Capital entry #{$capitalEntry->id}");
                    }
                }
                
                $this->info("  -> Fixed Installment #{$lastInstallment->installment_number}: Principal {$lastInstallment->getOriginal('amount_principal')} -> {$newPrincipal}");
                $fixed++;
            }
        }
        
        $this->newLine();
        $this->info("Fixed {$fixed} loans with rounding issues.");
        $this->info('Done!');
        
        return Command::SUCCESS;
    }
}
