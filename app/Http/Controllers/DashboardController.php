<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Saving;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $stats = [];

        // Filter dates
        $startDate = $request->get('start_date') ? \Carbon\Carbon::parse($request->get('start_date'))->startOfDay() : now()->startOfYear();
        $endDate = $request->get('end_date') ? \Carbon\Carbon::parse($request->get('end_date'))->endOfDay() : now()->endOfYear();

        if ($user->role === 'admin' || $user->role === 'pengelola') {
            $stats['total_users'] = User::count();
            $stats['total_savings'] = Saving::selectRaw('SUM(CASE WHEN type != "withdrawal" THEN amount ELSE -amount END) as total')->value('total') ?? 0;
            $stats['active_loans'] = Loan::where('status', 'active')->count();
            $stats['pending_loans'] = Loan::where('status', 'pending')->count();
            
            // Financial Stats based on period
            $interestReceived = \App\Models\LoanInstallment::where('status', 'paid')
                ->whereBetween('paid_at', [$startDate, $endDate])
                ->sum('amount_interest');

            $interestReturned = Saving::where('type', 'voluntary')
                ->where('description', 'like', 'Bonus pelunasan%')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount');

            $stats['total_interest'] = $interestReceived - $interestReturned;

            $stats['total_operational'] = \App\Models\OperationalExpense::whereBetween('date', [$startDate, $endDate])
                ->sum('amount');

            $stats['net_profit'] = $stats['total_interest'] - $stats['total_operational'];

            // Modal Stats based on period
            $stats['total_modal_in'] = \App\Models\Capital::where('type', 'in')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount');
            $stats['total_modal_out'] = \App\Models\Capital::where('type', 'out')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount');
            $stats['modal_balance'] = $stats['total_modal_in'] - $stats['total_modal_out'];
            
        } else {
            $stats['my_savings'] = Saving::where('user_id', $user->id)
                ->selectRaw('SUM(CASE WHEN type != "withdrawal" THEN amount ELSE -amount END) as total')
                ->value('total') ?? 0;
            $stats['my_active_loan'] = Loan::where('user_id', $user->id)
                ->where('status', 'active')
                ->with('installments')
                ->first();
        }

        return view('dashboard', compact('user', 'stats', 'startDate', 'endDate'));
    }
}
