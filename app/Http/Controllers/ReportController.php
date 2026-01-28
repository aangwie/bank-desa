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
        $balanceSheet = $this->calculateBalanceSheet($startDate, $endDate);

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
        
        $balanceSheet = $this->calculateBalanceSheet($startDate, $endDate);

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

    private function calculateBalanceSheet($startDate, $endDate)
    {
        // === BASE CALCULATIONS (Period-based) ===
    
        // Modal Awal = Sum of Capital where description contains "Modal" - within period
        $modalAwal = Capital::where('description', 'like', '%Modal%')
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('credit');
        $modalAwalDiambil = Capital::where('description', 'like', '%Modal%')
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('debit');
        
        // Modal Masuk (Capital Credits) - within period
        $modalMasuk = Capital::whereBetween('date', [$startDate, $endDate])->sum('credit');
        
        // Modal Keluar (Capital Debits) - within period
        $modalKeluar = Capital::whereBetween('date', [$startDate, $endDate])->sum('debit');
        
        // Total Outgoing Loans (Total Pinjaman Keluar) - within period
        $totalLoans = Loan::whereBetween('disbursed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereNotNull('disbursed_at')
            ->sum('amount');
        
        // Paid Principal (Pokok Terbayar) - within period
        $paidPrincipal = LoanInstallment::where('status', 'paid')
            ->whereBetween('paid_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('amount_principal');
        
        // Total Installments Received (Total Angsuran Masuk) - within period
        $totalInstallmentsReceived = LoanInstallment::where('status', 'paid')
            ->whereBetween('paid_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total_amount');
        
        // Total Interest Income (Pendapatan Bunga) - within period
        $totalInterestIncome = LoanInstallment::where('status', 'paid')
            ->whereBetween('paid_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('amount_interest');
        
        // Simpanan Wajib Nasabah - Total Seluruh Simpanan Wajib dalam periode (tanpa dikurangi penarikan)
        $totalMandatorySavings = Saving::where('type', 'mandatory')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('amount');
        
        // Total Simpanan yang Ditarik Nasabah (Total Savings Withdrawn by Customers) - within period
        $totalSavingsWithdrawn = Saving::where('type', 'withdrawal')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('amount');
        
        // Total Bunga yang Diambil Nasabah (Interest Returns / Bonus Pelunasan) - within period
        $totalInterestReturns = Saving::where('description', 'like', 'Bonus pelunasan%')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('amount');
        
        // Modal Awal = Jumlah Seluruh Modal pada periode yang dipilih
        $totalCapital = Capital::whereBetween('date', [$startDate, $endDate])->sum('amount');
        
        
        // === AKTIVA (ASSETS) ===
        
        // Kas = Modal Masuk - Modal Keluar + Total Angsuran Masuk (within period)
        $cash = $modalAwal - $modalKeluar + $totalInstallmentsReceived - $totalSavingsWithdrawn;
        
        // Piutang = SUM(Jumlah Pinjaman) - SUM(Pokok Angsuran) (within period)
        $accountsReceivable = $totalLoans - $paidPrincipal;
        if ($accountsReceivable < 0) $accountsReceivable = 0;
        
        // Total Assets = Cash + Accounts Receivable
        $totalAssets = $cash + $accountsReceivable;


        
        
        // === PASIVA (LIABILITIES + EQUITY) ===
        
        // A. Liabilities (Kewajiban) = Total Simpanan Wajib Nasabah
        $liabilities = $totalMandatorySavings - $totalSavingsWithdrawn + $totalInterestReturns;
        
        // B. Equity (Ekuitas)
        // - Modal Awal = Total Capital dalam periode
        $equityCapital = $modalAwal - $modalAwalDiambil;
        
        // - Laba Berjalan (Bunga) = Jumlah Pendapatan Bunga dari seluruh anggota
        $currentEarnings = $totalInterestIncome - $totalInterestReturns;
        
        // Total Equity = Modal Awal + Laba Berjalan
        $totalEquity = $equityCapital + $currentEarnings;
        
        // Total Pasiva = Liabilities + Equity
        $totalLiabilities = $liabilities + $totalEquity;

        return [
            'assets' => [
                'cash' => $cash,
                'receivables' => $accountsReceivable,
                'total' => $totalAssets
            ],
            'liabilities' => [
                'savings' => $liabilities,
                'capital' => $equityCapital,
                'retained_earnings' => $currentEarnings,
                'total' => $totalLiabilities
            ],
            // Additional data for debugging/display
            'details' => [
                'modal_awal' => $modalAwal,
                'modal_awal_diambil' => $modalAwalDiambil,
                'modal_masuk' => $modalMasuk,
                'modal_keluar' => $modalKeluar,
                'total_capital' => $totalCapital,
                'total_loans' => $totalLoans,
                'paid_principal' => $paidPrincipal,
                'total_installments_received' => $totalInstallmentsReceived,
                'total_interest_income' => $totalInterestIncome,
                'mandatory_savings' => $totalMandatorySavings,
                'total_savings_withdrawn' => $totalSavingsWithdrawn,
                'total_interest_returns' => $totalInterestReturns,
            ]
        ];

    }
}

