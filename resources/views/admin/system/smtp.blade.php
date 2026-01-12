@extends('layouts.app')

@section('title', 'Konfigurasi SMTP')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Konfigurasi SMTP Email</h2>
        <p class="text-slate-400">Atur koneksi email untuk pengiriman notifikasi ke nasabah.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6 max-w-2xl">
        <form action="{{ route('admin.system.smtp.update') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Host -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-2">SMTP Host</label>
                    <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] ?? '' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="smtp.example.com">
                </div>

                <!-- Port -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Port</label>
                    <input type="number" name="smtp_port" value="{{ $settings['smtp_port'] ?? '587' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="587">
                </div>

                <!-- Encryption -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Encryption</label>
                    <select name="smtp_encryption"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors">
                        <option value="tls" {{ ($settings['smtp_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ ($settings['smtp_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="null" {{ ($settings['smtp_encryption'] ?? '') == 'null' ? 'selected' : '' }}>None</option>
                    </select>
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Username</label>
                    <input type="text" name="smtp_username" value="{{ $settings['smtp_username'] ?? '' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="user@example.com">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Password</label>
                    <input type="password" name="smtp_password" value="{{ $settings['smtp_password'] ?? '' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="********">
                </div>

                <!-- From Address -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">From Address</label>
                    <input type="email" name="smtp_from_address" value="{{ $settings['smtp_from_address'] ?? '' }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="noreply@example.com">
                </div>

                <!-- From Name -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">From Name</label>
                    <input type="text" name="smtp_from_name" value="{{ $settings['smtp_from_name'] ?? config('app.name') }}"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                        placeholder="LKD System">
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-700/50">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-blue-500/20">
                    Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>

    <!-- Test Email Section -->
    <div class="mt-8 bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6 max-w-2xl">
        <h3 class="text-xl font-bold text-white mb-4">Uji Koneksi Email</h3>
        <p class="text-slate-400 text-sm mb-4">Kirim email percobaan untuk memastikan konfigurasi SMTP sudah benar.</p>
        
        <form action="{{ route('admin.system.smtp.test') }}" method="POST" class="flex flex-col md:flex-row gap-4">
            @csrf
            <input type="email" name="test_email" required
                class="flex-1 bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors"
                placeholder="masukkan@email.tujuan">
            
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-indigo-500/20 whitespace-nowrap">
                Kirim Test Email
            </button>
        </form>
    </div>
@endsection
