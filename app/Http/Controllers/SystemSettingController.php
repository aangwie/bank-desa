<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function smtp()
    {
        $settings = Setting::whereIn('key', [
            'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_encryption', 'smtp_from_address', 'smtp_from_name'
        ])->pluck('value', 'key');
        
        return view('admin.system.smtp', compact('settings'));
    }

    public function updateSmtp(Request $request)
    {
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
        $settings = Setting::whereIn('key', [
            'wa_api_url', 'wa_api_key', 'wa_sender_number'
        ])->pluck('value', 'key');

        return view('admin.system.whatsapp', compact('settings'));
    }

    public function updateWhatsapp(Request $request)
    {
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
}
