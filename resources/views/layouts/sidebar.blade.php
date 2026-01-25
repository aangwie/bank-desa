<div class="fixed inset-y-0 left-0 z-30 transition-all duration-300 transform bg-[#1e293b] border-r border-slate-700/50 lg:translate-x-0 lg:static lg:inset-0"
    :class="{
        'translate-x-0': sidebarOpen,
        '-translate-x-full': !sidebarOpen,
        'w-64': !sidebarMinimized,
        'w-20': sidebarMinimized
    }">
    <div class="flex items-center h-20 border-b border-slate-700/50 transition-all duration-300"
        :class="sidebarMinimized ? 'justify-center px-0' : 'justify-between px-6'">
        
        <div class="flex items-center gap-3 overflow-hidden">
            @if($appLogo)
                <img src="{{ $appLogo }}" class="w-8 h-8 rounded-lg object-contain" alt="Logo">
            @else
                <div class="w-8 h-8 rounded-lg from-theme-primary bg-gradient-to-br flex items-center justify-center text-white font-bold text-sm shrink-0">
                    {{ substr($appName, 0, 1) }}
                </div>
            @endif
            
            <span x-show="!sidebarMinimized" x-transition.opacity
                class="text-xl font-bold bg-gradient-to-r from-theme-primary to-theme-secondary bg-clip-text text-transparent whitespace-nowrap tracking-tighter">{{ $appName }}</span>
        </div>
        <button @click="toggleSidebar()"
            class="p-2 rounded-lg hover:bg-slate-700/50 text-slate-400 transition-colors hidden lg:block">
            <svg class="w-5 h-5 transition-transform duration-300" :class="sidebarMinimized ? 'rotate-180' : ''"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
        </button>
    </div>

    <nav class="mt-6 px-4 pb-6 space-y-2 flex flex-col h-[calc(100%-80px)] overflow-y-auto custom-scrollbar">
        <a href="{{ route('dashboard') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
            class="flex items-center py-3 {{ request()->routeIs('dashboard') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Dashboard</span>
        </a>

        <a href="{{ route('savings.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
            class="flex items-center py-3 {{ request()->routeIs('savings.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Simpanan &
                Tabungan</span>
        </a>

        @if(auth()->user()->role === 'nasabah')
            <a href="{{ route('withdrawals.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                class="flex items-center py-3 {{ request()->routeIs('withdrawals.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11V3m0 0l-4 4m4-4l4 4" />
                </svg>
                <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Pencairan
                    Tabungan</span>
            </a>
        @endif

        <a href="{{ route('loans.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
            class="flex items-center py-3 {{ request()->routeIs('loans.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200 group relative">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Pinjaman &
                Kredit</span>
            @if(in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas']) && isset($pendingLoans) && $pendingLoans > 0)
                <span x-show="!sidebarMinimized" class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-auto">
                    {{ $pendingLoans }}
                </span>
                <span x-show="sidebarMinimized" class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
            @endif
        </a>

        @if(in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas']))
            <!-- Management Dropdown -->
            <div x-data="{ open: {{ request()->routeIs('admin.management.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                    class="flex items-center w-full py-3 {{ request()->routeIs('admin.management.*') ? 'text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div x-show="!sidebarMinimized" class="flex-1 flex justify-between items-center ml-3">
                        <span class="whitespace-nowrap">Manajemen</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>
                <div x-show="open && !sidebarMinimized" x-transition.opacity class="space-y-1 pl-11 pr-4 mt-1">
                    <a href="{{ route('admin.management.capitals.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.management.capitals.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Modal
                    </a>
                    <a href="{{ route('admin.management.profits.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.management.profits.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Laba
                    </a>
                    <a href="{{ route('admin.management.operationals.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.management.operationals.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Operasional
                    </a>
                    <a href="{{ route('admin.management.savings.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.management.savings.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Tabungan Nasabah
                    </a>
                </div>
            </div>

            <a href="{{ route('admin.withdrawals.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                class="flex items-center py-3 {{ request()->routeIs('admin.withdrawals.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200 group relative">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Persetujuan
                    Pencairan</span>
                @if(isset($pendingWithdrawals) && $pendingWithdrawals > 0)
                    <span x-show="!sidebarMinimized" class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-auto">
                        {{ $pendingWithdrawals }}
                    </span>
                    <span x-show="sidebarMinimized" class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('admin.registrations.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                class="flex items-center py-3 {{ request()->routeIs('admin.registrations.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200 group relative">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Persetujuan
                    Anggota</span>
                @if(isset($pendingMembers) && $pendingMembers > 0)
                    <span x-show="!sidebarMinimized" class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-auto">
                        {{ $pendingMembers }}
                    </span>
                    <span x-show="sidebarMinimized" class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('admin.reports.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                class="flex items-center py-3 {{ request()->routeIs('admin.reports.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Laporan & Neraca</span>
            </a>

            <a href="{{ route('settings.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                class="flex items-center py-3 {{ request()->routeIs('settings.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Suku Bunga</span>
            </a>

            @if(auth()->user()->role === 'admin')
            <!-- System Settings Dropdown -->
            <div x-data="{ open: {{ request()->routeIs('admin.system.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                    class="flex items-center w-full py-3 {{ request()->routeIs('admin.system.*') ? 'text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    <div x-show="!sidebarMinimized" class="flex-1 flex justify-between items-center ml-3">
                        <span class="whitespace-nowrap">Pengaturan Sistem</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>
                <div x-show="open && !sidebarMinimized" x-transition.opacity class="space-y-1 pl-11 pr-4 mt-1">
                    <a href="{{ route('admin.system.general.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.system.general.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Utama
                    </a>
                    <a href="{{ route('admin.system.backup.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.system.backup.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Backup & Restore
                    </a>
                    <a href="{{ route('admin.system.smtp.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.system.smtp.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Smtp
                    </a>
                    <a href="{{ route('admin.system.whatsapp.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.system.whatsapp.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        WhatsApp API
                    </a>
                    <a href="{{ route('admin.system.updates.index') }}"
                        class="block py-2 text-sm {{ request()->routeIs('admin.system.updates.*') ? 'text-theme-primary' : 'text-slate-400 hover:text-slate-200' }} transition-colors">
                        Update System
                    </a>
                </div>
            </div>
            @endif
        @endif

        
        @if(in_array(auth()->user()->role, ['admin', 'pengawas']))
            <a href="{{ route('users.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
                class="flex items-center py-3 {{ request()->routeIs('users.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Kelola Pengguna</span>
            </a>
        @endif

        <a href="{{ route('profile.index') }}" :class="sidebarMinimized ? 'justify-center px-0' : 'px-4'"
            class="flex items-center py-3 {{ request()->routeIs('profile.*') ? 'bg-theme-primary/10 text-theme-primary' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('profile.*') ? 'text-theme-primary' : 'text-slate-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 whitespace-nowrap">Profil</span>
        </a>
    </nav>
</div>