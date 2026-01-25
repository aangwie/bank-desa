<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\WhatsAppService;

class AdminWithdrawalController extends Controller
{
    public function index()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }

        $requests = WithdrawalRequest::with(['user', 'loan'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $history = WithdrawalRequest::with(['user', 'loan'])
            ->whereIn('status', ['approved', 'rejected', 'cancelled'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.withdrawals.index', compact('requests', 'history'));
    }

    public function approve(Request $request, WithdrawalRequest $withdrawalRequest)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($withdrawalRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus pending yang dapat disetujui.');
        }

        $validated = $request->validate([
            'amount_approved' => 'required|numeric|min:1|max:' . $withdrawalRequest->amount,
            'admin_note' => 'nullable|string',
        ], [
            'amount_approved.max' => 'Nominal yang disetujui tidak boleh melebihi nominal yang diajukan (Maks: Rp ' . number_format($withdrawalRequest->amount, 0, ',', '.') . ').',
        ]);

        $approvedAmount = $validated['amount_approved'];

        // Record the actual saving withdrawal
        Saving::create([
            'user_id' => $withdrawalRequest->user_id,
            'loan_id' => $withdrawalRequest->loan_id,
            'amount' => $approvedAmount,
            'type' => 'withdrawal',
            'description' => "Penarikan tabungan wajib & bonus pelunasan setelah pelunasan Pinjaman #{$withdrawalRequest->loan_id}.",
        ]);

        $withdrawalRequest->update([
            'status' => 'approved',
            'amount_approved' => $approvedAmount,
            'admin_note' => $validated['admin_note'],
        ]);

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyWithdrawalApproved($withdrawalRequest->user, $approvedAmount);

        return back()->with('success', 'Pengajuan pencarian telah disetujui.');
    }

    public function reject(Request $request, WithdrawalRequest $withdrawalRequest)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($withdrawalRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus pending yang dapat ditolak.');
        }

        $withdrawalRequest->update([
            'status' => 'rejected',
            'admin_note' => $request->input('admin_note'),
        ]);

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyWithdrawalRejected($withdrawalRequest->user, $withdrawalRequest->amount, $request->input('admin_note'));

        return back()->with('success', 'Pengajuan pencarian telah ditolak.');
    }


    public function revoke(WithdrawalRequest $withdrawalRequest)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($withdrawalRequest->status !== 'approved') {
            return back()->with('error', 'Hanya pengajuan yang telah disetujui yang dapat dibatalkan.');
        }

        // Delete the matching saving record
        Saving::where('loan_id', $withdrawalRequest->loan_id)
            ->where('user_id', $withdrawalRequest->user_id)
            ->where('amount', $withdrawalRequest->amount_approved)
            ->where('type', 'withdrawal')
            ->where('description', 'like', "%Penarikan tabungan wajib & bonus pelunasan%")
            ->delete();

        $withdrawalRequest->update([
            'status' => 'cancelled',
            'admin_note' => $withdrawalRequest->admin_note . "\n[Dibatalkan oleh Admin pada " . now()->format('d/m/Y H:i') . "]",
        ]);

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyWithdrawalCancelled($withdrawalRequest->user, $withdrawalRequest->amount_approved);

        return back()->with('success', 'Persetujuan pencairan telah dibatalkan dan saldo dikembalikan ke tabungan.');
    }
}
