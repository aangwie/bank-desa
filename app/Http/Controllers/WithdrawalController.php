<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Saving;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\WhatsAppService;

class WithdrawalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role !== 'nasabah') {
            return redirect()->route('dashboard')->with('error', 'Hanya nasabah yang dapat mengakses menu ini.');
        }

        // Fetch loans with their mandatory savings and withdrawal status
        $loans = Loan::where('user_id', $user->id)
            ->with(['installments'])
            ->get()
            ->map(function ($loan) {
                // Total Mandatory Savings
                $totalMandatory = Saving::where('loan_id', $loan->id)
                    ->where('type', 'mandatory')
                    ->sum('amount');

                // Total Bonus (Rebate)
                $totalBonus = Saving::where('loan_id', $loan->id)
                    ->where('type', 'voluntary')
                    ->where('description', 'like', '%Bonus pelunasan%')
                    ->sum('amount');

                // Total Voluntary (Overpayments)
                $totalVoluntary = Saving::where('loan_id', $loan->id)
                    ->where('type', 'voluntary')
                    ->where('description', 'not like', '%Bonus pelunasan%')
                    ->sum('amount');

                // Total already withdrawn
                $withdrawn = Saving::where('loan_id', $loan->id)
                    ->where('type', 'withdrawal')
                    ->sum('amount');

                // Check for pending requests
                $pendingRequest = WithdrawalRequest::where('loan_id', $loan->id)
                    ->where('status', 'pending')
                    ->first();

                $loan->claimable_amount = ($totalMandatory + $totalBonus + $totalVoluntary) - $withdrawn;
                $loan->pending_request = $pendingRequest;
                $loan->is_withdrawn = $loan->claimable_amount <= 0 && ($totalMandatory + $totalBonus + $totalVoluntary) > 0;
                
                return $loan;
            });

        // Summary Statistics
        $summary = [
            'total_mandatory' => Saving::where('user_id', $user->id)->where('type', 'mandatory')->sum('amount'),
            'total_bonus' => Saving::where('user_id', $user->id)->where('type', 'voluntary')->where('description', 'like', '%Bonus pelunasan%')->sum('amount'),
            'total_voluntary' => Saving::where('user_id', $user->id)->where('type', 'voluntary')->where('description', 'not like', '%Bonus pelunasan%')->sum('amount'),
            'total_withdrawn' => Saving::where('user_id', $user->id)->where('type', 'withdrawal')->sum('amount'),
        ];
        $summary['total_all'] = ($summary['total_mandatory'] + $summary['total_bonus'] + $summary['total_voluntary']) - $summary['total_withdrawn'];

        $history = WithdrawalRequest::with(['loan'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['approved', 'rejected', 'cancelled'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('withdrawals.index', compact('loans', 'history', 'summary'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount' => 'required|numeric|min:1',
        ]);

        $loanId = $validated['loan_id'];
        $requestedAmount = $validated['amount'];
        $loan = Loan::where('id', $loanId)->where('user_id', $user->id)->firstOrFail();

        if ($loan->status !== 'paid') {
            return back()->with('error', 'Tabungan hanya dapat dicairkan setelah pinjaman lunas.');
        }

        // Check if there is already a pending request
        $existingPending = WithdrawalRequest::where('loan_id', $loan->id)->where('status', 'pending')->first();
        if ($existingPending) {
            return back()->with('error', 'Anda sudah memiliki pengajuan pencairan yang sedang diproses.');
        }

        $totalMandatory = Saving::where('loan_id', $loan->id)->where('type', 'mandatory')->sum('amount');
        $totalBonus = Saving::where('loan_id', $loan->id)
            ->where('type', 'voluntary')
            ->where('description', 'like', '%Bonus pelunasan%')
            ->sum('amount');
        $totalVoluntary = Saving::where('loan_id', $loan->id)
            ->where('type', 'voluntary')
            ->where('description', 'not like', '%Bonus pelunasan%')
            ->sum('amount');

        $withdrawn = Saving::where('loan_id', $loan->id)
            ->where('type', 'withdrawal')
            ->sum('amount');
            
        $claimable = ($totalMandatory + $totalBonus + $totalVoluntary) - $withdrawn;

        if ($requestedAmount > $claimable) {
            return back()->with('error', 'Jumlah yang diajukan melebihi saldo tabungan & bonus yang tersedia (Maks: Rp ' . number_format($claimable, 0, ',', '.') . ').');
        }

        $withdrawal = WithdrawalRequest::create([
            'user_id' => $user->id,
            'loan_id' => $loan->id,
            'amount' => $requestedAmount,
            'status' => 'pending',
        ]);

        // WhatsApp Notification to Admin
        app(WhatsAppService::class)->notifyWithdrawalRequest($user, $requestedAmount, $loan->id);

        return back()->with('success', 'Pengajuan pencairan tabungan & bonus berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function cancel(WithdrawalRequest $withdrawalRequest)
    {
        if ($withdrawalRequest->user_id !== Auth::id()) {
            abort(403);
        }

        if ($withdrawalRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan yang berstatus pending yang dapat dibatalkan.');
        }

        $withdrawalRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Pengajuan pencairan telah dibatalkan.');
    }
}
