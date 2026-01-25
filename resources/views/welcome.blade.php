<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $appName }} - Layanan Keuangan Digital</title>
    @php
        $iconPath = 'storage/system/icon.png';
        $favicon = file_exists(public_path($iconPath)) ? asset($iconPath) . '?v=' . time() : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $favicon }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            @if($appTheme === 'purple')
                --primary: #a855f7;
                --primary-hover: #9333ea;
                --secondary: #8b5cf6;
                --accent: #ec4899;
            @elseif($appTheme === 'tosca')
                --primary: #14b8a6;
                --primary-hover: #0d9488;
                --secondary: #10b981;
                --accent: #34d399;
            @else
                --primary: #3b82f6;
                --primary-hover: #2563eb;
                --secondary: #6366f1;
                --accent: #10b981;
            @endif
        }

        body { font-family: 'Outfit', sans-serif; }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-grid-pattern {
            background-image: linear-gradient(to right, #1e293b 1px, transparent 1px),
                              linear-gradient(to bottom, #1e293b 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(circle at center, black, transparent 80%);
        }
        
        /* Theme Utility Classes */
        .bg-theme-primary { background-color: var(--primary) !important; }
        .from-theme-primary { --tw-gradient-from: var(--primary) !important; --tw-gradient-to: var(--secondary) !important; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important; }
        .text-theme-primary { color: var(--primary) !important; }
        .border-theme-primary { border-color: var(--primary) !important; }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 antialiased selection:bg-blue-500/30 selection:text-blue-200">

    <!-- Background Elements -->
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-grid-pattern opacity-[0.2]"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/20 rounded-full blur-[128px]"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[128px]"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300" 
         :class="{ 'bg-[#0f172a]/80 backdrop-blur-md border-b border-white/5 py-4': scrolled, 'py-6': !scrolled }"
         x-data="{ scrolled: false, mobileMenuOpen: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)">
        <div class="container mx-auto px-6 flex justify-between items-center relative">
                <div class="flex items-center gap-3">
                    @if($appLogo)
                        <img src="{{ $appLogo }}" class="w-10 h-10 rounded-xl object-contain bg-white/5 border border-white/10 shadow-lg shadow-theme-primary/20" alt="Logo">
                    @else
                        <div class="w-10 h-10 rounded-xl from-theme-primary bg-gradient-to-br flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-theme-primary/20">
                            {{ substr($appName, 0, 1) }}
                        </div>
                    @endif
                    <span class="text-xl font-bold bg-gradient-to-r from-theme-primary to-theme-secondary bg-clip-text text-transparent whitespace-nowrap tracking-tighter">{{ $appName }}</span>
                </div>
            
            <div class="hidden md:flex items-center gap-8">
                <a href="#features" class="text-sm font-medium text-slate-400 hover:text-white transition-colors">Fitur</a>
                <a href="#about" class="text-sm font-medium text-slate-400 hover:text-white transition-colors">Tentang Kami</a>
                <div class="h-4 w-px bg-slate-700"></div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-white bg-theme-primary hover:bg-theme-primary-hover px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-theme-primary/20">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-white hover:text-theme-primary transition-colors">Masuk</a>
                        @if (Route::has('public.register'))
                            <a href="{{ route('public.register') }}" class="text-sm font-bold text-white bg-theme-primary hover:bg-theme-primary-hover px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-theme-primary/20 hover:scale-105 active:scale-95">Daftar Sekarang</a>
                        @endif
                    @endauth
                @endif
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-white focus:outline-none" @click="mobileMenuOpen = !mobileMenuOpen">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="absolute top-full left-0 w-full bg-[#1e293b] border-b border-white/5 shadow-2xl md:hidden"
             x-cloak
             @click.away="mobileMenuOpen = false">
            <div class="flex flex-col p-6 gap-4">
                <a href="#features" class="text-slate-400 hover:text-white font-medium py-2" @click="mobileMenuOpen = false">Fitur</a>
                <a href="#about" class="text-slate-400 hover:text-white font-medium py-2" @click="mobileMenuOpen = false">Tentang Kami</a>
                <div class="h-px bg-slate-700/50 my-2"></div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-center font-bold text-white bg-theme-primary hover:bg-theme-primary-hover px-6 py-3 rounded-xl transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-center font-medium text-white hover:text-theme-primary py-2">Masuk</a>
                        @if (Route::has('public.register'))
                            <a href="{{ route('public.register') }}" class="text-center font-bold text-white bg-theme-primary hover:bg-theme-primary-hover px-6 py-3 rounded-xl transition-all shadow-lg shadow-theme-primary/20">Daftar Sekarang</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative z-10 min-h-screen flex items-center pt-20">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-theme-primary/10 border border-theme-primary/20 text-theme-primary text-xs font-bold uppercase tracking-widest mb-8 animate-fade-in-up">
                    <span class="w-2 h-2 rounded-full bg-theme-primary animate-pulse"></span>
                    Sistem Keuangan Terpercaya
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight tracking-tight">
                    Kelola Keuangan dengan <br>
                    <span class="text-gradient">Cerdas & Transparan</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-400 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Platform digital modern untuk manajemen simpan pinjam yang aman, mudah, dan transparan bagi seluruh anggota.
                </p>
                
                <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                    <a href="{{ route('public.loan.check') }}" class="w-full md:w-auto px-8 py-4 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-2xl backdrop-blur-sm transition-all font-bold flex items-center justify-center gap-3 hover:scale-105 active:scale-95 group">
                        <svg class="w-5 h-5 text-theme-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Cek Angsuran
                    </a>
                    
                    @if (Route::has('public.register'))
                        <a href="{{ route('public.register') }}" class="w-full md:w-auto px-8 py-4 from-theme-primary bg-gradient-to-r hover:bg-theme-primary-hover text-white rounded-2xl shadow-xl shadow-theme-primary/20 transition-all font-bold flex items-center justify-center gap-3 hover:scale-105 active:scale-95">
                            Daftar Anggota
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    @endif
                </div>

                <!-- Stats -->
                <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 border-t border-slate-800 pt-10">
                    <div>
                        <div class="text-3xl font-bold text-white mb-1">100+</div>
                        <div class="text-sm text-slate-500 uppercase tracking-wider font-medium">Anggota Aktif</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white mb-1">24/7</div>
                        <div class="text-sm text-slate-500 uppercase tracking-wider font-medium">Akses Sistem</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white mb-1">100%</div>
                        <div class="text-sm text-slate-500 uppercase tracking-wider font-medium">Transparan</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white mb-1">Secure</div>
                        <div class="text-sm text-slate-500 uppercase tracking-wider font-medium">Data Encrypted</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 relative z-10 bg-[#0f172a]">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Fitur Unggulan</h2>
                <p class="text-slate-400 max-w-2xl mx-auto">Kami menghadirkan solusi keuangan yang dirancang untuk kemudahan dan kenyamanan Anda.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-card p-8 rounded-3xl hover:bg-slate-800/50 transition-all group hover:-translate-y-1">
                    <div class="w-14 h-14 bg-theme-primary/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-theme-primary/20 transition-colors">
                        <svg class="w-7 h-7 text-theme-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Simpanan Aman</h3>
                    <p class="text-slate-400 leading-relaxed text-sm">Dana simpanan Anda dikelola dengan sistem keamanan tinggi dan pencatatan yang akurat.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-card p-8 rounded-3xl hover:bg-slate-800/50 transition-all group hover:-translate-y-1">
                    <div class="w-14 h-14 bg-theme-primary/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-theme-primary/20 transition-colors">
                        <svg class="w-7 h-7 text-theme-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Pinjaman Cepat</h3>
                    <p class="text-slate-400 leading-relaxed text-sm">Proses pengajuan pinjaman yang mudah dan pencairan dana yang cepat untuk kebutuhan Anda.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-card p-8 rounded-3xl hover:bg-slate-800/50 transition-all group hover:-translate-y-1">
                    <div class="w-14 h-14 bg-theme-primary/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-theme-primary/20 transition-colors">
                        <svg class="w-7 h-7 text-theme-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Transparansi Penuh</h3>
                    <p class="text-slate-400 leading-relaxed text-sm">Pantau status angsuran dan saldo simpanan Anda secara realtime kapan saja dan di mana saja.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-slate-800 bg-[#0f172a] relative z-10">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-3 mb-2">
                        @if($appLogo)
                            <img src="{{ $appLogo }}" class="w-8 h-8 rounded-lg object-contain bg-white/5 border border-white/5" alt="Logo">
                        @else
                            <div class="w-8 h-8 rounded-lg from-theme-primary bg-gradient-to-br flex items-center justify-center text-white font-bold text-sm">{{ substr($appName, 0, 1) }}</div>
                        @endif
                        <span class="text-lg font-bold text-white">{{ $appName }}</span>
                    </div>
                    <p class="text-slate-500 text-sm mb-4">© {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
                    
                    @if($officeAddress || $officeMail || $contactSupport)
                    <div class="text-[10px] text-slate-500 space-y-1">
                        @if($officeAddress) <p>{{ $officeAddress }}</p> @endif
                        <div class="flex justify-center md:justify-start gap-3">
                            @if($officeMail) <a href="mailto:{{ $officeMail }}" class="hover:text-theme-primary transition-colors">{{ $officeMail }}</a> @endif
                            @if($contactSupport) <span>Phone: {{ $contactSupport }}</span> @endif
                        </div>
                    </div>
                    @endif
                </div>
                
                <div class="flex gap-6">
                    <a href="#" class="text-slate-400 hover:text-white transition-colors text-sm">Privacy Policy</a>
                    <a href="#" class="text-slate-400 hover:text-white transition-colors text-sm">Terms of Service</a>
                    <a href="#" class="text-slate-400 hover:text-white transition-colors text-sm">Contact</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
