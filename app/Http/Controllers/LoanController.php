<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\User;
use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Services\WhatsAppService;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Loan::with(['user', 'installments']);

        if ($user->role === 'nasabah') {
            $query->where('user_id', $user->id);
        }

        $loans = $query->orderBy('created_at', 'desc')->paginate(10);
        $users = User::where('role', 'nasabah')->where('is_approved', true)->orderBy('name')->get();
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        $loanSchemes = \App\Models\LoanScheme::orderBy('duration', 'asc')->get();

        $hasActiveLoan = Loan::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->exists();

        // Calculate Total Piutang (total remaining unpaid installments for active loans)
        $totalPiutang = 0;
        if (in_array($user->role, ['admin', 'pengelola', 'pengawas'])) {
            $totalPiutang = LoanInstallment::whereHas('loan', function($q) {
                $q->where('status', 'active');
            })->where('status', 'unpaid')->sum('total_amount');
        }

        return view('loans.index', compact('loans', 'users', 'settings', 'loanSchemes', 'hasActiveLoan', 'totalPiutang'));
    }

    public function store(Request $request)
    {
        $authUser = auth()->user();

        if ($authUser->role === 'pengawas') {
            return back()->with('error', 'Akses ditolak. Pengawas hanya memiliki hak akses lihat.');
        }

        $isStaff = in_array($authUser->role, ['admin', 'pengelola']);

        $rules = [
            'amount' => 'required|numeric|min:100000',
            'duration' => 'required|integer|min:1|max:60',
        ];
        if ($isStaff) {
            $rules['user_id'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules);

        // Admin/pengelola dapat mengajukan atas nama nasabah yang dipilih
        $targetUserId = $isStaff ? $validated['user_id'] : $authUser->id;
        $targetUser = User::find($targetUserId);

        if (!$targetUser || $targetUser->role !== 'nasabah' || !$targetUser->is_approved) {
            return back()->with('error', 'Nasabah yang dipilih tidak valid.');
        }

        // Check if the target user has any unfinished loan
        $existingLoan = Loan::where('user_id', $targetUserId)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->exists();

        if ($existingLoan) {
            $message = $isStaff
                ? 'Nasabah ' . $targetUser->name . ' masih memiliki pinjaman yang belum lunas atau sedang menunggu persetujuan.'
                : 'Anda masih memiliki pinjaman yang belum lunas (Atau sedang menunggu persetujuan). Silakan lunasi terlebih dahulu.';

            return back()->with('error', $message);
        }

        $validated['user_id'] = $targetUserId;
        $validated['status'] = 'pending';
        
        // Resolve rates from schemes or fallback to global settings
        $scheme = \App\Models\LoanScheme::where('duration', $validated['duration'])->first();
        if ($scheme) {
            $validated['interest_rate'] = $scheme->interest_rate;
            $validated['savings_rate'] = $scheme->savings_rate;
        } else {
            $settings = \App\Models\Setting::all()->pluck('value', 'key');
            $validated['interest_rate'] = $settings['interest_rate'] ?? 2.00;
            $validated['savings_rate'] = $settings['savings_rate'] ?? 1.00;
        }

        $loan = Loan::create($validated);

        // WhatsApp Notification to Admin
        app(WhatsAppService::class)->notifyLoanApplication($targetUser, $loan->amount, $loan->duration);

        return redirect()->route('loans.index')->with('success', 'Pengajuan pinjaman berhasil dikirim.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'installments']);
        return view('loans.show', compact('loan'));
    }

    public function approve(Request $request, Loan $loan)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        $validated = $request->validate([
            'interest_rate' => 'required|numeric|min:0',
            'savings_rate' => 'required|numeric|min:0',
        ]);

        // Check if sufficient capital exists
        $totalCapital = \App\Models\Capital::sum('amount');
        if ($totalCapital < $loan->amount) {
            return back()->with('error', 'Modal tidak mencukupi untuk menyetujui pinjaman ini. Total Modal: Rp ' . number_format($totalCapital, 0, ',', '.'));
        }

        $loan->update([
            'status' => 'approved',
            'approved_at' => now(),
            'interest_rate' => $validated['interest_rate'],
            'savings_rate' => $validated['savings_rate'],
        ]);

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyLoanApproved($loan->user, $loan->id, $loan->amount);

        return back()->with('success', 'Pinjaman telah disetujui. Suku bunga dan simpanan wajib telah ditetapkan.');
    }

    public function reject(Request $request, Loan $loan)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus pending yang dapat ditolak.');
        }

        $loan->update([
            'status' => 'rejected'
        ]);

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyLoanRejected($loan->user, $loan->amount, $request->input('reason'));

        return back()->with('success', 'Pengajuan pinjaman telah ditolak.');
    }

    public function disburse(Request $request, Loan $loan)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($loan->status !== 'approved') {
            return back()->with('error', 'Hanya pinjaman yang telah disetujui yang dapat dicairkan.');
        }

        $validated = $request->validate([
            'start_date' => 'required|date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);

        $loan->update([
            'status' => 'active',
            'disbursed_at' => $startDate,
        ]);

        // Generate installments with rounding correction
        $details = $loan->calculateMonthly();
        $principalPerInstallment = $details['principal'];
        $totalPrincipalAllocated = 0;
        
        for ($i = 1; $i <= $loan->duration; $i++) {
            // For the last installment, use the remaining principal to avoid rounding errors
            if ($i === $loan->duration) {
                $actualPrincipal = $loan->amount - $totalPrincipalAllocated;
            } else {
                $actualPrincipal = $principalPerInstallment;
                $totalPrincipalAllocated += $actualPrincipal;
            }
            
            LoanInstallment::create([
                'loan_id' => $loan->id,
                'installment_number' => $i,
                'amount_principal' => $actualPrincipal,
                'amount_interest' => $details['interest'],
                'amount_savings' => $details['savings'],
                'total_amount' => $actualPrincipal + $details['interest'] + $details['savings'],
                'due_date' => $startDate->copy()->addMonths($i),
                'status' => 'unpaid',
            ]);
        }

        // Deduct from Capital
        \App\Models\Capital::create([
            'amount' => -$loan->amount,
            'credit' => 0,
            'debit' => $loan->amount,
            'source' => 'Pencairan Pinjaman #' . $loan->id,
            'date' => $startDate,
            'description' => 'Pencairan pinjaman untuk ' . $loan->user->name,
        ]);

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyLoanDisbursed($loan->user, $loan->id, $loan->amount);

        return back()->with('success', 'Pinjaman telah dicairkan dan jadwal angsuran telah dibuat.');
    }

    public function cancelDisbursement(Loan $loan)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($loan->status !== 'active') {
            return back()->with('error', 'Hanya pinjaman aktif yang dapat dibatalkan generate-nya.');
        }

        if ($loan->installments()->where('status', 'paid')->exists()) {
            return back()->with('error', 'Generate pinjaman tidak dapat dibatalkan karena sudah ada angsuran yang dibayar.');
        }

        // Hapus jadwal angsuran yang sudah dibuat
        $loan->installments()->delete();

        // Hapus pencatatan modal pada pencairan pinjaman
        \App\Models\Capital::where('source', 'Pencairan Pinjaman #' . $loan->id)->delete();

        // Kembalikan status ke disetujui
        $loan->update([
            'status' => 'approved',
            'disbursed_at' => null,
        ]);

        return back()->with('success', 'Generate pinjaman berhasil dibatalkan. Pinjaman kembali berstatus disetujui.');
    }

    public function cancelApproval(Loan $loan)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($loan->status !== 'approved') {
            return back()->with('error', 'Hanya pinjaman berstatus disetujui yang dapat dibatalkan persetujuannya.');
        }

        if ($loan->installments()->exists()) {
            return back()->with('error', 'Persetujuan tidak dapat dibatalkan karena jadwal angsuran sudah dibuat.');
        }

        // Hapus persetujuan dan kembalikan ke pengajuan
        $loan->update([
            'status' => 'pending',
            'approved_at' => null,
            'disbursed_at' => null,
        ]);

        return back()->with('success', 'Persetujuan pinjaman berhasil dihapus. Pinjaman kembali menunggu persetujuan.');
    }

    public function payInstallment(Request $request, LoanInstallment $installment)
    {
        if (auth()->user()->role === 'pengawas') {
            return back()->with('error', 'Akses ditolak. Pengawas hanya memiliki hak akses lihat.');
        }
        if ($installment->status === 'paid') {
            return back()->with('error', 'Angsuran ini sudah dibayar.');
        }

        $minAmount = (int)$installment->total_amount;
        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:' . $minAmount,
            'payment_date' => 'required|date',
        ], [
            'amount_paid.min' => 'Jumlah bayar minimal adalah Rp ' . number_format($minAmount, 0, ',', '.'),
        ]);

        $amountPaid = $validated['amount_paid'];
        $paymentDate = Carbon::parse($validated['payment_date']);
        $excess = $amountPaid - $installment->total_amount;

        $installment->update([
            'status' => 'paid',
            'paid_at' => $paymentDate,
        ]);

        // Move mandatory savings part to Savings table
        Saving::create([
            'user_id' => $installment->loan->user_id,
            'loan_id' => $installment->loan_id,
            'amount' => $installment->amount_savings,
            'type' => 'mandatory',
            'description' => "Simpanan wajib dari Pinjaman #" . $installment->loan_id . " Angsuran #" . $installment->installment_number,
        ]);

        // Record excess as voluntary savings
        if ($excess > 0) {
            Saving::create([
                'user_id' => $installment->loan->user_id,
                'loan_id' => $installment->loan_id,
                'amount' => $excess,
                'type' => 'voluntary',
                'description' => "Kelebihan bayar Angsuran #{$installment->installment_number} (Pinjaman #{$installment->loan_id})",
            ]);
        }

        // Add Principal to Capital
        \App\Models\Capital::create([
            'amount' => $installment->amount_principal,
            'credit' => $installment->amount_principal,
            'debit' => 0,
            'source' => 'Angsuran Pokok Pinjaman #' . $installment->loan_id,
            'date' => $paymentDate,
            'description' => "Pembayaran angsuran #{$installment->installment_number} (Pinjaman #{$installment->loan_id}) from " . $installment->loan->user->name,
        ]);

        // Add Interest to Profit
        \App\Models\Profit::create([
            'amount' => $installment->amount_interest,
            'source' => 'Bunga Angsuran Pinjaman #' . $installment->loan_id,
            'date' => $paymentDate,
            'description' => "Pembayaran angsuran #{$installment->installment_number} (Pinjaman #{$installment->loan_id}) from " . $installment->loan->user->name,
        ]);

        // Check if all installments are paid
        $loan = $installment->loan;
        if ($loan->installments()->where('status', 'unpaid')->count() === 0) {
            $loan->update(['status' => 'paid']);

            // Bonus: Credit final interest to voluntary savings
            Saving::create([
                'user_id' => $loan->user_id,
                'loan_id' => $loan->id,
                'amount' => $installment->amount_interest,
                'type' => 'voluntary',
                'description' => "Bonus pelunasan: Pengembalian bunga angsuran terakhir (Pinjaman #{$loan->id})",
            ]);
        }

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyInstallmentPaid($installment->loan->user, $installment->loan_id, $installment->installment_number, $installment->total_amount);

        $message = 'Angsuran berhasil dibayar.';
        if ($excess > 0) {
            $message .= ' Kelebihan Rp ' . number_format($excess, 0, ',', '.') . ' dikreditkan ke tabungan sukarela.';
        }

        return back()->with('success', $message);
    }

    public function cancelInstallmentPayment(LoanInstallment $installment)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($installment->status === 'unpaid') {
            return back()->with('error', 'Angsuran memang belum dibayar.');
        }

        // Delete the corresponding saving record
        Saving::where('loan_id', $installment->loan_id)
            ->where('user_id', $installment->loan->user_id)
            ->where('amount', $installment->amount_savings)
            ->where('type', 'mandatory')
            ->where('description', 'like', "%Angsuran #{$installment->installment_number}%")
            ->delete();

        // Delete rebate bonus if exists
        Saving::where('loan_id', $installment->loan_id)
            ->where('user_id', $installment->loan->user_id)
            ->where('amount', $installment->amount_interest)
            ->where('type', 'voluntary')
            ->where('description', 'like', "%Bonus pelunasan%")
            ->delete();

        // Delete excess payment if exists
        Saving::where('loan_id', $installment->loan_id)
            ->where('user_id', $installment->loan->user_id)
            ->where('type', 'voluntary')
            ->where('description', 'like', "%Kelebihan bayar Angsuran #{$installment->installment_number}%")
            ->delete();

        // Delete mitigation withdrawal if exists
        Saving::where('loan_id', $installment->loan_id)
            ->where('user_id', $installment->loan->user_id)
            ->where('type', 'withdrawal')
            ->where('description', 'like', "%Mitigasi risiko%Angsuran #{$installment->installment_number}%")
            ->delete();

        // Delete Capital entry (Principal)
        \App\Models\Capital::where('source', 'Angsuran Pokok Pinjaman #' . $installment->loan_id)
            ->where('description', 'like', "%Pembayaran angsuran #{$installment->installment_number}%")
            ->delete();

        // Delete Profit entry (Interest)
        \App\Models\Profit::where('source', 'Bunga Angsuran Pinjaman #' . $installment->loan_id)
            ->where('description', 'like', "%Pembayaran angsuran #{$installment->installment_number}%")
            ->delete();

        // Mark installment as unpaid
        $installment->update([
            'status' => 'unpaid',
            'paid_at' => null,
        ]);

        // If the loan was marked as paid, set it back to active
        $loan = $installment->loan;
        if ($loan->status === 'paid') {
            $loan->update(['status' => 'active']);
        }

        // WhatsApp Notification to Customer
        app(WhatsAppService::class)->notifyInstallmentCancelled($installment->loan->user, $installment->loan_id, $installment->installment_number, $installment->total_amount);

        return back()->with('success', 'Pembayaran angsuran berhasil dibatalkan.');
    }

    public function destroy(Loan $loan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($loan->status === 'active') {
            return back()->with('error', 'Cannot delete active loans.');
        }

        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Pengajuan pinjaman berhasil dihapus.');
    }

    public function mitigate(LoanInstallment $installment)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($installment->status === 'paid') {
            return back()->with('error', 'Angsuran sudah lunas.');
        }

        $user = $installment->loan->user;
        // Sum all savings for this user (mandatory and voluntary)
        $totalSavings = Saving::where('user_id', $user->id)->whereIn('type', ['mandatory', 'voluntary', 'mitigation'])->sum('amount');
        $totalWithdrawals = Saving::where('user_id', $user->id)->where('type', 'withdrawal')->sum('amount');
        $balance = $totalSavings - $totalWithdrawals;

        if ($balance < $installment->total_amount) {
            return back()->with('error', 'Saldo tabungan anggota tidak mencukupi untuk mitigasi (Saldo: Rp ' . number_format($balance, 0, ',', '.') . ').');
        }

        // Record the mitigation (withdrawal from savings)
        Saving::create([
            'user_id' => $user->id,
            'loan_id' => $installment->loan_id,
            'amount' => $installment->total_amount,
            'type' => 'withdrawal',
            'description' => "Mitigasi risiko: Pembayaran angsuran #{$installment->installment_number} via potong tabungan.",
        ]);

        // Mark installment as paid
        $installment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // Since it's mitigation, we don't 'move' mandatory savings as it's already a withdrawal from existing balance
        // Just check if loan is finished
        $loan = $installment->loan;
        if ($loan->installments()->where('status', 'unpaid')->count() === 0) {
            $loan->update(['status' => 'paid']);

            // Bonus: Credit final interest to voluntary savings
            Saving::create([
                'user_id' => $loan->user_id,
                'loan_id' => $loan->id,
                'amount' => $installment->amount_interest,
                'type' => 'voluntary',
                'description' => "Bonus pelunasan: Pengembalian bunga angsuran terakhir (Pinjaman #{$loan->id})",
            ]);
        }

        return back()->with('success', 'Mitigasi berhasil. Angsuran dibayar menggunakan saldo tabungan.');
    }

    public function withdrawMandatory(Loan $loan)
    {
        $user = auth()->user();
        if ($loan->user_id !== $user->id && !in_array($user->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        if ($loan->status !== 'paid') {
            return back()->with('error', 'Tabungan wajib hanya dapat diambil setelah pinjaman lunas.');
        }

        $totalMandatory = Saving::where('loan_id', $loan->id)->where('type', 'mandatory')->sum('amount');
        $withdrawn = Saving::where('loan_id', $loan->id)->where('type', 'withdrawal')->where('description', 'like', '%Pelunasan%')->sum('amount');
        $claimable = $totalMandatory - $withdrawn;

        if ($claimable <= 0) {
            return back()->with('error', 'Tidak ada saldo tabungan wajib yang tersedia untuk diambil.');
        }

        Saving::create([
            'user_id' => $loan->user_id,
            'loan_id' => $loan->id,
            'amount' => $claimable,
            'type' => 'withdrawal',
            'description' => "Penarikan tabungan wajib setelah pelunasan Pinjaman #{$loan->id}.",
        ]);

        return back()->with('success', 'Tabungan wajib berhasil ditarik ke saldo utama.');
    }

    public function cancel(Loan $loan)
    {
        $user = auth()->user();
        
        // Only the loan owner (nasabah) can cancel their own loan
        if ($loan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan pinjaman ini.');
        }

        // Only pending loans can be cancelled
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu persetujuan yang dapat dibatalkan.');
        }

        $loan->delete();
        
        return redirect()->route('loans.index')->with('success', 'Pengajuan pinjaman berhasil dibatalkan.');
    }

    public function exportActiveLoans()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }

        $loans = Loan::with(['user', 'installments'])
            ->where('status', 'active')
            ->get();

        // Create new Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Piutang Nasabah');

        // Header row
        $headers = ['NIK', 'Nama Nasabah', 'Total Pinjaman', 'Sudah Dibayar', 'Durasi (Bulan)', 'Sisa Piutang'];
        $sheet->fromArray($headers, null, 'A1');

        // Style header row
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFE0E0E0']
            ],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A1:F1')->applyFromArray($headerStyle);

        // Data rows
        $row = 2;
        foreach ($loans as $loan) {
            $totalPaid = $loan->installments->where('status', 'paid')->sum('total_amount');
            $remaining = $loan->installments->where('status', 'unpaid')->sum('total_amount');
            
            $sheet->setCellValue('A' . $row, $loan->user->nik ?? '-');
            $sheet->setCellValue('B' . $row, $loan->user->name);
            $sheet->setCellValue('C' . $row, $loan->amount);
            $sheet->setCellValue('D' . $row, $totalPaid);
            $sheet->setCellValue('E' . $row, $loan->duration);
            $sheet->setCellValue('F' . $row, $remaining);
            $row++;
        }

        // Apply borders to all data cells
        $lastRow = $row - 1;
        if ($lastRow >= 1) {
            $borderStyle = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000']
                    ]
                ]
            ];
            $sheet->getStyle('A1:F' . $lastRow)->applyFromArray($borderStyle);
        }

        // Auto-size columns
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Format currency columns
        $sheet->getStyle('C2:D' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('F2:F' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');

        // Generate file
        $filename = 'piutang_aktif_' . date('Y-m-d') . '.xlsx';
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
