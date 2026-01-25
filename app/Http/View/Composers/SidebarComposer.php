<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\WithdrawalRequest;
use App\Models\User;
use App\Models\Loan;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SidebarComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        $user = Auth::user();

        if ($user && in_array($user->role, ['admin', 'pengelola'])) {
            $pendingWithdrawals = WithdrawalRequest::where('status', 'pending')->count();
            // Assuming 'is_approved' boolean is used for pending members (false = pending)
            // or if there is a 'status' column. Based on User.php in chat history, it has 'is_approved'.
            // Usually, 'is_approved' = 0 means pending approval.
            $pendingMembers = User::where('role', '!=', 'admin') // Exclude admin if self-registration allows it
                ->where('is_approved', false)
                ->count();
            // Count pending loan applications
            $pendingLoans = Loan::where('status', 'pending')->count();
            
            $view->with('pendingWithdrawals', $pendingWithdrawals);
            $view->with('pendingMembers', $pendingMembers);
            $view->with('pendingLoans', $pendingLoans);
        } else {
             $view->with('pendingLoans', 0);
        }

        $appName = Setting::where('key', 'app_name')->value('value') ?? 'LKD System';
        $view->with('appName', $appName);
    }
}
