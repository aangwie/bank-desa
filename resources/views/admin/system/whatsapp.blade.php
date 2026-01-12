@extends('layouts.app')

@section('title', 'Konfigurasi WhatsApp API')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Konfigurasi WhatsApp API</h2>
        <p class="text-slate-400">Atur koneksi API WhatsApp untuk notifikasi via chat.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6 max-w-2xl">
        <form action="{{ route('admin.system.whatsapp.update') }}" method="POST">
            @csrf
            
            <div class="space-y-6 mb-6">
                <!-- API URL -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">API URL (Gateway)</label>
                    <input type="url" name="wa_api_url" value="{{ $settings['wa_api_url'] ?? '' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="https://api.whatsapp-gateway.com/send">
                    <p class="text-[10px] text-slate-500 mt-1">URL endpoint untuk mengirim pesan (POST method).</p>
                </div>

                <!-- API Key -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">API Key / Token</label>
                    <input type="text" name="wa_api_key" value="{{ $settings['wa_api_key'] ?? '' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="sk_...">
                </div>

                <!-- Sender Number -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Nomor Pengirim</label>
                    <input type="text" name="wa_sender_number" value="{{ $settings['wa_sender_number'] ?? '' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="628123456789">
                    <p class="text-[10px] text-slate-500 mt-1">Nomor WhatsApp yang digunakan server.</p>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-700/50">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-green-500/20">
                    Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>
    <!-- Test Message Section -->
    <div class="mt-8 bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6 max-w-2xl">
        <h3 class="text-xl font-bold text-white mb-4">Uji Kirim Pesan WhatsApp</h3>
        <p class="text-slate-400 text-sm mb-4">Kirim pesan percobaan untuk memastikan integrasi API berjalan lancar.</p>
        
        <form action="{{ route('admin.system.whatsapp.test') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Nomor Tujuan</label>
                    <input type="text" name="test_number" required
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="08123xxxxxx / 628123xxxxxx">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Pesan Percobaan</label>
                    <textarea name="test_message" rows="3" required
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors">Halo, ini pesan percobaan dari Sistem LKD.</textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-indigo-500/20 whitespace-nowrap">
                        Kirim Pesan
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
