@extends('layouts.app')

@section('title', 'Pengaturan Umum')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Pengaturan Umum</h2>
        <p class="text-slate-400">Konfigurasi informasi dasar sistem seperti nama aplikasi, alamat, email, dan kontak dukungan.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-4xl">
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-8">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-theme-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Informasi Sistem
            </h3>
            
            <form action="{{ route('admin.system.general.update') }}" method="POST" enctype="multipart/form-data" 
                x-data="{ 
                    logoPreview: '{{ $settings['app_logo'] ?? '' }}',
                    handleLogoChange(event) {
                        const file = event.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                this.logoPreview = e.target.result;
                            };
                            reader.readAsDataURL(file);
                        }
                    }
                }">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- App Logo -->
                    <div class="md:col-span-2 flex flex-col md:flex-row items-start md:items-center gap-6 p-4 bg-slate-800/30 rounded-2xl border border-slate-700/50">
                        <div class="shrink-0">
                            <template x-if="logoPreview">
                                <img :src="logoPreview" class="w-24 h-24 rounded-2xl object-contain bg-white/5 border border-slate-700 shadow-xl" alt="App Logo Preview">
                            </template>
                            <template x-if="!logoPreview">
                                <div class="w-24 h-24 rounded-2xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-500 shadow-xl">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 space-y-2">
                            <label class="block text-sm font-medium text-slate-400">Logo Dashboard</label>
                            <input type="file" name="app_logo" accept="image/*" @change="handleLogoChange"
                                class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 transition-all cursor-pointer">
                            <p class="text-[9px] text-slate-500">Format: PNG, JPG, WebP (Maks 2MB). Gunakan latar belakang transparan untuk hasil terbaik.</p>
                        </div>
                    </div>

                    <!-- App Name -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-400 mb-2">Nama Aplikasi / Sistem</label>
                        <input type="text" name="app_name" 
                            value="{{ $settings['app_name'] ?? 'LKD System' }}"
                            required
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-theme-primary transition-colors"
                            placeholder="Contoh: LKD SYSTEM">
                        <p class="text-[10px] text-slate-500 mt-1">Nama ini akan muncul di sidebar dan judul halaman.</p>
                    </div>

                    <!-- Theme Selection -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-400 mb-4">Pilih Tema Sistem</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- Default Theme -->
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="app_theme" value="default" 
                                    {{ ($settings['app_theme'] ?? 'default') === 'default' ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div class="p-4 bg-slate-800 rounded-2xl border-2 border-slate-700 peer-checked:border-blue-500 peer-checked:bg-blue-500/5 transition-all">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="flex -space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-blue-600 border-2 border-slate-800"></div>
                                            <div class="w-6 h-6 rounded-full bg-indigo-600 border-2 border-slate-800"></div>
                                        </div>
                                        <span class="font-semibold text-white">Midnight Blue</span>
                                    </div>
                                    <div class="h-2 w-full bg-slate-700 rounded-full overflow-hidden">
                                        <div class="h-full w-2/3 bg-blue-500"></div>
                                    </div>
                                </div>
                            </label>

                            <!-- Purple Theme -->
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="app_theme" value="purple" 
                                    {{ ($settings['app_theme'] ?? '') === 'purple' ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div class="p-4 bg-slate-800 rounded-2xl border-2 border-slate-700 peer-checked:border-purple-500 peer-checked:bg-purple-500/5 transition-all">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="flex -space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-purple-600 border-2 border-slate-800"></div>
                                            <div class="w-6 h-6 rounded-full bg-violet-600 border-2 border-slate-800"></div>
                                        </div>
                                        <span class="font-semibold text-white">Royal Purple</span>
                                    </div>
                                    <div class="h-2 w-full bg-slate-700 rounded-full overflow-hidden">
                                        <div class="h-full w-2/3 bg-purple-500"></div>
                                    </div>
                                </div>
                            </label>

                            <!-- Tosca Theme -->
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="app_theme" value="tosca" 
                                    {{ ($settings['app_theme'] ?? '') === 'tosca' ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div class="p-4 bg-slate-800 rounded-2xl border-2 border-slate-700 peer-checked:border-teal-500 peer-checked:bg-teal-500/5 transition-all">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="flex -space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-teal-600 border-2 border-slate-800"></div>
                                            <div class="w-6 h-6 rounded-full bg-emerald-600 border-2 border-slate-800"></div>
                                        </div>
                                        <span class="font-semibold text-white">Emerald Tosca</span>
                                    </div>
                                    <div class="h-2 w-full bg-slate-700 rounded-full overflow-hidden">
                                        <div class="h-full w-2/3 bg-teal-500"></div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Office Address -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-400 mb-2">Alamat Kantor</label>
                        <textarea name="office_address" rows="3"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-theme-primary transition-colors"
                            placeholder="Alamat lengkap kantor...">{{ $settings['office_address'] ?? '' }}</textarea>
                    </div>

                    <!-- Office Email -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Email Kantor / Support</label>
                        <input type="email" name="office_mail" 
                            value="{{ $settings['office_mail'] ?? '' }}"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-theme-primary transition-colors"
                            placeholder="support@example.com">
                    </div>

                    <!-- Contact Support -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Kontak Dukungan (WhatsApp/Phone)</label>
                        <input type="text" name="contact_support" 
                            value="{{ $settings['contact_support'] ?? '' }}"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-theme-primary transition-colors"
                            placeholder="Contoh: 08123456789">
                    </div>
                </div>

                <div class="flex justify-end pt-6 mt-8 border-t border-slate-700/50">
                    <button type="submit"
                        class="bg-theme-primary hover:bg-theme-primary-hover text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg hover:shadow-theme-primary/20">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
