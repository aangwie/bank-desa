@extends('layouts.app')

@section('title', 'WhatsApp Gateway')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">WhatsApp Gateway</h2>
        <p class="text-slate-400">Konfigurasi dan kelola koneksi WhatsApp Gateway menggunakan Baileys.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" x-data="whatsappGateway()">
        <!-- Gateway Configuration -->
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Konfigurasi Server
            </h3>
            
            <form action="{{ route('admin.system.whatsapp.update') }}" method="POST">
                @csrf
                
                <div class="space-y-5">
                    <!-- Environment Selection -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-3">Pilih Environment Server</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="wa_gateway_env" value="localhost" 
                                    x-model="environment"
                                    {{ ($settings['wa_gateway_env'] ?? 'localhost') === 'localhost' ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div class="p-4 bg-slate-800 rounded-xl border-2 border-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-500/10 transition-all">
                                    <div class="font-semibold text-white flex items-center gap-2">
                                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        Localhost
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Untuk development</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="wa_gateway_env" value="production" 
                                    x-model="environment"
                                    {{ ($settings['wa_gateway_env'] ?? '') === 'production' ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div class="p-4 bg-slate-800 rounded-xl border-2 border-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-500/10 transition-all">
                                    <div class="font-semibold text-white flex items-center gap-2">
                                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                                        </svg>
                                        Shared Hosting
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Untuk production</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Gateway URL -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Gateway Server URL</label>
                        <input type="url" name="wa_gateway_url" 
                            x-model="gatewayUrl"
                            value="{{ $settings['wa_gateway_url'] ?? 'http://localhost:3989' }}"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 transition-colors"
                            :placeholder="environment === 'localhost' ? 'http://localhost:3989' : 'https://lkdgate.billnesia.com'">
                        
                        <div class="mt-2 space-y-2">
                            <p class="text-[10px] text-slate-500">
                                <span x-show="environment === 'localhost'">URL server Node.js di komputer lokal Anda (Gunakan Port 3989).</span>
                                <span x-show="environment === 'production'">URL subdomain yang terhubung ke Node.js di hosting Anda.</span>
                            </p>
                            
                            <div x-show="environment === 'production' && gatewayUrl.includes(':3989')" 
                                class="p-3 bg-red-500/10 border border-red-500/30 rounded-lg">
                                <p class="text-[10px] text-red-400 font-bold flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    PERINGATAN: Shared Hosting biasanya memblokir Port 3989.
                                </p>
                                <p class="text-[9px] text-slate-400 mt-1">
                                    Gunakan URL subdomain tanpa port (e.g. <b>https://lkdgate.billnesia.com</b>) dan jalankan Node.js melalui fitur <b>"Setup Node.js App"</b> di cPanel.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4 mt-4 border-t border-slate-700/50">
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-emerald-500/20">
                        Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </div>

        <!-- Connection Status -->
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                </svg>
                Status Koneksi
            </h3>

            <!-- Server Status -->
            <div class="mb-4 p-4 rounded-xl" :class="serverOnline ? 'bg-emerald-500/10 border border-emerald-500/30' : 'bg-red-500/10 border border-red-500/30'">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full animate-pulse" :class="serverOnline ? 'bg-emerald-500' : 'bg-red-500'"></div>
                        <div>
                            <p class="font-medium" :class="serverOnline ? 'text-emerald-400' : 'text-red-400'">
                                <span x-text="serverOnline ? 'Server Online' : 'Server Offline'"></span>
                            </p>
                            <p class="text-xs text-slate-500" x-show="!serverOnline">Node.js gateway tidak berjalan</p>
                        </div>
                    </div>
                    <button @click="checkStatus()" class="text-slate-400 hover:text-white transition-colors" title="Refresh">
                        <svg class="w-5 h-5" :class="{'animate-spin': checking}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- WhatsApp Connection Status -->
            <div class="mb-4 p-4 rounded-xl bg-slate-800/50 border border-slate-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" 
                            :class="waStatus === 'connected' ? 'bg-emerald-500/20' : 'bg-slate-700'">
                            <svg class="w-5 h-5" :class="waStatus === 'connected' ? 'text-emerald-500' : 'text-slate-500'" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium" :class="{
                                'text-emerald-400': waStatus === 'connected',
                                'text-yellow-400': waStatus === 'waiting_qr',
                                'text-slate-400': waStatus === 'disconnected' || waStatus === 'not_configured',
                                'text-red-400': waStatus === 'error' || waStatus === 'offline'
                            }">
                                <span x-text="statusText"></span>
                            </p>
                            <p class="text-xs text-slate-500" x-show="connectedNumber" x-text="'+' + connectedNumber"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Connect/Disconnect Button -->
            <div class="flex gap-3">
                <button 
                    x-show="waStatus !== 'connected' && serverOnline"
                    @click="connectDevice()"
                    :disabled="connecting"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-emerald-500/20 flex items-center justify-center gap-2">
                    <svg x-show="!connecting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                    <svg x-show="connecting" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span x-text="connecting ? 'Menghubungkan...' : 'Hubungkan WhatsApp'"></span>
                </button>
                <button 
                    x-show="waStatus === 'connected'"
                    @click="disconnectDevice()"
                    class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-red-500/20 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Putuskan Koneksi
                </button>
            </div>

            <!-- Info when server is offline -->
            <div x-show="!serverOnline" class="mt-4 p-4 bg-amber-500/10 border border-amber-500/30 rounded-xl">
                <p class="text-amber-400 text-sm font-medium mb-2">Server Node.js belum berjalan</p>
                <p class="text-slate-400 text-xs">Jalankan perintah berikut di terminal:</p>
                <code class="block mt-2 p-3 bg-slate-900 rounded-lg text-xs text-emerald-400 font-mono">
                    cd whatsapp-gateway && npm install && npm start
                </code>
            </div>
        </div>

        <!-- QR Code Section -->
        <div x-show="showQR" class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                Scan QR Code
            </h3>

            <div class="flex flex-col items-center">
                <div class="bg-white p-4 rounded-2xl mb-4">
                    <img :src="qrCode" alt="WhatsApp QR Code" class="w-64 h-64" x-show="qrCode">
                    <div x-show="!qrCode && waStatus === 'waiting_qr'" class="w-64 h-64 flex items-center justify-center">
                        <svg class="w-10 h-10 text-slate-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-400 text-sm text-center">
                    Buka WhatsApp di HP Anda → Menu → Perangkat Tertaut → Tautkan Perangkat
                </p>
            </div>
        </div>

        <!-- Test Message Section -->
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-6" :class="{'lg:col-span-2': !showQR}">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
                Uji Kirim Pesan WhatsApp
            </h3>
            
            <div x-show="waStatus !== 'connected'" class="mb-4 p-4 bg-amber-500/10 border border-amber-500/30 rounded-xl">
                <p class="text-amber-400 text-sm">WhatsApp belum terhubung. Hubungkan terlebih dahulu untuk mengirim pesan.</p>
            </div>
            
            <form action="{{ route('admin.system.whatsapp.test') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Nomor Tujuan</label>
                        <input type="text" name="test_number" required
                            :disabled="waStatus !== 'connected'"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            placeholder="08123xxxxxx / 628123xxxxxx">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Pesan Percobaan</label>
                        <textarea name="test_message" rows="3" required
                            :disabled="waStatus !== 'connected'"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">Halo, ini pesan percobaan dari Sistem LKD via WhatsApp Gateway.</textarea>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            :disabled="waStatus !== 'connected'"
                            class="bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-700 disabled:cursor-not-allowed text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-indigo-500/20 whitespace-nowrap flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Kirim Pesan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.socket.io/4.7.4/socket.io.min.js"></script>
<script>
function whatsappGateway() {
    return {
        environment: '{{ $settings['wa_gateway_env'] ?? 'localhost' }}',
        gatewayUrl: '{{ $settings['wa_gateway_url'] ?? 'http://localhost:3989' }}',
        serverOnline: false,
        waStatus: 'disconnected',
        connectedNumber: null,
        qrCode: null,
        showQR: false,
        connecting: false,
        checking: false,
        socket: null,
        pollInterval: null,

        get statusText() {
            const statuses = {
                'connected': 'Terhubung',
                'disconnected': 'Tidak Terhubung',
                'waiting_qr': 'Menunggu Scan QR',
                'not_configured': 'Belum Dikonfigurasi',
                'offline': 'Server Offline',
                'error': 'Error'
            };
            return statuses[this.waStatus] || 'Unknown';
        },

        init() {
            this.checkStatus();
            // Only poll if we don't have a stable socket connection
            this.startPolling();
        },

        startPolling() {
            if (this.pollInterval) clearInterval(this.pollInterval);
            this.pollInterval = setInterval(() => {
                // Only poll if socket is not connected
                if (!this.socket || !this.socket.connected) {
                    this.checkStatus();
                }
            }, 10000);
        },

        offlineCount: 0,

        async checkStatus() {
            if (this.checking) return;
            this.checking = true;
            try {
                const response = await fetch('{{ route('admin.system.whatsapp.status') }}');
                const data = await response.json();
                
                this.serverOnline = data.server_online;
                this.offlineCount = 0; // Reset on success
                
                // Only update WhatsApp status if socket is NOT connected
                if (!this.socket || !this.socket.connected) {
                    this.waStatus = data.status;
                    this.connectedNumber = data.number;
                }
                
                if (this.serverOnline && !this.socket) {
                    this.connectSocket();
                }
                
                if (this.waStatus === 'waiting_qr') {
                    this.showQR = true;
                } else if (this.waStatus === 'connected') {
                    this.showQR = false;
                    this.connecting = false;
                }
            } catch (error) {
                this.offlineCount++;
                // Only show as offline after 3 consecutive failures
                if (this.offlineCount >= 3) {
                    this.serverOnline = false;
                    this.waStatus = 'offline';
                }
            }
            this.checking = false;
        },

        connectSocket() {
            if (this.socket) return;
            
            try {
                // Shared Hosting optimization
                this.socket = io(this.gatewayUrl, {
                    transports: ['polling', 'websocket'],
                    reconnectionAttempts: 20,
                    reconnectionDelay: 5000,
                    timeout: 60000
                });

                this.socket.on('connect', () => {
                    console.log('Socket.io connected');
                    this.serverOnline = true;
                    this.offlineCount = 0;
                });

                this.socket.on('status', (data) => {
                    console.log('Socket status update:', data.status);
                    this.waStatus = data.status;
                    this.connectedNumber = data.number;
                    
                    if (data.status === 'connected') {
                        this.showQR = false;
                        this.qrCode = null;
                        this.connecting = false;
                    }
                });

                this.socket.on('qr', (qrDataUrl) => {
                    console.log('Socket QR received');
                    this.qrCode = qrDataUrl;
                    this.showQR = true;
                    this.waStatus = 'waiting_qr';
                });

                this.socket.on('disconnect', (reason) => {
                    console.log('Socket.io disconnected:', reason);
                    // Don't immediately set waStatus to disconnected, let polling handle it
                    // if it's a real server issue. This prevents flickering on brief drops.
                });

            } catch (error) {
                console.error('Socket connection error:', error);
            }
        },

        async connectDevice() {
            this.connecting = true;
            this.showQR = true;
            
            try {
                // Request connection via HTTP
                await fetch(this.gatewayUrl + '/connect', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' }
                });
                
                // Connect to WebSocket for real-time updates
                if (!this.socket) {
                    this.connectSocket();
                } else {
                    this.socket.emit('request_connect');
                }
            } catch (error) {
                console.error('Connect error:', error);
                this.connecting = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Tidak dapat menghubungi server gateway.',
                    background: '#1e293b',
                    color: '#f1f5f9',
                    confirmButtonColor: '#ef4444'
                });
            }
        },

        async disconnectDevice() {
            try {
                const result = await Swal.fire({
                    title: 'Putuskan Koneksi?',
                    text: 'WhatsApp akan terputus dan Anda perlu scan QR lagi untuk menghubungkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Putuskan!',
                    cancelButtonText: 'Batal',
                    background: '#1e293b',
                    color: '#f1f5f9'
                });

                if (result.isConfirmed) {
                    await fetch(this.gatewayUrl + '/disconnect', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' }
                    });
                    
                    this.waStatus = 'disconnected';
                    this.connectedNumber = null;
                    this.qrCode = null;
                }
            } catch (error) {
                console.error('Disconnect error:', error);
            }
        }
    }
}
</script>
@endpush
