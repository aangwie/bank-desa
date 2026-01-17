<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Saving::with('user');

        if ($user->role === 'nasabah') {
            $query->where('user_id', $user->id);
        } else {
            // Admin/Pengelola can filter by user
            if ($request->has('user_id') && $request->user_id) {
                $query->where('user_id', $request->user_id);
            }
        }

        $savings = $query->orderBy('created_at', 'desc')->paginate(15);
        $users = User::where('role', 'nasabah')->get();

        // Calculate totals
        $totalSavings = Saving::selectRaw('SUM(CASE WHEN type != "withdrawal" THEN amount ELSE -amount END) as total')
            ->when($user->role === 'nasabah', function($q) use ($user) {
                return $q->where('user_id', $user->id);
            })
            ->value('total') ?? 0;

        // Fetch withdrawal history
        if ($user->role === 'nasabah') {
            $withdrawalRequests = WithdrawalRequest::where('user_id', $user->id)
                ->orderBy('updated_at', 'desc')
                ->get();
        } else {
            $withdrawalRequests = WithdrawalRequest::with('user')
                ->orderBy('updated_at', 'desc')
                ->get();
        }

        return view('savings.index', compact('savings', 'users', 'totalSavings', 'withdrawalRequests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:mandatory,voluntary,withdrawal,mitigation',
            'description' => 'nullable|string',
        ]);

        // If it's a withdrawal, check balance first
        if ($validated['type'] === 'withdrawal') {
            $balance = Saving::where('user_id', $validated['user_id'])
                ->selectRaw('SUM(CASE WHEN type != "withdrawal" THEN amount ELSE -amount END) as total')
                ->value('total') ?? 0;

            if ($validated['amount'] > $balance) {
                return back()->with('error', 'Insufficient balance for withdrawal. Current balance: ' . number_format($balance, 0, ',', '.'));
            }
        }

        Saving::create($validated);

        return redirect()->route('savings.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function destroy(Saving $saving)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Hanya administrator yang dapat menghapus transaksi.');
        }

        $saving->delete();
        return redirect()->route('savings.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
