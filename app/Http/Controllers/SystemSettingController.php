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
            'wa_gateway_url', 'wa_gateway_env'
        ])->pluck('value', 'key');

        return view('admin.system.whatsapp', compact('settings'));
    }

    public function updateWhatsapp(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $validated = $request->validate([
            'wa_gateway_url' => 'required|url',
            'wa_gateway_env' => 'required|in:localhost,production',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Konfigurasi WhatsApp Gateway berhasil disimpan.');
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

    public function whatsappStatus()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $gatewayUrl = Setting::where('key', 'wa_gateway_url')->value('value');

        if (empty($gatewayUrl)) {
            return response()->json([
                'server_online' => false,
                'status' => 'not_configured',
                'number' => null,
                'message' => 'Gateway URL belum dikonfigurasi'
            ]);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)->get($gatewayUrl . '/status');

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'server_online' => true,
                    'status' => $data['status'] ?? 'unknown',
                    'number' => $data['number'] ?? null,
                    'hasQR' => $data['hasQR'] ?? false
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'server_online' => false,
                'status' => 'offline',
                'number' => null,
                'message' => 'Server tidak dapat dihubungi'
            ]);
        }

        return response()->json([
            'server_online' => false,
            'status' => 'error',
            'number' => null
        ]);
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

        $gatewayUrl = Setting::where('key', 'wa_gateway_url')->value('value');

        if (empty($gatewayUrl)) {
            return back()->with('error', 'Konfigurasi WhatsApp Gateway belum lengkap.');
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(10)->post($gatewayUrl . '/send', [
                'number' => $request->test_number,
                'message' => $request->test_message,
            ]);

            $data = $response->json();

            if ($response->successful() && ($data['success'] ?? false)) {
                return back()->with('success', 'Pesan WhatsApp berhasil dikirim ke ' . ($data['to'] ?? $request->test_number));
            } else {
                return back()->with('error', 'Gagal mengirim pesan: ' . ($data['error'] ?? 'Unknown error'));
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungi server WhatsApp Gateway: ' . $e->getMessage());
        }
    }

    public function general()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        $settings = Setting::whereIn('key', [
            'app_name', 'app_logo', 'app_theme', 'office_address', 'office_mail', 'contact_support'
        ])->pluck('value', 'key');
        
        return view('admin.system.general', compact('settings'));
    }

    public function updateGeneral(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        $validated = $request->validate([
            'app_name' => 'required|string|max:50',
            'app_theme' => 'required|string|in:default,purple,tosca',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'office_address' => 'nullable|string',
            'office_mail' => 'nullable|email',
            'contact_support' => 'nullable|string',
        ]);

        if ($request->hasFile('app_logo')) {
            $image = $request->file('app_logo');
            $base64 = 'data:' . $image->getMimeType() . ';base64,' . base64_encode(file_get_contents($image));
            Setting::updateOrCreate(['key' => 'app_logo'], ['value' => $base64]);
        }

        foreach ($request->only(['app_name', 'app_theme', 'office_address', 'office_mail', 'contact_support']) as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        return back()->with('success', 'Pengaturan umum berhasil diperbarui.');
    }
}

