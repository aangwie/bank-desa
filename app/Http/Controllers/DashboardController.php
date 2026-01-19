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
            
            // Financial Stats based on period (Pull from Profit model for consistency)
            $stats['total_interest'] = \App\Models\Profit::whereBetween('date', [$startDate, $endDate])
                ->where('amount', '>', 0)
                ->sum('amount');

            $stats['total_operational'] = \App\Models\OperationalExpense::whereBetween('date', [$startDate, $endDate])
                ->sum('amount');

            $stats['net_profit'] = \App\Models\Profit::whereBetween('date', [$startDate, $endDate])
                ->sum('amount');
            
            $stats['total_bonuses'] = \App\Models\Saving::whereBetween('created_at', [$startDate, $endDate])
                ->where('description', 'like', 'Bonus pelunasan%')
                ->sum('amount');
            
            $stats['net_profit'] -= $stats['total_bonuses'];

            // Modal Stats based on period
            $stats['total_modal_in'] = \App\Models\Capital::whereBetween('date', [$startDate, $endDate])
                ->sum('credit');
            $stats['total_modal_out'] = \App\Models\Capital::whereBetween('date', [$startDate, $endDate])
                ->sum('debit');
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
