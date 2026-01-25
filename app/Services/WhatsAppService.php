<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $gatewayUrl;

    public function __construct()
    {
        $this->gatewayUrl = Setting::where('key', 'wa_gateway_url')->value('value');
    }

    /**
     * Send a WhatsApp message to a phone number
     */
    public function sendMessage(string $number, string $message): bool
    {
        if (empty($this->gatewayUrl)) {
            Log::warning('WhatsApp Gateway URL not configured');
            return false;
        }

        try {
            $response = Http::timeout(10)->post($this->gatewayUrl . '/send', [
                'number' => $number,
                'message' => $message,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['success'] ?? false;
            }

            Log::warning('WhatsApp send failed', ['response' => $response->body()]);
            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp send error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Send notification to all admin and pengelola users
     */
    public function notifyAdmins(string $message): void
    {
        $admins = User::whereIn('role', ['admin', 'pengelola'])
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->get();

        foreach ($admins as $admin) {
            $this->sendMessage($admin->phone, $message);
        }
    }

    /**
     * Send notification to a specific user (customer)
     */
    public function notifyCustomer(User $user, string $message): bool
    {
        if (empty($user->phone)) {
            Log::info('User has no phone number', ['user_id' => $user->id]);
            return false;
        }

        return $this->sendMessage($user->phone, $message);
    }

    /**
     * Format currency amount
     */
    protected function formatCurrency($amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    // ========================================
    // LOAN NOTIFICATIONS
    // ========================================

    /**
     * Notify admins of new loan application
     */
    public function notifyLoanApplication(User $customer, $loanAmount, $duration): void
    {
        $message = "📋 *Pengajuan Pinjaman Baru*\n\n"
            . "Nama: {$customer->name}\n"
            . "Jumlah: " . $this->formatCurrency($loanAmount) . "\n"
            . "Tenor: {$duration} bulan\n\n"
            . "Silakan cek dashboard untuk menyetujui atau menolak.";

        $this->notifyAdmins($message);
    }

    /**
     * Notify customer that loan is approved
     */
    public function notifyLoanApproved(User $customer, $loanId, $amount): void
    {
        $message = "✅ *Pinjaman Disetujui*\n\n"
            . "Pengajuan pinjaman Anda sebesar " . $this->formatCurrency($amount) . " telah disetujui.\n\n"
            . "ID Pinjaman: #{$loanId}\n"
            . "Silakan tunggu proses pencairan.";

        $this->notifyCustomer($customer, $message);
    }

    /**
     * Notify customer that loan is disbursed
     */
    public function notifyLoanDisbursed(User $customer, $loanId, $amount): void
    {
        $message = "💰 *Pinjaman Dicairkan*\n\n"
            . "Pinjaman Anda sebesar " . $this->formatCurrency($amount) . " telah dicairkan.\n\n"
            . "ID Pinjaman: #{$loanId}\n"
            . "Silakan periksa rekening Anda.";

        $this->notifyCustomer($customer, $message);
    }

    /**
     * Notify customer that installment payment is confirmed
     */
    public function notifyInstallmentPaid(User $customer, $loanId, $installmentNumber, $amount): void
    {
        $message = "🧾 *Pembayaran Angsuran*\n\n"
            . "Pembayaran angsuran ke-{$installmentNumber} sebesar " . $this->formatCurrency($amount) . " telah dikonfirmasi.\n\n"
            . "ID Pinjaman: #{$loanId}\n"
            . "Terima kasih atas pembayaran Anda.";

        $this->notifyCustomer($customer, $message);
    }

    /**
     * Notify customer that loan is rejected
     */
    public function notifyLoanRejected(User $customer, $amount, $reason = null): void
    {
        $message = "❌ *Pinjaman Ditolak*\n\n"
            . "Mohon maaf, pengajuan pinjaman Anda sebesar " . $this->formatCurrency($amount) . " ditolak.";
        
        if ($reason) {
            $message .= "\n\nAlasan: {$reason}";
        }

        $this->notifyCustomer($customer, $message);
    }

    /**
     * Notify customer that installment payment is cancelled
     */
    public function notifyInstallmentCancelled(User $customer, $loanId, $installmentNumber, $amount): void
    {
        $message = "⚠️ *Pembatalan Pembayaran*\n\n"
            . "Pembayaran angsuran ke-{$installmentNumber} sebesar " . $this->formatCurrency($amount) . " untuk Pinjaman #{$loanId} telah dibatalkan oleh admin.\n\n"
            . "Silakan hubungi admin untuk informasi lebih lanjut.";

        $this->notifyCustomer($customer, $message);
    }

    // ========================================
    // WITHDRAWAL NOTIFICATIONS
    // ========================================

    /**
     * Notify admins of new withdrawal request
     */
    public function notifyWithdrawalRequest(User $customer, $amount, $loanId): void
    {
        $message = "💳 *Pengajuan Penarikan Tabungan*\n\n"
            . "Nama: {$customer->name}\n"
            . "Jumlah: " . $this->formatCurrency($amount) . "\n"
            . "Dari Pinjaman: #{$loanId}\n\n"
            . "Silakan cek dashboard untuk menyetujui atau menolak.";

        $this->notifyAdmins($message);
    }

    /**
     * Notify customer that withdrawal is approved
     */
    public function notifyWithdrawalApproved(User $customer, $amount): void
    {
        $message = "✅ *Penarikan Disetujui*\n\n"
            . "Pengajuan penarikan tabungan Anda sebesar " . $this->formatCurrency($amount) . " telah disetujui.\n\n"
            . "Silakan ambil dana di kantor kami.";

        $this->notifyCustomer($customer, $message);
    }

    /**
     * Notify customer that withdrawal is rejected
     */
    public function notifyWithdrawalRejected(User $customer, $amount, $reason = null): void
    {
        $message = "❌ *Penarikan Ditolak*\n\n"
            . "Pengajuan penarikan tabungan Anda sebesar " . $this->formatCurrency($amount) . " ditolak.";
        
        if ($reason) {
            $message .= "\n\nAlasan: {$reason}";
        }

        $this->notifyCustomer($customer, $message);
    }

    /**
     * Notify customer that approved withdrawal is cancelled (revoked)
     */
    public function notifyWithdrawalCancelled(User $customer, $amount): void
    {
        $message = "⚠️ *Pencairan Dibatalkan*\n\n"
            . "Persetujuan pencairan tabungan Anda sebesar " . $this->formatCurrency($amount) . " telah dibatalkan oleh admin.\n\n"
            . "Saldo telah dikembalikan ke tabungan Anda.";

        $this->notifyCustomer($customer, $message);
    }
}
