<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use Illuminate\Http\Request;

class AdminSavingController extends Controller
{
    public function index(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $users = \App\Models\User::where('role', 'nasabah')
            ->where('is_approved', true)
            ->orderBy('name')
            ->get();
        $selectedUser = null;
        $savings = collect([]); // Default empty
        $totalMandatory = 0;
        $totalVoluntary = 0;
        $totalWithdrawn = 0;
        $totalNet = 0;

        if ($request->has('user_id') && $request->user_id) {
            $selectedUser = \App\Models\User::find($request->user_id);
            
            if ($selectedUser) {
                $query = Saving::where('user_id', $selectedUser->id)->with('user');

                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where('description', 'like', "%$search%");
                }

                if ($request->filled('type')) {
                    $query->where('type', $request->type);
                }

                $savings = $query->orderBy('created_at', 'desc')->paginate(10);

                // Calculate Totals for this user
                $totalMandatory = Saving::where('user_id', $selectedUser->id)->where('type', 'mandatory')->sum('amount');
                $totalVoluntary = Saving::where('user_id', $selectedUser->id)->where('type', 'voluntary')->sum('amount');
                $totalWithdrawn = Saving::where('user_id', $selectedUser->id)->where('type', 'withdrawal')->sum('amount');
                
                $totalNet = ($totalMandatory + $totalVoluntary) - $totalWithdrawn;
            }
        }

        return view('admin.management.savings.index', compact(
            'users',
            'selectedUser',
            'savings', 
            'totalMandatory', 
            'totalVoluntary', 
            'totalWithdrawn',
            'totalNet'
        ));
    }
}
