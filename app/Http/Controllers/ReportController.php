<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\Operational;
use App\Models\Profit;
use App\Models\Saving;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $mode = $request->input('mode', 'date');
        $reportType = $request->input('report_type', 'detail');
        $selectedMonth = $request->input('month', Carbon::now()->month);
        $selectedYear = $request->input('year', Carbon::now()->year);

        if ($mode == 'month') {
            $startDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->startOfMonth()->toDateString();
            $endDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->endOfMonth()->toDateString();
        } elseif ($mode == 'year') {
            $startDate = Carbon::createFromDate($selectedYear, 1, 1)->startOfYear()->toDateString();
            $endDate = Carbon::createFromDate($selectedYear, 1, 1)->endOfYear()->toDateString();
        } else {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        }

        // 1. PINJAMAN (Loans)
        $loans = Loan::with('user')
            ->whereBetween('disbursed_at', [$startDate, $endDate])
            ->orderBy('disbursed_at', 'desc')
            ->get();

        // 2. ANGSURAN (Installments)
        $installments = LoanInstallment::with(['loan.user'])
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->orderBy('paid_at', 'desc')
            ->get();

        // 3. OPERASIONAL
        $operationals = Operational::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        // 4. LABA (Profit)
        // Profit from stored Profit table
        $profits = Profit::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();
        
        // Calculated Profit from Interest (in this period)
        $interestIncome = $installments->sum('amount_interest');
        
        // Bonus Refunds to Customers (Pengembalian Laba ke Nasabah) - within period
        $bonusRefunds = Saving::where('description', 'like', 'Bonus pelunasan%')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('amount');
        
        // 5. NERACA (Balance Sheet) - as of End Date
        $balanceSheet = $this->calculateBalanceSheet($endDate);

        return view('admin.reports.index', compact(
            'startDate', 
            'endDate', 
            'loans', 
            'installments', 
            'operationals', 
            'profits',
            'interestIncome',
            'bonusRefunds',
            'balanceSheet',
            'mode',
            'reportType',
            'selectedMonth',
            'selectedYear'
        ));
    }

    public function print(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $mode = $request->input('mode', 'date');
        $reportType = $request->input('report_type', 'detail');
        $selectedMonth = $request->input('month', Carbon::now()->month);
        $selectedYear = $request->input('year', Carbon::now()->year);

        if ($mode == 'month') {
            $startDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->startOfMonth()->toDateString();
            $endDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->endOfMonth()->toDateString();
        } elseif ($mode == 'year') {
            $startDate = Carbon::createFromDate($selectedYear, 1, 1)->startOfYear()->toDateString();
            $endDate = Carbon::createFromDate($selectedYear, 1, 1)->endOfYear()->toDateString();
        } else {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        }

        $loans = Loan::with(['user', 'installments'])
            ->whereBetween('disbursed_at', [$startDate, $endDate])
            ->get();

        $installments = LoanInstallment::with(['loan.user'])
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->get();

        $operationals = Operational::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        $profits = Profit::whereBetween('date', [$startDate, $endDate])
            ->get();

        $interestIncome = $installments->sum('amount_interest');
        
        // Bonus Refunds to Customers (Pengembalian Laba ke Nasabah) - within period
        $bonusRefunds = Saving::where('description', 'like', 'Bonus pelunasan%')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('amount');
        
        $balanceSheet = $this->calculateBalanceSheet($endDate);

        return view('admin.reports.print', compact(
            'startDate', 
            'endDate', 
            'loans', 
            'installments', 
            'operationals', 
            'profits',
            'interestIncome',
            'bonusRefunds',
            'balanceSheet',
            'reportType'
        ));
    }

    private function calculateBalanceSheet($date)
    {
        // === BASE CALCULATIONS ===
        
        // Initial Capital (Modal Awal)
        $initialCapital = Capital::where('date', '<=', $date)->sum('amount');
        
        // Total Outgoing Loans (Pinjaman Keluar)
        $outgoingLoans = Loan::where('disbursed_at', '<=', $date . ' 23:59:59')
            ->whereNotNull('disbursed_at')
            ->sum('amount');
        
        // Paid Principal (Pokok Terbayar)
        $paidPrincipal = LoanInstallment::where('status', 'paid')
            ->where('paid_at', '<=', $date . ' 23:59:59')
            ->sum('amount_principal');
        
        // Total Interest Income (Bunga Masuk)
        $totalInterestIncome = LoanInstallment::where('status', 'paid')
            ->where('paid_at', '<=', $date . ' 23:59:59')
            ->sum('amount_interest');
        
        // Operational Expenses from Profit (Beban Operasional dari Laba)
        $operationalFromProfit = Operational::where('type', 'pengeluaran')
            ->where('source_type', 'profit')
            ->where('date', '<=', $date)
            ->sum('amount');
        
        // Bonus Refunds to Customers (Pengembalian Laba ke Nasabah)
        $bonusRefunds = Saving::where('description', 'like', 'Bonus pelunasan%')
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->sum('amount');
        
        // Net Interest (Bunga Bersih = Total Bunga - Beban Operasional - Bonus Pengembalian)
        $netInterest = $totalInterestIncome - $operationalFromProfit - $bonusRefunds;
        
        // Total Savings Balance (Saldo Simpanan)
        $totalSavingsCredit = Saving::whereIn('type', ['mandatory', 'voluntary', 'mitigation'])
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->sum('amount');
            
        $totalSavingsDebit = Saving::where('type', 'withdrawal')
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->sum('amount');
            
        $savingsBalance = $totalSavingsCredit - $totalSavingsDebit;
        
        // Accounts Receivable (Piutang = Pinjaman Keluar - Pokok Terbayar)
        $accountsReceivable = $outgoingLoans - $paidPrincipal;
        
        
        // === ASSETS (AKTIVA) ===
        // Assets = Initial Capital - Outgoing Loans + Paid Principal + Net Interest + Savings + Accounts Receivable
        // Simplified: Assets = Initial Capital + Net Interest + Savings + (Outgoing Loans - Paid Principal) - Outgoing Loans + Paid Principal
        //           = Initial Capital + Net Interest + Savings
        // But with Accounts Receivable: 
        // Assets = Initial Capital - Outgoing Loans + Paid Principal + Net Interest + Savings + Accounts Receivable
        $totalAssets = $initialCapital - $outgoingLoans + $paidPrincipal + $netInterest + $savingsBalance + $accountsReceivable;
        
        // Cash = Assets - Accounts Receivable (for display purposes)
        // Cash = Initial Capital - Outgoing Loans + Paid Principal + Net Interest + Savings
        $cash = $initialCapital - $outgoingLoans + $paidPrincipal + $netInterest + $savingsBalance;
        
        
        // === LIABILITIES (PASIVA) ===
        // Liabilities = Savings + Initial Capital + Net Interest
        $totalLiabilities = $savingsBalance + $initialCapital + $netInterest;
        
        
        // === BREAKDOWN FOR DISPLAY ===
        // For Liabilities display, we show individual components
        $liabilitySavings = $savingsBalance;
        $liabilityCapital = $initialCapital;
        $liabilityNetInterest = $netInterest;

        return [
            'assets' => [
                'cash' => $cash,
                'receivables' => $accountsReceivable,
                'total' => $totalAssets
            ],
            'liabilities' => [
                'savings' => $liabilitySavings,
                'capital' => $liabilityCapital,
                'net_interest' => $liabilityNetInterest,
                'total' => $totalLiabilities
            ],
            'equity' => [
                'capital' => $liabilityCapital,
                'retained_earnings' => $liabilityNetInterest,
                'total' => $liabilityCapital + $liabilityNetInterest
            ],
            // Additional data for debugging/display
            'details' => [
                'initial_capital' => $initialCapital,
                'outgoing_loans' => $outgoingLoans,
                'paid_principal' => $paidPrincipal,
                'net_interest' => $netInterest,
                'savings_balance' => $savingsBalance,
                'accounts_receivable' => $accountsReceivable,
            ]
        ];
    }
}
