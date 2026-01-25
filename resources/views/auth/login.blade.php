<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ $appName }}</title>
    @php
        $iconPath = 'storage/system/icon.png';
        $favicon = file_exists(public_path($iconPath)) ? asset($iconPath) . '?v=' . time() : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $favicon }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }

        /* Theme Utility Classes */
        .bg-theme-primary { background-color: var(--primary) !important; }
        .text-theme-primary { color: var(--primary) !important; }
        .border-theme-primary { border-color: var(--primary) !important; }
        .from-theme-primary { --tw-gradient-from: var(--primary) !important; --tw-gradient-to: var(--secondary) !important; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important; }
    </style>
</head>
<body class="bg-[#0f172a] flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md">
        <!-- Logo/Header -->
        <div class="text-center mb-10">
            @if($appLogo)
                <div class="inline-flex items-center justify-center p-4 bg-white/5 rounded-2xl border border-slate-700/50 shadow-xl mb-4 transform hover:scale-105 transition-transform duration-300">
                    <img src="{{ $appLogo }}" class="w-20 h-20 object-contain" alt="App Logo">
                </div>
            @else
                <div class="inline-flex items-center justify-center w-20 h-20 from-theme-primary bg-gradient-to-tr rounded-2xl shadow-xl shadow-theme-primary/20 mb-4 transform hover:scale-110 transition-transform duration-300">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            @endif
            <h1 class="text-3xl font-bold text-white tracking-tight">Selamat Datang</h1>
            <p class="text-slate-400 mt-2">Masuk ke akun {{ $appName }}</p>
        </div>

        <!-- Login Form -->
        <div class="bg-[#1e293b] rounded-3xl p-8 shadow-2xl border border-slate-700/50 backdrop-blur-sm">
            <form action="/login" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Email atau NIK</label>
                    <input type="text" name="login" required value="{{ old('login') }}"
                           class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-theme-primary/50 focus:border-theme-primary transition-all duration-200"
                           placeholder="Alamat email atau 16 digit NIK">
                    @error('login')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div x-data="{ showPassword: false }" class="relative">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Kata Sandi</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'" name="password" required
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-theme-primary/50 focus:border-theme-primary transition-all duration-200"
                               placeholder="••••••••">
                        <button type="button" @click="showPassword = !showPassword" 
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition-colors duration-200">
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.059 10.059 0 014.24-5.385M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" class="w-4 h-4 rounded border-slate-700 bg-[#0f172a] text-theme-primary focus:ring-theme-primary/20">
                        <label for="remember" class="ml-2 text-sm text-slate-400 cursor-pointer">Ingat saya</label>
                    </div>
                </div>

                <button type="submit"
                        class="w-full from-theme-primary bg-gradient-to-r hover:bg-theme-primary-hover text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-theme-primary/20 transform transition-all active:scale-[0.98] outline-none">
                    Masuk
                </button>
            </form>
        </div>

        <div class="mt-8 text-center space-y-4">
            <p class="text-slate-500 text-sm">
                {{ $appName }} &copy; {{ date('Y') }}
            </p>
            
            @if($officeAddress || $officeMail || $contactSupport)
            <div class="pt-4 border-t border-slate-800/50 text-[10px] text-slate-500 max-w-xs mx-auto space-y-1">
                @if($officeAddress)
                    <p>{{ $officeAddress }}</p>
                @endif
                <div class="flex justify-center gap-3">
                    @if($officeMail)
                        <a href="mailto:{{ $officeMail }}" class="hover:text-theme-primary Transition-colors">{{ $officeMail }}</a>
                    @endif
                    @if($contactSupport)
                        <span class="text-slate-700">|</span>
                        <span class="hover:text-theme-primary Transition-colors">Support: {{ $contactSupport }}</span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
