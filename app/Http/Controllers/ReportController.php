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
            'balanceSheet',
            'mode',
            'reportType',
            'selectedMonth',
            'selectedYear'
        ));
    }

    public function print(Request $request)
    {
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

        $loans = Loan::with('user')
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
        $balanceSheet = $this->calculateBalanceSheet($endDate);

        return view('admin.reports.print', compact(
            'startDate', 
            'endDate', 
            'loans', 
            'installments', 
            'operationals', 
            'profits',
            'interestIncome',
            'balanceSheet',
            'reportType'
        ));
    }

    private function calculateBalanceSheet($date)
    {
        // ASSETS
        
        // 1. Receivables (Piutang)
        // Total Disbursed until Date - Total Principal Paid until Date
        $totalDisbursed = Loan::where('disbursed_at', '<=', $date . ' 23:59:59')
            ->whereNotNull('disbursed_at')
            ->sum('amount');
            
        $totalPrincipalPaid = LoanInstallment::where('status', 'paid')
            ->where('paid_at', '<=', $date . ' 23:59:59')
            ->sum('amount_principal');

        $receivables = $totalDisbursed - $totalPrincipalPaid;

        // 2. Real Cash (Kas)
        // Inflows
        $capitalIn = Capital::where('date', '<=', $date)->sum('amount');
        
        $installmentsIn = LoanInstallment::where('status', 'paid')
            ->where('paid_at', '<=', $date . ' 23:59:59')
            ->sum('total_amount'); // Includes Principal, Interest, Savings
            
        // Exclude Mitigated Installments (Virtual Cash) from Inflow
        $mitigatedAmount = Saving::where('type', 'withdrawal')
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->where('description', 'like', 'Mitigasi%')
            ->sum('amount');
            
        $realInstallmentsIn = $installmentsIn - $mitigatedAmount;

        // Direct Savings Deposits (Not from Installments)
        // Filter out system-generated savings
        $directSavingsIn = Saving::whereIn('type', ['mandatory', 'voluntary'])
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->where('description', 'not like', 'Simpanan wajib dari Pinjaman%')
            ->where('description', 'not like', 'Kelebihan bayar%')
            ->where('description', 'not like', 'Bonus pelunasan%')
            ->sum('amount');
            
        $operationalIn = Operational::where('type', 'pemasukan')
            ->where('date', '<=', $date)
            ->sum('amount');
            
        $profitIn = Profit::where('date', '<=', $date)->sum('amount');

        $totalCashIn = $capitalIn + $realInstallmentsIn + $directSavingsIn + $operationalIn + $profitIn;

        // Outflows
        $loansOut = $totalDisbursed; // Already calculated
        
        $withdrawalsOut = Saving::where('type', 'withdrawal')
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->where('description', 'not like', 'Mitigasi%') // Exclude mitigation (virtual)
            ->sum('amount');
            
        $operationalOut = Operational::where('type', 'pengeluaran')
            ->where('date', '<=', $date)
            ->sum('amount');

        $totalCashOut = $loansOut + $withdrawalsOut + $operationalOut;
        
        $cash = $totalCashIn - $totalCashOut;
        
        // Total Assets
        $assets = $cash + $receivables;


        // LIABILITIES
        // Total Savings Balance
        $totalSavingsCredit = Saving::whereIn('type', ['mandatory', 'voluntary', 'mitigation'])
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->sum('amount');
            
        $totalSavingsDebit = Saving::where('type', 'withdrawal')
            ->where('created_at', '<=', $date . ' 23:59:59')
            ->sum('amount');
            
        $liabilities = $totalSavingsCredit - $totalSavingsDebit;


        // EQUITY
        $capital = $capitalIn;
        
        // Retained Earnings (Plug)
        // Assets = Liabilities + Equity
        // Equity = Capital + Retained Earnings
        // Assets = Liabilities + Capital + Retained Earnings
        // Retained Earnings = Assets - Liabilities - Capital
        $retainedEarnings = $assets - $liabilities - $capital;

        return [
            'assets' => [
                'cash' => $cash,
                'receivables' => $receivables,
                'total' => $assets
            ],
            'liabilities' => [
                'savings' => $liabilities,
                'total' => $liabilities
            ],
            'equity' => [
                'capital' => $capital,
                'retained_earnings' => $retainedEarnings,
                'total' => $capital + $retainedEarnings
            ]
        ];
    }
}
