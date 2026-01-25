<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Saving;
use App\Models\Loan;
use App\Models\LoginLog;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $stats = [];

        // Filter dates
        $startDate = $request->get('start_date') ? \Carbon\Carbon::parse($request->get('start_date'))->startOfDay() : now()->startOfYear();
        $endDate = $request->get('end_date') ? \Carbon\Carbon::parse($request->get('end_date'))->endOfDay() : now()->endOfYear();

        if ($user->role === 'admin' || $user->role === 'pengelola' || $user->role === 'pengawas') {
            $stats['total_users'] = User::count();
            $stats['total_savings'] = Saving::selectRaw('SUM(CASE WHEN type != "withdrawal" THEN amount ELSE -amount END) as total')->value('total') ?? 0;
            $stats['active_loans'] = Loan::where('status', 'active')->count();
            $stats['pending_loans'] = Loan::where('status', 'pending')->count();
            
            // Financial Stats based on period (Pull from Profit model for consistency)
            $stats['total_interest'] = \App\Models\Profit::whereBetween('date', [$startDate, $endDate])
                ->where('amount', '>', 0)
                ->sum('amount');

            // Total net profit taken for operational expenses (from Operational table with source_type = 'profit')
            $stats['total_operational'] = \App\Models\Operational::where('type', 'pengeluaran')
                ->where('source_type', 'profit')
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('amount');

            $stats['net_profit'] = \App\Models\Profit::whereBetween('date', [$startDate, $endDate])
                ->where('amount', '>', 0)
                ->sum('amount');
            
            $stats['total_bonuses'] = \App\Models\Saving::whereBetween('created_at', [$startDate, $endDate])
                ->where('description', 'like', 'Bonus pelunasan%')
                ->sum('amount');
            
            // Net Profit = Gross Profit - Profit Operational - Profit Return (bonuses)
            $stats['net_profit'] = $stats['net_profit'] - $stats['total_operational'] - $stats['total_bonuses'];

            // Modal Stats (Overall Balance, not period-filtered for consistency)
            // Initial Capital = Net non-loan credits/debits
            $initialCredits = \App\Models\Capital::where('source', 'not like', 'Angsuran Pokok Pinjaman%')->sum('credit');
            $otherDebits = \App\Models\Capital::where('source', 'not like', 'Pencairan Pinjaman%')->sum('debit');
            $stats['total_modal_in'] = $initialCredits - $otherDebits;
            
            // Outstanding Loans = Disbursements - Repayments
            $loanDisbursements = \App\Models\Capital::where('source', 'like', 'Pencairan Pinjaman%')->sum('debit');
            $installmentReturns = \App\Models\Capital::where('source', 'like', 'Angsuran Pokok Pinjaman%')->sum('credit');
            
            $stats['total_modal_out'] = $loanDisbursements - $installmentReturns;
            if ($stats['total_modal_out'] < 0) $stats['total_modal_out'] = 0;
            
            // Modal Balance = Current Cash on Hand (Initial - Outstanding)
            $stats['modal_balance'] = $stats['total_modal_in'] - $stats['total_modal_out'];
            
            // Login Logs (for admin and pengelola only as requested)
            if ($user->role === 'admin' || $user->role === 'pengelola') {
                $loginLogs = LoginLog::latest()->take(500)->get();
            } else {
                $loginLogs = collect();
            }
            
        } else {
            $stats['my_savings'] = Saving::where('user_id', $user->id)
                ->selectRaw('SUM(CASE WHEN type != "withdrawal" THEN amount ELSE -amount END) as total')
                ->value('total') ?? 0;
            $stats['my_active_loan'] = Loan::where('user_id', $user->id)
                ->where('status', 'active')
                ->with('installments')
                ->first();
        }

        return view('dashboard', compact('user', 'stats', 'startDate', 'endDate', 'loginLogs'));
    }
}
