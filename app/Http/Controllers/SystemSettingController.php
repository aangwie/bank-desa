<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function smtp()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $settings = Setting::whereIn('key', [
            'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_encryption', 'smtp_from_address', 'smtp_from_name'
        ])->pluck('value', 'key');
        
        return view('admin.system.smtp', compact('settings'));
    }

    public function updateSmtp(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $validated = $request->validate([
            'smtp_host' => 'required|string',
            'smtp_port' => 'required|numeric',
            'smtp_username' => 'nullable|string',
            'smtp_password' => 'nullable|string',
            'smtp_encryption' => 'nullable|string|in:tls,ssl,null',
            'smtp_from_address' => 'required|email',
            'smtp_from_name' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Konfigurasi SMTP berhasil disimpan.');
    }

    public function whatsapp()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $settings = Setting::whereIn('key', [
            'wa_api_url', 'wa_api_key', 'wa_sender_number'
        ])->pluck('value', 'key');

        return view('admin.system.whatsapp', compact('settings'));
    }

    public function updateWhatsapp(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $validated = $request->validate([
            'wa_api_url' => 'required|url',
            'wa_api_key' => 'required|string',
            'wa_sender_number' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Konfigurasi WhatsApp berhasil disimpan.');
    }
    public function testEmail(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $request->validate(['test_email' => 'required|email']);
        
        $settings = Setting::whereIn('key', [
            'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_encryption', 'smtp_from_address', 'smtp_from_name'
        ])->pluck('value', 'key');

        if(empty($settings['smtp_host'])) {
            return back()->with('error', 'Konfigurasi SMTP belum lengkap.');
        }

        // Dynamically set config
        config([
            'mail.mailers.smtp.host' => $settings['smtp_host'],
            'mail.mailers.smtp.port' => $settings['smtp_port'],
            'mail.mailers.smtp.username' => $settings['smtp_username'],
            'mail.mailers.smtp.password' => $settings['smtp_password'],
            'mail.mailers.smtp.encryption' => $settings['smtp_encryption'],
            'mail.from.address' => $settings['smtp_from_address'],
            'mail.from.name' => $settings['smtp_from_name'],
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw('Ini adalah email percobaan dari Sistem LKD.', function ($message) use ($request) {
                $message->to($request->test_email)
                        ->subject('Test Email Config');
            });
            
            return back()->with('success', 'Email percobaan berhasil dikirim ke ' . $request->test_email);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    public function testWhatsapp(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $request->validate([
            'test_number' => 'required|string',
            'test_message' => 'required|string',
        ]);

        $settings = Setting::whereIn('key', [
            'wa_api_url', 'wa_api_key', 'wa_sender_number'
        ])->pluck('value', 'key');

        if(empty($settings['wa_api_url']) || empty($settings['wa_api_key'])) {
            return back()->with('error', 'Konfigurasi WhatsApp belum lengkap.');
        }

        try {
            // Updated payload based on user documentation
            $response = \Illuminate\Support\Facades\Http::post($settings['wa_api_url'], [
                'api_key' => $settings['wa_api_key'],
                'nomor_pengirim' => $settings['wa_sender_number'],
                'nomor_penerima' => $request->test_number,
                'pesan' => $request->test_message,
            ]);

            if ($response->successful()) {
                return back()->with('success', 'Pesan WhatsApp berhasil dikirim (Status: ' . $response->status() . '). Response: ' . $response->body());
            } else {
                return back()->with('error', 'Gagal mengirim pesan. Response: ' . $response->body());
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungi server WhatsApp: ' . $e->getMessage());
        }
    }
}
